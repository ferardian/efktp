<div class="modal fade" id="modalGeneralConsent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <div>
                    <h5 class="modal-title text-white mb-0">
                        <i class="ti ti-file-check me-1"></i> General Consent (Persetujuan Umum)
                    </h5>
                    <small class="text-white-50" id="gcHeaderInfo">-</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Daftar Surat yang Sudah Ada --}}
                <div class="card mb-3">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <span class="fw-semibold"><i class="ti ti-list me-1"></i> Riwayat General Consent Kunjungan Ini</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnGcNew">
                            <i class="ti ti-plus me-1"></i> Buat Baru
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0" id="tabelGcList">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tanggal</th>
                                    <th>Pembuat Pernyataan</th>
                                    <th>Hubungan</th>
                                    <th>Pengobatan Kepada</th>
                                    <th>TTD</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="7" class="text-center text-muted py-2">Belum ada General Consent</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Form Input / Edit --}}
                <form id="formGeneralConsent">
                    <input type="hidden" name="no_surat" id="gc_no_surat">
                    <input type="hidden" name="no_rawat" id="gc_no_rawat">

                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="card h-100">
                                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Identitas Pembuat Pernyataan / Penanggung Jawab</span>
                                    <button type="button" class="btn btn-sm btn-outline-teal" id="btnGcCopyPasien">
                                        <i class="ti ti-user-check me-1"></i> Sama dengan Pasien
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label required">Tanggal</label>
                                            <input type="date" class="form-control form-control-sm" name="tanggal" id="gc_tanggal" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label required">Pengobatan Kepada</label>
                                            <select class="form-select form-select-sm" name="pengobatan_kepada" id="gc_pengobatan_kepada" required>
                                                <option value="Diri Sendiri">Diri Sendiri</option>
                                                <option value="Anak">Anak</option>
                                                <option value="Suami">Suami</option>
                                                <option value="Istri">Istri</option>
                                                <option value="Ayah">Ayah</option>
                                                <option value="Ibu">Ibu</option>
                                                <option value="Orang Tua">Orang Tua</option>
                                                <option value="Saudara">Saudara</option>
                                                <option value="Kakak">Kakak</option>
                                                <option value="Adik">Adik</option>
                                                <option value="Keponakan">Keponakan</option>
                                                <option value="-">-</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label required">Bertindak Atas</label>
                                            <select class="form-select form-select-sm" name="bertindak_atas" id="gc_bertindak_atas" required>
                                                <option value="Diri Sendiri">Diri Sendiri</option>
                                                <option value="Anak">Anak</option>
                                                <option value="Suami">Suami</option>
                                                <option value="Istri">Istri</option>
                                                <option value="Ayah">Ayah</option>
                                                <option value="Saudara">Saudara</option>
                                                <option value="Kakak">Kakak</option>
                                                <option value="Adik">Adik</option>
                                                <option value="Keponakan">Keponakan</option>
                                                <option value="Cucu">Cucu</option>
                                                <option value="Kakek">Kakek</option>
                                                <option value="Nenek">Nenek</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">Nama Pembuat Pernyataan</label>
                                            <input type="text" class="form-control form-control-sm" name="nama_pj" id="gc_nama_pj" maxlength="50" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label required">Umur</label>
                                            <input type="text" class="form-control form-control-sm" name="umur_pj" id="gc_umur_pj" maxlength="7" placeholder="mis. 30 Th" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label required">Jenis Kelamin</label>
                                            <select class="form-select form-select-sm" name="jkpj" id="gc_jkpj" required>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">No. KTP / Identitas</label>
                                            <input type="text" class="form-control form-control-sm" name="no_ktppj" id="gc_no_ktppj" maxlength="20" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">No. Telepon / HP</label>
                                            <input type="text" class="form-control form-control-sm" name="no_telp" id="gc_no_telp" maxlength="30" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Nilai-Nilai Kepercayaan / Keyakinan Khusus</label>
                                            <input type="text" class="form-control form-control-sm" name="nilai_kepercayaan" id="gc_nilai_kepercayaan" maxlength="50" value="-" placeholder="Isi '-' jika tidak ada">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card h-100">
                                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Tanda Tangan Pembuat Pernyataan</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnGcClearTtd">
                                        <i class="ti ti-eraser me-1"></i> Ulangi TTD
                                    </button>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="border rounded bg-white position-relative mb-2" style="height: 170px;">
                                        <canvas id="canvasGcTtd" style="width: 100%; height: 100%; touch-action: none; cursor: crosshair;"></canvas>
                                    </div>
                                    <div id="gcExistingTtdWrap" class="d-none small text-success mb-2">
                                        <i class="ti ti-check"></i> Tanda tangan tersimpan: <a href="#" target="_blank" id="gcExistingTtdLink">Lihat</a>
                                    </div>
                                    <div class="alert alert-info py-2 px-3 small mb-0 mt-auto">
                                        <strong>Ringkasan Persetujuan:</strong>
                                        <ul class="ps-3 mb-0 mt-1">
                                            <li>Persetujuan perawatan &amp; pengobatan umum.</li>
                                            <li>Pelepasan informasi medis untuk penjaminan/rujukan.</li>
                                            <li>Kerahasiaan informasi &amp; tata tertib fasilitas kesehatan.</li>
                                            <li>Kewajiban pembiayaan layanan sesuai ketentuan.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="btnGcSimpan">
                    <i class="ti ti-device-floppy me-1"></i> Simpan General Consent
                </button>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    (function() {
        let gcRegPeriksa = null;
        let gcHasDrawn = false;
        let gcDrawing = false;
        const gcCanvas = document.getElementById('canvasGcTtd');
        const gcCtx = gcCanvas ? gcCanvas.getContext('2d') : null;

        function resizeGcCanvas() {
            if (!gcCanvas) return;
            const rect = gcCanvas.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                gcCanvas.width = rect.width;
                gcCanvas.height = rect.height;
                gcCtx.lineWidth = 2;
                gcCtx.lineCap = 'round';
                gcCtx.strokeStyle = '#111827';
            }
        }

        function clearGcCanvas() {
            if (!gcCanvas || !gcCtx) return;
            gcCtx.clearRect(0, 0, gcCanvas.width, gcCanvas.height);
            gcHasDrawn = false;
        }

        function getGcPos(e) {
            const rect = gcCanvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }

        if (gcCanvas && gcCtx) {
            const startDraw = (e) => {
                gcDrawing = true;
                gcHasDrawn = true;
                const pos = getGcPos(e);
                gcCtx.beginPath();
                gcCtx.moveTo(pos.x, pos.y);
                e.preventDefault();
            };
            const moveDraw = (e) => {
                if (!gcDrawing) return;
                const pos = getGcPos(e);
                gcCtx.lineTo(pos.x, pos.y);
                gcCtx.stroke();
                e.preventDefault();
            };
            const stopDraw = () => { gcDrawing = false; };

            gcCanvas.addEventListener('mousedown', startDraw);
            gcCanvas.addEventListener('mousemove', moveDraw);
            window.addEventListener('mouseup', stopDraw);
            gcCanvas.addEventListener('touchstart', startDraw, { passive: false });
            gcCanvas.addEventListener('touchmove', moveDraw, { passive: false });
            window.addEventListener('touchend', stopDraw);
        }

        $('#modalGeneralConsent').on('shown.bs.modal', function() {
            resizeGcCanvas();
        });

        $('#btnGcClearTtd').on('click', clearGcCanvas);

        function resetGcForm() {
            $('#gc_no_surat').val('');
            $('#gc_tanggal').val(new Date().toISOString().slice(0, 10));
            $('#gc_pengobatan_kepada').val('Diri Sendiri');
            $('#gc_bertindak_atas').val('Diri Sendiri');
            $('#gc_nama_pj').val('');
            $('#gc_umur_pj').val('');
            $('#gc_jkpj').val('L');
            $('#gc_no_ktppj').val('');
            $('#gc_no_telp').val('');
            $('#gc_nilai_kepercayaan').val('-');
            $('#gcExistingTtdWrap').addClass('d-none');
            clearGcCanvas();
        }

        function fillGcFromPasien() {
            if (!gcRegPeriksa || !gcRegPeriksa.pasien) return;
            const p = gcRegPeriksa.pasien;
            $('#gc_pengobatan_kepada').val('Diri Sendiri');
            $('#gc_bertindak_atas').val('Diri Sendiri');
            $('#gc_nama_pj').val(p.nm_pasien || '');
            $('#gc_umur_pj').val((gcRegPeriksa.umurdaftar ? `${gcRegPeriksa.umurdaftar} ${gcRegPeriksa.sttsumur || 'Th'}` : (p.umur || '-')).substring(0, 7));
            $('#gc_jkpj').val(p.jk === 'P' ? 'P' : 'L');
            $('#gc_no_ktppj').val(p.no_ktp || '-');
            $('#gc_no_telp').val(p.no_tlp || '-');
        }

        $('#btnGcCopyPasien').on('click', fillGcFromPasien);
        $('#btnGcNew').on('click', function() {
            resetGcForm();
            fillGcFromPasien();
        });

        function loadGcList(noRawat) {
            const tbody = $('#tabelGcList tbody');
            tbody.html('<tr><td colspan="7" class="text-center text-muted py-2">Memuat data...</td></tr>');
            $.get(`{{ url('/erm/general-consent/list') }}/${encodeURIComponent(noRawat)}`).done((res) => {
                gcRegPeriksa = res.reg_periksa || null;
                if (gcRegPeriksa && gcRegPeriksa.pasien) {
                    $('#gcHeaderInfo').text(`${gcRegPeriksa.pasien.nm_pasien} (${gcRegPeriksa.no_rkm_medis}) • ${gcRegPeriksa.no_rawat}`);
                } else {
                    $('#gcHeaderInfo').text(noRawat);
                }

                const rows = res.data || [];
                tbody.empty();
                if (!rows.length) {
                    tbody.html('<tr><td colspan="7" class="text-center text-muted py-2">Belum ada General Consent</td></tr>');
                    fillGcFromPasien();
                    return;
                }

                rows.forEach((item) => {
                    const hasTtd = item.bukti && item.bukti.photo;
                    tbody.append(`<tr>
                        <td class="fw-semibold">${item.no_surat}</td>
                        <td>${item.tanggal}</td>
                        <td>${$('<div>').text(item.nama_pj).html()}</td>
                        <td>${item.bertindak_atas}</td>
                        <td>${item.pengobatan_kepada}</td>
                        <td>${hasTtd ? '<span class="badge bg-success-lt text-success">Ada TTD</span>' : '<span class="badge bg-secondary-lt">Belum</span>'}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-gc-edit" data-no="${item.no_surat}" title="Edit"><i class="ti ti-pencil"></i></button>
                            <a href="{{ url('/erm/general-consent/print') }}/${item.no_surat}" target="_blank" class="btn btn-sm btn-outline-info" title="Cetak"><i class="ti ti-printer"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-gc-delete" data-no="${item.no_surat}" title="Hapus"><i class="ti ti-trash"></i></button>
                        </td>
                    </tr>`);
                });
            });
        }

        window.bukaGeneralConsent = function(no_rawat) {
            resetGcForm();
            $('#gc_no_rawat').val(no_rawat);
            $('#modalGeneralConsent').modal('show');
            loadGcList(no_rawat);
        };

        $(document).on('click', '.btn-gc-edit', function() {
            const noSurat = $(this).data('no');
            $.get(`{{ url('/erm/general-consent/show') }}/${noSurat}`).done((res) => {
                const d = res.data;
                if (!d) return;
                $('#gc_no_surat').val(d.no_surat);
                $('#gc_no_rawat').val(d.no_rawat);
                $('#gc_tanggal').val(d.tanggal);
                $('#gc_pengobatan_kepada').val(d.pengobatan_kepada);
                $('#gc_bertindak_atas').val(d.bertindak_atas);
                $('#gc_nama_pj').val(d.nama_pj);
                $('#gc_umur_pj').val(d.umur_pj);
                $('#gc_jkpj').val(d.jkpj);
                $('#gc_no_ktppj').val(d.no_ktppj);
                $('#gc_no_telp').val(d.no_telp);
                $('#gc_nilai_kepercayaan').val(d.nilai_kepercayaan || '-');
                clearGcCanvas();
                if (d.bukti && d.bukti.photo) {
                    $('#gcExistingTtdWrap').removeClass('d-none');
                    $('#gcExistingTtdLink').attr('href', `{{ asset('') }}${d.bukti.photo}`);
                } else {
                    $('#gcExistingTtdWrap').addClass('d-none');
                }
            });
        });

        $(document).on('click', '.btn-gc-delete', function() {
            const noSurat = $(this).data('no');
            Swal.fire({
                title: 'Hapus General Consent?',
                text: `Data ${noSurat} akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((r) => {
                if (!r.isConfirmed) return;
                $.post(`{{ url('/erm/general-consent/delete') }}`, {
                    _token: '{{ csrf_token() }}',
                    no_surat: noSurat
                }).done(() => {
                    showToast('General Consent berhasil dihapus');
                    const nr = $('#gc_no_rawat').val();
                    resetGcForm();
                    loadGcList(nr);
                    if ($.fn.DataTable.isDataTable('#tabelRegistrasi')) {
                        $('#tabelRegistrasi').DataTable().ajax.reload(null, false);
                    }
                }).fail(alertErrorAjax);
            });
        });

        $('#btnGcSimpan').on('click', function() {
            const form = document.getElementById('formGeneralConsent');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const payload = {
                _token: '{{ csrf_token() }}',
                no_surat: $('#gc_no_surat').val(),
                no_rawat: $('#gc_no_rawat').val(),
                tanggal: $('#gc_tanggal').val(),
                pengobatan_kepada: $('#gc_pengobatan_kepada').val(),
                bertindak_atas: $('#gc_bertindak_atas').val(),
                nama_pj: $('#gc_nama_pj').val(),
                umur_pj: $('#gc_umur_pj').val(),
                jkpj: $('#gc_jkpj').val(),
                no_ktppj: $('#gc_no_ktppj').val(),
                no_telp: $('#gc_no_telp').val(),
                nilai_kepercayaan: $('#gc_nilai_kepercayaan').val(),
                ttd_pembuat: gcHasDrawn && gcCanvas ? gcCanvas.toDataURL('image/png') : ''
            };

            const btn = $(this);
            btn.prop('disabled', true);
            $.post(`{{ url('/erm/general-consent') }}`, payload).done((res) => {
                showToast(res.message || 'General Consent berhasil disimpan');
                loadGcList(payload.no_rawat);
                if ($.fn.DataTable.isDataTable('#tabelRegistrasi')) {
                    $('#tabelRegistrasi').DataTable().ajax.reload(null, false);
                }
            }).fail(alertErrorAjax).always(() => {
                btn.prop('disabled', false);
            });
        });
    })();
</script>
@endpush
