<!-- Modal KFA Search & Direct Sync Medication -->
<div class="modal modal-blur fade" id="modalKfaSearch" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cari &amp; Mapping Obat ke KFA (Kemenkes)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <input type="hidden" id="kfa-local-kode-brng">
                        <label class="form-label mb-1">
                            Obat Lokal: <strong id="kfa-local-nama-brng" class="text-primary"></strong>
                            <small class="text-muted ms-1">(<span id="kfa-local-kode-label"></span>)</small>
                        </label>
                    </div>
                </div>
                <div class="row mb-3 g-2">
                    <div class="col-md-10 col-9">
                        <input type="text" class="form-control" id="kfaSearchKeyword"
                            placeholder="Ketik nama obat atau kode KFA lalu Enter..."
                            onkeyup="if(event.keyCode == 13) searchKfa(1)">
                    </div>
                    <div class="col-md-2 col-3">
                        <button type="button" class="btn btn-primary w-100" onclick="searchKfa(1)">
                            <i class="ti ti-search me-1"></i> Cari KFA
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-vcenter table-sm card-table table-hover">
                        <thead class="sticky-top bg-light">
                            <tr>
                                <th>Kode KFA</th>
                                <th>Nama KFA</th>
                                <th>Bentuk Sediaan</th>
                                <th class="text-center" style="width: 90px;">Pilih</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-kfa-results">
                            <tr><td colspan="4" class="text-center text-muted py-3">Ketik kata kunci untuk mencari.</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 text-center" id="kfa-pagination"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    window.onKfaMappingSaved = window.onKfaMappingSaved || null;
    let _kfaSearchResults = [];

    function openKfaModal(kodeBrng, namaBrng, onSavedCallback = null) {
        if (typeof onSavedCallback === 'function') {
            window.onKfaMappingSaved = onSavedCallback;
        }
        $('#kfa-local-kode-brng').val(kodeBrng);
        $('#kfa-local-kode-label').text(kodeBrng);
        $('#kfa-local-nama-brng').text(namaBrng);
        $('#kfaSearchKeyword').val(namaBrng);
        $('#tbody-kfa-results').html('<tr><td colspan="4" class="text-center text-muted py-3">Mencari di KFA...</td></tr>');
        $('#kfa-pagination').html('');
        $('#modalKfaSearch').modal('show');
        searchKfa(1);
    }

    function searchKfa(page) {
        const keyword = ($('#kfaSearchKeyword').val() || '').trim();
        if (!keyword) return;

        const container = $('#tbody-kfa-results');
        container.html('<tr><td colspan="4" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div> Mencari di KFA...</td></tr>');

        $.get("{{ url('satusehat/medication/kfa') }}", { keyword: keyword, page: page, size: 20 }, function(response) {
            if (response.success && response.data && response.data.items) {
                const items = response.data.items.data ? response.data.items.data : (Array.isArray(response.data.items) ? response.data.items : []);
                let html = '';

                if (!Array.isArray(items) || items.length === 0) {
                    _kfaSearchResults = [];
                    html = '<tr><td colspan="4" class="text-center text-warning py-3">Tidak ditemukan produk KFA dengan kata kunci tersebut.</td></tr>';
                } else {
                    _kfaSearchResults = items;
                    items.forEach((item, idx) => {
                        const code = item.kfa_code || item.kfa_poa_code || '';
                        const display = item.name || item.kfa_poa_display || '';
                        const form = item.dosage_form ? item.dosage_form.name : '-';

                        html += `
                            <tr>
                                <td><span class="badge bg-blue-lt font-monospace">${code}</span></td>
                                <td><strong>${display}</strong><br><small class="text-muted">${item.manufacturer || ''}</small></td>
                                <td>${form}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary" onclick="selectKfaItemByIndex(${idx})">Pilih</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                container.html(html);

                let kfaPagin = '';
                if (page > 1) {
                    kfaPagin += `<button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="searchKfa(${page - 1})">Sebelumnya</button>`;
                }
                if (items.length === 20) {
                    kfaPagin += `<button type="button" class="btn btn-sm btn-outline-secondary" onclick="searchKfa(${page + 1})">Selanjutnya</button>`;
                }
                $('#kfa-pagination').html(kfaPagin);
            } else {
                container.html('<tr><td colspan="4" class="text-center text-danger py-3">Gagal memuat data dari KFA.</td></tr>');
            }
        }).fail(function() {
            container.html('<tr><td colspan="4" class="text-center text-danger py-3">Terjadi kesalahan saat menghubungi API KFA.</td></tr>');
        });
    }

    function selectKfaItemByIndex(idx) {
        const item = _kfaSearchResults[idx];
        if (!item) return;
        const code = item.kfa_code || item.kfa_poa_code || '';
        const display = item.name || item.kfa_poa_display || '';
        selectKfaItem(code, display, item);
    }

    function selectKfaItem(code, display, rawItem) {
        const item = typeof rawItem === 'string' ? JSON.parse(rawItem) : rawItem;
        const localKode = $('#kfa-local-kode-brng').val();

        let numeratorCode = null;
        let numeratorSystem = null;
        let denominatorCode = null;
        let denominatorSystem = null;

        if (item.active_ingredients && item.active_ingredients.length > 0) {
            const ai = item.active_ingredients[0];
            if (ai.numerator && ai.numerator.code) {
                numeratorCode = ai.numerator.code;
                numeratorSystem = ai.numerator.system || 'http://unitsofmeasure.org';
            }
            if (ai.denominator && ai.denominator.code) {
                denominatorCode = ai.denominator.code;
                denominatorSystem = ai.denominator.system || 'http://unitsofmeasure.org';
            }
        }

        const payload = {
            _token: '{{ csrf_token() }}',
            kode_brng: localKode,
            obat_code: code,
            obat_system: 'http://sys-ids.kemkes.go.id/kfa',
            obat_display: display,
            form_code: item.dosage_form ? item.dosage_form.code : null,
            form_system: 'http://terminology.kemkes.go.id/CodeSystem/medication-form',
            form_display: item.dosage_form ? item.dosage_form.name : null,
            route_code: null,
            route_system: null,
            route_display: null,
            numerator_code: numeratorCode,
            numerator_system: numeratorSystem,
            denominator_code: denominatorCode,
            denominator_system: denominatorSystem
        };

        Swal.fire({
            title: 'Konfirmasi Mapping KFA',
            html: `Map obat lokal ke <strong>${display}</strong> (<code>${code}</code>)?`,
            icon: 'question',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: '<i class="ti ti-cloud-upload me-1"></i> Simpan &amp; Kirim Medication',
            denyButtonText: 'Simpan Mapping Saja',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2fb344',
            denyButtonColor: '#206bc4'
        }).then((result) => {
            if (!result.isConfirmed && !result.isDenied) return;
            const alsoSync = result.isConfirmed;

            Swal.fire({ title: 'Menyimpan mapping...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            $.post("{{ url('satusehat/medication/mapping') }}", payload, function(res) {
                if (!res.success) {
                    Swal.fire('Gagal', res.message || 'Gagal menyimpan mapping', 'error');
                    return;
                }

                if (!alsoSync) {
                    $('#modalKfaSearch').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false });
                    if (typeof window.onKfaMappingSaved === 'function') window.onKfaMappingSaved();
                    return;
                }

                Swal.fire({ title: 'Mengirim Medication ke SatuSehat...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                $.post("{{ url('satusehat/medication/sync') }}", {
                    _token: '{{ csrf_token() }}',
                    kode_brng: localKode
                }, function(syncRes) {
                    $('#modalKfaSearch').modal('hide');
                    if (syncRes.success) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Mapping KFA disimpan & Medication berhasil dikirim ke SatuSehat', timer: 1800, showConfirmButton: false });
                    } else {
                        Swal.fire('Mapping Tersimpan, Sync Gagal', syncRes.message || 'Gagal mengirim Medication ke SatuSehat', 'warning');
                    }
                    if (typeof window.onKfaMappingSaved === 'function') window.onKfaMappingSaved();
                }).fail(function(err) {
                    $('#modalKfaSearch').modal('hide');
                    const errMsg = err.responseJSON?.message || 'Gagal mengirim Medication ke SatuSehat';
                    Swal.fire('Mapping Tersimpan, Sync Gagal', errMsg, 'warning');
                    if (typeof window.onKfaMappingSaved === 'function') window.onKfaMappingSaved();
                });
            }).fail(function() {
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan mapping', 'error');
            });
        });
    }

    function syncSingleMedicationDirect(kodeBrng, onSavedCallback = null) {
        if (typeof onSavedCallback === 'function') {
            window.onKfaMappingSaved = onSavedCallback;
        }
        Swal.fire({ title: 'Mengirim Medication ke SatuSehat...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.post("{{ url('satusehat/medication/sync') }}", {
            _token: '{{ csrf_token() }}',
            kode_brng: kodeBrng
        }, function(res) {
            if (res.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1600, showConfirmButton: false });
                if (typeof window.onKfaMappingSaved === 'function') window.onKfaMappingSaved();
            } else {
                Swal.fire('Gagal', res.message || 'Gagal mengirim Medication', 'error');
            }
        }).fail(function(err) {
            const errMsg = err.responseJSON?.message || 'Terjadi kesalahan sistem saat mengirim Medication';
            Swal.fire('Error', errMsg, 'error');
        });
    }
</script>
@endpush
