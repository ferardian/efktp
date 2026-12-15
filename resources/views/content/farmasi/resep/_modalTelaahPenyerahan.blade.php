<div class="modal fade" id="modalTelaahPenyerahan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ti ti-clipboard-check me-1"></i> Telaah Resep, Telaah Obat &amp; Penyerahan
                    </h5>
                    <small class="text-white-50" id="telaahHeaderInfo">-</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="telaah_no_resep">

                {{-- Ringkasan Obat --}}
                <div class="card mb-3">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><i class="ti ti-pill me-1"></i> Daftar Obat dalam Resep</span>
                        <button type="button" id="btnPreviewFormPenyerahan" class="btn btn-sm btn-outline-info" onclick="openPreviewFormPenyerahan($('#telaah_no_resep').val())">
                            <i class="ti ti-printer me-1"></i> Preview / Cetak Form Penyerahan
                        </button>
                    </div>
                    <div class="table-responsive" style="max-height: 170px; overflow-y: auto;">
                        <table class="table table-sm table-bordered mb-0" id="tabelTelaahObatList">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Obat / Racikan</th>
                                    <th class="text-end" style="width: 90px;">Jumlah</th>
                                    <th>Aturan Pakai</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                {{-- Form Telaah Resep & Obat --}}
                <form id="formTelaahFarmasi">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary">Checklist Telaah Farmasi</span>
                        <button type="button" class="btn btn-sm btn-outline-success" id="btnTelaahCentangSemua">
                            <i class="ti ti-checks me-1"></i> Centang Semua "Ya"
                        </button>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="card h-100">
                                <div class="card-header py-2 bg-light">
                                    <span class="fw-semibold">A. Telaah Resep (8 Poin)</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Kriteria Telaah Resep</th>
                                                <th class="text-center" style="width: 110px;">Sesuai</th>
                                                <th style="width: 150px;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $telaahResepItems = [
                                                    ['field' => 'resep_identifikasi_pasien', 'ket' => 'resep_ket_identifikasi_pasien', 'label' => '1. Kejelasan Identitas Pasien'],
                                                    ['field' => 'resep_tepat_obat', 'ket' => 'resep_ket_tepat_obat', 'label' => '2. Tepat Obat'],
                                                    ['field' => 'resep_tepat_dosis', 'ket' => 'resep_ket_tepat_dosis', 'label' => '3. Tepat Dosis'],
                                                    ['field' => 'resep_tepat_cara_pemberian', 'ket' => 'resep_ket_tepat_cara_pemberian', 'label' => '4. Tepat Rute / Cara Pemberian'],
                                                    ['field' => 'resep_tepat_waktu_pemberian', 'ket' => 'resep_ket_tepat_waktu_pemberian', 'label' => '5. Tepat Waktu / Frekuensi'],
                                                    ['field' => 'resep_ada_tidak_duplikasi_obat', 'ket' => 'resep_ket_ada_tidak_duplikasi_obat', 'label' => '6. Tidak Ada Duplikasi Obat'],
                                                    ['field' => 'resep_interaksi_obat', 'ket' => 'resep_ket_interaksi_obat', 'label' => '7. Tidak Ada Interaksi Obat'],
                                                    ['field' => 'resep_kontra_indikasi_obat', 'ket' => 'resep_ket_kontra_indikasi_obat', 'label' => '8. Tidak Ada Kontraindikasi'],
                                                ];
                                            @endphp
                                            @foreach($telaahResepItems as $item)
                                                <tr>
                                                    <td>{{ $item['label'] }}</td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <input type="radio" class="btn-check telaah-radio-ya" name="{{ $item['field'] }}" id="{{ $item['field'] }}_ya" value="Ya" checked>
                                                            <label class="btn btn-outline-success" for="{{ $item['field'] }}_ya">Ya</label>
                                                            <input type="radio" class="btn-check" name="{{ $item['field'] }}" id="{{ $item['field'] }}_tidak" value="Tidak">
                                                            <label class="btn btn-outline-danger" for="{{ $item['field'] }}_tidak">Tidak</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control form-control-sm" name="{{ $item['ket'] }}" id="{{ $item['ket'] }}" maxlength="30" placeholder="-">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card h-100">
                                <div class="card-header py-2 bg-light">
                                    <span class="fw-semibold">B. Telaah Obat Sebelum Diserahkan (5 Benar)</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Kriteria Telaah Obat</th>
                                                <th class="text-center" style="width: 110px;">Sesuai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $telaahObatItems = [
                                                    ['field' => 'obat_tepat_pasien', 'label' => '1. Benar Pasien'],
                                                    ['field' => 'obat_tepat_obat', 'label' => '2. Benar Obat'],
                                                    ['field' => 'obat_tepat_dosis', 'label' => '3. Benar Dosis'],
                                                    ['field' => 'obat_tepat_cara_pemberian', 'label' => '4. Benar Cara Pemberian'],
                                                    ['field' => 'obat_tepat_waktu_pemberian', 'label' => '5. Benar Waktu Pemberian'],
                                                ];
                                            @endphp
                                            @foreach($telaahObatItems as $item)
                                                <tr>
                                                    <td>{{ $item['label'] }}</td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <input type="radio" class="btn-check telaah-radio-ya" name="{{ $item['field'] }}" id="{{ $item['field'] }}_ya" value="Ya" checked>
                                                            <label class="btn btn-outline-success" for="{{ $item['field'] }}_ya">Ya</label>
                                                            <input type="radio" class="btn-check" name="{{ $item['field'] }}" id="{{ $item['field'] }}_tidak" value="Tidak">
                                                            <label class="btn btn-outline-danger" for="{{ $item['field'] }}_tidak">Tidak</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-body py-2 mt-auto">
                                    <div class="alert alert-info py-2 px-3 small mb-0">
                                        Setelah disimpan, klik <strong>Preview / Cetak Form Penyerahan</strong> di atas untuk mencetak bukti penyerahan obat &amp; tanda tangan pasien.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2">
                <button type="button" id="btnFooterPreviewFormPenyerahan" class="btn btn-outline-info me-auto" onclick="openPreviewFormPenyerahan($('#telaah_no_resep').val())">
                    <i class="ti ti-printer me-1"></i> Preview / Cetak Form Penyerahan
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-outline-primary" id="btnSimpanTelaahOnly">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Telaah
                </button>
                <button type="button" class="btn btn-primary" id="btnSimpanTelaahSerahkan">
                    <i class="ti ti-send me-1"></i> Simpan &amp; Serahkan Obat
                </button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    function showModalTelaahPenyerahan(no_resep) {
        $('#telaah_no_resep').val(no_resep);
        $('#btnPreviewFormPenyerahan, #btnFooterPreviewFormPenyerahan').attr('href', `{{ url('/farmasi/resep/penyerahan/print') }}/${no_resep}`);
        $('#tabelTelaahObatList tbody').html('<tr><td colspan="4" class="text-center text-muted py-2">Memuat data...</td></tr>');
        $('#modalTelaahPenyerahan').modal('show');

        $.get(`{{ url('/farmasi/resep/telaah') }}/${no_resep}`).done((res) => {
            const resep = res.resep;
            const telaah = res.telaah;
            if (!resep) return;

            const pasien = resep.reg_periksa?.pasien;
            const poli = resep.reg_periksa?.poliklinik?.nm_poli || '-';
            const dokter = resep.dokter?.nm_dokter || resep.reg_periksa?.dokter?.nm_dokter || '-';
            $('#telaahHeaderInfo').text(`${resep.no_resep} • ${pasien?.nm_pasien || '-'} (${resep.reg_periksa?.no_rkm_medis || '-'}) • ${poli} • ${dokter}`);

            const sudahSerah = resep.jam_penyerahan && resep.jam_penyerahan !== '00:00:00';
            $('#btnSimpanTelaahSerahkan').toggleClass('d-none', !!sudahSerah);

            // Render obat
            const tbody = $('#tabelTelaahObatList tbody');
            tbody.empty();
            let no = 1;
            (resep.resep_dokter || []).forEach((rd) => {
                tbody.append(`<tr>
                    <td>${no++}</td>
                    <td>${rd.obat?.nama_brng || rd.kode_brng}</td>
                    <td class="text-end">${rd.jml} ${rd.obat?.satuan?.satuan || ''}</td>
                    <td>${rd.aturan_pakai || '-'}</td>
                </tr>`);
            });
            (resep.resep_racikan || []).forEach((rr) => {
                tbody.append(`<tr>
                    <td>${no++}</td>
                    <td><strong>${rr.nama_racik}</strong> <small class="text-muted">(${rr.metode?.nm_racik || 'Racikan'})</small></td>
                    <td class="text-end">${rr.jml_dr}</td>
                    <td>${rr.aturan_pakai || '-'}</td>
                </tr>`);
            });
            if (no === 1) {
                tbody.html('<tr><td colspan="4" class="text-center text-muted py-2">Tidak ada item obat</td></tr>');
            }

            // Reset & populate telaah form
            $('.telaah-radio-ya').prop('checked', true);
            $('#formTelaahFarmasi input[type="text"]').val('');

            if (telaah) {
                Object.keys(telaah).forEach((key) => {
                    const val = telaah[key];
                    if (val === 'Ya' || val === 'Tidak') {
                        $(`input[name="${key}"][value="${val}"]`).prop('checked', true);
                    } else if (key.startsWith('resep_ket_')) {
                        $(`#${key}`).val(val && val !== '-' ? val : '');
                    }
                });
            }
        });
    }

    $('#btnTelaahCentangSemua').on('click', function() {
        $('.telaah-radio-ya').prop('checked', true);
    });

    function submitTelaahFarmasi(selesaikanPenyerahan) {
        const noResep = $('#telaah_no_resep').val();
        if (!noResep) return;

        const formData = $('#formTelaahFarmasi').serializeArray();
        const payload = {
            _token: '{{ csrf_token() }}',
            no_resep: noResep,
            selesaikan_penyerahan: selesaikanPenyerahan ? 1 : 0
        };
        formData.forEach((item) => {
            payload[item.name] = item.value;
        });

        $.post(`{{ url('/farmasi/resep/telaah') }}`, payload).done((res) => {
            toast(res.message || 'Berhasil disimpan');
            if (typeof setBtnValidasiTelaahState === 'function' && $('#val_no_resep').val() === noResep) {
                setBtnValidasiTelaahState(true);
            }
            if (selesaikanPenyerahan) {
                localStorage.removeItem('no_resep');
                localStorage.removeItem('nm_pasien');
                localStorage.setItem('panggil', 'done');
                $('#btnSimpanTelaahSerahkan').addClass('d-none');
            }
            reloadActiveTable();
        }).fail((xhr) => {
            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan telaah', 'error');
        });
    }

    $('#btnSimpanTelaahOnly').on('click', () => submitTelaahFarmasi(false));
    $('#btnSimpanTelaahSerahkan').on('click', () => submitTelaahFarmasi(true));

    let previewFormNoResep = '';
    let previewFormModel = 'gabung';

    function openPreviewFormPenyerahan(no_resep, model = null) {
        if (!no_resep) return;
        previewFormNoResep = no_resep;
        if (model) previewFormModel = model;

        const baseUrl = `{{ url('/farmasi/resep/penyerahan/print') }}/${encodeURIComponent(no_resep)}`;
        const url = previewFormModel === 'pisah' ? `${baseUrl}?model=pisah&embed=1` : `${baseUrl}?embed=1`;

        $('#previewFormNoResepLabel').text(no_resep);
        $('#btnPreviewModelGabung')
            .toggleClass('btn-primary text-white', previewFormModel === 'gabung')
            .toggleClass('btn-outline-secondary', previewFormModel !== 'gabung');
        $('#btnPreviewModelPisah')
            .toggleClass('btn-primary text-white', previewFormModel === 'pisah')
            .toggleClass('btn-outline-secondary', previewFormModel !== 'pisah');

        $('#iframePreviewFormPenyerahan').attr('src', url);
        $('#modalPreviewFormPenyerahan').modal('show');
    }

    function printIframeFormPenyerahan() {
        const iframe = document.getElementById('iframePreviewFormPenyerahan');
        if (iframe && iframe.contentWindow) {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }
    }
</script>

{{-- MODAL IN-PAGE PREVIEW FORM PENYERAHAN OBAT --}}
<div class="modal fade" id="modalPreviewFormPenyerahan" tabindex="-1" style="z-index: 1065;" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 960px;">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-light py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-file-text text-primary" style="font-size: 1.2rem;"></i>
                    <h5 class="modal-title mb-0">Preview Form Penyerahan &amp; Telaah — <span id="previewFormNoResepLabel" class="text-primary">-</span></h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-primary text-white" id="btnPreviewModelGabung" onclick="openPreviewFormPenyerahan(previewFormNoResep, 'gabung')">
                            Model 1: Gabung (1 Hal)
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnPreviewModelPisah" onclick="openPreviewFormPenyerahan(previewFormNoResep, 'pisah')">
                            Model 2: Terpisah (2 Hal)
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-success" onclick="printIframeFormPenyerahan()">
                        <i class="ti ti-printer me-1"></i> Cetak / PDF
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-secondary-lt" style="height: 78vh;">
                <iframe id="iframePreviewFormPenyerahan" src="about:blank" style="width: 100%; height: 100%; border: none; background: #fff;"></iframe>
            </div>
        </div>
    </div>
</div>
@endpush
