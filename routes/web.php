<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Upt;
use App\Http\Controllers\Teknisi;
use App\Http\Controllers\Kepala;

// ==========================================
// 1. PUBLIC ROUTES (WARGA)
// ==========================================
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::post('/pengaduan', [PublicController::class, 'storePengaduan'])->name('public.pengaduan.store');
Route::get('/ajax/titik-pju', [PublicController::class, 'ajaxTitikPju'])->name('public.titik-pju.ajax');
Route::get('/ajax/titik-pju/terdekat', [PublicController::class, 'ajaxTitikPjuTerdekat'])->name('public.titik-pju.nearest');

// Fallback penyajian file storage (aktif otomatis jika hosting belum memiliki symbolic link)
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath) || is_dir($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('storage.fallback');

// ==========================================
// 2. AUTHENTICATION
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 3. UPT / ADMIN ROUTES
// ==========================================
Route::prefix('upt')->name('upt.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [Upt\DashboardController::class, 'index'])->name('dashboard');

    // Pengaduan
    Route::get('/pengaduan', [Upt\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::post('/pengaduan', [Upt\PengaduanController::class, 'store'])->name('pengaduan.store');
    // Pemetaan GIS
    Route::get('/pemetaan', [Upt\PemetaanController::class, 'index'])->name('pemetaan.index');
    Route::get('/pemetaan/data', [Upt\PemetaanController::class, 'getDataAjax'])->name('pemetaan.data');
    Route::get('/pemetaan/search', [Upt\PemetaanController::class, 'searchAjax'])->name('pemetaan.search');
    Route::get('/pemetaan/{id}', [Upt\PemetaanController::class, 'showAjax'])->name('pemetaan.show');

    // Data Titik PJU
    Route::get ('/titik-pju/ajax/search', [Upt\TitikPjuController::class, 'ajaxSearch'])->name('titik-pju.ajax.search');
    Route::get ('/titik-pju', [Upt\TitikPjuController::class, 'index'])->name('titik-pju.index');
    Route::get ('/titik-pju/create', [Upt\TitikPjuController::class, 'create'])->name('titik-pju.create');
    Route::post('/titik-pju', [Upt\TitikPjuController::class, 'store'])->name('titik-pju.store');
    Route::get ('/titik-pju/{id}', [Upt\TitikPjuController::class, 'show'])->name('titik-pju.show');
    Route::get ('/titik-pju/{id}/edit', [Upt\TitikPjuController::class, 'edit'])->name('titik-pju.edit');
    Route::put ('/titik-pju/{id}', [Upt\TitikPjuController::class, 'update'])->name('titik-pju.update');
    Route::delete('/titik-pju/{id}', [Upt\TitikPjuController::class, 'destroy'])->name('titik-pju.destroy');
    Route::get('/pengaduan/histori', [Upt\PengaduanController::class, 'histori'])->name('pengaduan.histori');
    Route::get('/pengaduan/{id}', [Upt\PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::put('/pengaduan/{id}', [Upt\PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{id}', [Upt\PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
    Route::post('/pengaduan/{id}/verifikasi', [Upt\PengaduanController::class, 'verifikasi'])->name('pengaduan.verifikasi');
    Route::post('/pengaduan/{id}/tolak', [Upt\PengaduanController::class, 'tolak'])->name('pengaduan.tolak');
    Route::post('/pengaduan/{id}/link-titik-pju', [Upt\PengaduanController::class, 'linkTitikPju'])->name('pengaduan.link-titik-pju');
    Route::post('/pengaduan/{id}/foto-lampiran', [Upt\PengaduanController::class, 'updateFotoLampiran'])->name('pengaduan.update-foto');

    // Data Teknisi
    Route::get('/teknisi', [Upt\TeknisiController::class, 'index'])->name('teknisi.index');
    Route::post('/teknisi', [Upt\TeknisiController::class, 'store'])->name('teknisi.store');
    Route::put('/teknisi/{id}', [Upt\TeknisiController::class, 'update'])->name('teknisi.update');
    Route::post('/teknisi/{id}/toggle-status', [Upt\TeknisiController::class, 'toggleStatus'])->name('teknisi.toggle-status');
    Route::delete('/teknisi/{id}', [Upt\TeknisiController::class, 'destroy'])->name('teknisi.destroy');

    // Surat Tugas
    Route::get('/surat-tugas/generate-nomor', [Upt\SuratTugasController::class, 'generateNomorAjax'])->name('surat-tugas.generate-nomor');
    Route::get('/surat-tugas', [Upt\SuratTugasController::class, 'index'])->name('surat-tugas.index');
    Route::get('/surat-tugas/create', [Upt\SuratTugasController::class, 'create'])->name('surat-tugas.create');
    Route::post('/surat-tugas', [Upt\SuratTugasController::class, 'store'])->name('surat-tugas.store');
    Route::get('/surat-tugas/{id}', [Upt\SuratTugasController::class, 'show'])->name('surat-tugas.show');
    Route::get('/surat-tugas/{id}/cetak', [Upt\SuratTugasController::class, 'cetak'])->name('surat-tugas.cetak');
    Route::delete('/surat-tugas/{id}', [Upt\SuratTugasController::class, 'destroy'])->name('surat-tugas.destroy');

    // Barang & Stok
    Route::get('/barang', [Upt\BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/nota-dinas', [Upt\BarangController::class, 'notaDinasPermintaan'])->name('barang.nota-dinas');
    Route::post('/barang/nota-dinas/ajukan', [Upt\BarangController::class, 'ajukanNotaDinas'])->name('barang.nota-dinas.ajukan');
    Route::get('/barang/nota-dinas/{id}/cetak', [Upt\BarangController::class, 'cetakSavedNotaDinas'])->name('barang.nota-dinas.saved.cetak');
    Route::post('/barang/nota-dinas/preview', [Upt\BarangController::class, 'previewNotaDinas'])->name('barang.nota-dinas.preview');
    Route::post('/barang/nota-dinas/pdf', [Upt\BarangController::class, 'downloadPdfNotaDinas'])->name('barang.nota-dinas.pdf');
    Route::post('/barang/nota-dinas/word', [Upt\BarangController::class, 'downloadWordNotaDinas'])->name('barang.nota-dinas.word');
    Route::post('/barang/nota-dinas/cetak', [Upt\BarangController::class, 'cetakNotaDinasPermintaan'])->name('barang.nota-dinas.cetak');
    Route::post('/barang', [Upt\BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [Upt\BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [Upt\BarangController::class, 'destroy'])->name('barang.destroy');
    Route::post('/barang/import', [Upt\DataExchangeController::class, 'importBarang'])->name('barang.import');
    Route::get('/mutasi-barang', [Upt\StokController::class, 'mutasiIndex'])->name('mutasi-barang.index');
    Route::post('/mutasi-barang/masuk', [Upt\StokController::class, 'mutasiStoreMasuk'])->name('mutasi-barang.masuk');
    Route::put('/mutasi-barang/{id}', [Upt\StokController::class, 'mutasiUpdateMasuk'])->name('mutasi-barang.update');
    Route::delete('/mutasi-barang/{id}', [Upt\StokController::class, 'mutasiDestroy'])->name('mutasi-barang.destroy');
    Route::get('/sisa-logistik', [Upt\SisaLogistikController::class, 'index'])->name('sisa-logistik.index');

    // Laporan
    Route::get('/laporan-pengerjaan', [Upt\LaporanController::class, 'pekerjaan'])->name('laporan.pekerjaan');
    Route::get('/laporan-pengaduan', [Upt\LaporanController::class, 'pengaduan'])->name('laporan.pengaduan');
    Route::get('/laporan-barang', [Upt\LaporanController::class, 'barang'])->name('laporan.barang');
    Route::get('/laporan-harian', [Upt\LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('/laporan-mingguan', [Upt\LaporanController::class, 'mingguan'])->name('laporan.mingguan');
    Route::get('/laporan-bulanan', [Upt\LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('/laporan-pemakaian', [Upt\LaporanController::class, 'pemakaian'])->name('laporan.pemakaian');
    Route::get('/laporan/nota-dinas', [Upt\LaporanController::class, 'notaDinas'])->name('laporan.nota-dinas');
    Route::post('/laporan-pengerjaan/mark-read', [Upt\LaporanController::class, 'markRead'])->name('laporan.mark-read');

    // Ekspor, Impor, dan Cetak Dokumen (Data Exchange)
    Route::prefix('data')->name('data.')->group(function () {
        // Pratinjau Ekspor (Preview Modal)
        Route::get('/preview', [Upt\DataExchangeController::class, 'previewExport'])->name('preview');

        // Barang
        Route::get('/barang/export', [Upt\DataExchangeController::class, 'exportBarang'])->name('barang.export');
        Route::get('/barang/template', [Upt\DataExchangeController::class, 'templateBarang'])->name('barang.template');
        Route::post('/barang/import', [Upt\DataExchangeController::class, 'importBarang'])->name('barang.import');

        // Mutasi Barang
        Route::get('/mutasi-barang/export', [Upt\DataExchangeController::class, 'exportMutasiBarang'])->name('mutasi-barang.export');

        // Titik PJU
        Route::get('/titik-pju/export', [Upt\DataExchangeController::class, 'exportTitikPju'])->name('titik-pju.export');
        Route::get('/titik-pju/template', [Upt\DataExchangeController::class, 'templateTitikPju'])->name('titik-pju.template');
        Route::post('/titik-pju/import', [Upt\DataExchangeController::class, 'importTitikPju'])->name('titik-pju.import');

        // Pengaduan
        Route::get('/pengaduan/export', [Upt\DataExchangeController::class, 'exportPengaduan'])->name('pengaduan.export');
        Route::get('/pengaduan/template', [Upt\DataExchangeController::class, 'templatePengaduan'])->name('pengaduan.template');
        Route::post('/pengaduan/import', [Upt\DataExchangeController::class, 'importPengaduan'])->name('pengaduan.import');

        // Teknisi
        Route::get('/teknisi/export', [Upt\DataExchangeController::class, 'exportTeknisi'])->name('teknisi.export');
        Route::get('/teknisi/template', [Upt\DataExchangeController::class, 'templateTeknisi'])->name('teknisi.template');
        Route::post('/teknisi/import', [Upt\DataExchangeController::class, 'importTeknisi'])->name('teknisi.import');

        // Surat Tugas
        Route::get('/surat-tugas/export', [Upt\DataExchangeController::class, 'exportSuratTugas'])->name('surat-tugas.export');
        Route::get('/surat-tugas/{id}/word', [Upt\DataExchangeController::class, 'cetakWordSuratTugas'])->name('surat-tugas.word');

        // Laporan
        Route::get('/laporan/pengaduan/export', [Upt\DataExchangeController::class, 'exportLaporanPengaduan'])->name('laporan.pengaduan.export');
        Route::get('/laporan/barang/export', [Upt\DataExchangeController::class, 'exportLaporanBarang'])->name('laporan.barang.export');
        Route::get('/laporan/pekerjaan/export', [Upt\DataExchangeController::class, 'exportLaporanPekerjaan'])->name('laporan.pekerjaan.export');
        Route::get('/laporan/harian/export', [Upt\DataExchangeController::class, 'exportLaporanHarian'])->name('laporan.harian.export');
        Route::get('/laporan/mingguan/export', [Upt\DataExchangeController::class, 'exportLaporanMingguan'])->name('laporan.mingguan.export');
        Route::get('/laporan/bulanan/export', [Upt\DataExchangeController::class, 'exportLaporanBulanan'])->name('laporan.bulanan.export');
        Route::get('/laporan/bulanan/nota-dinas-word', [Upt\DataExchangeController::class, 'exportNotaDinasWord'])->name('laporan.bulanan.nota-dinas-word');
        Route::get('/laporan/pemakaian/export', [Upt\DataExchangeController::class, 'exportLaporanPemakaian'])->name('laporan.pemakaian.export');
    });

    // Profil
    Route::get('/profil', [Upt\ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [Upt\ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/edit', [Upt\ProfilController::class, 'update'])->name('profil.editprofile');
    Route::post('/profil/password', [Upt\ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ==========================================
// 4. TEKNISI ROUTES
// ==========================================
Route::prefix('teknisi')->name('teknisi.')->middleware(['auth', 'role:teknisi'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [Teknisi\DashboardController::class, 'index'])->name('dashboard');

    // Tugas dari Surat Tugas
    Route::get('/tugas', [Teknisi\TugasController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/histori', [Teknisi\TugasController::class, 'histori'])->name('tugas.histori');
    Route::get('/tugas/{id}', [Teknisi\TugasController::class, 'show'])->name('tugas.show');

    // Laporan Pekerjaan
    Route::get('/laporan', [Teknisi\LaporanPekerjaanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/create', [Teknisi\LaporanPekerjaanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [Teknisi\LaporanPekerjaanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}', [Teknisi\LaporanPekerjaanController::class, 'show'])->name('laporan.show');

    // Profil
    Route::get('/profil', [Teknisi\ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [Teknisi\ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/edit', [Teknisi\ProfilController::class, 'update'])->name('profil.editprofile');
    Route::post('/profil/password', [Teknisi\ProfilController::class, 'updatePassword'])->name('profil.password');
});

// ==========================================
// 5. KEPALA UPT ROUTES (MONITORING, ACC NOTA DINAS & LAPORAN)
// ==========================================
Route::prefix('kepala-upt')->name('kepala.')->middleware(['auth', 'role:kepala_upt'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [Kepala\DashboardController::class, 'index'])->name('dashboard');

    // Pemetaan GIS (Read-Only)
    Route::get('/pemetaan', [Kepala\PemetaanController::class, 'index'])->name('pemetaan.index');
    Route::get('/pemetaan/data', [Kepala\PemetaanController::class, 'getDataAjax'])->name('pemetaan.data');
    Route::get('/pemetaan/search', [Kepala\PemetaanController::class, 'searchAjax'])->name('pemetaan.search');
    Route::get('/pemetaan/{id}', [Kepala\PemetaanController::class, 'showAjax'])->name('pemetaan.show');

    // Data Pengaduan (Read-Only)
    Route::get('/pengaduan', [Kepala\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [Kepala\PengaduanController::class, 'show'])->name('pengaduan.show');

    // Surat Tugas (Monitoring Only + Cetak)
    Route::get('/surat-tugas', [Kepala\SuratTugasController::class, 'index'])->name('surat-tugas.index');
    Route::get('/surat-tugas/{id}', [Kepala\SuratTugasController::class, 'show'])->name('surat-tugas.show');
    Route::get('/surat-tugas/{id}/cetak', [Kepala\SuratTugasController::class, 'cetak'])->name('surat-tugas.cetak');

    // Nota Dinas Pengadaan Barang (ACC & Catatan Revisi)
    Route::get('/nota-dinas', [Kepala\NotaDinasController::class, 'index'])->name('nota-dinas.index');
    Route::get('/nota-dinas/{id}', [Kepala\NotaDinasController::class, 'show'])->name('nota-dinas.show');
    Route::post('/nota-dinas/{id}/approve', [Kepala\NotaDinasController::class, 'approve'])->name('nota-dinas.approve');
    Route::post('/nota-dinas/{id}/revise', [Kepala\NotaDinasController::class, 'revise'])->name('nota-dinas.revise');
    Route::get('/nota-dinas/{id}/cetak', [Kepala\NotaDinasController::class, 'cetak'])->name('nota-dinas.cetak');

    // Laporan (View + Cetak Manual & SRIKANDI)
    Route::get('/laporan-pengerjaan', [Kepala\LaporanController::class, 'pekerjaan'])->name('laporan.pekerjaan');
    Route::get('/laporan-pengaduan', [Kepala\LaporanController::class, 'pengaduan'])->name('laporan.pengaduan');
    Route::get('/laporan-barang', [Kepala\LaporanController::class, 'barang'])->name('laporan.barang');
    Route::get('/laporan-harian', [Kepala\LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('/laporan-mingguan', [Kepala\LaporanController::class, 'mingguan'])->name('laporan.mingguan');
    Route::get('/laporan-bulanan', [Kepala\LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('/laporan-pemakaian', [Kepala\LaporanController::class, 'pemakaian'])->name('laporan.pemakaian');

    // Export Read-Only (Excel & Word)
    Route::prefix('data')->name('data.')->group(function () {
        Route::get('/surat-tugas/export', [Upt\DataExchangeController::class, 'exportSuratTugas'])->name('surat-tugas.export');
        Route::get('/surat-tugas/{id}/word', [Kepala\SuratTugasController::class, 'cetakWord'])->name('surat-tugas.word');
        Route::get('/laporan/pengaduan/export', [Upt\DataExchangeController::class, 'exportLaporanPengaduan'])->name('laporan.pengaduan.export');
        Route::get('/laporan/barang/export', [Upt\DataExchangeController::class, 'exportLaporanBarang'])->name('laporan.barang.export');
        Route::get('/laporan/pekerjaan/export', [Upt\DataExchangeController::class, 'exportLaporanPekerjaan'])->name('laporan.pekerjaan.export');
        Route::get('/laporan/harian/export', [Upt\DataExchangeController::class, 'exportLaporanHarian'])->name('laporan.harian.export');
        Route::get('/laporan/mingguan/export', [Upt\DataExchangeController::class, 'exportLaporanMingguan'])->name('laporan.mingguan.export');
        Route::get('/laporan/bulanan/export', [Upt\DataExchangeController::class, 'exportLaporanBulanan'])->name('laporan.bulanan.export');
        Route::get('/laporan/bulanan/nota-dinas-word', [Upt\DataExchangeController::class, 'exportNotaDinasWord'])->name('laporan.bulanan.nota-dinas-word');
        Route::get('/laporan/pemakaian/export', [Upt\DataExchangeController::class, 'exportLaporanPemakaian'])->name('laporan.pemakaian.export');
    });

    // Profil Saya
    Route::get('/profil', [Kepala\ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [Kepala\ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/edit', [Kepala\ProfilController::class, 'update'])->name('profil.editprofile');
    Route::post('/profil/password', [Kepala\ProfilController::class, 'updatePassword'])->name('profil.password');
});
