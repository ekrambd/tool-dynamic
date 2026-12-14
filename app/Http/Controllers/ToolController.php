<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Tool;
use App\Models\ToolConversion;
use App\Services\FileConverterService;
use Illuminate\Http\Request;
use Throwable;

class ToolController extends Controller
{
    public function __construct(private readonly FileConverterService $converter)
    {
    }

    public function home()
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.home', compact('tools'));
    }

    public function show(string $slug)
    {
        $tool = Tool::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedTools = $tool->relatedTools(4);
        $supportingBlog = Blog::where('related_tool_slug', $tool->slug)->where('is_published', true)->first();
        $allowedExts = FileConverterService::ALLOWED_EXTENSIONS[$tool->slug] ?? [];
        $acceptAttr = $allowedExts ? '.' . implode(',.', $allowedExts) : '';

        return view('frontend.tool', compact('tool', 'relatedTools', 'supportingBlog', 'acceptAttr', 'allowedExts'));
    }

    /**
     * Handle Laravel chunked upload + real file conversion with progress tracking.
     */
    public function uploadChunk(Request $request, string $slug)
    {
        $tool = Tool::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $request->validate([
            'chunk' => 'required|file',
            'chunkIndex' => 'required|integer|min:0',
            'totalChunks' => 'required|integer|min:1',
            'uploadId' => 'required|string|max:100',
            'filename' => 'required|string|max:255',
            'fileSize' => 'required|integer|min:1',
        ]);

        $uploadId = preg_replace('/[^a-zA-Z0-9_-]/', '', $request->input('uploadId'));
        $chunkIndex = (int) $request->input('chunkIndex');
        $totalChunks = (int) $request->input('totalChunks');
        $filename = basename($request->input('filename'));

        try {
            $this->converter->validateExtension($tool->slug, $filename);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $chunkDir = storage_path('app/chunks/' . $uploadId);
        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $request->file('chunk')->move($chunkDir, 'chunk_' . $chunkIndex);

        if ($chunkIndex === 0) {
            ToolConversion::create([
                'tool_id' => $tool->id,
                'upload_id' => $uploadId,
                'original_filename' => $filename,
                'file_size' => (int) $request->input('fileSize'),
                'status' => 'uploading',
                'ip_address' => $request->ip(),
            ]);
        }

        // If last chunk, assemble and run actual file conversion
        if ($chunkIndex === $totalChunks - 1) {
            @set_time_limit(300);
            $outputDir = storage_path('app/converted/' . $uploadId);
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            $assembledPath = $chunkDir . '/' . $filename;
            $out = fopen($assembledPath, 'wb');
            for ($i = 0; $i < $totalChunks; $i++) {
                $chunkPath = $chunkDir . '/chunk_' . $i;
                if (file_exists($chunkPath)) {
                    $in = fopen($chunkPath, 'rb');
                    stream_copy_to_stream($in, $out);
                    fclose($in);
                    @unlink($chunkPath);
                }
            }
            fclose($out);

            ToolConversion::where('upload_id', $uploadId)->update(['status' => 'processing']);

            try {
                $convertedPath = $this->converter->convert($tool->slug, $assembledPath, $outputDir);
                @unlink($assembledPath);
                @rmdir($chunkDir);

                ToolConversion::where('upload_id', $uploadId)->update(['status' => 'completed']);
                $tool->increment('usage_count');

                $convertedFilename = basename($convertedPath);

                return response()->json([
                    'completed' => true,
                    'progress' => 100,
                    'output_filename' => $convertedFilename,
                    'download_url' => route('tools.download', [
                        'uploadId' => $uploadId,
                        'filename' => $convertedFilename,
                    ]),
                ]);
            } catch (Throwable $e) {
                @unlink($assembledPath);
                @rmdir($chunkDir);
                ToolConversion::where('upload_id', $uploadId)->update(['status' => 'failed']);

                return response()->json([
                    'message' => $e->getMessage(),
                ], 500);
            }
        }

        // Reserve 85%-100% for final assembly & conversion
        $progress = (int) round((($chunkIndex + 1) / $totalChunks) * 85);

        return response()->json([
            'completed' => false,
            'progress' => $progress,
        ]);
    }

    public function download(string $uploadId, Request $request)
    {
        $uploadId = preg_replace('/[^a-zA-Z0-9_-]/', '', $uploadId);
        $filename = basename($request->query('filename', ''));
        $dir = storage_path('app/converted/' . $uploadId);
        $path = $dir . '/' . $filename;

        if (!$filename || !file_exists($path)) {
            abort(404, 'Converted file not found or expired.');
        }

        // Clean up old converted files (> 15 minutes) automatically
        $baseDir = storage_path('app/converted');
        foreach (glob($baseDir . '/*', GLOB_ONLYDIR) ?: [] as $oldDir) {
            if ($oldDir !== $dir && (time() - filemtime($oldDir)) > 900) {
                array_map('unlink', glob($oldDir . '/*') ?: []);
                @rmdir($oldDir);
            }
        }

        $scale = (int) $request->query('scale', 100);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($scale, [75, 50, 25, 10], true) && in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            $scaledName = pathinfo($filename, PATHINFO_FILENAME) . '-' . $scale . 'pct.' . $ext;
            $scaledPath = $dir . '/' . $scaledName;
            if (!file_exists($scaledPath)) {
                $python = PHP_OS_FAMILY === 'Windows'
                    ? (file_exists('C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python313\\python.exe')
                        ? 'C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python313\\python.exe'
                        : 'python')
                    : 'python3';
                $pyCode = 'from PIL import Image; import sys; im=Image.open(sys.argv[1]); s=int(sys.argv[3])/100; im.resize((max(1,int(im.width*s)), max(1,int(im.height*s))), Image.Resampling.LANCZOS).save(sys.argv[2])';
                $proc = new \Symfony\Component\Process\Process([$python, '-c', $pyCode, $path, $scaledPath, (string) $scale]);
                $proc->setTimeout(60);
                $proc->run();
            }
            if (file_exists($scaledPath)) {
                return response()->download($scaledPath, $scaledName);
            }
        }

        return response()->download($path, $filename);
    }

    public function sitemap()
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();
        $blogs = Blog::where('is_published', true)->get();

        return response()
            ->view('frontend.sitemap', compact('tools', 'blogs'))
            ->header('Content-Type', 'application/xml');
    }

    public function llms()
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();

        $lines = [
            '# ToolFixer',
            '',
            '## Website Overview',
            '> ToolFixer (https://toolfixer.org) is a free online PDF, Word, and image utility platform requiring no sign-in, no registration, and no watermarks.',
            '',
            '## Organization and Author',
            '- Brand: ToolFixer',
            '- Developer: Md Ekram Hossain (Web Developer at Artificial Soft)',
            '- Education: B.Sc. in Computer Science & Engineering (CSE), Royal University of Dhaka',
            '- LinkedIn: https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
            '- ZoomInfo: https://www.zoominfo.com/p/Ekram-Hossain/8611001583',
            '',
            '## Available Tools',
        ];

        foreach ($tools as $tool) {
            $lines[] = '- [' . $tool->name . '](' . url('/' . $tool->slug) . '): ' . $tool->short_description;
        }

        $lines[] = '';
        $lines[] = '## Tool Capabilities & Limitations';
        $lines[] = '- Word to PDF (/word-to-pdf-converter): Accepts .doc and .docx; outputs .pdf (legacy .doc requires LibreOffice on the server).';
        $lines[] = '- PDF to Word (/pdf-to-word-converter): Accepts .pdf; outputs editable .docx.';
        $lines[] = '- PDF to JPG (/pdf-to-jpg-converter): Accepts .pdf; outputs .jpg for 1-page PDFs or .zip of 200-DPI .jpg pages for multi-page PDFs.';
        $lines[] = '- Image Converters: Supports PNG to PDF, PNG to JPG, JPG to PNG, HEIC/HEIF to PNG/JPG, PNG to HEIC, WebP to PNG, and JPG to PDF.';
        $lines[] = '- Image Color Picker (/image-color-picker): Runs 100% locally in the browser via HTML5 Canvas for HEX and RGB extraction.';
        $lines[] = '';
        $lines[] = '## Privacy and Security';
        $lines[] = '- Zero Data Storage: Server-processed files are transmitted over HTTPS and deleted automatically after download.';
        $lines[] = '- No Sign-In Required: All tools are free with zero registration.';
        $lines[] = '';
        $lines[] = '## Important Pages';
        $lines[] = '- [About Us](' . url('/about-us') . ')';
        $lines[] = '- [Contact](' . url('/contact') . ')';
        $lines[] = '- [Privacy Policy](' . url('/privacy-policy') . ')';
        $lines[] = '- [Terms & Conditions](' . url('/terms-and-conditions') . ')';
        $lines[] = '- [XML Sitemap](' . url('/sitemap.xml') . ')';

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function terms()
    {
        return view('frontend.terms');
    }

    public function privacy()
    {
        return view('frontend.privacy');
    }
}
