@extends('layout')
@push('style')
    <style>
        #tabelKamarInap {
            width: 100% !important;
        }
        #tabelKamarInap thead th {
            text-align: center !important;
        }
        #tabelKamarInap tbody td {
            vertical-align: middle !important;
        }
    </style>
@endpush

@section('body')
    <div class="container-xl h-100">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0"><i class="ti ti-bed me-2 text-primary"></i> Data Pasien Rawat Inap</h4>
                <div class="d-flex gap-2">
                    <a href="{{ url('kamar') }}" class="btn btn-sm btn-outline-primary" title="Manajemen Master Kamar & Bed">
                        <i class="ti ti-bed me-1"></i> Data Kamar & Bed
                    </a>
                    <a href="{{ url('setting/jam-ranap') }}" class="btn btn-sm btn-outline-secondary" title="Atur Jam Minimal & Pengakuan Hari Rawat Inap">
                        <i class="ti ti-clock-cog me-1"></i> Set Jam Ranap
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="table-default" class="table-responsive">
                    <table class="table table-sm table-striped table-hover nowrap" id="tabelKamarInap" width="100%">
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="row d-none-sm d-none-md align-items-center">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="filterType" id="filterBelumPulang" value="Belum Pulang" checked>
                            <label class="btn btn-outline-primary" for="filterBelumPulang">Belum Pulang</label>

                            <input type="radio" class="btn-check" name="filterType" id="filterMasuk" value="Masuk">
                            <label class="btn btn-outline-primary" for="filterMasuk">Masuk</label>

                            <input type="radio" class="btn-check" name="filterType" id="filterPulang" value="Pulang">
                            <label class="btn btn-outline-primary" for="filterPulang">Pulang</label>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" id="dateRangeFilter" style="display: none;">
                        <div class="input-group">
                            <input class="form-control filterTangal" placeholder="Select a date" id="tglAwal"
                                   name="tglAwal" value="{{ date('d-m-Y') }}">
                            <span class="input-group-text">s.d</span>
                            <input class="form-control filterTangal" placeholder="Select a date" id="tglAkhir"
                                   name="tglAkhir" value="{{ date('d-m-Y') }}">
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12">
                        <button class="btn btn-primary" type="submit" id="btnFilterRanap"><i
                                    class="ti ti-search me-2"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    @include('content.kamarInap.cppt.modalCppt')
    @include('content.kamarInap.resume.modalResumeMedis')
    @include('content.kamarInap._modalPulang')
    @include('content.kamarInap._modalPindahKamar')
    @include('content.registrasi._modalSuratSakit')
    @include('content.registrasi._modalRiwayat')
    @include('content.laboratorium.modal._modalPermintaanLab')
    @include('content.kamarInap.penilaianAwal._modalPenilaianAwalKeperawatanRanap')
    @include('content.erm._modalGeneralConsent')
    @include('content.erm._modalInformedConsent')
    @include('content.erm._modalKajianPraBedah')
    @include('content.erm._modalKajianPraAnestesi')
    @include('content.erm._modalMonitoringAnestesi')
    @include('content.erm._modalPerencanaanPemulangan')
    @include('content.erm._modalPemantauanAnestesiBedah')
    @include('content.erm._modalPersetujuanRujukan')

    {{-- MODAL PUSAT DOKUMEN ERM RANAP --}}
    <div class="modal fade" id="modalErmRanapHub" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white py-2">
                    <div>
                        <h5 class="modal-title text-white mb-0">
                            <i class="ti ti-clipboard-text me-1"></i> Dokumen Rekam Medis (ERM) Rawat Inap
                        </h5>
                        <small class="text-white-50" id="ermRanapHubPatientInfo">-</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light-subtle">
                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control" id="searchErmRanapMenu" placeholder="Cari dokumen ERM (contoh: General Consent, CPPT, Anestesi, Rujukan)...">
                    </div>
                    <div id="ermRanapHubContainer"></div>
                </div>
                <div class="modal-footer py-2">
                    <span class="text-muted small me-auto">
                        <span class="badge bg-success-lt text-success me-1"><i class="ti ti-check"></i></span> Hijau menandakan dokumen sudah terisi
                    </span>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        const ermRanapRowDataMap = {};
        $(document).ready(() => {
            var tglAwal = localStorage.getItem('tglAwalRanap') ? localStorage.getItem('tglAwalRanap') : tanggal;
            var tglAkhir = localStorage.getItem('tglAkhirRanap') ? localStorage.getItem('tglAkhirRanap') : tanggal;
            
            // Always default to Belum Pulang on page load
            var filterType = 'Belum Pulang';

            $('#tglAwal').val(tglAwal)
            $('#tglAkhir').val(tglAkhir)
            
            // Set radio button to Belum Pulang
            $(`input[name="filterType"][value="Belum Pulang"]`).prop('checked', true);

            // Hide date range by default
            toggleDateRange(filterType);

            // Load table with Belum Pulang filter
            loadTbKamarInap('', '', 'Belum Pulang');
        })

        // Handle filter type change
        $('input[name="filterType"]').on('change', function() {
            const filterType = $(this).val();
            toggleDateRange(filterType);
            // Don't save to localStorage - always reset to Belum Pulang on page load
        });

        function toggleDateRange(filterType) {
            if (filterType === 'Belum Pulang') {
                $('#dateRangeFilter').hide();
            } else {
                $('#dateRangeFilter').show();
            }
        }

        function getCpptRanap(no_rawat, tgl_perawatan = '', jam_rawat = '') {
            const pemeriksaan = $.get(`{{ url('/pemeriksaan/ranap') }}`, {
                no_rawat: no_rawat,
                tgl_perawatan: tgl_perawatan,
                jam_rawat: jam_rawat,
            })
            return pemeriksaan;
        }


        $('#btnFilterRanap').on('click', () => {
            const filterType = $('input[name="filterType"]:checked').val();
            let tglAwal = '';
            let tglAkhir = '';
            
            if (filterType !== 'Belum Pulang') {
                tglAwal = $('#tglAwal').val();
                tglAkhir = $('#tglAkhir').val();
                localStorage.setItem('tglAwalRanap', tglAwal);
                localStorage.setItem('tglAkhirRanap', tglAkhir);
            }

            loadTbKamarInap(tglAwal, tglAkhir, filterType);
        });


        function loadTbKamarInap(tglAwal = '', tglAkhir = '', stts_pulang = '') {
            const tabelRegistrasi = new DataTable('#tabelKamarInap', {
                responsive: true,
                stateSave: true,
                serverSide: false,
                destroy: true,
                processing: true,
                scrollY: setTableHeight(),
                scrollX: true,
                autoWidth: true,
                ajax: {
                    url: `{{ url('/kamar/inap/get') }}`,
                    data: {
                        dataTable: true,
                        tglAwal: tglAwal,
                        tglAkhir: tglAkhir,
                        pulang: stts_pulang,
                    },
                },
                drawCallback: function() {
                    this.api().columns.adjust();
                },
                createdRow: (row, data, index) => {
                    $(row).addClass('tableKamarInap')
                        .attr('data-id', data.no_rawat)
                        .attr('data-kd_kamar', data.kd_kamar)
                        .attr('data-tgl_masuk', data.tgl_masuk)
                        .attr('data-jam_masuk', data.jam_masuk)
                        .attr('data-stts_pulang', data.stts_pulang)
                        .attr('data-no_rkm_medis', data.reg_periksa?.no_rkm_medis || '');
                },
                columns: [{
                    title: '',
                    data: 'no_rawat',
                    render: (data, type, row, meta) => {
                        const gcCount = Number(row.reg_periksa?.surat_persetujuan_umum_count || (row.reg_periksa?.surat_persetujuan_umum ? row.reg_periksa.surat_persetujuan_umum.length : 0));
                        const icCount = Number(row.reg_periksa?.persetujuan_penolakan_tindakan_count || (row.reg_periksa?.persetujuan_penolakan_tindakan ? row.reg_periksa.persetujuan_penolakan_tindakan.length : 0));
                        const pbCount = Number(row.reg_periksa?.penilaian_pre_operasi_count || (row.reg_periksa?.penilaian_pre_operasi ? row.reg_periksa.penilaian_pre_operasi.length : 0));
                        const paCount = Number(row.reg_periksa?.penilaian_pre_anestesi_count || (row.reg_periksa?.penilaian_pre_anestesi ? row.reg_periksa.penilaian_pre_anestesi.length : 0));
                        const maCount = Number(row.reg_periksa?.laporan_anestesi_count || (row.reg_periksa?.laporan_anestesi ? row.reg_periksa.laporan_anestesi.length : 0));
                        const signinCount = Number(row.reg_periksa?.bukti_anestesi_signin_count || (row.reg_periksa?.bukti_anestesi_signin ? row.reg_periksa.bukti_anestesi_signin.length : 0));
                        const ppCount = Number(row.reg_periksa?.perencanaan_pemulangan_count || (row.reg_periksa?.perencanaan_pemulangan ? row.reg_periksa.perencanaan_pemulangan.length : 0));

                        const totalErmCount = gcCount + icCount + pbCount + paCount + maCount + signinCount + ppCount;
                        const hasErm = totalErmCount > 0;

                        let btnErmClass = 'btn-outline-secondary';
                        let badgeBtn = '';
                        if (hasErm) {
                            btnErmClass = 'btn-outline-success border-success';
                            badgeBtn = `<span class="badge bg-success text-white rounded-pill px-1 py-0 ms-1" style="font-size: 0.65rem;" title="${totalErmCount} Dokumen ERM Terisi">${totalErmCount}</span>`;
                        }

                        ermRanapRowDataMap[row.no_rawat] = {
                            no_rawat: row.no_rawat,
                            nm_pasien: row.reg_periksa?.pasien?.nm_pasien || '-',
                            no_rkm_medis: row.reg_periksa?.no_rkm_medis || '-',
                            bangsal: row.kamar?.bangsal?.nm_bangsal || row.kd_kamar || '-',
                            counts: {
                                gc: gcCount,
                                ic: icCount,
                                pb: pbCount,
                                pa: paCount,
                                ma: maCount,
                                signin: signinCount,
                                pp: ppCount
                            }
                        };

                        let btn = `<div class="d-flex align-items-center gap-1">
                                    <button class="btn btn-success btn-sm" type="button" onclick="cpptRanap('${data}')" title="Buka / Input CPPT"><i class="ti ti-pencil"></i></button>
                                    <a class="btn btn-outline-danger btn-sm" href="/pemeriksaan/ranap/print/${data}" target="_blank" title="Cetak Lembar CPPT Terintegrasi (PDF)"><i class="ti ti-printer"></i></a>
                                    <button class="btn btn-primary btn-sm" type="button" onclick="riwayat('${row.reg_periksa?.no_rkm_medis || ''}')" title="Riwayat Perawatan"><i class="ti ti-folder-open"></i></button>
                                    ${row.stts_pulang === '-' ? `<button class="btn btn-warning btn-sm" type="button" onclick="pindahKamarPasien('${row.no_rawat}', '${row.kd_kamar}', '${row.tgl_masuk}', '${row.jam_masuk}')" title="Pindah Kamar"><i class="ti ti-arrows-exchange"></i></button>` : ''}
                                    <button type="button" class="btn btn-sm ${btnErmClass} px-2 d-inline-flex align-items-center btn-open-erm-ranap-hub" data-no-rawat="${row.no_rawat}" title="Menu ERM & Dokumen Klinis ${hasErm ? '(' + totalErmCount + ' Dokumen)' : ''}">
                                        <i class="ti ti-notes me-1"></i>ERM${badgeBtn}
                                    </button>
                                </div>`;
                        
                        return btn;
                    }
                },
                    {
                        title: 'No. Rawat',
                        data: 'no_rawat',
                        render: (data, type, row, meta) => {
                            if (!row.reg_periksa || !row.reg_periksa.pasien) {
                                return `<span class="text-danger fw-bold" title="Data registrasi atau pasien tidak ditemukan">${data} <i class="ti ti-alert-triangle"></i></span>`;
                            }
                            return data;
                        }
                    },
                    {
                        title: 'No. RM',
                        data: 'reg_periksa.no_rkm_medis',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return data || row.reg_periksa?.no_rkm_medis || '-';
                        }
                    },
                    {
                        title: 'Nama',
                        data: 'reg_periksa.pasien.nm_pasien',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            const pasien = row.reg_periksa?.pasien;
                            if (!pasien) {
                                return `<span class="badge bg-danger-lt text-danger" title="No. RM ${row.reg_periksa?.no_rkm_medis || '-'}: Data pasien tidak ditemukan di master pasien"><i class="ti ti-alert-triangle me-1"></i>Pasien Tidak Ditemukan</span>`;
                            }
                            return `${pasien.nm_pasien || '-'} (${pasien.jk || '-'})`;
                        }
                    },
                    {
                        title: 'Umur',
                        data: 'reg_periksa',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            if (!data) return '-';
                            return `${data.umurdaftar || 0} ${data.sttsumur || ''}`;
                        }
                    },
                    {
                        title: 'Dokter',
                        data: 'reg_periksa.dokter.nm_dokter',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return data || row.reg_periksa?.dokter?.nm_dokter || '-';
                        }
                    },
                    {
                        title: 'Dx Awal',
                        data: 'diagnosa_awal',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return data || '-';
                        }
                    },
                    {
                        title: 'Dx Akhir',
                        data: 'diagnosa_akhir',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return data || '-';
                        }
                    },
                    {
                        title: 'Kamar',
                        data: 'kamar.bangsal.nm_bangsal',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return data || row.kamar?.bangsal?.nm_bangsal || '-';
                        }
                    },

                    {
                        title: 'Lama',
                        data: 'lama',
                        defaultContent: '0',
                        render: (data, type, row, meta) => {
                            const hari = parseInt(data) || 0;
                            if (hari === 0) {
                                return `<span class="badge bg-secondary-lt text-secondary" title="Belum mencapai batas jam minimal rawat inap">0 Hari</span>`;
                            }
                            return `<span class="fw-bold text-primary">${hari} Hari</span>`;
                        }
                    },
                    {
                        title: 'Asuransi',
                        data: 'reg_periksa.penjab.png_jawab',
                        defaultContent: '-',
                        render: (data, type, row, meta) => {
                            return setTextPenjab(data || row.reg_periksa?.penjab?.png_jawab || '-');
                        }
                    },
                    {
                        title: 'Status',
                        data: 'stts_pulang',
                        render: (data, type, row, meta) => {
                            return data;
                        }
                    },
                    {
                        title: 'Tgl. Masuk',
                        data: 'tgl_masuk',
                        render: (data, type, row, meta) => {
                            return `${splitTanggal(data)} ${row.jam_masuk}`;
                        }
                    },
                    {
                        title: 'Tgl. Keluar',
                        data: 'tgl_keluar',
                        render: (data, type, row, meta) => {
                            return `${splitTanggal(data)} ${row.jam_keluar}`;
                        }
                    },

                ]
            })
        }

        let activeErmRanapNoRawat = null;

        function buildErmRanapCategories(info) {
            const c = info.counts || {};
            return [
                {
                    title: 'Asesmen & Dokumen Utama Ranap',
                    icon: 'ti-heart-rate-monitor',
                    colorClass: 'text-primary',
                    items: [
                        { title: 'General Consent (Persetujuan Umum)', desc: 'Persetujuan umum perawatan & layanan', icon: 'ti-file-check', iconColor: 'text-blue', fn: 'bukaGeneralConsent', count: c.gc || 0 },
                        { title: 'Kajian Awal Keperawatan', desc: 'Pengkajian awal keperawatan ranap', icon: 'ti-clipboard-check', iconColor: 'text-success', fn: 'penilaianAwalKeperawatanRanap', count: 0 },
                        { title: 'Cetak Lembar CPPT (PDF)', desc: 'Cetak catatan perkembangan pasien', icon: 'ti-printer', iconColor: 'text-danger', href: `/pemeriksaan/ranap/print/${info.no_rawat}`, count: 0 },
                    ]
                },
                {
                    title: 'Tindakan & Prosedur Medis',
                    icon: 'ti-cut',
                    colorClass: 'text-secondary',
                    items: [
                        { title: 'Informed Consent', desc: 'Persetujuan / penolakan tindakan', icon: 'ti-file-certificate', iconColor: 'text-primary', fn: 'bukaInformedConsent', count: c.ic || 0 },
                        { title: 'Kajian Pra Bedah', desc: 'Evaluasi sebelum tindakan bedah', icon: 'ti-cut', iconColor: 'text-danger', fn: 'bukaKajianPraBedah', count: c.pb || 0 },
                        { title: 'Kajian Pra Anestesi', desc: 'Asesmen sebelum anestesi', icon: 'ti-needle', iconColor: 'text-info', fn: 'bukaKajianPraAnestesi', count: c.pa || 0 },
                        { title: 'Monitoring Anestesi', desc: 'Laporan & pemantauan anestesi', icon: 'ti-activity-heartbeat', iconColor: 'text-warning', fn: 'bukaMonitoringAnestesi', count: c.ma || 0 },
                        { title: 'Sign In & Pemantauan Fisiologi', desc: 'Checklist keselamatan bedah', icon: 'ti-report-medical', iconColor: 'text-indigo', fn: 'bukaPemantauanAnestesiBedah', count: c.signin || 0 },
                    ]
                },
                {
                    title: 'Pemulangan & Rujukan',
                    icon: 'ti-door-exit',
                    colorClass: 'text-teal',
                    items: [
                        { title: 'Perencanaan Pemulangan', desc: 'Discharge planning & edukasi pasien', icon: 'ti-door-exit', iconColor: 'text-teal', fn: 'bukaPerencanaanPemulangan', count: c.pp || 0 },
                        { title: 'Persetujuan / Penolakan Rujukan', desc: 'Dokumen persetujuan rujukan', icon: 'ti-file-certificate', iconColor: 'text-danger', fn: 'bukaPersetujuanRujukan', count: 0 },
                    ]
                }
            ];
        }

        function renderErmRanapHub(filterText = '') {
            const info = ermRanapRowDataMap[activeErmRanapNoRawat];
            if (!info) return;

            const q = (filterText || '').toLowerCase().trim();
            const categories = buildErmRanapCategories(info);
            let html = '';

            categories.forEach((cat) => {
                const matched = cat.items.filter(item =>
                    !q || item.title.toLowerCase().includes(q) || item.desc.toLowerCase().includes(q) || cat.title.toLowerCase().includes(q)
                );
                if (!matched.length) return;

                html += `<div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="ti ${cat.icon} ${cat.colorClass} me-2"></i>
                        <span class="text-uppercase fw-bold small ${cat.colorClass}">${cat.title}</span>
                    </div>
                    <div class="row g-2">`;

                matched.forEach((item) => {
                    const isFilled = item.count > 0;
                    const cardClass = isFilled ? 'border-success bg-success-lt' : 'bg-white';
                    const iconColor = isFilled ? 'text-success' : item.iconColor;
                    const badgeHtml = isFilled
                        ? `<span class="badge bg-success text-white rounded-pill ms-2 d-inline-flex align-items-center justify-content-center gap-1" style="line-height: 1;"><i class="ti ti-check" style="font-size: 0.75rem;"></i><span>${item.count}</span></span>`
                        : `<i class="ti ti-chevron-right text-muted ms-2"></i>`;

                    const dataAttr = item.href
                        ? `data-href="${item.href}"`
                        : `data-fn="${item.fn}"`;

                    html += `<div class="col-md-6">
                        <div class="card card-sm erm-ranap-card-item ${cardClass} h-100" role="button" ${dataAttr}>
                            <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center overflow-hidden">
                                    <span class="avatar avatar-sm bg-white border me-2 flex-shrink-0">
                                        <i class="ti ${item.icon} ${iconColor}" style="font-size: 1.15rem;"></i>
                                    </span>
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-truncate ${isFilled ? 'text-success' : 'text-dark'}">${item.title}</div>
                                        <div class="text-muted small text-truncate">${item.desc}</div>
                                    </div>
                                </div>
                                ${badgeHtml}
                            </div>
                        </div>
                    </div>`;
                });

                html += `</div></div>`;
            });

            if (!html) {
                html = `<div class="text-center text-muted py-4">Tidak ada dokumen ERM yang cocok dengan pencarian.</div>`;
            }

            $('#ermRanapHubContainer').html(html);
        }

        $(document).on('click', '.btn-open-erm-ranap-hub', function() {
            const noRawat = $(this).data('no-rawat');
            const info = ermRanapRowDataMap[noRawat];
            if (!info) return;

            activeErmRanapNoRawat = noRawat;
            $('#ermRanapHubPatientInfo').text(`${info.nm_pasien} (${info.no_rkm_medis}) • ${info.no_rawat} • ${info.bangsal}`);
            $('#searchErmRanapMenu').val('');
            renderErmRanapHub('');
            $('#modalErmRanapHub').modal('show');
        });

        $(document).on('input', '#searchErmRanapMenu', function() {
            renderErmRanapHub($(this).val());
        });

        $(document).on('click', '.erm-ranap-card-item', function() {
            const href = $(this).data('href');
            const fnName = $(this).data('fn');
            const noRawat = activeErmRanapNoRawat;
            $('#modalErmRanapHub').modal('hide');
            if (href) {
                window.open(href, '_blank');
                return;
            }
            if (noRawat && fnName && typeof window[fnName] === 'function') {
                setTimeout(() => window[fnName](noRawat), 150);
            }
        });
    </script>
@endpush
@push('style')
    <style>
        .erm-ranap-card-item {
            transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
            cursor: pointer;
        }
        .erm-ranap-card-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            border-color: #206bc4 !important;
        }
    </style>
@endpush
