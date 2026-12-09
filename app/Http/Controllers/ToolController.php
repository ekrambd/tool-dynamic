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

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    public function sitemap()
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();

        return response()
            ->view('frontend.sitemap', compact('tools'))
            ->header('Content-Type', 'application/xml');
    }

    public function llms()
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();

        $lines = [
            '# ToolFixer',
            '',
            '> Free online PDF, Word, and image conversion tools without sign-in, watermarks, or data storage. Built for fast, secure, large-file processing.',
            '',
            '## Author & E-E-A-T',
            '- Developer: Md Ekram Hossain (Web Developer at Artificial Soft)',
            '- Education: B.Sc. in Computer Science & Engineering (CSE), Royal University of Dhaka',
            '- LinkedIn: https://www.linkedin.com/in/md-ekram-hossain-6a5375168/',
            '- ZoomInfo: https://www.zoominfo.com/p/Ekram-Hossain/8611001583',
            '',
            '## Privacy & Security',
            '- Zero Data Storage: Uploaded files are processed temporarily over HTTPS and automatically deleted after download.',
            '- No Sign-In Required: All tools are 100% free with no registration.',
            '',
            '## Available Tools',
        ];

        foreach ($tools as $tool) {
            $lines[] = '- [' . $tool->name . '](' . url('/' . $tool->slug) . '): ' . $tool->short_description . ' (Primary keyword: ' . $tool->primary_keyword . ')';
        }

        $lines[] = '';
        $lines[] = '## Pages';
        $lines[] = '- [About Us](' . url('/about-us') . ')';
        $lines[] = '- [Privacy Policy](' . url('/privacy-policy') . ')';
        $lines[] = '- [Terms & Conditions](' . url('/terms-and-conditions') . ')';
        $lines[] = '- [Sitemap](' . url('/sitemap.xml') . ')';

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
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
