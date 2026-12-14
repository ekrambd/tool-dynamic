<?php

namespace App\Services;

use RuntimeException;
use Symfony\Component\Process\Process;

class FileConverterService
{
    public const ALLOWED_EXTENSIONS = [
        'word-to-pdf-converter'     => ['doc', 'docx'],
        'pdf-to-word-converter'     => ['pdf'],
        'pdf-to-jpg-converter'      => ['pdf'],
        'png-to-pdf-converter'      => ['png'],
        'png-to-jpg-converter'      => ['png'],
        'heic-to-png-converter'     => ['heic', 'heif'],
        'heic-to-jpg-converter'     => ['heic', 'heif'],
        'jpg-to-png-converter'      => ['jpg', 'jpeg'],
        'combine-jpg-to-pdf'        => ['jpg', 'jpeg'],
        'webp-to-jpg-png-converter' => ['webp'],
        'png-to-heic-converter'     => ['png'],
        'merge-pdf'                 => ['pdf'],
        'split-pdf'                 => ['pdf'],
        'compress-pdf'              => ['pdf'],
        'rotate-pdf'                => ['pdf'],
    ];

    public function validateExtension(string $slug, string $filename): void
    {
        $allowed = self::ALLOWED_EXTENSIONS[$slug] ?? null;
        if (!$allowed) {
            return;
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException(
                'Invalid file type .' . $ext . '. Allowed: .' . implode(', .', $allowed)
            );
        }
    }

    private function resolvePythonBinary(): string
    {
        $configured = env('PYTHON_BINARY');
        if ($configured) {
            return $configured;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $userPython = 'C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python313\\python.exe';
            if (file_exists($userPython)) {
                return $userPython;
            }
            return 'python';
        }

        return 'python3';
    }

    /**
     * Converts the assembled file using the Python conversion engine.
     * Returns the absolute path of the converted output file.
     */
    public function convert(string $slug, string $inputPath, string $outputDir): string
    {
        $script = storage_path('app/scripts/convert.py');
        $python = $this->resolvePythonBinary();

        $process = new Process([$python, $script, $slug, $inputPath, $outputDir]);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            $err = trim($process->getErrorOutput() ?: $process->getOutput());
            throw new RuntimeException($err ?: 'File conversion failed.');
        }

        $outputPath = null;
        foreach (explode("\n", $process->getOutput()) as $line) {
            $line = trim($line);
            if (str_starts_with($line, 'OUTPUT_PATH:')) {
                $outputPath = trim(substr($line, strlen('OUTPUT_PATH:')));
            }
        }

        if (!$outputPath || !file_exists($outputPath)) {
            throw new RuntimeException('Converted output file was not generated.');
        }

        return $outputPath;
    }
}
