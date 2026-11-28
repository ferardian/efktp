@extends('layout')

@section('body')
<div class="container-fluid p-0">
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">MODUL LAPORAN</div>
                <h2 class="page-title text-primary"><i class="ti ti-bed me-2"></i>Laporan Kunjungan Rawat Inap</h2>
                <div class="text-muted small">Rekapitulasi data kunjungan pasien rawat inap berdasarkan tanggal masuk/keluar, bangsal, dokter, penjamin, dan wilayah.</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                        <i class="ti ti-printer me-1"></i> Cetak Laporan
                    </button>
                    <button type="button" class="btn btn-success" onclick="exportRanapToExcel('Laporan_Kunjungan_Ranap')">
                        <i class="ti ti-file-spreadsheet me-1"></i> Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row row-cards mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar"><i class="ti ti-users"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-muted small">Total Kunjungan</div>
                            <div class="h2 mb-0 fw-bold" id="statTotalRanap">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar"><i class="ti ti-user-plus"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-muted small">Pasien Baru / Lama</div>
                            <div class="h2 mb-0 fw-bold"><span id="statBaruRanap" class="text-success">0</span> / <span id="statLamaRanap" class="text-secondary">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-info text-white avatar"><i class="ti ti-gender-male"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-muted small">Laki-Laki (L)</div>
                            <div class="h2 mb-0 fw-bold" id="statLakiRanap">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-pink text-white avatar"><i class="ti ti-gender-female"></i></span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-muted small">Perempuan (P)</div>
                            <div class="h2 mb-0 fw-bold" id="statPerempuanRanap">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-3 d-print-none shadow-sm">
        <div class="card-header bg-light py-2">
            <h3 class="card-title text-primary fs-4"><i class="ti ti-filter me-2"></i>Filter Data Kunjungan Rawat Inap</h3>
        </div>
        <div class="card-body py-3">
            <form id="formFilterKunjunganRanap">
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Dasar Tanggal</label>
                        <select class="form-select" name="filter_tanggal" id="ranapFilterTanggal">
                            <option value="masuk" selected>Tgl. Masuk</option>
                            <option value="keluar">Tgl. Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold required">Tanggal Awal</label>
                        <input type="text" class="form-control filterTangal" name="tglAwal" id="ranapTglAwal" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold required">Tanggal Akhir</label>
                        <input type="text" class="form-control filterTangal" name="tglAkhir" id="ranapTglAkhir" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Bangsal / Ruang</label>
                        <select class="form-select select2" name="kd_bangsal" id="ranapKdBangsal" style="width: 100%;">
                            <option value="-">-- Semua Bangsal --</option>
                            @foreach ($bangsal as $b)
                                <option value="{{ $b->kd_bangsal }}">{{ $b->nm_bangsal }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Dokter / DPJP</label>
                        <select class="form-select select2" name="kd_dokter" id="ranapKdDokter" style="width: 100%;">
                            <option value="-">-- Semua Dokter --</option>
                            @foreach ($dokter as $d)
                                <option value="{{ $d->kd_dokter }}">{{ $d->nm_dokter }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Jenis Bayar / Penjab</label>
                        <select class="form-select select2" name="kd_pj" id="ranapKdPj" style="width: 100%;">
                            <option value="-">-- Semua Penjab --</option>
                            @foreach ($penjab as $pj)
                                <option value="{{ $pj->kd_pj }}">{{ $pj->png_jawab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status Pasien</label>
                        <select class="form-select" name="stts_daftar" id="ranapSttsDaftar">
                            <option value="-">-- Semua --</option>
                            <option value="Baru">Baru</option>
                            <option value="Lama">Lama</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status Pulang</label>
                        <select class="form-select" name="stts_pulang" id="ranapSttsPulang">
                            <option value="-">-- Semua --</option>
                            <option value="masih_dirawat">Masih Dirawat</option>
                            <option value="sudah_pulang">Sudah Pulang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Kabupaten / Kota</label>
                        <select class="form-select select2" name="kd_kab" id="ranapKdKab" style="width: 100%;">
                            <option value="">-- Semua Kabupaten --</option>
                            @foreach ($kabupaten as $kab)
                                <option value="{{ $kab->kd_kab }}">{{ $kab->nm_kab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Kecamatan</label>
                        <select class="form-select select2" name="kd_kec" id="ranapKdKec" style="width: 100%;">
                            <option value="">-- Semua Kecamatan --</option>
                            @foreach ($kecamatan as $kec)
                                <option value="{{ $kec->kd_kec }}">{{ $kec->nm_kec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Pencarian Kata Kunci</label>
                        <div class="input-icon">
                            <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                            <input type="text" class="form-control" name="keyword" id="ranapKeyword" placeholder="Ketik No. Rawat, No. RM, Nama Pasien, Alamat, Kamar, atau Dokter...">
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-filter me-1"></i> Tampilkan Data
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnResetRanap">
                            <i class="ti ti-refresh me-1"></i> Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white py-2 d-flex justify-content-between align-items-center">
            <h3 class="card-title text-white mb-0"><i class="ti ti-table me-2"></i>Daftar Kunjungan Pasien Rawat Inap</h3>
            <span class="badge bg-white text-primary" id="labelPeriodeRanap">Periode: {{ date('d-m-Y') }} s/d {{ date('d-m-Y') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter table-striped table-hover card-table table-bordered" id="tableKunjunganRanap" style="font-size: 11px;">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="text-center" width="40">No</th>
                            <th class="text-center" width="60">Status</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Keluar</th>
                            <th>Kamar / Bangsal</th>
                            <th>No. RM &amp; Nama Pasien</th>
                            <th class="text-center">JK / Umur</th>
                            <th>Alamat Lengkap</th>
                            <th>Diagnosa Utama (ICD-10)</th>
                            <th>Dokter / DPJP</th>
                            <th>Penjab</th>
                            <th>Status Pulang</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKunjunganRanap">
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">Klik tombol "Tampilkan Data" untuk memuat laporan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('.filterTangal').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true
        });

        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        loadKunjunganRanap();

        $('#formFilterKunjunganRanap').on('submit', function(e) {
            e.preventDefault();
            loadKunjunganRanap();
        });

        $('#btnResetRanap').on('click', function() {
            $('#formFilterKunjunganRanap')[0].reset();
            $('#ranapTglAwal').val('{{ date("d-m-Y") }}');
            $('#ranapTglAkhir').val('{{ date("d-m-Y") }}');
            $('.select2').val('-').trigger('change');
            $('#ranapKdKab, #ranapKdKec').val('').trigger('change');
            loadKunjunganRanap();
        });
    });

    function loadKunjunganRanap() {
        const tbody = $('#tbodyKunjunganRanap');
        tbody.html(`
            <tr>
                <td colspan="12" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    Memuat data kunjungan rawat inap...
                </td>
            </tr>
        `);

        const tglAwal = $('#ranapTglAwal').val();
        const tglAkhir = $('#ranapTglAkhir').val();
        $('#labelPeriodeRanap').text(`Periode: ${tglAwal} s/d ${tglAkhir}`);

        $.get(`{{ url('/laporan/kunjungan-ranap/data') }}`, $('#formFilterKunjunganRanap').serialize())
            .done(function(res) {
                const summary = res.summary || { total: 0, pasien_baru: 0, pasien_lama: 0, laki_laki: 0, perempuan: 0 };
                $('#statTotalRanap').text(summary.total);
                $('#statBaruRanap').text(summary.pasien_baru);
                $('#statLamaRanap').text(summary.pasien_lama);
                $('#statLakiRanap').text(summary.laki_laki);
                $('#statPerempuanRanap').text(summary.perempuan);

                const data = res.data || [];
                window.lastKunjunganRanapData = data;
                if (data.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">
                                <i class="ti ti-alert-circle me-1 fs-3 d-block mb-1"></i>
                                Tidak ada data kunjungan rawat inap ditemukan untuk kriteria filter ini.
                            </td>
                        </tr>
                    `);
                    return;
                }

                const html = data.map(item => {
                    const sttsBadge = (item.stts_daftar || '').toLowerCase() === 'baru'
                        ? '<span class="badge bg-success-lt">Baru</span>'
                        : '<span class="badge bg-secondary-lt">Lama</span>';
                    const jkBadge = item.jk === 'L'
                        ? '<span class="badge bg-info-lt">L</span>'
                        : (item.jk === 'P' ? '<span class="badge bg-pink-lt">P</span>' : '-');
                    const pulangBadge = item.stts_pulang === 'Masih Dirawat'
                        ? '<span class="badge bg-warning-lt text-warning">Masih Dirawat</span>'
                        : `<span class="badge bg-teal-lt text-teal">${item.stts_pulang}</span>`;

                    return `
                        <tr>
                            <td class="text-center fw-bold">${item.no}</td>
                            <td class="text-center">${sttsBadge}</td>
                            <td class="small">${item.tgl_masuk}</td>
                            <td class="small">${item.tgl_keluar}</td>
                            <td>
                                <span class="badge bg-azure-lt">${item.kd_kamar}</span>
                                <div class="small text-muted">${item.nm_bangsal}</div>
                            </td>
                            <td>
                                <div><strong class="text-primary">${item.nm_pasien}</strong></div>
                                <small class="text-muted">RM: <strong>${item.no_rkm_medis}</strong> | ${item.no_rawat}</small>
                            </td>
                            <td class="text-center">
                                ${jkBadge}
                                <div class="small text-muted mt-1">${item.umur}</div>
                            </td>
                            <td class="small" style="max-width: 200px;">${item.alamat}</td>
                            <td>
                                ${item.kd_penyakit !== '-' ? `<span class="badge bg-purple-lt me-1">${item.kd_penyakit}</span> <strong>${item.nm_penyakit}</strong>` : '<span class="text-muted">-</span>'}
                            </td>
                            <td>${item.nm_dokter}</td>
                            <td><span class="badge bg-green-lt">${item.png_jawab}</span></td>
                            <td>${pulangBadge}</td>
                        </tr>
                    `;
                }).join('');

                tbody.html(html);
            })
            .fail(function() {
                tbody.html(`
                    <tr>
                        <td colspan="12" class="text-center py-4 text-danger">
                            <i class="ti ti-alert-triangle me-1 fs-3 d-block mb-1"></i>
                            Gagal memuat data dari server. Silakan coba lagi.
                        </td>
                    </tr>
                `);
            });
    }

    function escapeHtmlRanap(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function exportRanapToExcel(filename = '') {
        const data = window.lastKunjunganRanapData || [];
        if (!data.length) {
            Swal.fire('Info', 'Tidak ada data untuk di-export', 'info');
            return;
        }

        const tglAwal = $('#ranapTglAwal').val();
        const tglAkhir = $('#ranapTglAkhir').val();
        const fullFilename = `${filename || 'Laporan_Kunjungan_Ranap'}_${tglAwal}_sd_${tglAkhir}.xls`;

        const rowsHtml = data.map(item => `
            <tr>
                <td style="text-align:center;">${escapeHtmlRanap(item.no)}</td>
                <td style="text-align:center;">${escapeHtmlRanap(item.stts_daftar)}</td>
                <td style="mso-number-format:'\\@';">${escapeHtmlRanap(item.tgl_masuk)}</td>
                <td style="mso-number-format:'\\@';">${escapeHtmlRanap(item.tgl_keluar)}</td>
                <td style="text-align:center;">${escapeHtmlRanap(item.lama)}</td>
                <td>${escapeHtmlRanap(item.kd_kamar)}</td>
                <td>${escapeHtmlRanap(item.nm_bangsal)}</td>
                <td style="mso-number-format:'\\@';">${escapeHtmlRanap(item.no_rkm_medis)}</td>
                <td style="mso-number-format:'\\@';">${escapeHtmlRanap(item.no_rawat)}</td>
                <td>${escapeHtmlRanap(item.nm_pasien)}</td>
                <td style="text-align:center;">${escapeHtmlRanap(item.jk)}</td>
                <td style="text-align:center;">${escapeHtmlRanap(item.umur)}</td>
                <td>${escapeHtmlRanap(item.alamat)}</td>
                <td style="text-align:center;">${escapeHtmlRanap(item.kd_penyakit)}</td>
                <td>${escapeHtmlRanap(item.nm_penyakit)}</td>
                <td>${escapeHtmlRanap(item.nm_dokter)}</td>
                <td>${escapeHtmlRanap(item.png_jawab)}</td>
                <td>${escapeHtmlRanap(item.stts_pulang)}</td>
            </tr>
        `).join('');

        const html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="UTF-8">
                <style>
                    table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11px; }
                    th, td { border: 1px solid #000; padding: 5px; white-space: nowrap; }
                    th { background-color: #f1f5f9; font-weight: bold; }
                </style>
            </head>
            <body>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Status</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Keluar</th>
                            <th>Lama (Hari)</th>
                            <th>Kode Kamar</th>
                            <th>Bangsal</th>
                            <th>No. RM</th>
                            <th>No. Rawat</th>
                            <th>Nama Pasien</th>
                            <th>JK</th>
                            <th>Umur</th>
                            <th>Alamat Lengkap</th>
                            <th>Kode ICD-10</th>
                            <th>Diagnosa Utama</th>
                            <th>Dokter / DPJP</th>
                            <th>Penjab</th>
                            <th>Status Pulang</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            </body>
            </html>
        `;

        const blob = new Blob(['\ufeff' + html], { type: 'application/vnd.ms-excel;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = fullFilename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }
</script>
@endpush
