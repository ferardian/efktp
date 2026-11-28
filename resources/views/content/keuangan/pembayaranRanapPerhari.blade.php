@extends('layout')

@section('body')
    <div class="container-fluid h-100 p-0">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-teal-lt text-teal me-3 rounded-circle" style="width:40px; height:40px;">
                        <i class="ti ti-calendar-stats fs-2"></i>
                    </div>
                    <div>
                        <h4 class="card-title mb-0 fw-bold text-dark">Rekap Pembayaran Ranap Per Hari</h4>
                        <small class="text-muted">Ringkasan penerimaan tagihan pasien rawat inap per tanggal pulang (Non-Piutang)</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-success btn-sm" onclick="exportRanapPerhari()">
                        <i class="ti ti-file-spreadsheet me-1"></i> Export Excel (CSV)
                    </button>
                </div>
            </div>

            <div class="card-body p-3">
                <div class="row g-2 align-items-end mb-3 p-2 bg-light rounded border">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Tgl Pulang Awal</label>
                        <input type="date" class="form-control form-control-sm" id="ranapTglAwal" value="{{ date('Y-m-01') }}" style="height: 34px;">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Tgl Pulang Akhir</label>
                        <input type="date" class="form-control form-control-sm" id="ranapTglAkhir" value="{{ date('Y-m-d') }}" style="height: 34px;">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Bangsal / Kamar</label>
                        <select class="form-select form-select-sm" id="ranapKdBangsal" style="height: 34px;">
                            <option value="">-- Semua Bangsal --</option>
                            @foreach ($bangsal as $b)
                                <option value="{{ $b->kd_bangsal }}">{{ $b->nm_bangsal }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Cara Bayar / Penjamin</label>
                        <select class="form-select form-select-sm" id="ranapKdPj" style="height: 34px;">
                            <option value="">-- Semua Cara Bayar --</option>
                            @foreach ($penjab as $pj)
                                <option value="{{ $pj->kd_pj }}">{{ $pj->png_jawab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Jenis Tagihan</label>
                        <select class="form-select form-select-sm" id="ranapJenisBayar" style="height: 34px;">
                            <option value="semua" selected>Semua (Tunai + Piutang)</option>
                            <option value="non_piutang">Tunai / Non-Piutang</option>
                            <option value="piutang">Piutang / Asuransi</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="button" class="btn btn-primary btn-sm w-100 d-inline-flex align-items-center justify-content-center" style="height: 34px;" onclick="loadRanapPerhari()">
                            <i class="ti ti-search me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-3">
                        <div class="card card-sm bg-azure-lt border-0">
                            <div class="card-body py-2 px-3">
                                <div class="text-muted small">Total Pasien Pulang</div>
                                <div class="fs-3 fw-bold text-azure" id="sumRanapPasien">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-sm bg-primary-lt border-0">
                            <div class="card-body py-2 px-3">
                                <div class="text-muted small">Total Kamar &amp; Tindakan</div>
                                <div class="fs-3 fw-bold text-primary" id="sumRanapKamarTindakan">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-sm bg-teal-lt border-0">
                            <div class="card-body py-2 px-3">
                                <div class="text-muted small">Total Obat, Lab &amp; Rad</div>
                                <div class="fs-3 fw-bold text-teal" id="sumRanapPenunjang">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-sm bg-success-lt border-0">
                            <div class="card-body py-2 px-3">
                                <div class="text-muted small">Grand Total Pembayaran</div>
                                <div class="fs-3 fw-bold text-success" id="sumRanapGrandTotal">Rp 0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle w-100" id="tableRanapPerhari" style="font-size: 11px;">
                        <thead class="bg-light">
                            <tr>
                                <th width="25"></th>
                                <th>Tgl Keluar</th>
                                <th class="text-center">Jml Pasien</th>
                                <th class="text-end">Registrasi</th>
                                <th class="text-end">Kamar</th>
                                <th class="text-end">Tindakan</th>
                                <th class="text-end">Obat</th>
                                <th class="text-end">Laborat</th>
                                <th class="text-end">Radiologi</th>
                                <th class="text-end">Operasi</th>
                                <th class="text-end">Tambahan</th>
                                <th class="text-end">Potongan</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <th colspan="2" class="text-end">TOTAL:</th>
                                <th class="text-center" id="ftJmlPasien">0</th>
                                <th class="text-end" id="ftRegistrasi">Rp 0</th>
                                <th class="text-end" id="ftKamar">Rp 0</th>
                                <th class="text-end" id="ftTindakan">Rp 0</th>
                                <th class="text-end" id="ftObat">Rp 0</th>
                                <th class="text-end" id="ftLaborat">Rp 0</th>
                                <th class="text-end" id="ftRadiologi">Rp 0</th>
                                <th class="text-end" id="ftOperasi">Rp 0</th>
                                <th class="text-end" id="ftTambahan">Rp 0</th>
                                <th class="text-end" id="ftPotongan">Rp 0</th>
                                <th class="text-end text-success" id="ftTotal">Rp 0</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(() => {
            loadRanapPerhari();
        });

        function formatRp(val) {
            return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        }

        function loadRanapPerhari() {
            $.get('{{ url("/keuangan/pembayaran-ranap-perhari/data") }}', {
                tgl_awal: $('#ranapTglAwal').val(),
                tgl_akhir: $('#ranapTglAkhir').val(),
                kd_bangsal: $('#ranapKdBangsal').val(),
                kd_pj: $('#ranapKdPj').val(),
                jenis_bayar: $('#ranapJenisBayar').val(),
            }).done((res) => {
                const rows = res.data || [];
                const tot  = res.totals || {};

                $('#sumRanapPasien').text(tot.jumlah_pasien || 0);
                $('#sumRanapKamarTindakan').text(formatRp((tot.kamar || 0) + (tot.tindakan || 0)));
                $('#sumRanapPenunjang').text(formatRp((tot.obat || 0) + (tot.laborat || 0) + (tot.radiologi || 0)));
                $('#sumRanapGrandTotal').text(formatRp(tot.total || 0));

                $('#ftJmlPasien').text(tot.jumlah_pasien || 0);
                $('#ftRegistrasi').text(formatRp(tot.registrasi));
                $('#ftKamar').text(formatRp(tot.kamar));
                $('#ftTindakan').text(formatRp(tot.tindakan));
                $('#ftObat').text(formatRp(tot.obat));
                $('#ftLaborat').text(formatRp(tot.laborat));
                $('#ftRadiologi').text(formatRp(tot.radiologi));
                $('#ftOperasi').text(formatRp(tot.operasi));
                $('#ftTambahan').text(formatRp(tot.tambahan));
                $('#ftPotongan').text(formatRp(tot.potongan));
                $('#ftTotal').text(formatRp(tot.total));

                const table = $('#tableRanapPerhari').DataTable({
                    destroy: true,
                    responsive: true,
                    data: rows,
                    pageLength: 31,
                    order: [[1, 'desc']],
                    columns: [
                        { className: 'dt-control', orderable: false, data: null, defaultContent: '' },
                        { data: 'tgl_keluar', render: (d) => `<strong>${formatTanggal(d)}</strong>` },
                        { data: 'jumlah_pasien', className: 'text-center', render: (d) => `<span class="badge bg-azure-lt text-azure">${d}</span>` },
                        { data: 'registrasi', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'kamar', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'tindakan', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'obat', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'laborat', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'radiologi', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'operasi', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'tambahan', className: 'text-end', render: (d) => formatRp(d) },
                        { data: 'potongan', className: 'text-end text-danger', render: (d) => formatRp(d) },
                        { data: 'total', className: 'text-end fw-bold text-success', render: (d) => formatRp(d) },
                    ]
                });

                $('#tableRanapPerhari tbody').off('click', 'td.dt-control').on('click', 'td.dt-control', function () {
                    const tr = $(this).closest('tr');
                    const row = table.row(tr);
                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        const list = row.data()?.pasien_list || [];
                        const detailRows = list.map((p, i) => `
                            <tr>
                                <td class="text-center">${i + 1}</td>
                                <td>${p.no_nota || '-'}</td>
                                <td>${p.no_rawat}</td>
                                <td>${p.no_rkm_medis} - <strong>${p.nm_pasien}</strong></td>
                                <td>${p.nm_bangsal}</td>
                                <td>${p.png_jawab}</td>
                                <td class="text-end fw-semibold text-success">${formatRp(p.total)}</td>
                            </tr>
                        `).join('');
                        row.child(`
                            <table class="table table-sm table-bordered mb-0 bg-white">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="35" class="text-center">No</th>
                                        <th>No. Nota</th>
                                        <th>No. Rawat</th>
                                        <th>Pasien</th>
                                        <th>Kamar / Bangsal</th>
                                        <th>Cara Bayar</th>
                                        <th class="text-end">Total Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody>${detailRows}</tbody>
                            </table>
                        `).show();
                        tr.addClass('shown');
                    }
                });
            });
        }

        function exportRanapPerhari() {
            const params = new URLSearchParams({
                tgl_awal: $('#ranapTglAwal').val(),
                tgl_akhir: $('#ranapTglAkhir').val(),
                kd_bangsal: $('#ranapKdBangsal').val(),
                kd_pj: $('#ranapKdPj').val(),
                jenis_bayar: $('#ranapJenisBayar').val(),
            });
            window.open(`{{ url('/keuangan/pembayaran-ranap-perhari/export-excel') }}?${params.toString()}`, '_blank');
        }
    </script>
@endpush

