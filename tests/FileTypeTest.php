<?php

use PHPUnit\Framework\TestCase;

class FileIntegrityTest extends TestCase
{
    protected array $filesToCheck;

    protected function setUp(): void
    {
        $this->filesToCheck = [
            __DIR__ . '/../index.php'
        ];
    }

    public function testFileAvailability()
    {
        foreach ($this->filesToCheck as $filePath) {
            $this->assertTrue(
                file_exists($filePath),
                "Target file tidak tersedia: $filePath"
            );
        }
    }

    public function testPhpSyntaxMarkerExists()
    {
        foreach ($this->filesToCheck as $filePath) {
            if ($this->getExtension($filePath) === 'php') {
                $data = trim(file_get_contents($filePath));

                $this->assertNotFalse(
                    strpos($data, '<?php'),
                    "Tidak ditemukan PHP opening tag pada $filePath"
                );
            }
        }
    }

    public function testHtmlStructurePresence()
    {
        foreach ($this->filesToCheck as $filePath) {
            if ($this->getExtension($filePath) === 'php') {
                $data = strtolower(file_get_contents($filePath));

                $this->assertTrue(
                    preg_match('/<(html|head|body|section|div)/', $data) === 1,
                    "Struktur HTML tidak terdeteksi di $filePath"
                );
            }
        }
    }

    public function testFileIsNotEmpty()
    {
        foreach ($this->filesToCheck as $filePath) {
            if ($this->getExtension($filePath) === 'php') {
                $this->assertTrue(
                    filesize($filePath) > 10,
                    "Ukuran file terlalu kecil atau kosong: $filePath"
                );
            }
        }
    }

    public function testHtmlClosingExists()
    {
        foreach ($this->filesToCheck as $filePath) {
            if ($this->getExtension($filePath) === 'php') {
                $data = strtolower(file_get_contents($filePath));

                $this->assertTrue(
                    strpos($data, '</html>') !== false,
                    "Tag penutup HTML tidak ditemukan di $filePath"
                );
            }
        }
    }

    private function getExtension(string $path): string
    {
        return pathinfo($path, PATHINFO_EXTENSION);
    }
}
