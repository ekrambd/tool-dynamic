<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $tools = Tool::where('is_active', true)->orderBy('sort_order')->get();

        foreach ($tools as $tool) {
            $slug = 'guide-' . $tool->slug;
            $title = 'Understanding ' . $tool->name . ': Formats, Quality & Best Practices';
            $metaTitle = $tool->name . ' Guide | Formats, Quality & Troubleshooting';
            $metaDesc = 'Learn when and why to use ' . $tool->name . ', how file quality and formatting are affected, common errors, and privacy best practices.';
            $excerpt = 'An educational guide covering format compatibility, quality preservation, troubleshooting, and safe online usage for ' . $tool->name . '.';

            $relatedLinks = Tool::where('category', $tool->category)
                ->where('id', '!=', $tool->id)
                ->where('is_active', true)
                ->limit(2)
                ->get();

            $inboundHtml = '<a href="' . url('/' . $tool->slug) . '">' . e($tool->name) . '</a>';
            foreach ($relatedLinks as $rel) {
                $inboundHtml .= ', <a href="' . url('/' . $rel->slug) . '">' . e($rel->name) . '</a>';
            }

            $outbound = $tool->outbound_links ?? [];
            $out1 = isset($outbound[0]) ? '<a href="' . e($outbound[0]['url']) . '" target="_blank" rel="noopener noreferrer">' . e($outbound[0]['anchor_text'] ?? $outbound[0]['title']) . '</a>' : 'ISO 32000 PDF specification';
            $out2 = isset($outbound[1]) ? '<a href="' . e($outbound[1]['url']) . '" target="_blank" rel="noopener noreferrer">' . e($outbound[1]['anchor_text'] ?? $outbound[1]['title']) . '</a>' : 'W3C web standards';
            $out3 = isset($outbound[2]) ? '<a href="' . e($outbound[2]['url']) . '" target="_blank" rel="noopener noreferrer">' . e($outbound[2]['anchor_text'] ?? $outbound[2]['title']) . '</a>' : 'MDN documentation';

            $content = <<<HTML
<p><strong>Quick Summary:</strong> {$tool->short_description} Choosing the right file format prevents layout shifts, reduces email bounce rates, and ensures your documents or images open reliably across Windows, macOS, and mobile devices.</p>

<h2>Why Format Compatibility Matters in Real Workflows</h2>
<p>In day-to-day work, sending an incompatible file format often causes unnecessary delays—whether a client cannot open an Apple HEIC photo on Windows, a job portal rejects a <code>.docx</code> resume due to font shifting, or a website slows down because of oversized uncompressed images. Using {$inboundHtml} bridges these compatibility gaps without requiring heavy desktop software.</p>

<h2>Quality Preservation vs. File Size Trade-Offs</h2>
<p>Every conversion involves a balance between visual fidelity and file size. Lossless formats preserve every pixel and vector path, making them ideal for editing, printing, and archiving. Compressed formats, on the other hand, dramatically shrink file size for faster web loading and email attachments. Understanding which output your destination expects helps you avoid blurry text or failed uploads.</p>

<h2>Common Conversion Issues &amp; How to Avoid Them</h2>
<ul>
    <li><strong>Upload Timeouts on Slow Connections:</strong> Large files often fail on standard single-request uploaders. Splitting uploads into 1MB chunks keeps transfers stable.</li>
    <li><strong>Transparent Backgrounds Turning Black:</strong> When converting transparent PNGs to JPG or PDF, flattening alpha channels onto a clean white background prevents dark artifacts.</li>
    <li><strong>Corrupted or Password-Protected Files:</strong> Ensure your source file is not encrypted or damaged before processing, as locked files cannot be parsed cleanly.</li>
</ul>

<h2>Privacy, Encryption &amp; Temporary Storage</h2>
<p>When processing sensitive documents online, always verify how long files remain on the server. All transfers on ToolFixer run over encrypted HTTPS, and temporary uploaded or converted files are automatically purged within <strong>15 minutes</strong>—with zero sign-in or permanent storage. See our <a href="/privacy-policy">Privacy Policy</a> for details.</p>

<h2>Technical Standards &amp; Further Reading</h2>
<p>Reliable cross-platform rendering depends on adhering to open specifications such as {$out1}, {$out2}, and {$out3}. Following these standards ensures consistent results across Adobe Acrobat, Microsoft Office, and modern browsers.</p>

<h2>Frequently Asked Questions (FAQ)</h2>
<ul>
    <li><strong>1. When should I use {$tool->name}?</strong> Whenever you need universal compatibility, cleaner sharing, or smaller file sizes without installing desktop software.</li>
    <li><strong>2. Does conversion reduce visual quality?</strong> Vector text and lossless formats stay sharp; compressed outputs are tuned to preserve clarity while reducing size.</li>
    <li><strong>3. How long are my files kept on the server?</strong> All temporary files are automatically deleted within 15 minutes.</li>
    <li><strong>4. Why do some uploads fail on other websites?</strong> Many sites reject large files over slow connections; chunked uploading prevents timeouts.</li>
    <li><strong>5. Do I need to create an account?</strong> No, all tools work without sign-in or registration.</li>
    <li><strong>6. Can I use this on mobile devices?</strong> Yes, it works in any modern browser on iOS, Android, Windows, and macOS.</li>
    <li><strong>7. Are watermarks added to converted files?</strong> Never. All outputs are clean and watermark-free.</li>
    <li><strong>8. What other tools work well alongside this?</strong> You can also try {$inboundHtml} depending on your workflow.</li>
</ul>
HTML;

            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDesc,
                    'primary_keyword' => $tool->primary_keyword,
                    'excerpt' => $excerpt,
                    'content' => $content,
                    'related_tool_slug' => $tool->slug,
                    'is_published' => true,
                ]
            );
        }
    }
}
