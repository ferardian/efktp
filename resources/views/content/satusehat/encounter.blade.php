@extends('layout')

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Satu Sehat Encounter
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <div class="row g-2 align-items-center w-100">
                        <div class="col-md-2">
                            <input type="date" class="form-control" id="start-date" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="form-control" id="end-date" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="search" placeholder="Cari No.Rawat / Nama Pasien...">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" id="btn-cari">
                                <i class="ti ti-search me-1"></i> Cari
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success w-100" id="btn-sync-all" onclick="syncAllEncounters()" disabled>
                                <i class="ti ti-cloud-upload me-1"></i> Sync All
                            </button>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table" id="tableEncounter">
                        <thead>
                            <tr>
                                <th>No.Rawat</th>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                                <th>Unit/Poli</th>
                                <th>ID Encounter</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-encounter">
                            <tr>
                                <td colspan="8" class="text-center">Silakan klik cari untuk memuat data</td>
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
        let encounterDataCache = [];

        $(document).ready(function() {
            $('#btn-cari').on('click', function() {
                loadEncounterData();
            });

            $('#search').on('keypress', function(e) {
                if (e.which == 13) loadEncounterData();
            });
        });

        function loadEncounterData() {
            const startDate = $('#start-date').val();
            const endDate = $('#end-date').val();
            const search = $('#search').val();

            $('#tbody-encounter').html('<tr><td colspan="8" class="text-center">Memuat data...</td></tr>');

            $.get("{{ url('satusehat/encounter/data') }}", {
                start_date: startDate,
                end_date: endDate,
                search: search
            }, function(response) {
                if (response.status) {
                    encounterDataCache = response.data || [];
                    $('#btn-sync-all').prop('disabled', encounterDataCache.length === 0);

                    let html = '';
                    if (encounterDataCache.length === 0) {
                        html = '<tr><td colspan="8" class="text-center">Data tidak ditemukan</td></tr>';
                    } else {
                        encounterDataCache.forEach(item => {
                            const badge = item.id_encounter 
                                ? '<span class="badge bg-success">Terkirim</span>' 
                                : '<span class="badge bg-warning">Belum Terkirim</span>';
                            
                            const btnSync = `<button class="btn btn-sm btn-outline-primary" onclick="syncEncounter('${item.no_rawat}')">
                                <i class="ti ti-refresh me-1"></i> Sync
                            </button>`;

                            html += `
                                <tr>
                                    <td>${item.no_rawat}</td>
                                    <td>${item.tgl_registrasi} ${item.jam_reg}</td>
                                    <td>
                                        <strong>${item.nm_pasien}</strong><br>
                                        <small class="text-muted">NIK: ${item.ktp_pasien || '-'}</small>
                                    </td>
                                    <td>
                                        ${item.nama_dokter}<br>
                                        <small class="text-muted">NIK: ${item.ktp_dokter || '-'}</small>
                                    </td>
                                    <td>
                                        ${item.nm_poli}<br>
                                        <small class="text-muted">Loc: ${item.id_lokasi_satusehat || '-'}</small>
                                    </td>
                                    <td>${item.id_encounter || '-'}</td>
                                    <td>${badge}</td>
                                    <td>${btnSync}</td>
                                </tr>
                            `;
                        });
                    }
                    $('#tbody-encounter').html(html);
                }
            });
        }

        function syncEncounter(noRawat) {
            Swal.fire({
                title: 'Sync Encounter?',
                text: "Kirim data kunjungan ini ke Satu Sehat",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Kirim!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.post("{{ url('satusehat/encounter/sync') }}", {
                        _token: "{{ csrf_token() }}",
                        no_rawat: noRawat
                    }).then(response => {
                        if (!response.status) {
                            throw new Error(response.message || 'Gagal sinkronisasi');
                        }
                        return response;
                    }).catch(error => {
                        Swal.showValidationMessage(`Error: ${error.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Data Encounter telah disinkronkan.', 'success');
                    loadEncounterData();
                }
            });
        }

        async function syncAllEncounters() {
            if (!encounterDataCache.length) {
                Swal.fire('Info', 'Tidak ada data yang ditampilkan untuk di-sync.', 'info');
                return;
            }

            const belumTerkirim = encounterDataCache.filter(item => !item.id_encounter);
            const totalAll = encounterDataCache.length;

            const confirmRes = await Swal.fire({
                title: 'Sync All Encounter?',
                html: `
                    <div class="text-start small">
                        <p class="mb-2">Data tampil: <strong>${totalAll}</strong> &bull; Belum terkirim: <strong class="text-warning">${belumTerkirim.length}</strong></p>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="chkOnlyUnsynced" ${belumTerkirim.length > 0 ? 'checked' : ''}>
                            <label class="form-check-label" for="chkOnlyUnsynced">
                                Hanya sync yang <strong>Belum Terkirim</strong> (${belumTerkirim.length} data)
                            </label>
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Mulai Sync',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    return document.getElementById('chkOnlyUnsynced')?.checked ?? false;
                }
            });

            if (!confirmRes.isConfirmed) return;

            const onlyUnsynced = confirmRes.value;
            const targets = onlyUnsynced ? belumTerkirim : encounterDataCache;

            if (!targets.length) {
                Swal.fire('Info', 'Semua data yang tampil sudah terkirim ke Satu Sehat.', 'info');
                return;
            }

            let successCount = 0;
            let failCount = 0;
            const errors = [];

            Swal.fire({
                title: 'Menyinkronkan Encounter...',
                html: `<div id="syncAllProgressText">Memproses 0 / ${targets.length}</div>
                       <div class="progress mt-2" style="height: 10px;">
                           <div id="syncAllProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%"></div>
                       </div>`,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false
            });

            for (let i = 0; i < targets.length; i++) {
                const item = targets[i];
                const pct = Math.round(((i + 1) / targets.length) * 100);
                $('#syncAllProgressText').text(`Memproses ${i + 1} / ${targets.length} (${item.no_rawat})`);
                $('#syncAllProgressBar').css('width', `${pct}%`);

                try {
                    const res = await $.post("{{ url('satusehat/encounter/sync') }}", {
                        _token: "{{ csrf_token() }}",
                        no_rawat: item.no_rawat
                    });
                    if (res && res.status) {
                        successCount++;
                    } else {
                        failCount++;
                        errors.push(`${item.no_rawat}: ${res?.message || 'Gagal'}`);
                    }
                } catch (err) {
                    failCount++;
                    const msg = err?.responseJSON?.message || err?.statusText || 'Error';
                    errors.push(`${item.no_rawat}: ${msg}`);
                }
            }

            const errHtml = errors.length
                ? `<div class="text-start small text-danger mt-2" style="max-height:140px;overflow:auto;">${errors.slice(0, 10).join('<br>')}${errors.length > 10 ? '<br>...' : ''}</div>`
                : '';

            await Swal.fire({
                title: 'Sync All Selesai',
                html: `Berhasil: <strong class="text-success">${successCount}</strong> &bull; Gagal: <strong class="text-danger">${failCount}</strong>${errHtml}`,
                icon: failCount === 0 ? 'success' : 'warning'
            });

            loadEncounterData();
        }
    </script>
@endpush
