<?php

namespace Tests\Unit;

use App\Services\UploadScanner;
use PHPUnit\Framework\TestCase;

class UploadScannerTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        // Tes memakai skrip shell palsu sebagai pengganti clamdscan: hanya jalan di Linux/macOS (CI GitHub).
        if (PHP_OS_FAMILY === 'Windows') {
            $this->markTestSkipped('Tes UploadScanner membutuhkan shell POSIX; jalan di CI (Ubuntu).');
        }

        $this->dir = sys_get_temp_dir().'/scanner_'.bin2hex(random_bytes(4));
        mkdir($this->dir);
        file_put_contents($this->dir.'/cv.pdf', "%PDF-1.4 uji\n");
    }

    protected function tearDown(): void
    {
        if (! isset($this->dir) || ! is_dir($this->dir)) {
            return;
        }

        foreach (glob($this->dir.'/*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir($this->dir);
    }

    /** Buat clamdscan palsu yang keluar dengan kode tertentu dan mencatat argumennya. */
    private function fake(string $body): string
    {
        $path = $this->dir.'/clamdscan';
        file_put_contents($path, "#!/bin/sh\n".$body."\n");
        chmod($path, 0755);

        return $path;
    }

    public function test_kode_0_berarti_clean(): void
    {
        $s = new UploadScanner($this->fake('exit 0'));
        $this->assertSame('clean', $s->scan($this->dir.'/cv.pdf'));
    }

    public function test_kode_1_berarti_infected(): void
    {
        $s = new UploadScanner($this->fake('exit 1'));
        $this->assertSame('infected', $s->scan($this->dir.'/cv.pdf'));
    }

    public function test_kode_lain_dan_daemon_mati_dianggap_error(): void
    {
        $this->assertSame('error', (new UploadScanner($this->fake('exit 2')))->scan($this->dir.'/cv.pdf'));
        $this->assertSame('error', (new UploadScanner($this->fake('exit 127')))->scan($this->dir.'/cv.pdf'));
    }

    public function test_berkas_tidak_ada_atau_binary_tidak_ada_adalah_error(): void
    {
        $this->assertSame('error', (new UploadScanner($this->fake('exit 0')))->scan($this->dir.'/tidak-ada.pdf'));
        $this->assertSame('error', (new UploadScanner('/tidak/ada/clamdscan'))->scan($this->dir.'/cv.pdf'));
    }

    public function test_nama_berkas_dengan_karakter_shell_tidak_dieksekusi(): void
    {
        $evil = $this->dir.'/a; touch PWNED; $(touch PWNED2).pdf';
        file_put_contents($evil, 'x');
        $log = $this->dir.'/args.txt';
        $s = new UploadScanner($this->fake('for a in "$@"; do echo "$a" >> '.$log.'; done; exit 0'));

        $this->assertSame('clean', $s->scan($evil));
        $this->assertFileDoesNotExist($this->dir.'/PWNED');
        $this->assertFileDoesNotExist($this->dir.'/PWNED2');
        $this->assertStringContainsString($evil, (string) file_get_contents($log)); // diterima utuh sebagai satu argumen
    }

    public function test_timeout_menghasilkan_error(): void
    {
        $s = new UploadScanner($this->fake('sleep 10'), timeoutSeconds: 1);
        $t = microtime(true);

        $this->assertSame('error', $s->scan($this->dir.'/cv.pdf'));
        $this->assertLessThan(5, microtime(true) - $t);
    }
}
