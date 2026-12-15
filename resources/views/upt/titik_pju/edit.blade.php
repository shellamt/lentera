@extends('layouts.admin')

@section('title', 'Edit Data Titik PJU #' . $item->id)

@section('content')
<div class="page-header-wrap d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h1 class="page-title">Edit Data Titik PJU</h1>
        <p class="page-desc mb-0">Perbarui informasi titik PJU #'{{ $item->id }}</p>
    </div>
</div>
        

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
            <div>
                <strong>Terdapat beberapa kesalahan pengisian form:</strong>
                <ul class="mb-0 mt-1 small ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('upt.titik-pju.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-3 g-lg-4">
        
        <div class="col-12 col-lg-7">
            
            <div class="card card-pju border-0 shadow-sm mb-3 mb-sm-4">
                <div class="card-pju-header py-3 px-3 px-sm-4">
                    <h2 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-clipboard-check me-2 text-primary"></i>1. Informasi Survei Lapangan
                    </h2>
                </div>
                <div class="p-3 p-sm-4">
                    <div class="row g-2 g-sm-3">
                        <div class="col-12 col-sm-4">
                            <label for="uptPjuEditNoSurvey" class="form-label small fw-bold text-muted">No Survey</label>
                            <input id="uptPjuEditNoSurvey" type="text" name="no_survey" class="form-control @error('no_survey') is-invalid @enderror" value="{{ old('no_survey', $item->no_survey) }}">
                            @error('no_survey') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="uptPjuEditTimSurvey" class="form-label small fw-bold text-muted">Tim Survey</label>
                            <input id="uptPjuEditTimSurvey" type="text" name="tim_survey" class="form-control @error('tim_survey') is-invalid @enderror" value="{{ old('tim_survey', $item->tim_survey) }}">
                            @error('tim_survey') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="uptPjuEditTanggalWaktu" class="form-label small fw-bold text-muted">Tanggal & Waktu</label>
                            <input id="uptPjuEditTanggalWaktu" type="text" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $item->tanggal) }}">
                            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card card-pju border-0 shadow-sm mb-3 mb-sm-4">
                <div class="card-pju-header py-3 px-3 px-sm-4">
                    <h2 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-geo-alt-fill me-2 text-primary"></i>2. Lokasi & Ruas Jalan
                    </h2>
                </div>
                <div class="p-3 p-sm-4">
                    <div class="row g-2 g-sm-3">
                        <div class="col-12">
                            <label for="uptPjuEditNamaRuasJalan" class="form-label small fw-bold text-muted">Nama Ruas Jalan <span class="text-danger">*</span></label>
                            <input id="uptPjuEditNamaRuasJalan" type="text" name="nama_jalan" class="form-control @error('nama_jalan') is-invalid @enderror" value="{{ old('nama_jalan', $item->nama_jalan) }}" required>
                            @error('nama_jalan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditTitikKoordinatUtmGps" class="form-label small fw-bold text-muted">Titik Koordinat (UTM / GPS)</label>
                            <input id="uptPjuEditTitikKoordinatUtmGps" type="text" name="titik_koordinat" class="form-control @error('titik_koordinat') is-invalid @enderror" value="{{ old('titik_koordinat', $item->titik_koordinat) }}">
                            @error('titik_koordinat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditLebarJalanMeter" class="form-label small fw-bold text-muted">Lebar Jalan (Meter)</label>
                            <input id="uptPjuEditLebarJalanMeter" type="text" name="lebar_jalan" class="form-control @error('lebar_jalan') is-invalid @enderror" value="{{ old('lebar_jalan', $item->lebar_jalan) }}">
                            @error('lebar_jalan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="selectKecamatan" class="form-label small fw-bold text-muted">Kecamatan</label>
                            <select name="kecamatan" id="selectKecamatan" class="form-select @error('kecamatan') is-invalid @enderror">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($kecamatanOptions as $kec => $kelList)
                                    <option value="{{ $kec }}" {{ old('kecamatan', $item->kecamatan) == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                @endforeach
                            </select>
                            @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="selectKelurahan" class="form-label small fw-bold text-muted">Kelurahan</label>
                            <select name="kelurahan" id="selectKelurahan" class="form-select @error('kelurahan') is-invalid @enderror">
                                <option value="">-- Pilih Kelurahan --</option>
                            </select>
                            @error('kelurahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditFungsiJalan" class="form-label small fw-bold text-muted">Fungsi Jalan</label>
                            <select id="uptPjuEditFungsiJalan" name="fungsi_jalan" class="form-select @error('fungsi_jalan') is-invalid @enderror">
                                <option value="">-- Pilih Fungsi Jalan --</option>
                                @foreach($fungsiJalanOptions as $opt)
                                    <option value="{{ $opt }}" {{ old('fungsi_jalan', $item->fungsi_jalan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('fungsi_jalan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditStatusJalan" class="form-label small fw-bold text-muted">Status Jalan</label>
                            <select id="uptPjuEditStatusJalan" name="status_jalan" class="form-select @error('status_jalan') is-invalid @enderror">
                                <option value="">-- Pilih Status Jalan --</option>
                                @foreach($statusJalanOptions as $opt)
                                    <option value="{{ $opt }}" {{ old('status_jalan', $item->status_jalan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('status_jalan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-12 col-lg-5">
            
            <div class="card card-pju border-0 shadow-sm mb-3 mb-sm-4">
                <div class="card-pju-header py-3 px-3 px-sm-4">
                    <h2 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-lightbulb-fill me-2 text-primary"></i>3. Spesifikasi Tiang & Lampu
                    </h2>
                </div>
                <div class="p-3 p-sm-4">
                    <div class="row g-2 g-sm-3">
                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditJenisTiang" class="form-label small fw-bold text-muted">Jenis Tiang</label>
                            <select id="uptPjuEditJenisTiang" name="jenis_tiang" class="form-select @error('jenis_tiang') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Tiang --</option>
                                @foreach($jenisTiangOptions as $opt)
                                    <option value="{{ $opt }}" {{ old('jenis_tiang', $item->jenis_tiang) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('jenis_tiang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditJenisLampu" class="form-label small fw-bold text-muted">Jenis Lampu</label>
                            <select id="uptPjuEditJenisLampu" name="jenis_lampu" class="form-select @error('jenis_lampu') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Lampu --</option>
                                @foreach($jenisLampuOptions as $opt)
                                    <option value="{{ $opt }}" {{ old('jenis_lampu', $item->jenis_lampu) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @error('jenis_lampu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-6">
                            <label for="uptPjuEditJumlahLampu" class="form-label small fw-bold text-muted">Jumlah Lampu</label>
                            <input id="uptPjuEditJumlahLampu" type="number" name="jumlah_lampu" class="form-control @error('jumlah_lampu') is-invalid @enderror" value="{{ old('jumlah_lampu', $item->jumlah_lampu) }}" min="1">
                            @error('jumlah_lampu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-6">
                            <label for="uptPjuEditDayaLampu" class="form-label small fw-bold text-muted">Daya Lampu</label>
                            <input id="uptPjuEditDayaLampu" type="text" name="daya_lampu" class="form-control @error('daya_lampu') is-invalid @enderror" value="{{ old('daya_lampu', $item->daya_lampu) }}">
                            @error('daya_lampu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-label small fw-bold text-muted">Kondisi Lampu</div>
                            <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-4 pt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kondisi_lampu" id="kondisiBaik" value="BAIK" {{ old('kondisi_lampu', strtoupper($item->kondisi_lampu)) == 'BAIK' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success fw-semibold small" for="kondisiBaik">
                                        <i class="bi bi-check-circle-fill me-1"></i> BAIK (Menyala)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kondisi_lampu" id="kondisiRusak" value="RUSAK" {{ old('kondisi_lampu', strtoupper($item->kondisi_lampu)) == 'RUSAK' ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger fw-semibold small" for="kondisiRusak">
                                        <i class="bi bi-x-circle-fill me-1"></i> RUSAK (Padam)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card card-pju border-0 shadow-sm mb-3 mb-sm-4">
                <div class="card-pju-header py-3 px-3 px-sm-4">
                    <h2 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-lightning-charge-fill me-2 text-primary"></i>4. Data IDPEL PLN & Foto
                    </h2>
                </div>
                <div class="p-3 p-sm-4">
                    <div class="row g-2 g-sm-3">
                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditNoIdpelPln" class="form-label small fw-bold text-muted">No IDPEL PLN</label>
                            <input id="uptPjuEditNoIdpelPln" type="text" name="no_idpel" class="form-control @error('no_idpel') is-invalid @enderror" value="{{ old('no_idpel', $item->no_idpel) }}">
                            @error('no_idpel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="uptPjuEditKwhTotalDaya" class="form-label small fw-bold text-muted">KWh Total / Daya</label>
                            <input id="uptPjuEditKwhTotalDaya" type="number" step="0.01" name="kwh_total" class="form-control @error('kwh_total') is-invalid @enderror" value="{{ old('kwh_total', $item->kwh_total) }}">
                            @error('kwh_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @if($item->foto_lampu)
                            <div class="col-12">
                                <div class="form-label small fw-bold text-muted">Foto Saat Ini</div>
                                <div class="p-2 border rounded bg-light d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                                    <span class="small text-truncate" style="max-width: 250px;">{{ $item->foto_lampu }}</span>
                                    <a href="{{ $item->foto_lampu }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 w-sm-auto">
                                        <i class="bi bi-eye me-1"></i> Buka Foto
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="col-12">
                            <label for="uptPjuEditGantiFotoLampuUpload" class="form-label small fw-bold text-muted">Ganti Foto Lampu (Upload File Baru)</label>
                            <input id="uptPjuEditGantiFotoLampuUpload" type="file" name="foto_lampu_file" class="form-control @error('foto_lampu_file') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Kosongkan jika tidak ingin mengubah foto yang sudah ada.</small>
                            @error('foto_lampu_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="uptPjuEditAtauGantiLinkFoto" class="form-label small fw-bold text-muted">Atau Ganti Link Foto (URL / Google Drive)</label>
                            <input id="uptPjuEditAtauGantiLinkFoto" type="url" name="foto_lampu_link" class="form-control @error('foto_lampu_link') is-invalid @enderror" value="{{ old('foto_lampu_link', filter_var($item->foto_lampu, FILTER_VALIDATE_URL) ? $item->foto_lampu : '') }}" placeholder="https://drive.google.com/file/d/...">
                            @error('foto_lampu_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                <button type="submit" class="btn btn-dishub-primary px-4 py-2 flex-grow-1">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('upt.titik-pju.show', $item->id) }}" class="btn btn-outline-secondary px-3 py-2 text-center">
                    Batal
                </a>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kecamatanData = @json($kecamatanOptions);
    const selectKecamatan = document.getElementById('selectKecamatan');
    const selectKelurahan = document.getElementById('selectKelurahan');
    const currentKelurahan = @json(old('kelurahan', $item->kelurahan));

    function updateKelurahan(kecamatan) {
        selectKelurahan.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        if (kecamatan && kecamatanData[kecamatan]) {
            kecamatanData[kecamatan].forEach(function (kel) {
                const opt = document.createElement('option');
                opt.value = kel;
                opt.textContent = kel;
                if (currentKelurahan === kel) {
                    opt.selected = true;
                }
                selectKelurahan.appendChild(opt);
            });
        }
    }

    if (selectKecamatan.value) {
        updateKelurahan(selectKecamatan.value);
    }

    selectKecamatan.addEventListener('change', function () {
        updateKelurahan(this.value);
    });
});
</script>
@endsection
