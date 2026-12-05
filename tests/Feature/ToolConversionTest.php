<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ToolConversionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_tool_pages_and_eeat_schema_render(): void
    {
        $slugs = [
            'word-to-pdf-converter',
            'pdf-to-word-converter',
            'pdf-to-jpg-converter',
            'png-to-pdf-converter',
        ];

        $this->get('/')->assertStatus(200)->assertSee('Md Ekram Hossain');
        $this->get('/sitemap.xml')->assertStatus(200)->assertSee('word-to-pdf-converter');
        $this->get('/admin/tools')->assertStatus(200);
        $this->get('/admin/conversions')->assertStatus(200);

        foreach ($slugs as $slug) {
            $res = $this->get('/' . $slug);
            $res->assertStatus(200);
            $res->assertSee('Md Ekram Hossain');
            $res->assertSee('Web Developer');
            $res->assertSee('https://www.linkedin.com/in/md-ekram-hossain-6a5375168/', false);
            $res->assertSee('https://www.zoominfo.com/p/Ekram-Hossain/8611001583', false);
        }
    }

    public function test_chunk_upload_rejects_invalid_extension(): void
    {
        $file = UploadedFile::fake()->create('wrong.txt', 10);
        $res = $this->postJson('/tools/pdf-to-jpg-converter/upload-chunk', [
            'chunk' => $file,
            'chunkIndex' => 0,
            'totalChunks' => 1,
            'uploadId' => 'test_invalid_' . uniqid(),
            'filename' => 'wrong.txt',
            'fileSize' => 1024,
        ]);

        $res->assertStatus(422)->assertJsonFragment(['message' => 'Invalid file type .txt. Allowed: .pdf']);
    }

    public function test_all_four_tools_convert_real_files_end_to_end(): void
    {
        $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'laravel_tool_e2e_' . uniqid();
        mkdir($tmpDir, 0755, true);

        $python = 'C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python313\\python.exe';
        if (!file_exists($python)) {
            $python = 'python';
        }

        // Generate real sample.docx and sample.png
        $genScript = $tmpDir . DIRECTORY_SEPARATOR . 'gen.py';
        file_put_contents($genScript, implode("\n", [
            'from docx import Document',
            'from PIL import Image',
            'import sys',
            'd = Document()',
            'd.add_heading("Laravel E2E Test", level=1)',
            'd.add_paragraph("Testing real Word to PDF conversion.")',
            'd.save(sys.argv[1])',
            'Image.new("RGBA", (150, 100), (20, 120, 220, 255)).save(sys.argv[2])',
        ]));

        $docxPath = $tmpDir . DIRECTORY_SEPARATOR . 'sample.docx';
        $pngPath = $tmpDir . DIRECTORY_SEPARATOR . 'sample.png';
        exec(escapeshellarg($python) . ' ' . escapeshellarg($genScript) . ' ' . escapeshellarg($docxPath) . ' ' . escapeshellarg($pngPath));

        $this->assertFileExists($docxPath);
        $this->assertFileExists($pngPath);

        // 1. Word to PDF
        $docxUpload = new UploadedFile($docxPath, 'sample.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', null, true);
        $res1 = $this->postJson('/tools/word-to-pdf-converter/upload-chunk', [
            'chunk' => $docxUpload,
            'chunkIndex' => 0,
            'totalChunks' => 1,
            'uploadId' => 'e2e_w2p_' . uniqid(),
            'filename' => 'sample.docx',
            'fileSize' => filesize($docxPath),
        ])->assertStatus(200)->assertJson(['completed' => true, 'progress' => 100, 'output_filename' => 'sample.pdf']);

        $dl1 = $this->get($res1->json('download_url'))->assertStatus(200);
        $pdfPath = $tmpDir . DIRECTORY_SEPARATOR . 'converted.pdf';
        $pdfBytes = $dl1->baseResponse->getFile()->getContent();
        file_put_contents($pdfPath, $pdfBytes);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);

        $pdfPath2 = $tmpDir . DIRECTORY_SEPARATOR . 'converted2.pdf';
        file_put_contents($pdfPath2, $pdfBytes);

        // 2. PDF to Word
        $pdfUpload1 = new UploadedFile($pdfPath, 'converted.pdf', 'application/pdf', null, true);
        $res2 = $this->postJson('/tools/pdf-to-word-converter/upload-chunk', [
            'chunk' => $pdfUpload1,
            'chunkIndex' => 0,
            'totalChunks' => 1,
            'uploadId' => 'e2e_p2w_' . uniqid(),
            'filename' => 'converted.pdf',
            'fileSize' => strlen($pdfBytes),
        ])->assertStatus(200)->assertJson(['completed' => true, 'progress' => 100, 'output_filename' => 'converted.docx']);
        $this->get($res2->json('download_url'))->assertStatus(200);

        // 3. PDF to JPG
        $pdfUpload2 = new UploadedFile($pdfPath2, 'converted.pdf', 'application/pdf', null, true);
        $res3 = $this->postJson('/tools/pdf-to-jpg-converter/upload-chunk', [
            'chunk' => $pdfUpload2,
            'chunkIndex' => 0,
            'totalChunks' => 1,
            'uploadId' => 'e2e_p2j_' . uniqid(),
            'filename' => 'converted.pdf',
            'fileSize' => strlen($pdfBytes),
        ])->assertStatus(200)->assertJson(['completed' => true, 'progress' => 100, 'output_filename' => 'converted.jpg']);
        $this->get($res3->json('download_url'))->assertStatus(200);

        // 4. PNG to PDF
        $pngUpload = new UploadedFile($pngPath, 'sample.png', 'image/png', null, true);
        $res4 = $this->postJson('/tools/png-to-pdf-converter/upload-chunk', [
            'chunk' => $pngUpload,
            'chunkIndex' => 0,
            'totalChunks' => 1,
            'uploadId' => 'e2e_png2p_' . uniqid(),
            'filename' => 'sample.png',
            'fileSize' => filesize($pngPath),
        ])->assertStatus(200)->assertJson(['completed' => true, 'progress' => 100, 'output_filename' => 'sample.pdf']);
        $this->get($res4->json('download_url'))->assertStatus(200);

        // Cleanup
        foreach (glob($tmpDir . DIRECTORY_SEPARATOR . '*') as $f) {
            @unlink($f);
        }
        @rmdir($tmpDir);
    }
}
