@extends('layout')

@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Satu Sehat - Condition (Diagnosa)</h4>
                        <div class="d-flex gap-2">
                            <input type="date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}">
                            <input type="date" id="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                            <button class="btn btn-primary" id="btn-filter">Filter</button>
                            <button type="button" class="btn btn-success text-nowrap" id="btn-sync-all-condition" disabled>
                                <i class="ti ti-cloud-upload me-1"></i> Sync All
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="table-condition">
                                <thead>
                                    <tr>
                                        <th>No. Rawat</th>
                                        <th>Tgl. Registrasi</th>
                                        <th>Pasien</th>
                                        <th>Kode Penyakit</th>
                                        <th>Nama Penyakit</th>
                                        <th>Status Diagnosa</th>
                                        <th>ID Encounter</th>
                                        <th>ID Condition</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let conditionDataCache = [];

            function loadData() {
                const startDate = $('#start_date').val();
                const endDate = $('#end_date').val();

                $.ajax({
                    url: '{{ url("satusehat/condition/data") }}',
                    type: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate
                    },
                    success: function(response) {
                        if (response.status) {
                            conditionDataCache = response.data || [];
                            const hasEligible = conditionDataCache.some(item => !!item.id_encounter);
                            $('#btn-sync-all-condition').prop('disabled', !hasEligible);

                            let html = '';
                            conditionDataCache.forEach(item => {
                                html += `
                                    <tr>
                                        <td>${item.no_rawat}</td>
                                        <td>${item.tgl_registrasi}</td>
                                        <td>
                                            ${item.nm_pasien}<br>
                                            <small class="text-muted">${item.ktp_pasien || '-'}</small>
                                        </td>
                                        <td>${item.kd_penyakit}</td>
                                        <td>${item.nm_penyakit}</td>
                                        <td>${item.status_diagnosa}</td>
                                        <td>
                                            ${item.id_encounter ? `<span class="badge bg-success">${item.id_encounter}</span>` : '<span class="badge bg-danger">Belum Sync</span>'}
                                        </td>
                                        <td>
                                            ${item.id_condition ? `<span class="badge bg-success">${item.id_condition}</span>` : '<span class="badge bg-danger">Belum Sync</span>'}
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info btn-sync" 
                                                data-no-rawat="${item.no_rawat}"
                                                data-kd-penyakit="${item.kd_penyakit}"
                                                data-status-diagnosa="${item.status_diagnosa}"
                                                ${!item.id_encounter ? 'disabled' : ''}>
                                                <i class="fas fa-sync"></i> Sync
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            });
                            $('#table-condition tbody').html(html);
                        }
                    }
                });
            }

            loadData();

            $('#btn-filter').on('click', function() {
                loadData();
            });

            $(document).on('click', '.btn-sync', function() {
                const btn = $(this);
                const noRawat = btn.data('no-rawat');
                const kdPenyakit = btn.data('kd-penyakit');
                const statusDiagnosa = btn.data('status-diagnosa');

                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                $.ajax({
                    url: '{{ url("satusehat/condition/sync") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        no_rawat: noRawat,
                        kd_penyakit: kdPenyakit,
                        status: statusDiagnosa
                    },
                    success: function(response) {
                        if (response.status) {
                            Swal.fire('Sukses', response.message, 'success');
                            loadData();
                        } else {
                            Swal.fire('Eror', response.message, 'error');
                            btn.prop('disabled', false).html('<i class="fas fa-sync"></i> Sync');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Eror', 'Terjadi kesalahan pada server', 'error');
                        btn.prop('disabled', false).html('<i class="fas fa-sync"></i> Sync');
                    }
                });
            });

            $('#btn-sync-all-condition').on('click', async function() {
                const eligible = conditionDataCache.filter(item => !!item.id_encounter);
                if (!eligible.length) {
                    Swal.fire('Info', 'Tidak ada data yang memiliki ID Encounter untuk di-sync.', 'info');
                    return;
                }

                const belumSync = eligible.filter(item => !item.id_condition);

                const confirmRes = await Swal.fire({
                    title: 'Sync All Condition?',
                    html: `
                        <div class="text-start small">
                            <p class="mb-2">Siap sync (memiliki ID Encounter): <strong>${eligible.length}</strong> &bull; Belum sync: <strong class="text-warning">${belumSync.length}</strong></p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="chkOnlyUnsyncedCond" ${belumSync.length > 0 ? 'checked' : ''}>
                                <label class="form-check-label" for="chkOnlyUnsyncedCond">
                                    Hanya sync yang <strong>Belum Sync</strong> (${belumSync.length} data)
                                </label>
                            </div>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Mulai Sync',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        return document.getElementById('chkOnlyUnsyncedCond')?.checked ?? false;
                    }
                });

                if (!confirmRes.isConfirmed) return;

                const onlyUnsynced = confirmRes.value;
                const targets = onlyUnsynced ? belumSync : eligible;

                if (!targets.length) {
                    Swal.fire('Info', 'Semua data yang siap sync sudah terkirim ke Satu Sehat.', 'info');
                    return;
                }

                let successCount = 0;
                let failCount = 0;
                const errors = [];

                Swal.fire({
                    title: 'Menyinkronkan Condition...',
                    html: `<div id="syncAllCondText">Memproses 0 / ${targets.length}</div>
                           <div class="progress mt-2" style="height: 10px;">
                               <div id="syncAllCondBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%"></div>
                           </div>`,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });

                for (let i = 0; i < targets.length; i++) {
                    const item = targets[i];
                    const pct = Math.round(((i + 1) / targets.length) * 100);
                    $('#syncAllCondText').text(`Memproses ${i + 1} / ${targets.length} (${item.no_rawat} - ${item.kd_penyakit})`);
                    $('#syncAllCondBar').css('width', `${pct}%`);

                    try {
                        const res = await $.post('{{ url("satusehat/condition/sync") }}', {
                            _token: '{{ csrf_token() }}',
                            no_rawat: item.no_rawat,
                            kd_penyakit: item.kd_penyakit,
                            status: item.status_diagnosa
                        });
                        if (res && res.status) {
                            successCount++;
                        } else {
                            failCount++;
                            errors.push(`${item.no_rawat} (${item.kd_penyakit}): ${res?.message || 'Gagal'}`);
                        }
                    } catch (err) {
                        failCount++;
                        const msg = err?.responseJSON?.message || err?.statusText || 'Error';
                        errors.push(`${item.no_rawat} (${item.kd_penyakit}): ${msg}`);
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

                loadData();
            });
        });
    </script>
@endpush
