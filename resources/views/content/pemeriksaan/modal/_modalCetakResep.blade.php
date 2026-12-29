<div class="modal modal-blur fade" id="modalCetakResep" tabindex="-1" aria-modal="false" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content rounded-3">
            <div class="modal-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h5 class="modal-title m-0">Cetak Resep</h5>
                <div class="d-flex align-items-center gap-2 ms-auto me-2">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Ukuran Cetak Resep">
                        <button type="button" class="btn btn-primary btn-resep-model" data-model="standar" onclick="switchModelCetakResep('standar')">
                            <i class="ti ti-file-text me-1"></i> Standar
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-resep-model" data-model="pos58" onclick="switchModelCetakResep('pos58')">
                            <i class="ti ti-printer me-1"></i> POS 58mm
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printIframeResep()" title="Cetak langsung">
                        <i class="ti ti-printer me-1"></i> Cetak
                    </button>
                </div>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2" id="">
                <iframe id="print" type="" width="100%" height="600px" style="border: 1px solid #e2e8f0; border-radius: 6px;"></iframe>
            </div>
        </div>
    </div>
</div>
@push('script')
    <script>
        const modalCetakResep = $('#modalCetakResep');
        let _cetakResepNoRawat = '';
        let _cetakResepModel = localStorage.getItem('efktp_resep_print_model') || 'standar';

        function updateModelButtonResep() {
            $('.btn-resep-model').each(function() {
                const m = $(this).data('model');
                $(this).toggleClass('btn-primary', m === _cetakResepModel)
                       .toggleClass('btn-outline-primary', m !== _cetakResepModel);
            });
        }

        function loadIframeResep() {
            if (!_cetakResepNoRawat) return;
            Swal.fire({
                title: "Tunggu",
                html: "Sedang mengambil data...",
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
            const url = `{{ url('/resep/print') }}?no_rawat=${encodeURIComponent(_cetakResepNoRawat)}&model=${_cetakResepModel}`;
            modalCetakResep.find("#print").removeAttr('src').attr('src', url);
        }

        function switchModelCetakResep(model) {
            _cetakResepModel = model;
            localStorage.setItem('efktp_resep_print_model', model);
            updateModelButtonResep();
            loadIframeResep();
        }

        function printIframeResep() {
            const iframe = modalCetakResep.find('#print')[0];
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            }
        }

        modalCetakResep.find('#print').on('load', (e) => {
            if (e.currentTarget.src) {
                Swal.close();
                toast('Berhasil');
            }
        });

        function cetakResep(no_rawat) {
            _cetakResepNoRawat = no_rawat;
            updateModelButtonResep();
            modalCetakResep.modal('show');
            loadIframeResep();
        }

        modalCetakResep.on('hidden.bs.modal', () => {
            modalCetakResep.find("#print").removeAttr('src');
        });
    </script>
@endpush
