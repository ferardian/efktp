<div id="table-default" class="table-responsive">
    <table class="table table-sm table-striped table-hover nowrap" id="tabelRegistrasi" width="100%">
    </table>
</div>

{{-- MODAL --}}

@include('content.pemeriksaan.modalCppt')

@include('content.pcare.pendaftaran._modalPasien')

{{-- MODAL PUSAT DOKUMEN ERM --}}
<div class="modal fade" id="modalErmMenuHub" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ti ti-clipboard-text me-1"></i> Dokumen Rekam Medis (ERM)
                    </h5>
                    <small class="text-white-50" id="ermHubPatientInfo">-</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light-subtle">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                    <input type="text" class="form-control" id="searchErmMenu" placeholder="Cari dokumen ERM (contoh: Triase, Awal, Consent, Anestesi, Rujukan)...">
                </div>
                <div id="ermHubContainer"></div>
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

@push('script')
    <script type="" src="{{asset('libs/list.js/dist/list.min.js')}}"></script>
    <script>
        const ermRowDataMap = {};
        const formFilterRegistrasi = $('#formFilterRegistrasi')
        const inputTglAwal = $('#tglAwal')
        const inputTglAkhir = $('#tglAkhir')
        const selectFilterDokter = formFilterRegistrasi.find('select[name="dokter"]');
        const selectFilterPoli = formFilterRegistrasi.find('select[name="poli"]');
        const selectFilterStts = formFilterRegistrasi.find('select[name="stts"]');

        const dokterLocal = localStorage.getItem('dokter') ? JSON.parse(localStorage.getItem('dokter')) : isDokter;
        const poliLocal = localStorage.getItem('poli') ? JSON.parse(localStorage.getItem('poli')) : "";
        const statusLocal = localStorage.getItem('stts') ? localStorage.getItem('stts') : '';
        const prioritasLocal = localStorage.getItem('prioritas_belum') === '1';

        $(document).ready(() => {
            isObjectEmpty(isDokter) ? localStorage.setItem('dokter', !isObjectEmpty(dokterLocal) ? JSON.stringify(dokterLocal) : isDokter) : '';
            let optDokter = !isObjectEmpty(dokterLocal) ? new Option(dokterLocal.nm_dokter, dokterLocal.kd_dokter, true, true) : "";
            let optPoli = !isObjectEmpty(poliLocal) ? new Option(poliLocal.nm_poli, poliLocal.kd_poli, true, true) : "";
            let optStts = statusLocal ? new Option(statusLocal, statusLocal, true, true) : "";
            selectDokter(selectFilterDokter, formFilterRegistrasi)
            selectPoliklinik(selectFilterPoli, formFilterRegistrasi)
            selectFilterStts.append(optStts)
            selectFilterDokter.append(optDokter)
            selectFilterPoli.append(optPoli)
            changeStatusColor(selectFilterStts.val())
            $('#checkPrioritasBelum').prop('checked', prioritasLocal);
            loadTabelRegistrasi(inputTglAwal.val(), inputTglAkhir.val(), selectFilterStts.val(), selectFilterDokter.val(), selectFilterPoli.val(), prioritasLocal);
        })

        selectFilterDokter.on('change', (e) => {
            e.preventDefault();
            const nmDokter = e.currentTarget.options[e.currentTarget.selectedIndex].text
            let dokter = JSON.stringify({
                kd_dokter: e.currentTarget.value,
                nm_dokter: nmDokter
            });
            loadTabelRegistrasi(inputTglAwal.val(), inputTglAkhir.val(), selectFilterStts.val(), e.currentTarget.value, selectFilterPoli.val());
            if (!e.currentTarget.value) {
                dokter = '';
            }
            localStorage.setItem('dokter', dokter);
        })

        selectFilterPoli.on('change', (e) => {
            e.preventDefault();
            const nmPoli = e.currentTarget.options[e.currentTarget.selectedIndex].text
            let poli = JSON.stringify({
                kd_poli: e.currentTarget.value,
                nm_poli: nmPoli
            });
            loadTabelRegistrasi(inputTglAwal.val(), inputTglAkhir.val(), selectFilterStts.val(), selectFilterDokter.val(), e.currentTarget.value);
            if (!e.currentTarget.value) {
                poli = '';
            }
            localStorage.setItem('poli', poli);
        })

        selectFilterStts.on('change', (e) => {
            e.preventDefault();
            const stts = e.currentTarget.value;
            changeStatusColor(stts)
            loadTabelRegistrasi(inputTglAwal.val(), inputTglAkhir.val(), stts, selectFilterDokter.val(), selectFilterPoli.val());
            localStorage.setItem('stts', stts ? stts : '');
        })

        $('#checkPrioritasBelum').on('change', function () {
            const isChecked = $(this).is(':checked');
            localStorage.setItem('prioritas_belum', isChecked ? '1' : '0');
            loadTabelRegistrasi(inputTglAwal.val(), inputTglAkhir.val(), selectFilterStts.val(), selectFilterDokter.val(), selectFilterPoli.val(), isChecked);
        });

        function changeStatusColor(status) {
            const select2Selection = selectFilterStts.next().find('.select2-selection');
            let bgColor = '';
            let textColor = '';

            switch (status) {
                case 'Sudah':
                    bgColor = '#2fb344'; // Green
                    textColor = '#ffffff';
                    break;
                case 'Batal':
                    bgColor = '#d63939'; // Red
                    textColor = '#ffffff';
                    break;
                case 'Dirujuk':
                    bgColor = '#f76707'; // Orange
                    textColor = '#ffffff';
                    break;
                case 'Belum':
                    bgColor = '#206bc4'; // Blue
                    textColor = '#ffffff';
                    break;
                default:
                    bgColor = '';
                    textColor = '';
                    break;
            }

            if (bgColor) {
                select2Selection.css({
                    'background-color': bgColor,
                    'color': textColor
                });
                select2Selection.find('.select2-selection__rendered').css('color', textColor);
            } else {
                select2Selection.css({
                    'background-color': '',
                    'color': ''
                });
                select2Selection.find('.select2-selection__rendered').css('color', '');
            }
        }

        $('#btnFilterRegistrasi').on('click', (e) => {
            e.preventDefault();
            const tglAwal = $('#formFilterRegistrasi input[name=tglAwal]').val()
            const tglAkhir = $('#formFilterRegistrasi input[name=tglAkhir]').val()
            localStorage.setItem('tglAwal', tglAwal)
            localStorage.setItem('tglAkhir', tglAkhir)
            loadTabelRegistrasi(tglAwal, tglAkhir, selectFilterStts.val(), selectFilterDokter.val(), selectFilterPoli.val());
        })

        $('#filterSumberAntrean').on('change', () => {
            $('#btnFilterRegistrasi').trigger('click');
        });

        function loadTabelRegistrasi(tglAwal = '', tglAkhir = '', stts = '', dokter = '', poli = '', prioritasBelum = null) {
            if (prioritasBelum === null) {
                prioritasBelum = $('#checkPrioritasBelum').is(':checked');
            }
            console.log(setTableHeight())
            const tabelRegistrasi = new DataTable('#tabelRegistrasi', {
                responsive: true,
                // autoWidth: true,
                stateSave: true,
                serverSide: true,
                destroy: true,
                processing: true,
                fixedHeader: true,
                scrollY: setTableHeight(),
                pageLength: 50,
                scrollX: true,
                ajax: {
                    url: 'registrasi/get',
                    data: {
                        dataTable: true,
                        tglAwal: tglAwal,
                        tglAkhir: tglAkhir,
                        stts: stts,
                        dokter: dokter,
                        poli: poli,
                        prioritas_belum: prioritasBelum ? 1 : 0,
                        sumber_antrean: $('#filterSumberAntrean').val() || '',
                    },
                },
                createdRow: (row, data, index) => {
                    $(row).addClass('rows-registrasi')
                        .attr('data-id', data.no_rawat)
                        .attr('data-penjab', data.penjab.png_jawab.includes('BPJS') ? 'BPJS' : 'UMUM')
                        .attr('data-poli', data.kd_poli)
                        .attr('data-no_rkm_medis', data.no_rkm_medis)
                        .attr('data-noPeserta', data.pasien?.no_peserta);
                },
                order: [[2, 'asc']],
                columnDefs: [{
                    orderable: false,
                    targets: [0, 1, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
                }],
                columns: [{
                    title: '',
                    data: 'no_rawat',
                    render: (data, type, row, meta) => {
                        let attr = 'javascript:void(0)';
                        let target = '';
                        let action = '';
                        if (row.stts === 'Belum') {
                            btnStatusLayanan = 'btn-primary'
                            action = `setPanggil('${data}', this)`
                        } else if (row.stts === 'Berkas Diterima') {
                            btnStatusLayanan = 'btn-purple'
                            action = `setBelum('${data}', this)`
                            row.stts = 'PANGGIL';
                        } else if (row.stts === 'Dirawat') {
                            btnStatusLayanan = 'btn-cyan'
                            action = `setBelum('${data}', this)`
                            row.stts = 'DIPERIKSA';
                        } else if (row.stts === 'Batal') {
                            btnStatusLayanan = 'btn-danger'
                        } else if (row.stts === 'Sudah') {
                            btnStatusLayanan = 'btn-success'
                        } else if (row.stts === 'Dirujuk') {
                            btnStatusLayanan = 'btn-warning'
                            if (row.pcare_rujuk_subspesialis) {
                                attr = `pcare/kunjungan/rujuk/subspesialis/print/${row.pcare_rujuk_subspesialis.noKunjungan}`
                                target = 'target="_blank"';
                            }
                        }

                        button = `<a href="${attr}" ${target}  class="btn btn-sm ${btnStatusLayanan}" onclick="${action}" style="width:100%" id="btnStatusLayanan${formatNoRawat(row.no_rawat)}">${row.stts.toUpperCase()}</a>`


                        return button;
                    }
                },
                    {
                        title: '',
                        render: (data, type, row, meta) => {
                            const p = row.pemeriksaan_ralan;
                            const hasPemeriksaan = p && (
                                (p.keluhan && p.keluhan !== '-' && p.keluhan.trim() !== '') ||
                                (p.pemeriksaan && p.pemeriksaan !== '-' && p.pemeriksaan.trim() !== '') ||
                                (p.penilaian && p.penilaian !== '-' && p.penilaian.trim() !== '') ||
                                (parseFloat(p.suhu_tubuh) > 0) ||
                                (p.tensi && p.tensi !== '0/0' && p.tensi !== '0' && p.tensi !== '-' && p.tensi.trim() !== '') ||
                                (parseFloat(p.nadi) > 0) ||
                                (parseFloat(p.berat) > 0) ||
                                (parseFloat(p.tinggi) > 0) ||
                                (parseFloat(p.respirasi) > 0)
                            );
                            let classBtnPemerisksaan = hasPemeriksaan ? 'btn-success' : 'btn-outline-primary';

                            const gcCount = Number(row.surat_persetujuan_umum_count || (row.surat_persetujuan_umum ? row.surat_persetujuan_umum.length : 0));
                            const medisRalanCount = Number(row.penilaian_medis_ralan_count || 0);
                            const kepRalanCount = Number(row.penilaian_awal_keperawatan_ralan_count || 0);
                            const triaseUgdCount = Number(row.triase_ugd_count || 0);
                            const primerCount = Number(row.pengkajian_primer_abcde_count || 0);
                            const rmIgdCount = Number(row.triase_igd_count || 0) + Number(row.penilaian_medis_igd_count || 0);
                            const rujukanCount = Number(row.persetujuan_penolakan_rujukan_count || 0);
                            const icCount = Number(row.persetujuan_penolakan_tindakan_count || (row.persetujuan_penolakan_tindakan ? row.persetujuan_penolakan_tindakan.length : 0));
                            const pbCount = Number(row.penilaian_pre_operasi_count || (row.penilaian_pre_operasi ? row.penilaian_pre_operasi.length : 0));
                            const paCount = Number(row.penilaian_pre_anestesi_count || (row.penilaian_pre_anestesi ? row.penilaian_pre_anestesi.length : 0));
                            const maCount = Number(row.laporan_anestesi_count || (row.laporan_anestesi ? row.laporan_anestesi.length : 0));
                            const signinCount = Number(row.bukti_anestesi_signin_count || (row.bukti_anestesi_signin ? row.bukti_anestesi_signin.length : 0));
                            const ppCount = Number(row.perencanaan_pemulangan_count || (row.perencanaan_pemulangan ? row.perencanaan_pemulangan.length : 0));

                            const hasIc = icCount > 0;
                            const hasPb = pbCount > 0;
                            const hasPa = paCount > 0;
                            const hasMa = maCount > 0;
                            const hasSignin = signinCount > 0;
                            const hasPp = ppCount > 0;

                            const totalErmCount = gcCount + medisRalanCount + kepRalanCount + triaseUgdCount + primerCount + (rmIgdCount > 0 ? 1 : 0) + rujukanCount + icCount + pbCount + paCount + maCount + signinCount + ppCount;
                            const hasErm = totalErmCount > 0;

                            let btnErmClass = 'btn-outline-secondary';
                            let badgeBtn = '';
                            if (hasErm) {
                                btnErmClass = 'btn-outline-success border-success';
                                badgeBtn = `<span class="badge bg-success text-white rounded-pill px-1 py-0 ms-1" style="font-size: 0.65rem;" title="${totalErmCount} Dokumen ERM Terisi">${totalErmCount}</span>`;
                            }

                            ermRowDataMap[row.no_rawat] = {
                                no_rawat: row.no_rawat,
                                nm_pasien: (row.pasien && row.pasien.nm_pasien) ? row.pasien.nm_pasien : '-',
                                no_rkm_medis: row.no_rkm_medis || '-',
                                nm_poli: (row.poliklinik && row.poliklinik.nm_poli) ? row.poliklinik.nm_poli : '-',
                                nm_dokter: (row.dokter && row.dokter.nm_dokter) ? row.dokter.nm_dokter : '-',
                                counts: {
                                    gc: gcCount,
                                    medisRalan: medisRalanCount,
                                    kepRalan: kepRalanCount,
                                    triaseUgd: triaseUgdCount,
                                    primer: primerCount,
                                    rmIgd: rmIgdCount > 0 ? 1 : 0,
                                    rujukan: rujukanCount,
                                    ic: icCount,
                                    pb: pbCount,
                                    pa: paCount,
                                    ma: maCount,
                                    signin: signinCount,
                                    pp: ppCount
                                }
                            };

                            return `<div class="d-flex align-items-center gap-1">
                                <button type="button" class="btn btn-sm ${classBtnPemerisksaan}" onclick="showCpptRalan('${row.no_rawat}')" title="Buka CPPT"><i class="ti ti-file-pencil"></i> CPPT</button>
                                <button type="button" class="btn btn-sm ${btnErmClass} px-2 d-inline-flex align-items-center btn-open-erm-hub" data-no-rawat="${row.no_rawat}" title="Menu ERM ${hasErm ? '(' + totalErmCount + ' Dokumen)' : ''}">
                                    <i class="ti ti-clipboard-text me-1"></i>ERM${badgeBtn}
                                </button>
                            </div>`;
                        },
                    },

                    {
                        title: 'No',
                        data: 'no_reg',
                        name: 'no_reg',
                        render: (data, type, row, meta) => {
                            return `<span style="cursor:pointer" onclick="buktiRegister('${row.no_rawat}')">${row.no_reg}</span>    `;
                        }
                    },

                    {
                        title: 'Poli',
                        data: 'poliklinik.nm_poli',
                        render: (data, type, row, meta) => {
                            return data;
                        }
                    },
                    {
                        title: 'Dokter',
                        data: 'dokter.nm_dokter',
                        render: (data, type, row, meta) => {
                            return data;
                        }
                    },
                    {
                        title: 'Tanggal',
                        render: (data, type, row, meta) => {
                            return splitTanggal(row.tgl_registrasi);
                        },
                    },
                    {
                        title: 'Jam',
                        data: 'jam_reg',
                        render: (data, type, row, meta) => {
                            return row.jam_reg;
                        },
                    },

                    {
                        title: 'No. RM',
                        data: 'no_rkm_medis',
                        render: (data, type, row, meta) => {
                            return data;
                        }
                    }, {
                        title: 'Pasien',
                        data: 'pasien',
                        render: (data, type, row, meta) => {
                            let badgeProlanis = '';
                            const pillStyle = 'font-size: 0.6rem; padding: 1px 5px; line-height: 1.2; font-weight: 600; vertical-align: middle;';
                            const iconStyle = 'font-size: 0.68rem; line-height: 1;';
                            const noPeserta = (data?.no_peserta && data.no_peserta !== '-' && data.no_peserta.trim() !== '') ? data.no_peserta : '';
                            if (data?.prolanis_prb) {
                                if (data.prolanis_prb.is_prolanis) {
                                    const titleProl = data.prolanis_prb.prolanis && data.prolanis_prb.prolanis !== '1' ? ` (${data.prolanis_prb.prolanis})` : '';
                                    badgeProlanis += `<span class="badge bg-danger-lt text-danger d-inline-flex align-items-center gap-1 cursor-pointer" style="${pillStyle}" title="Peserta Prolanis${titleProl}. Klik untuk cek ulang" onclick="syncProlanisSingle(event, '${noPeserta}', '${row.no_rawat}')">Prolanis</span>`;
                                }
                                if (data.prolanis_prb.is_prb) {
                                    const titlePrb = data.prolanis_prb.prb && data.prolanis_prb.prb !== '1' ? ` (${data.prolanis_prb.prb})` : '';
                                    badgeProlanis += `<span class="badge bg-orange-lt text-orange d-inline-flex align-items-center gap-1 cursor-pointer" style="${pillStyle}" title="Peserta PRB${titlePrb}. Klik untuk cek ulang" onclick="syncProlanisSingle(event, '${noPeserta}', '${row.no_rawat}')">PRB</span>`;
                                }
                                if (!data.prolanis_prb.is_prolanis && !data.prolanis_prb.is_prb) {
                                    badgeProlanis += `<a href="javascript:void(0)" class="badge bg-secondary-lt text-secondary d-inline-flex align-items-center gap-1 text-decoration-none" style="${pillStyle}" title="Terverifikasi BPJS: Bukan peserta Prolanis/PRB. Klik untuk cek ulang" onclick="syncProlanisSingle(event, '${noPeserta}', '${row.no_rawat}')"><i class="ti ti-check text-success" style="${iconStyle}"></i><span>Non-Prolanis</span></a>`;
                                }
                            } else if (noPeserta) {
                                badgeProlanis += `<a href="javascript:void(0)" class="badge bg-primary-lt text-primary d-inline-flex align-items-center gap-1 text-decoration-none" style="${pillStyle}" onclick="syncProlanisSingle(event, '${noPeserta}', '${row.no_rawat}')" title="Klik untuk cek status Prolanis/PRB pasien ini"><i class="ti ti-refresh" style="${iconStyle}"></i><span>Cek BPJS</span></a>`;
                            }
                            let badgeSumber = '';
                            if (row.sumber_antrean === 'MJKN') {
                                badgeSumber = `<span class="badge bg-purple-lt text-purple d-inline-flex align-items-center gap-1 ms-1" style="${pillStyle}" title="Pendaftaran dari Aplikasi Mobile JKN"><i class="ti ti-device-mobile" style="${iconStyle}"></i><span>MJKN</span></span>`;
                            } else if (row.sumber_antrean === 'APM') {
                                badgeSumber = `<span class="badge bg-azure-lt text-azure d-inline-flex align-items-center gap-1 ms-1" style="${pillStyle}" title="Pendaftaran dari Anjungan Mandiri (Non-MJKN)"><i class="ti ti-device-desktop" style="${iconStyle}"></i><span>APM</span></span>`;
                            } else if (row.sumber_antrean === 'LOKET') {
                                badgeSumber = `<span class="badge bg-secondary-lt text-secondary d-inline-flex align-items-center ms-1" style="${pillStyle}" title="Pendaftaran dari Loket (Non-MJKN)">Non-MJKN</span>`;
                            }
                            const badgesRow = badgeProlanis ? `<div class="d-flex flex-wrap align-items-center gap-1 mt-1">${badgeProlanis}</div>` : '';
                            return `<div class="d-flex align-items-center flex-wrap gap-1"><span class="text-muted fst-italic" style="font-size: 0.76rem;">${row.no_rawat}</span>${badgeSumber}</div><div class="fw-medium">${data?.nm_pasien} (${data?.jk})</div>${badgesRow}`;
                        }
                    },
                    {
                        title: 'Umur',
                        data: 'umurdaftar',
                        render: (data, type, row, meta) => {
                            return `${row.umurdaftar} ${row.sttsumur}`;
                        },
                    },
                    {
                        title: 'Alamat',
                        render: (data, type, row, meta) => {
                            return `${row.pasien?.alamat}, ${row.pasien?.kel.nm_kel}`;
                        },
                    },
                    {
                        title: 'Alergi',
                        data: 'pasien',
                        render: (data, type, row, meta) => {
                            if (data) {
                                const alergi = data?.alergi.map((val) => {
                                    return val.alergi
                                }).join(', ')
                                return `<span class="text-red">${alergi}</span>`;

                            }
                            return '';
                        },
                    },
                    {
                        title: 'status',
                        data: 'stts_daftar',
                        render: (data, type, row, meta) => {
                            return `<span class="badge ${data.toUpperCase() === 'LAMA' ? 'badge-outline text-primary' : 'badge-outline text-orange'}">${data}`;
                        },
                    },
                    {
                        title: 'Penjab',
                        data: 'penjab.png_jawab',
                        render: (data, type, row, meta) => {
                            return setTextPenjab(data);
                        },
                    },


                ]
            })
        }

        function formatNoRawat(no_rawat) {
            return no_rawat.replace(/\//g, "");
        }

        function symbolGigi(hasil, size = '') {
            switch (hasil) {
                case 'Tumpatan':
                    return `<i class="ti ti-circle-filled" style="font-size:${size ? size : 35}px"></i>`
                    break;
                case 'Erupsi':
                    return `<i class="ti ti-arrows-horizontal" style="font-size:${size ? size : 35}px"></i>`
                    break;
                case 'Hilang':
                    return `<i class="ti ti-x" style="font-size:${size ? size : 35}px"></i>`
                    break;
                case 'Sisa Akar':
                    return `<i class="ti ti-letter-v" style="font-size:${size ? size : 35}px"></i>`;
                    break;
                case 'Karies':
                    return `<i class="ti ti-circle" style="font-size:${size ? size : 35}px"></i>`;
                    break;
                case 'Goyang':
                    return `<i class="ti ti-currency-euro" style="font-size:${size ? size : 35}px"></i>`;
                    break;

                default:
                    break;
            }
        }

        function setPanggil(no_rawat, element) {
            setStatusLayan(no_rawat, 'Berkas Diterima')
        }

        function setBelum(no_rawat, element) {
            setStatusLayan(no_rawat, 'Belum').done((response) => {
                if (element) {
                    $(element).removeClass('btn-purple').addClass('btn-primary').text('BELUM').attr('onclick', `setPanggil('${no_rawat}', this)`);
                }
            });
        }

        function syncProlanisSingle(event, noPeserta, noRawat) {
            if (event) {
                event.stopPropagation();
                event.preventDefault();
            }
            if (!noPeserta) return;

            const btn = $(event.currentTarget);
            const originalHtml = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm" role="status" style="width: 0.7rem; height: 0.7rem;"></span>');
            btn.css('pointer-events', 'none');

            $.get(`{{ url('/bridging/pcare/peserta') }}/${noPeserta}`)
                .done((res) => {
                    let isProlanis = false;
                    let isPrb = false;
                    let pstProl = null;
                    let pstPrb = null;

                    if (res && res.metaData && res.metaData.code == 200 && res.response) {
                        pstProl = res.response.pstProl;
                        pstPrb = res.response.pstPrb;
                        isProlanis = pstProl && pstProl !== '-' && pstProl !== '0';
                        isPrb = pstPrb && pstPrb !== '-' && pstPrb !== '0';

                        let newBadges = '';
                        if (isProlanis) {
                            const titleProl = typeof pstProl === 'string' && pstProl !== '1' ? ` (${pstProl})` : '';
                            newBadges += `<span class="badge bg-danger text-white ms-1" style="font-size: 0.65rem; padding: 2px 5px;" title="Peserta Prolanis${titleProl}">Prolanis</span>`;
                        }
                        if (isPrb) {
                            const titlePrb = typeof pstPrb === 'string' && pstPrb !== '1' ? ` (${pstPrb})` : '';
                            newBadges += `<span class="badge bg-orange text-white ms-1" style="font-size: 0.65rem; padding: 2px 5px;" title="Peserta PRB${titlePrb}">PRB</span>`;
                        }
                        if (!isProlanis && !isPrb) {
                            newBadges = `<span class="badge bg-secondary-lt text-secondary ms-1" style="font-size: 0.65rem; padding: 2px 5px;" title="Bukan peserta Prolanis / PRB">Non-Prolanis</span>`;
                        }

                        btn.replaceWith(newBadges);

                        let message = 'Status program BPJS berhasil diperbarui.';
                        if (isProlanis && isPrb) message = 'Pasien terdaftar sebagai peserta Prolanis & PRB!';
                        else if (isProlanis) message = 'Pasien terdaftar sebagai peserta Prolanis!';
                        else if (isPrb) message = 'Pasien terdaftar sebagai peserta PRB!';
                        else message = 'Pasien bukan peserta Prolanis atau PRB.';

                        if (typeof alertSuccessAjax === 'function') {
                            alertSuccessAjax(message);
                        }
                    } else {
                        btn.html(originalHtml).css('pointer-events', 'auto');
                        const errMsg = (res && res.metaData && res.metaData.message) ? res.metaData.message : 'Gagal cek data peserta ke BPJS.';
                        if (typeof alertErrorAjax === 'function') {
                            alertErrorAjax(errMsg);
                        }
                    }
                })
                .fail((xhr) => {
                    btn.html(originalHtml).css('pointer-events', 'auto');
                    if (typeof alertErrorAjax === 'function') {
                        alertErrorAjax('Gagal menghubungi WS BPJS');
                    }
                });
        }
        let activeErmNoRawat = null;

        function buildErmCategories(info) {
            const c = info.counts || {};
            const isIgd = /igd|ugd|gawat/i.test(info.nm_poli || '');

            const catRajal = {
                key: 'rajal',
                title: 'Asesmen Rawat Jalan (Umum)',
                icon: 'ti-stethoscope',
                colorClass: 'text-primary',
                items: [
                    { title: 'General Consent (Persetujuan Umum)', desc: 'Persetujuan umum perawatan & layanan', icon: 'ti-file-check', iconColor: 'text-blue', fn: 'bukaGeneralConsent', count: c.gc || 0 },
                    { title: 'Penilaian Awal Medis Umum', desc: 'Asesmen medis awal dokter', icon: 'ti-stethoscope', iconColor: 'text-teal', fn: 'penilaianMedisRalan', count: c.medisRalan || 0 },
                    { title: 'Penilaian Awal Keperawatan', desc: 'Skrining & pengkajian perawat', icon: 'ti-clipboard-check', iconColor: 'text-primary', fn: 'penilaianAwalKeperawatan', count: c.kepRalan || 0 },
                ]
            };

            const catIgd = {
                key: 'igd',
                title: 'Gawat Darurat (UGD / IGD)',
                icon: 'ti-ambulance',
                colorClass: 'text-danger',
                items: [
                    { title: 'Triase Pasien UGD (Klinik)', desc: 'Penilaian triase kegawatdaruratan', icon: 'ti-heartbeat', iconColor: 'text-danger', fn: 'openTriaseUgd', count: c.triaseUgd || 0 },
                    { title: 'Pengkajian Primer A-B-C-D-E', desc: 'Airway, Breathing, Circulation, Disability', icon: 'ti-emergency-bed', iconColor: 'text-danger', fn: 'openPengkajianPrimer', count: c.primer || 0 },
                    { title: 'Triase & Asesmen Medis IGD', desc: 'Rekam medis terpadu IGD', icon: 'ti-report-medical', iconColor: 'text-danger', fn: 'openRmIgd', count: c.rmIgd || 0 },
                ]
            };

            const catProsedur = {
                key: 'prosedur',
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
            };

            const catPemulangan = {
                key: 'pemulangan',
                title: 'Pemulangan & Rujukan',
                icon: 'ti-door-exit',
                colorClass: 'text-teal',
                items: [
                    { title: 'Perencanaan Pemulangan', desc: 'Discharge planning & edukasi pasien', icon: 'ti-door-exit', iconColor: 'text-teal', fn: 'bukaPerencanaanPemulangan', count: c.pp || 0 },
                    { title: 'Persetujuan / Penolakan Rujukan', desc: 'Dokumen persetujuan rujukan', icon: 'ti-file-certificate', iconColor: 'text-danger', fn: 'bukaPersetujuanRujukan', count: c.rujukan || 0 },
                ]
            };

            return isIgd
                ? [catIgd, catRajal, catProsedur, catPemulangan]
                : [catRajal, catProsedur, catPemulangan, catIgd];
        }

        function renderErmHub(filterText = '') {
            const info = ermRowDataMap[activeErmNoRawat];
            if (!info) return;

            const q = (filterText || '').toLowerCase().trim();
            const categories = buildErmCategories(info);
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

                    html += `<div class="col-md-6">
                        <div class="card card-sm erm-card-item ${cardClass} h-100" role="button" data-fn="${item.fn}">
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

            $('#ermHubContainer').html(html);
        }

        $(document).on('click', '.btn-open-erm-hub', function() {
            const noRawat = $(this).data('no-rawat');
            const info = ermRowDataMap[noRawat];
            if (!info) return;

            activeErmNoRawat = noRawat;
            $('#ermHubPatientInfo').text(`${info.nm_pasien} (${info.no_rkm_medis}) • ${info.no_rawat} • ${info.nm_poli}`);
            $('#searchErmMenu').val('');
            renderErmHub('');
            $('#modalErmMenuHub').modal('show');
        });

        $(document).on('input', '#searchErmMenu', function() {
            renderErmHub($(this).val());
        });

        $(document).on('click', '.erm-card-item', function() {
            const fnName = $(this).data('fn');
            const noRawat = activeErmNoRawat;
            $('#modalErmMenuHub').modal('hide');
            if (noRawat && fnName && typeof window[fnName] === 'function') {
                setTimeout(() => window[fnName](noRawat), 150);
            }
        });
    </script>
@endpush()

@push('style')
    <style>
        .erm-card-item {
            transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
            cursor: pointer;
        }
        .erm-card-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            border-color: #206bc4 !important;
        }
    </style>
@endpush

