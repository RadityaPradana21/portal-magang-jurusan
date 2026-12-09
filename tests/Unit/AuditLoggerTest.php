<?php

namespace Tests\Unit;

use App\Services\AuditLogger;
use PHPUnit\Framework\TestCase;

class AuditLoggerTest extends TestCase
{
    public function test_menyembunyikan_kunci_sensitif_tanpa_peduli_huruf_besar(): void
    {
        $out = AuditLogger::redact(['Password' => 'rahasia', 'TOKEN' => 'abc', 'email' => 'a@x.id']);

        $this->assertSame('[disembunyikan]', $out['Password']);
        $this->assertSame('[disembunyikan]', $out['TOKEN']);
        $this->assertSame('a@x.id', $out['email']);
    }

    public function test_menyembunyikan_secara_rekursif_dan_data_pribadi(): void
    {
        $out = AuditLogger::redact(['form' => ['nim' => '123456789', 'phone' => '0812', 'judul' => 'Magang Web']]);

        $this->assertSame('[disembunyikan]', $out['form']['nim']);
        $this->assertSame('[disembunyikan]', $out['form']['phone']);
        $this->assertSame('Magang Web', $out['form']['judul']);
    }

    public function test_data_biasa_dan_daftar_tidak_berubah(): void
    {
        $in = ['id' => 5, 'tags' => ['a', 'b'], 'ok' => true];

        $this->assertSame($in, AuditLogger::redact($in));
    }
}
