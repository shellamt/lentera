<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\SuratTugas;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use ZipArchive;

class SrikandiFormatTest extends TestCase
{
    use DatabaseTransactions;

    private const SRIKANDI_PLACEHOLDERS = [
        '${nomor_naskah}',
        '${tanggal_naskah}',
        '${jabatan_pengirim}',
        '${ttd}',
        '${nama_pengirim}',
        '${pangkat_pengirim}',
        '${nip_pengirim}',
    ];

    private function extractDocxText(string $binary): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'docx_test_');
        file_put_contents($tmp, $binary);

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tmp) === true, 'Gagal membuka file DOCX hasil ekspor.');
        $xml = $zip->getFromName('word/document.xml') ?: '';
        $zip->close();
        @unlink($tmp);

        return strip_tags($xml);
    }

    public function test_nota_dinas_barang_word_srikandi_retains_all_placeholders(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $barang = Barang::where('kategori', 'Pemeliharaan')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('upt.barang.nota-dinas.word'), [
            'format_dokumen' => 'srikandi',
            'nomor_nota'     => '000.1.2.3/99/UPT-PJU/2026',
            'tanggal_nota'   => '2026-12-06',
            'kepada'         => 'Kepala Dinas Perhubungan Kota Cirebon',
            'dari'           => 'Kepala UPT Penerangan Jalan Umum',
            'sifat'          => 'Penting',
            'perihal'        => 'Permohonan Suku Cadang Uji Coba',
            'barang_ids'     => [$barang->id],
            'jumlah'         => [$barang->id => 5],
        ]);

        $response->assertStatus(200);
        $text = $this->extractDocxText($response->getFile()->getContent());

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringContainsString($placeholder, $text);
        }
        $this->assertStringContainsString('Penting', $text);
        $this->assertStringNotContainsString('000.1.2.3/99/UPT-PJU/2026', $text);
    }

    public function test_nota_dinas_barang_word_manual_replaces_placeholders(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $barang = Barang::where('kategori', 'Pemeliharaan')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('upt.barang.nota-dinas.word'), [
            'format_dokumen'     => 'manual',
            'nomor_nota'         => '000.1.2.3/88/UPT-PJU/2026',
            'tanggal_nota'       => '2026-12-06',
            'kepada'             => 'Kepala Dinas Perhubungan Kota Cirebon',
            'dari'               => 'Kepala UPT Penerangan Jalan Umum',
            'sifat'              => 'Biasa',
            'perihal'            => 'Permohonan Material Manual',
            'jabatan_kepala_upt' => 'Kepala UPT Penerangan Jalan Umum',
            'nama_kepala_upt'    => 'SURYA AGUNG HERMAWAN, ST., MT',
            'pangkat_kepala_upt' => 'Pembina IV/a',
            'nip_kepala_upt'     => '19770421 201001 1 004',
            'barang_ids'         => [$barang->id],
            'jumlah'             => [$barang->id => 3],
        ]);

        $response->assertStatus(200);
        $text = $this->extractDocxText($response->getFile()->getContent());

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringNotContainsString($placeholder, $text);
        }
        $this->assertStringContainsString('000.1.2.3/88/UPT-PJU/2026', $text);
        $this->assertStringContainsString('SURYA AGUNG HERMAWAN, ST., MT', $text);
        $this->assertStringContainsString('Pembina IV/a', $text);
    }

    public function test_nota_dinas_barang_rejects_invalid_sifat(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $barang = Barang::where('kategori', 'Pemeliharaan')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('upt.barang.nota-dinas.preview'), [
            'format_dokumen' => 'manual',
            'tanggal_nota'   => '2026-12-06',
            'kepada'         => 'Kepala Dinas Perhubungan Kota Cirebon',
            'dari'           => 'Kepala UPT Penerangan Jalan Umum',
            'sifat'          => 'Segera',
            'perihal'        => 'Uji Validasi Sifat',
            'barang_ids'     => [$barang->id],
            'jumlah'         => [$barang->id => 1],
        ]);

        $response->assertSessionHasErrors('sifat');
    }

    public function test_nota_dinas_bulanan_word_supports_srikandi_and_manual(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $srikandiRes = $this->actingAs($admin)->get(route('upt.data.laporan.bulanan.nota-dinas-word', [
            'format_dokumen' => 'srikandi',
            'tahun'          => '2026',
            'periode'        => '12',
            'sifat'          => 'Penting',
        ]));
        $srikandiRes->assertStatus(200);

        ob_start();
        $srikandiRes->sendContent();
        $srikandiBin = ob_get_clean();
        $srikandiText = $this->extractDocxText($srikandiBin);

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringContainsString($placeholder, $srikandiText);
        }
        $this->assertStringContainsString('Penting', $srikandiText);

        $manualRes = $this->actingAs($admin)->get(route('upt.data.laporan.bulanan.nota-dinas-word', [
            'format_dokumen' => 'manual',
            'tahun'          => '2026',
            'periode'        => '12',
            'nomor_nota'     => '000.1.2.3/77/UPT-PJU/2026',
            'tanggal_nota'   => '2026-12-06',
            'sifat'          => 'Biasa',
        ]));
        $manualRes->assertStatus(200);

        ob_start();
        $manualRes->sendContent();
        $manualBin = ob_get_clean();
        $manualText = $this->extractDocxText($manualBin);

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringNotContainsString($placeholder, $manualText);
        }
        $this->assertStringContainsString('000.1.2.3/77/UPT-PJU/2026', $manualText);
    }

    public function test_surat_tugas_word_supports_srikandi_and_manual(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $suratTugas = SuratTugas::firstOrFail();

        $srikandiRes = $this->actingAs($admin)->get(route('upt.data.surat-tugas.word', [
            'id'     => $suratTugas->id,
            'format' => 'srikandi',
        ]));
        $srikandiRes->assertStatus(200);

        ob_start();
        $srikandiRes->sendContent();
        $srikandiText = $this->extractDocxText(ob_get_clean());

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringContainsString($placeholder, $srikandiText);
        }

        $manualRes = $this->actingAs($admin)->get(route('upt.data.surat-tugas.word', [
            'id'     => $suratTugas->id,
            'format' => 'manual',
        ]));
        $manualRes->assertStatus(200);

        ob_start();
        $manualRes->sendContent();
        $manualText = $this->extractDocxText(ob_get_clean());

        foreach (self::SRIKANDI_PLACEHOLDERS as $placeholder) {
            $this->assertStringNotContainsString($placeholder, $manualText);
        }
        $this->assertStringContainsString($suratTugas->nomor_surat, $manualText);
    }
}
