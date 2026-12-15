
<div class="modal fade" id="modalPanduanSeverity" tabindex="-1" aria-labelledby="modalPanduanSeverityLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header border-bottom py-3 px-4 bg-light-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalPanduanSeverityLabel">Level Prioritas Kerusakan PJU</h5>
                        <p class="text-muted small mb-0">Standar Operasional Prosedur (SOP) klasifikasi tingkat kegawatan, prioritas respon, dan tindakan lapangan UPT PJU Kota Cirebon.</p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="table-responsive rounded-3 border">
                    <table class="table table-bordered align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr class="text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                <th style="width: 15%;" class="ps-3">Level Prioritas</th>
                                <th style="width: 12%;" class="text-center">Target SLA</th>
                                <th style="width: 25%;">Klasifikasi Jenis Kerusakan</th>
                                <th style="width: 23%;">Tingkat Risiko & Dampak</th>
                                <th style="width: 25%;" class="pe-3">Prosedur Tindakan Lapangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr style="background-color: #fef2f2;">
                                <td class="ps-3 align-top py-3">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="fw-bold text-danger">Tinggi (High)</span>
                                    </div>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle small">Severity 1</span>
                                </td>
                                <td class="align-top py-3 text-center">
                                    <div class="badge bg-danger text-white fs-6 py-2 px-3 fw-bold rounded-pill">
                                        <i class="bi bi-stopwatch me-1"></i>2 Jam
                                    </div>
                                   
                                </td>
                                <td class="align-top py-3">
                                    <ul class="mb-0 ps-3 text-dark fw-medium" style="line-height: 1.6;">
                                        <li>Pejabat penting melapor/berkunjung ke Cirebon</li>
                                        <li>Kabel PJU putus atau menjuntai ke badan jalan / pemukiman.</li>
                                        <li>Tiang roboh / tumbang / tertabrak kendaraan.</li>
                                        <li>Tiang kesetrum / bertegangan liar (kabel terkelupas / digigit tikus).</li>
                                        <li>Box Panel / KWH korsleting atau mengeluarkan percikan api / asap.</li>
                                        <li>Padam total satu ruas jalan protokol utama Kota Cirebon.</li>
                                    </ul>
                                </td>
                                <td class="align-top py-3 text-muted">
                                    <span class="badge bg-danger text-white mb-2">Bahaya Jiwa & Fatal</span>
                                    <p class="small mb-0">Resiko tinggi sengatan arus listrik mematikan, kecelakaan lalu lintas parah, atau kebakaran fasilitas umum.</p>
                                </td>
                                <td class="align-top pe-3 py-3 text-dark small">
                                    <ol class="mb-0 ps-3" style="line-height: 1.5;">
                                        <li>Disposisi langsung ke Tim Teknisi Siaga Terdekat.</li>
                                        <li>Amankan area / isolasi sumber tegangan (pemutusan MCB darurat).</li>
                                        <li>Perbaikan / pergantian kabel dan pengangkatan tiang roboh.</li>
                                        <li>Pengujian isolasi & pemulihan tegangan aman.</li>
                                    </ol>
                                </td>
                            </tr>

                            
                            <tr style="background-color: #fffbf0;">
                                <td class="ps-3 align-top py-3">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="fw-bold text-warning-emphasis">Sedang (Medium)</span>
                                    </div>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle small">Severity 2</span>
                                </td>
                                <td class="align-top py-3 text-center">
                                    <div class="badge bg-warning text-dark fs-6 py-2 px-3 fw-bold rounded-pill">
                                        <i class="bi bi-stopwatch me-1"></i>6 Jam
                                    </div>
                                    
                                </td>
                                <td class="align-top py-3">
                                    <ul class="mb-0 ps-3 text-dark fw-medium" style="line-height: 1.6;">
                                        <li>Lampu PJU mati / padam pada 2 - 3 titik tiang.</li>
                                        <li>Komponen lampu rusak: Ballast, ignitor, driver LED mati.</li>
                                        <li>Photocell / timer otomatis error: Lampu menyala siang atau mati malam.</li>
                                        <li>Kap lampu / Armature pecah / miring rawan jatuh akibat angin.</li>
                                        <li>MCB proteksi lokal trip tanpa kebocoran arus bodi.</li>
                                    </ul>
                                </td>
                                <td class="align-top py-3 text-muted">
                                    <span class="badge bg-warning text-dark mb-2">Gangguan Visibilitas</span>
                                    <p class="small mb-0">Penurunan visibilitas pengguna jalan malam hari dan kerawanan kriminalitas ringan, namun tidak membahayakan fisik langsung.</p>
                                </td>
                                <td class="align-top pe-3 py-3 text-dark small">
                                    <ol class="mb-0 ps-3" style="line-height: 1.5;">
                                        <li>Penerbitan Surat Tugas terjadwal ke Tim Merah / Putih.</li>
                                        <li>Pengecekan KWH meter & penelusuran suplai arus.</li>
                                        <li>Penggantian suku cadang (driver, photocell, bohlam LED).</li>
                                        <li>Uji penyalaan & laporan berita acara pekerjaan.</li>
                                    </ol>
                                </td>
                            </tr>

                            
                            <tr style="background-color: #f0fdf4;">
                                <td class="ps-3 align-top py-3">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="fw-bold text-success">Rendah (Low)</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle small">Severity 3</span>
                                </td>
                                <td class="align-top py-3 text-center">
                                    <div class="badge bg-success text-white fs-6 py-2 px-3 fw-bold rounded-pill">
                                        <i class="bi bi-stopwatch me-1"></i>12 Jam
                                    </div>
                                    
                                </td>
                                <td class="align-top py-3">
                                    <ul class="mb-0 ps-3 text-dark fw-medium" style="line-height: 1.6;">
                                        <li>Lampu redup atau berkedip-kedip</li>
                                        <li>Arah sorot lampu miring atau terhalang dahan/ranting pohon.</li>
                                        <li>Tiang berkarat ringan, cat kusam, atau pembersihan stiker liar.</li>
                                        <li>Perapian instalasi kabel non-tegangan / penataan kabel optik.</li>
                                    </ul>
                                </td>
                                <td class="align-top py-3 text-muted">
                                    <span class="badge bg-success text-white mb-2">Estetika & Optimalisasi</span>
                                    <p class="small mb-0">Kualitas pencahayaan kurang optimal atau aspek keindahan kota, tidak mengganggu fungsi dasar.</p>
                                </td>
                                <td class="align-top pe-3 py-3 text-dark small">
                                    <ol class="mb-0 ps-3" style="line-height: 1.5;">
                                        <li>Dikelompokkan ke rute patroli rutin bulanan.</li>
                                        <li>Koordinasi perantingan pohon dengan Dinas Lingkungan Hidup (DLH).</li>
                                        <li>Pengecatan dan perapian klem tiang PJU.</li>
                                    </ol>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top py-3 px-4 bg-light-subtle d-flex justify-content-between align-items-center">
                <span class="text-muted small"><i class="bi bi-clock-history me-1"></i> Standar Operasional Prosedur UPT PJU Dishub Kota Cirebon</span>
                <button type="button" class="btn btn-dishub-primary px-4 rounded-pill" data-bs-dismiss="modal">Tutup Panduan</button>
            </div>
        </div>
    </div>
</div>
