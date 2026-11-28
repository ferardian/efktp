@extends('layout')

@section('body')
    <div class="container-fluid h-100 p-0">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-warning-lt text-warning me-3 rounded-circle" style="width:40px; height:40px;">
                        <i class="ti ti-file-invoice fs-2"></i>
                    </div>
                    <div>
                        <h4 class="card-title mb-0 fw-bold text-dark">Hutang &amp; Pembayaran Faktur Obat</h4>
                        <small class="text-muted">Pelunasan faktur penerimaan barang medis/obat (Keuangan)</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-primary btn-sm d-none" id="btnBayarTerpilih" onclick="openModalBayarTerpilih()">
                        <i class="ti ti-cash me-1"></i> Bayar Terpilih (<span id="countTerpilih">0</span>)
                    </button>
                    <a href="{{ url('farmasi/penerimaan') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-package me-1"></i> Farmasi Penerimaan
                    </a>
                </div>
            </div>

            <div class="card-header bg-light-lt py-0">
                <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                    <li class="nav-item">
                        <a href="#tabHutangBelumLunas" class="nav-link active fw-semibold" data-bs-toggle="tab">
                            <i class="ti ti-clock-dollar me-1 text-warning"></i> Hutang Belum Lunas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tabRiwayatBayar" class="nav-link fw-semibold" data-bs-toggle="tab" onclick="loadRiwayatBayar()">
                            <i class="ti ti-history me-1 text-success"></i> Riwayat Pembayaran Faktur
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-3">
                <div class="tab-content">
                    <!-- TAB 1: HUTANG BELUM LUNAS -->
                    <div class="tab-pane active show" id="tabHutangBelumLunas">
                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <div class="card card-sm bg-azure-lt border-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="text-muted small">Faktur Belum Lunas</div>
                                        <div class="fs-3 fw-bold text-azure" id="sumCountFaktur">0</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-sm bg-primary-lt border-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="text-muted small">Total Tagihan</div>
                                        <div class="fs-3 fw-bold text-primary" id="sumTotalTagihan">Rp 0</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-sm bg-success-lt border-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="text-muted small">Sudah Dibayar</div>
                                        <div class="fs-3 fw-bold text-success" id="sumSudahBayar">Rp 0</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card card-sm bg-danger-lt border-0">
                                    <div class="card-body py-2 px-3">
                                        <div class="text-muted small">Sisa Hutang</div>
                                        <div class="fs-3 fw-bold text-danger" id="sumSisaHutang">Rp 0</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 align-items-end mb-3 p-2 bg-light rounded border">
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Filter Tanggal</label>
                                <select class="form-select form-select-sm" id="filterJenisTgl" style="height: 34px;">
                                    <option value="tgl_tempo">Tgl. Tempo</option>
                                    <option value="tgl_faktur" selected>Tgl. Faktur</option>
                                    <option value="tgl_pesan">Tgl. Datang</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Tgl Awal</label>
                                <input type="date" class="form-control form-control-sm" id="hutangTglAwal" style="height: 34px;">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Tgl Akhir</label>
                                <input type="date" class="form-control form-control-sm" id="hutangTglAkhir" style="height: 34px;">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Supplier</label>
                                <select class="form-select form-select-sm" id="hutangSuplier" style="height: 34px;">
                                    <option value="">-- Semua Supplier --</option>
                                    @foreach ($suplier as $s)
                                        <option value="{{ $s->kode_suplier }}">{{ $s->nama_suplier }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Cari Faktur / SP</label>
                                <input type="text" class="form-control form-control-sm" id="hutangSearch" placeholder="No. Faktur / SP..." style="height: 34px;">
                            </div>
                            <div class="col-md-2 d-flex gap-1">
                                <button type="button" class="btn btn-primary btn-sm w-100 d-inline-flex align-items-center justify-content-center" style="height: 34px;" onclick="loadHutangBelumLunas()">
                                    <i class="ti ti-filter me-1"></i> Filter
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center flex-shrink-0" style="height: 34px; width: 34px;" onclick="resetFilterHutang()" title="Reset Filter">
                                    <i class="ti ti-refresh"></i>
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle w-100" id="tableHutangObat" style="font-size: 11px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="28" class="text-center">
                                            <input type="checkbox" class="form-check-input" id="checkAllFaktur">
                                        </th>
                                        <th>No. Faktur / SP</th>
                                        <th>Supplier &amp; Bank</th>
                                        <th>Gudang</th>
                                        <th>Tgl Faktur</th>
                                        <th>Tgl Tempo</th>
                                        <th class="text-end">Tagihan</th>
                                        <th class="text-end">Sudah Bayar</th>
                                        <th class="text-end">Sisa Hutang</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: RIWAYAT PEMBAYARAN -->
                    <div class="tab-pane" id="tabRiwayatBayar">
                        <div class="row g-2 align-items-end mb-3 p-2 bg-light rounded border">
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Tgl Bayar Awal</label>
                                <input type="date" class="form-control form-control-sm" id="riwayatTglAwal" value="{{ date('Y-m-01') }}" style="height: 34px;">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Tgl Bayar Akhir</label>
                                <input type="date" class="form-control form-control-sm" id="riwayatTglAkhir" value="{{ date('Y-m-d') }}" style="height: 34px;">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Supplier</label>
                                <select class="form-select form-select-sm" id="riwayatSuplier" style="height: 34px;">
                                    <option value="">-- Semua Supplier --</option>
                                    @foreach ($suplier as $s)
                                        <option value="{{ $s->kode_suplier }}">{{ $s->nama_suplier }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Cari Bukti / Faktur / Petugas</label>
                                <input type="text" class="form-control form-control-sm" id="riwayatSearch" placeholder="No. Bukti / No. Faktur..." style="height: 34px;">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary btn-sm w-100 d-inline-flex align-items-center justify-content-center" style="height: 34px;" onclick="loadRiwayatBayar()">
                                    <i class="ti ti-search me-1"></i> Tampilkan
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-success py-2 px-3 mb-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold"><i class="ti ti-cash-banknote me-1"></i> Total Pembayaran pada Periode Ini:</span>
                            <strong class="fs-4" id="riwayatTotalBayar">Rp 0</strong>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle w-100" id="tableRiwayatBayar" style="font-size: 11px;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Tgl Bayar</th>
                                        <th>No. Bukti</th>
                                        <th>No. Faktur</th>
                                        <th>Supplier</th>
                                        <th>Akun Bayar</th>
                                        <th class="text-end">Besar Bayar</th>
                                        <th>Petugas</th>
                                        <th>Keterangan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran Faktur -->
    <div class="modal modal-blur fade" id="modalBayarFaktur" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="ti ti-cash me-2"></i>Pembayaran Faktur / Hutang Obat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold required">Tgl. Bayar</label>
                            <input type="date" class="form-control form-control-sm" id="bayarTgl" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold required">No. Bukti</label>
                            <input type="text" class="form-control form-control-sm" id="bayarNoBukti" maxlength="20">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold required">Akun Bayar</label>
                            <select class="form-select form-select-sm" id="bayarAkun">
                                @foreach ($akunBayar as $ak)
                                    <option value="{{ $ak->nama_bayar }}">{{ $ak->nama_bayar }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Petugas Keuangan</label>
                            <select class="form-select form-select-sm" id="bayarNip">
                                @foreach ($petugas as $pt)
                                    <option value="{{ $pt->nip }}" {{ (auth()->user()->username ?? '') === $pt->nip ? 'selected' : '' }}>
                                        {{ $pt->nip }} - {{ $pt->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Keterangan</label>
                            <input type="text" class="form-control form-control-sm" id="bayarKeterangan" placeholder="Contoh: Pelunasan faktur obat..." value="Pelunasan hutang obat">
                        </div>
                    </div>

                    <div class="table-responsive border rounded">
                        <table class="table table-sm mb-0 align-middle" style="font-size: 11px;">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. Faktur</th>
                                    <th>Supplier</th>
                                    <th class="text-end">Tagihan</th>
                                    <th class="text-end">Sisa Hutang</th>
                                    <th class="text-end" width="160">Nominal Bayar (Rp)</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyModalBayar"></tbody>
                            <tfoot class="bg-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">TOTAL PEMBAYARAN:</td>
                                    <td class="text-end text-primary fs-4" id="totalNominalModalBayar">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnSimpanBayarFaktur" onclick="simpanBayarFaktur()">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let hutangDataCache = [];

        $(document).ready(() => {
            loadHutangBelumLunas();

            $('#checkAllFaktur').on('change', function () {
                const checked = $(this).is(':checked');
                $('.chk-faktur').prop('checked', checked);
                updateSelectedCount();
            });

            $('#bayarTgl').on('change', function () {
                fetchNextNoBukti($(this).val());
            });
        });

        function formatRp(val) {
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        }

        function resetFilterHutang() {
            $('#hutangTglAwal').val('');
            $('#hutangTglAkhir').val('');
            $('#hutangSuplier').val('');
            $('#hutangSearch').val('');
            loadHutangBelumLunas();
        }

        function loadHutangBelumLunas() {
            $.get('{{ url("/keuangan/hutang-obat/belum-lunas") }}', {
                filter_tanggal: $('#filterJenisTgl').val(),
                tgl_awal: $('#hutangTglAwal').val(),
                tgl_akhir: $('#hutangTglAkhir').val(),
                kode_suplier: $('#hutangSuplier').val(),
                search: $('#hutangSearch').val(),
            }).done((res) => {
                hutangDataCache = res.data || [];
                const sum = res.summary || {};

                $('#sumCountFaktur').text(sum.count || 0);
                $('#sumTotalTagihan').text(formatRp(sum.total_tagihan));
                $('#sumSudahBayar').text(formatRp(sum.total_bayar));
                $('#sumSisaHutang').text(formatRp(sum.total_sisa));

                $('#checkAllFaktur').prop('checked', false);
                updateSelectedCount();

                const table = $('#tableHutangObat').DataTable({
                    destroy: true,
                    responsive: true,
                    data: hutangDataCache,
                    pageLength: 25,
                    order: [[5, 'asc']],
                    columns: [
                        {
                            data: null,
                            orderable: false,
                            className: 'text-center',
                            render: (data, type, row) => `<input type="checkbox" class="form-check-input chk-faktur" value="${row.no_faktur}" onchange="updateSelectedCount()">`
                        },
                        {
                            data: 'no_faktur',
                            render: (d, t, row) => `<strong class="text-primary">${d}</strong><br><span class="text-muted small">${row.no_order || '-'}</span>`
                        },
                        {
                            data: 'nama_suplier',
                            render: (d, t, row) => {
                                const bank = row.nama_bank && row.nama_bank !== '-' ? `<br><span class="text-muted small">${row.nama_bank}: ${row.rekening || '-'}</span>` : '';
                                return `<strong>${d}</strong>${bank}`;
                            }
                        },
                        { data: 'nm_bangsal' },
                        { data: 'tgl_faktur', render: (d) => formatTanggal(d) },
                        {
                            data: 'tgl_tempo',
                            render: (d) => {
                                const today = new Date().toISOString().slice(0, 10);
                                const overdue = d && d < today;
                                return `<span class="${overdue ? 'text-danger fw-bold' : ''}">${formatTanggal(d)}</span>`;
                            }
                        },
                        { data: 'tagihan', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'sudah_bayar', className: 'text-end text-success', render: (d) => formatRp(d) },
                        { data: 'sisa_hutang', className: 'text-end fw-bold text-danger', render: (d) => formatRp(d) },
                        {
                            data: 'status',
                            className: 'text-center',
                            render: (d) => d === 'Belum Lunas'
                                ? `<span class="badge bg-warning-lt text-warning">Belum Lunas</span>`
                                : `<span class="badge bg-danger-lt text-danger">Belum Dibayar</span>`
                        },
                        {
                            data: null,
                            orderable: false,
                            className: 'text-center',
                            render: (d, t, row) => `
                                <button type="button" class="btn btn-sm btn-primary px-2 py-1" onclick="openModalBayarSingle('${row.no_faktur}')">
                                    <i class="ti ti-cash me-1"></i> Bayar
                                </button>
                            `
                        }
                    ]
                });
            });
        }

        function updateSelectedCount() {
            const count = $('.chk-faktur:checked').length;
            $('#countTerpilih').text(count);
            if (count > 0) {
                $('#btnBayarTerpilih').removeClass('d-none');
            } else {
                $('#btnBayarTerpilih').addClass('d-none');
            }
        }

        function fetchNextNoBukti(tgl) {
            $.get('{{ url("/keuangan/hutang-obat/next-bukti") }}', { tgl_bayar: tgl })
                .done((res) => {
                    $('#bayarNoBukti').val(res.no_bukti || '');
                });
        }

        function openModalBayarSingle(noFaktur) {
            const item = hutangDataCache.find(r => r.no_faktur === noFaktur);
            if (!item) return;
            openModalBayarItems([item]);
        }

        function openModalBayarTerpilih() {
            const selected = $('.chk-faktur:checked').map(function () { return $(this).val(); }).get();
            const items = hutangDataCache.filter(r => selected.includes(r.no_faktur));
            if (!items.length) return;
            openModalBayarItems(items);
        }

        function openModalBayarItems(items) {
            const tgl = $('#bayarTgl').val() || '{{ date("Y-m-d") }}';
            fetchNextNoBukti(tgl);

            const rowsHtml = items.map(item => `
                <tr data-faktur="${item.no_faktur}">
                    <td><strong class="text-primary">${item.no_faktur}</strong></td>
                    <td>${item.nama_suplier}</td>
                    <td class="text-end">${formatRp(item.tagihan)}</td>
                    <td class="text-end text-danger fw-semibold">${formatRp(item.sisa_hutang)}</td>
                    <td class="text-end">
                        <input type="number" class="form-control form-control-sm text-end input-nominal-bayar"
                            data-faktur="${item.no_faktur}"
                            value="${Math.round(item.sisa_hutang)}"
                            min="1" max="${Math.round(item.sisa_hutang)}" step="any"
                            oninput="recalcModalTotal()">
                    </td>
                </tr>
            `).join('');

            $('#tbodyModalBayar').html(rowsHtml);
            recalcModalTotal();
            $('#modalBayarFaktur').modal('show');
        }

        function recalcModalTotal() {
            let total = 0;
            $('.input-nominal-bayar').each(function () {
                total += Number($(this).val() || 0);
            });
            $('#totalNominalModalBayar').text(formatRp(total));
        }

        function simpanBayarFaktur() {
            const items = [];
            $('.input-nominal-bayar').each(function () {
                const nominal = Number($(this).val() || 0);
                if (nominal > 0) {
                    items.push({
                        no_faktur: $(this).data('faktur'),
                        besar_bayar: nominal
                    });
                }
            });

            if (!items.length) {
                Swal.fire('Peringatan', 'Nominal pembayaran harus lebih dari 0', 'warning');
                return;
            }

            if (!$('#bayarNoBukti').val().trim()) {
                Swal.fire('Peringatan', 'No. Bukti pembayaran wajib diisi', 'warning');
                return;
            }

            $('#btnSimpanBayarFaktur').prop('disabled', true);
            $.post('{{ url("/keuangan/hutang-obat/bayar") }}', {
                _token: '{{ csrf_token() }}',
                tgl_bayar: $('#bayarTgl').val(),
                no_bukti: $('#bayarNoBukti').val().trim(),
                nama_bayar: $('#bayarAkun').val(),
                nip: $('#bayarNip').val(),
                keterangan: $('#bayarKeterangan').val(),
                items: items
            }).done((res) => {
                $('#modalBayarFaktur').modal('hide');
                Swal.fire('Berhasil', res.message, 'success').then(() => {
                    loadHutangBelumLunas();
                });
            }).fail((err) => {
                alertErrorAjax(err.responseJSON || { message: 'Gagal menyimpan pembayaran' });
            }).always(() => {
                $('#btnSimpanBayarFaktur').prop('disabled', false);
            });
        }

        function loadRiwayatBayar() {
            $.get('{{ url("/keuangan/hutang-obat/riwayat") }}', {
                tgl_awal: $('#riwayatTglAwal').val(),
                tgl_akhir: $('#riwayatTglAkhir').val(),
                kode_suplier: $('#riwayatSuplier').val(),
                search: $('#riwayatSearch').val(),
            }).done((res) => {
                $('#riwayatTotalBayar').text(formatRp(res.total_bayar));

                $('#tableRiwayatBayar').DataTable({
                    destroy: true,
                    responsive: true,
                    data: res.data || [],
                    pageLength: 25,
                    order: [[0, 'desc']],
                    columns: [
                        { data: 'tgl_bayar', render: (d) => formatTanggal(d) },
                        { data: 'no_bukti', render: (d) => `<span class="fw-semibold">${d}</span>` },
                        { data: 'no_faktur', render: (d) => `<strong class="text-primary">${d}</strong>` },
                        { data: 'nama_suplier' },
                        { data: 'nama_bayar', render: (d) => `<span class="badge bg-azure-lt text-azure">${d}</span>` },
                        { data: 'besar_bayar', className: 'text-end fw-bold text-success', render: (d) => formatRp(d) },
                        { data: 'nm_petugas' },
                        { data: 'keterangan' },
                        {
                            data: null,
                            orderable: false,
                            className: 'text-center',
                            render: (d, t, row) => `
                                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" onclick="hapusBayarFaktur('${row.tgl_bayar}', '${row.no_faktur}', '${row.no_bukti}')" title="Batalkan Pembayaran">
                                    <i class="ti ti-trash"></i>
                                </button>
                            `
                        }
                    ]
                });
            });
        }

        function hapusBayarFaktur(tglBayar, noFaktur, noBukti) {
            Swal.fire({
                title: 'Batalkan Pembayaran?',
                text: `Pembayaran faktur ${noFaktur} (${noBukti}) akan dihapus dan status faktur dihitung ulang.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak',
                confirmButtonColor: '#d63939'
            }).then((result) => {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: '{{ url("/keuangan/hutang-obat/hapus") }}',
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                        tgl_bayar: tglBayar,
                        no_faktur: noFaktur,
                        no_bukti: noBukti
                    }
                }).done((res) => {
                    Swal.fire('Berhasil', res.message, 'success').then(() => {
                        loadRiwayatBayar();
                        loadHutangBelumLunas();
                    });
                }).fail((err) => {
                    alertErrorAjax(err.responseJSON || { message: 'Gagal membatalkan pembayaran' });
                });
            });
        }
    </script>
@endpush

