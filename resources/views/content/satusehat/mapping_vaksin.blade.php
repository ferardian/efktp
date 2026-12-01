@extends('layout')

@section('body')
<div class="container-fluid">
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar bg-teal-lt text-teal rounded-circle" style="width: 38px; height: 38px;">
                        <i class="ti ti-vaccine fs-2"></i>
                    </div>
                    <div>
                        <h2 class="page-title mb-0">Mapping Vaksin (KFA) Satu Sehat</h2>
                        <div class="text-muted small">Pemetaan master obat/vaksin ke kode KFA (diawali 93xxxxxx), rute pemberian, dan satuan dosis SATU SEHAT</div>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <a href="{{ route('satusehat.immunization.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-send me-1"></i> Ke Pengiriman Imunisasi
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-primary btn-filter-map" data-status="all">Semua Vaksin</button>
                <button type="button" class="btn btn-outline-primary btn-filter-map" data-status="mapped">Sudah Mapping</button>
                <button type="button" class="btn btn-outline-primary btn-filter-map" data-status="unmapped">Belum Mapping</button>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <input type="text" class="form-control form-control-sm" id="searchMappingVaksin" placeholder="Cari kode/nama obat atau kode KFA..." style="width: 280px; height: 34px;">
                <button type="button" class="btn btn-primary btn-sm" style="height: 34px;" onclick="loadMappingVaksin()">
                    <i class="ti ti-search me-1"></i> Cari
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12px;">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Obat / Vaksin</th>
                            <th>Satuan</th>
                            <th>Kode KFA (93...)</th>
                            <th>Display Vaksin</th>
                            <th>Rute Pemberian</th>
                            <th>Dosis / Unit</th>
                            <th class="text-center" width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyMappingVaksin">
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Mapping Vaksin -->
<div class="modal modal-blur fade" id="modalMappingVaksin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-teal text-white">
                <h5 class="modal-title"><i class="ti ti-vaccine me-2"></i>Atur Mapping KFA Vaksin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formMappingVaksin">
                <div class="modal-body">
                    <input type="hidden" id="map_kode_brng" name="kode_brng">

                    <div class="alert alert-info py-2 small mb-3">
                        <i class="ti ti-info-circle me-1"></i>
                        Kode KFA Vaksin di SATU SEHAT wajib menggunakan kode produk/template KFA yang mengandung angka <strong>93</strong> (contoh: <code>93001281</code>).
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode Barang</label>
                            <input type="text" class="form-control form-control-sm bg-light" id="map_display_kode" readonly>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama Barang (SIMRS)</label>
                            <input type="text" class="form-control form-control-sm bg-light" id="map_display_nama" readonly>
                        </div>
                    </div>

                    <!-- Lookup Langsung ke KFA SATU SEHAT -->
                    <div class="border rounded p-2 mb-3 bg-light">
                        <label class="form-label small fw-bold mb-1">
                            <i class="ti ti-search me-1 text-primary"></i> Lookup Produk KFA SATU SEHAT
                        </label>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" class="form-control" id="kfaVaksinKeyword" placeholder="Ketik nama vaksin atau kode KFA (contoh: abrysvo, hepatitis, bcg)...">
                            <button type="button" class="btn btn-primary" id="btnCariKfaVaksin" onclick="searchKfaVaksin(1)">
                                <i class="ti ti-search me-1"></i> Cari KFA
                            </button>
                        </div>
                        <div class="table-responsive bg-white border rounded" style="max-height: 190px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0" style="font-size: 11px;">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th width="110">Kode KFA</th>
                                        <th>Nama Produk KFA</th>
                                        <th width="120">Sediaan</th>
                                        <th width="70" class="text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyKfaVaksin">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-2">Klik "Cari KFA" untuk mencari kode KFA resmi dari SATU SEHAT.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2 d-flex justify-content-end gap-1" id="kfaVaksinPagination"></div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Kode Vaksin (KFA 93...)</label>
                            <input type="text" class="form-control form-control-sm" id="map_vaksin_code" name="vaksin_code" placeholder="Contoh: 93001281" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold required">Display Vaksin (KFA)</label>
                            <input type="text" class="form-control form-control-sm" id="map_vaksin_display" name="vaksin_display" placeholder="Nama standar vaksin di KFA" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold required">System Vaksin</label>
                        <input type="text" class="form-control form-control-sm" id="map_vaksin_system" name="vaksin_system" value="http://sys-ids.kemkes.go.id/kfa" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-12 mb-1">
                            <label class="form-label small fw-bold">Preset Rute Pemberian:</label>
                            <div class="d-flex flex-wrap gap-1">
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="setRoutePreset('inj.intramuscular', 'Injection Intramuscular')">Intramuskular (IM)</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="setRoutePreset('inj.subcutaneous', 'Injection Subcutaneous')">Subkutan (SC)</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="setRoutePreset('inj.intradermal', 'Injection Intradermal')">Intradermal (ID)</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="setRoutePreset('oral', 'Oral')">Oral</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Route Code</label>
                            <input type="text" class="form-control form-control-sm" id="map_route_code" name="route_code" value="inj.intramuscular" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Route Display</label>
                            <input type="text" class="form-control form-control-sm" id="map_route_display" name="route_display" value="Injection Intramuscular" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Route System</label>
                            <input type="text" class="form-control form-control-sm" id="map_route_system" name="route_system" value="http://www.whocc.no/atc" required>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Dose Code (UCUM)</label>
                            <input type="text" class="form-control form-control-sm" id="map_dose_code" name="dose_quantity_code" value="ml" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold required">Dose Unit</label>
                            <input type="text" class="form-control form-control-sm" id="map_dose_unit" name="dose_quantity_unit" value="mL" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Dose System</label>
                            <input type="text" class="form-control form-control-sm" id="map_dose_system" name="dose_quantity_system" value="http://unitsofmeasure.org">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal" id="btnSimpanMappingVaksin">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Mapping
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    let currentStatusVaksin = 'all';
    let mappingVaksinCache = [];

    $(document).ready(function () {
        loadMappingVaksin();

        $('.btn-filter-map').on('click', function () {
            $('.btn-filter-map').removeClass('btn-primary').addClass('btn-outline-primary');
            $(this).removeClass('btn-outline-primary').addClass('btn-primary');
            currentStatusVaksin = $(this).data('status');
            loadMappingVaksin();
        });

        $('#searchMappingVaksin').on('keypress', function (e) {
            if (e.which === 13) loadMappingVaksin();
        });

        $('#kfaVaksinKeyword').on('keydown', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                searchKfaVaksin(1);
            }
        });

        $('#formMappingVaksin').on('submit', function (e) {
            e.preventDefault();
            const btn = $('#btnSimpanMappingVaksin');
            btn.prop('disabled', true);

            $.post('{{ route("satusehat.mapping.vaksin.save") }}', {
                _token: '{{ csrf_token() }}',
                kode_brng: $('#map_kode_brng').val(),
                vaksin_code: $('#map_vaksin_code').val(),
                vaksin_system: $('#map_vaksin_system').val(),
                vaksin_display: $('#map_vaksin_display').val(),
                route_code: $('#map_route_code').val(),
                route_system: $('#map_route_system').val(),
                route_display: $('#map_route_display').val(),
                dose_quantity_code: $('#map_dose_code').val(),
                dose_quantity_unit: $('#map_dose_unit').val(),
                dose_quantity_system: $('#map_dose_system').val(),
            }).done((res) => {
                $('#modalMappingVaksin').modal('hide');
                Swal.fire('Berhasil', res.message, 'success');
                loadMappingVaksin();
            }).fail((err) => {
                alertErrorAjax(err.responseJSON || { message: 'Gagal menyimpan mapping' });
            }).always(() => {
                btn.prop('disabled', false);
            });
        });
    });

    function setRoutePreset(code, display) {
        $('#map_route_code').val(code);
        $('#map_route_display').val(display);
    }

    function loadMappingVaksin() {
        $('#tbodyMappingVaksin').html('<tr><td colspan="8" class="text-center py-4 text-muted">Memuat data...</td></tr>');
        $.get('{{ route("satusehat.mapping.vaksin.data") }}', {
            status: currentStatusVaksin,
            search: $('#searchMappingVaksin').val()
        }).done((res) => {
            mappingVaksinCache = res.data || [];
            if (!mappingVaksinCache.length) {
                $('#tbodyMappingVaksin').html('<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data ditemukan.</td></tr>');
                return;
            }

            const html = mappingVaksinCache.map(item => {
                const isMapped = !!item.vaksin_code;
                return `
                    <tr>
                        <td class="font-monospace fw-semibold">${item.kode_brng}</td>
                        <td><strong>${item.nama_brng}</strong></td>
                        <td>${item.satuan}</td>
                        <td>${isMapped ? `<span class="badge bg-success-lt text-success">${item.vaksin_code}</span>` : '<span class="badge bg-warning-lt text-warning">Belum Mapping</span>'}</td>
                        <td>${item.vaksin_display || '-'}</td>
                        <td>${item.route_display ? `${item.route_display} <small class="text-muted">(${item.route_code})</small>` : '-'}</td>
                        <td>${item.dose_quantity_unit || '-'}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ${isMapped ? 'btn-outline-primary' : 'btn-teal'}" onclick="openModalMappingVaksin('${item.kode_brng}')">
                                <i class="ti ti-edit me-1"></i> ${isMapped ? 'Edit' : 'Map'}
                            </button>
                            ${isMapped ? `<button type="button" class="btn btn-sm btn-outline-danger ms-1" onclick="hapusMappingVaksin('${item.kode_brng}')" title="Hapus Mapping"><i class="ti ti-trash"></i></button>` : ''}
                        </td>
                    </tr>
                `;
            }).join('');

            $('#tbodyMappingVaksin').html(html);
        });
    }

    function openModalMappingVaksin(kodeBrng) {
        const item = mappingVaksinCache.find(x => x.kode_brng === kodeBrng);
        if (!item) return;

        $('#map_kode_brng').val(item.kode_brng);
        $('#map_display_kode').val(item.kode_brng);
        $('#map_display_nama').val(item.nama_brng);
        $('#map_vaksin_code').val(item.vaksin_code || '');
        $('#map_vaksin_display').val(item.vaksin_display || item.nama_brng);
        $('#map_vaksin_system').val(item.vaksin_system || 'http://sys-ids.kemkes.go.id/kfa');
        $('#map_route_code').val(item.route_code || 'inj.intramuscular');
        $('#map_route_display').val(item.route_display || 'Injection Intramuscular');
        $('#map_route_system').val(item.route_system || 'http://www.whocc.no/atc');
        $('#map_dose_code').val(item.dose_quantity_code || 'ml');
        $('#map_dose_unit').val(item.dose_quantity_unit || 'mL');
        $('#map_dose_system').val(item.dose_quantity_system || 'http://unitsofmeasure.org');

        $('#kfaVaksinKeyword').val(item.nama_brng || '');
        $('#tbodyKfaVaksin').html('<tr><td colspan="4" class="text-center text-muted py-2">Klik "Cari KFA" untuk mencari kode KFA resmi dari SATU SEHAT.</td></tr>');
        $('#kfaVaksinPagination').html('');

        $('#modalMappingVaksin').modal('show');
    }

    function searchKfaVaksin(page = 1) {
        const keyword = ($('#kfaVaksinKeyword').val() || '').trim();
        if (!keyword) return;

        const tbody = $('#tbodyKfaVaksin');
        tbody.html('<tr><td colspan="4" class="text-center py-2"><span class="spinner-border spinner-border-sm text-primary me-1"></span> Mencari di KFA...</td></tr>');

        $.get("{{ url('satusehat/medication/kfa') }}", { keyword: keyword, page: page, size: 20 })
            .done(function (response) {
                if (response.success && response.data && response.data.items) {
                    const items = response.data.items.data
                        ? response.data.items.data
                        : (Array.isArray(response.data.items) ? response.data.items : []);

                    if (!Array.isArray(items) || items.length === 0) {
                        tbody.html('<tr><td colspan="4" class="text-center text-warning py-2">Tidak ditemukan produk KFA dengan kata kunci tersebut.</td></tr>');
                        $('#kfaVaksinPagination').html('');
                        return;
                    }

                    const rowsHtml = items.map(item => {
                        const code = String(item.kfa_code || item.kfa_poa_code || '').trim();
                        const display = String(item.name || item.kfa_poa_display || '').trim();
                        const form = item.dosage_form ? item.dosage_form.name : '-';
                        const is93 = code.includes('93');
                        const safeCode = code.replace(/'/g, "\\'");
                        const safeDisplay = display.replace(/'/g, "\\'");

                        return `
                            <tr>
                                <td><span class="badge ${is93 ? 'bg-success-lt text-success' : 'bg-blue-lt text-blue'}">${code}</span></td>
                                <td><strong>${display}</strong><br><small class="text-muted">${item.manufacturer || ''}</small></td>
                                <td>${form}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-xs btn-primary" onclick="selectKfaVaksin('${safeCode}', '${safeDisplay}')">Pilih</button>
                                </td>
                            </tr>
                        `;
                    }).join('');

                    tbody.html(rowsHtml);

                    let pagin = '';
                    if (page > 1) {
                        pagin += `<button type="button" class="btn btn-xs btn-outline-secondary" onclick="searchKfaVaksin(${page - 1})">Sebelumnya</button>`;
                    }
                    if (items.length === 20) {
                        pagin += `<button type="button" class="btn btn-xs btn-outline-secondary" onclick="searchKfaVaksin(${page + 1})">Selanjutnya</button>`;
                    }
                    $('#kfaVaksinPagination').html(pagin);
                } else {
                    tbody.html('<tr><td colspan="4" class="text-center text-danger py-2">Gagal memuat data dari KFA.</td></tr>');
                }
            })
            .fail(function () {
                tbody.html('<tr><td colspan="4" class="text-center text-danger py-2">Terjadi kesalahan saat menghubungi API KFA.</td></tr>');
            });
    }

    function selectKfaVaksin(code, display) {
        $('#map_vaksin_code').val(code);
        $('#map_vaksin_display').val(display);
        $('#map_vaksin_system').val('http://sys-ids.kemkes.go.id/kfa');
    }

    function hapusMappingVaksin(kodeBrng) {
        Swal.fire({
            title: 'Hapus Mapping Vaksin?',
            text: `Mapping KFA untuk ${kodeBrng} akan dihapus.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d63939'
        }).then((res) => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: `{{ url('satusehat/mapping/vaksin') }}/${encodeURIComponent(kodeBrng)}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' }
            }).done((r) => {
                Swal.fire('Berhasil', r.message, 'success');
                loadMappingVaksin();
            });
        });
    }
</script>
@endpush

