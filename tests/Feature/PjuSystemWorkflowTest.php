<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Barang;
use App\Models\Pengaduan;
use App\Models\SuratTugas;
use App\Models\Teknisi;
use App\Models\LaporanPengerjaan;
use App\Models\MutasiBarang;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

class PjuSystemWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_landing_page_can_be_accessed_publicly()
    {
        $response = $this->get(route('public.home'));
        $response->assertStatus(200);
        $response->assertSee('Dinas Perhubungan Kota Cirebon');
        $response->assertSee('10.265');
        $response->assertSee('Harjamukti');
        $response->assertSee('Lemahwungkuk');
        $response->assertSee('Kesambi');
        $response->assertSee('Kejaksan');
        $response->assertSee('Pekalipan');
    }

    public function test_warga_can_submit_pengaduan_without_login()
    {
        $response = $this->post(route('public.pengaduan.store'), [
            'nama_pelapor'     => 'Ahmad Dahlan',
            'nomor_telepon'    => '081399887766',
            'judul'            => 'Lampu PJU Padam Depan Kantor Pos',
            'uraian_gangguan'  => 'Tiang lampu nomor 5 padam total sejak kemarin malam.',
            'tanggal_kejadian' => '2026-09-16',
            'lokasi'           => 'Jl. Siliwangi No. 10',
            'kecamatan'        => 'Kejaksan',
            'kelurahan'        => 'Kebonbaru',
        ]);

        $response->assertRedirect(route('public.home'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengaduans', [
            'nama_pelapor'  => 'Ahmad Dahlan',
            'nomor_telepon' => '081399887766',
            'kecamatan'     => 'Kejaksan',
            'kelurahan'     => 'Kebonbaru',
            'status'        => 'baru',
        ]);
    }

    public function test_upt_admin_can_create_pengaduan_manually()
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post(route('upt.pengaduan.store'), [
            'nama_pelapor'     => 'Bambang Siregar',
            'nomor_telepon'    => '081233445566',
            'judul'            => 'Lampu PJU Mati di Jalan Raya',
            'uraian_gangguan'  => 'Lampu PJU di depan SMA Negeri 1 padam sejak malam tadi.',
            'tanggal_kejadian' => '2026-09-17',
            'lokasi'           => 'Jl. Dr. Cipto Mangunkusumo No. 14',
            'kecamatan'        => 'Kesambi',
            'kelurahan'        => 'Drajat',
            'prioritas'        => 'high',
        ]);

        $response->assertRedirect(route('upt.pengaduan.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengaduans', [
            'nama_pelapor' => 'Bambang Siregar',
            'judul'        => 'Lampu PJU Mati di Jalan Raya',
            'kecamatan'    => 'Kesambi',
            'kelurahan'    => 'Drajat',
            'status'       => 'diverifikasi',
        ]);
    }

    public function test_upt_pju_login_and_dashboard_access()
    {
        $admin = User::where('role', 'admin')->first();

        $dashboardResponse = $this->actingAs($admin)->get(route('upt.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard');
    }

    public function test_upt_pju_can_issue_official_surat_tugas()
    {
        $admin = User::where('role', 'admin')->first();
        $teknisi = Teknisi::first();
        $pengaduan = Pengaduan::first();

        $response = $this->actingAs($admin)->post(route('upt.surat-tugas.store'), [
            'nomor_surat'    => '500.11.7/099/UPT-PJU/2026',
            'tanggal'        => '2026-09-17',
            'tim'            => 'merah',
            'teknisi_ids'    => [$teknisi->id],
            'pengaduan_ids'  => [$pengaduan->id],
        ]);

        $st = SuratTugas::where('nomor_surat', '500.11.7/099/UPT-PJU/2026')->first();
        $this->assertNotNull($st);
        $response->assertRedirect(route('upt.surat-tugas.show', $st->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('surat_tugas', [
            'nomor_surat' => '500.11.7/099/UPT-PJU/2026',
            'tim'         => 'merah',
        ]);
    }

    public function test_teknisi_can_submit_integrated_work_report_and_auto_deduct_stock()
    {
        $teknisi = Teknisi::first();
        $userTeknisi = $teknisi->user;

        $pengaduan = Pengaduan::first();
        $suratTugas = SuratTugas::create([
            'nomor_surat' => '500.11.7/100/UPT-PJU/2026',
            'tanggal'     => '2026-09-17',
            'tim'         => 'merah',
            'dibuat_oleh' => User::where('role', 'admin')->first()->id,
        ]);
        $suratTugas->teknisis()->attach($teknisi->id);
        $suratTugas->pengaduans()->attach($pengaduan->id);

        $barang = Barang::create([
            'nama_barang'   => 'Lampu LED PJU 60W Philips',
            'kategori'      => 'Lampu',
            'satuan'        => 'buah',
            'stok_saat_ini' => 50,
            'stok_minimum'  => 5,
        ]);
        $stokAwal = $barang->stok_saat_ini;
        $qtyPemakaian = 2;

        $response = $this->actingAs($userTeknisi)->post(route('teknisi.laporan.store'), [
            'surat_tugas_id'           => $suratTugas->id,
            'pengaduan_id'             => $pengaduan->id,
            'tanggal_kerja'            => '2026-09-17',
            'uraian_perbaikan'         => 'Penggantian lampu LED PJU dan perapihan saklar.',
            'nama_warga_penandatangan' => 'Pak RT 04 Sunyaragi',
            'ttd_warga'                => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            'barang_id'                => [$barang->id],
            'jumlah_barang'            => [$qtyPemakaian],
        ]);

        $response->assertRedirect(route('teknisi.laporan.index'));
        $response->assertSessionHas('success');

        // Validasi status pengaduan menjadi selesai
        $pengaduan->refresh();
        $this->assertEquals('selesai', $pengaduan->status);

        // Validasi stok berkurang
        $barang->refresh();
        $this->assertEquals($stokAwal - $qtyPemakaian, $barang->stok_saat_ini);

        // Validasi mutasi keluar
        $this->assertDatabaseHas('mutasi_barangs', [
            'barang_id' => $barang->id,
            'jenis'     => 'keluar',
            'jumlah'    => $qtyPemakaian,
        ]);
    }
}
