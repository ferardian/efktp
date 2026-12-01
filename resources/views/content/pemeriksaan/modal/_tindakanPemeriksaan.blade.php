<div id="tindakanPemeriksaan">
    <form action="" id="formTindakanDokter">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-2">
                        <label for="no_rawat" class="form-label">No. Rawat</label>
                        <input class="form-control" id="no_rawat" name="no_rawat" readonly />
                    </div>
                    <div class="col-md-3">
                        <label for="nm_pasien" class="form-label">Pasien</label>
                        <div class="input-group">
                            <input class="form-control" id="no_rkm_medis" name="no_rkm_medis" readonly />
                            <input class="form-control w-50" id="nm_pasien" name="nm_pasien" readonly />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="nm_dokter" class="form-label">Dokter</label>
                        <div class="input-group">
                            <input class="form-control" id="kd_dokter" name="kd_dokter" readonly />
                            <input class="form-control w-50" id="nm_dokter" name="nm_dokter" readonly />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="nm_petugas" class="form-label">Petugas (Perawat/Bidan)</label>
                        <select class="form-select" id="kd_petugas" name="kd_petugas" style="width:100%"></select>
                    </div>
                    <div class="col-md-12 mt-2">

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="tabelTindakanDokter" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Kode</th>
                                        <th>Nama Tindakan</th>
                                        <th>Kategori</th>
                                        <th>Tarif</th>
                                        <th>Diskon (%)</th>
                                        <th>Diskon (Rp.)</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="tabsTindakanKanan" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="btn-tab-tindakan-kunjungan" data-bs-toggle="tab"
                                    data-bs-target="#tab-tindakan-kunjungan" type="button" role="tab" aria-selected="true">
                                    Kunjungan Ini <span class="badge bg-primary-lt ms-1" id="badgeCountTindakanKunjungan">0</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="btn-tab-tindakan-riwayat" data-bs-toggle="tab"
                                    data-bs-target="#tab-tindakan-riwayat" type="button" role="tab" aria-selected="false">
                                    Riwayat Tindakan <span class="badge bg-secondary-lt ms-1" id="badgeCountRiwayatTindakan">0</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab-tindakan-kunjungan" role="tabpanel">
                                <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
                                    <table class="table table-sm table-bordered" id="tabelTindakanDilakukan">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Tgl. Perawatan</th>
                                                <th>Jam</th>
                                                <th>Perawatan</th>
                                                <th>Dokter</th>
                                                <th>Biaya</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                                <button type="button" class="btn btn-danger mt-2" onclick="deleteTindakanDokter()">
                                    <i class="ti ti-trash"></i>Hapus
                                </button>
                            </div>
                            <div class="tab-pane fade" id="tab-tindakan-riwayat" role="tabpanel">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text"><i class="ti ti-search"></i></span>
                                    <input type="text" class="form-control" id="searchRiwayatTindakan"
                                        placeholder="Cari tindakan, poli, dokter/petugas, atau tanggal...">
                                </div>
                                <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
                                    <table class="table table-sm table-bordered table-hover" id="tabelRiwayatTindakan">
                                        <thead class="sticky-top bg-light">
                                            <tr>
                                                <th>Tanggal & Kunjungan</th>
                                                <th>Tindakan</th>
                                                <th>Pelaksana</th>
                                                <th class="text-end">Biaya</th>
                                                <th class="text-center" style="width: 72px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat tindakan</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@push('style')
    <style>
        #tabel-tindakan {
            table-layout: fixed;
            width: 100%;
            white-space: nowrap;
        }

        #tabel-tindakan th,
        #tabel-tindakan td {
            text-overflow: ellipsis;
            overflow: hidden;
        }
    </style>
@endpush
@push('scriptTindakan')
    <script>
        const tabsTindakan = modalCppt.find('#tabs-tindakan');
        const formTindakanDokter = $('#formTindakanDokter');
        // is tabsTindakan active get data from datapasien & data tindakanPasien
        targetTabsTindakan.on('shown.bs.tab', function(event) {
            const no_rawat = formCpptRajal.find('input[name=no_rawat]').val();
            const nm_pasien = formCpptRajal.find('input[name=nm_pasien]').val();
            const no_rkm_medis = formCpptRajal.find('input[name=no_rkm_medis]').val();
            const kd_dokter = formCpptRajal.find('input[name=nip]').val();
            const nm_dokter = formCpptRajal.find('input[name=nm_dokter]').val();

            formTindakanDokter.find('#no_rawat').val(no_rawat);
            formTindakanDokter.find('#nm_pasien').val(nm_pasien);
            formTindakanDokter.find('#no_rkm_medis').val(no_rkm_medis);
            formTindakanDokter.find('#kd_dokter').val(kd_dokter);
            formTindakanDokter.find('#nm_dokter').val(nm_dokter);
            tableTindakanDokter()
            formTindakanDokter.find('#kd_petugas').val(null).trigger('change');
            $('#btn-tab-tindakan-kunjungan').tab('show');
            $('#searchRiwayatTindakan').val('');
            getTindakanDilakukan(no_rawat);
            getRiwayatTindakan(no_rkm_medis, no_rawat);

            $('#btnSimpanCppt').addClass('d-none')
            $('#btnCreateHasilUsg').addClass('d-none')
            $('#btnCreateTindakan').removeClass('d-none')

        });

        $('#kd_petugas').select2({
            dropdownParent: $('#modalCppt'),
            ajax: {
                url: `{{ url('/petugas/search') }}`,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        keyword: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.map(item => ({
                            id: item.nip,
                            text: `(${item.nip}) ${item.nama}`
                        }))
                    };
                },
                cache: true
            },
            placeholder: 'Pilih Petugas (Opsional)',
            allowClear: true
        }).on('change', function() {
            // Re-draw table to update prices when staff is selected/cleared
            $('#tabelTindakanDokter').DataTable().draw(false);
        });

        // global
        let selectedRows = []; // array id yang dicentang (urut sesuai centang)
        let selectedDataCache = {}; // cache data lengkap per id
        let lastRequestStart = 0; // simpan start dari request terakhir
        let diskonValues = {
            persen: {}, // {kd_jenis_prw: value}
            rupiah: {} // {kd_jenis_prw: value}
        };

        function tableTindakanDokter() {
            // simpan referensi table ke variable supaya bisa dipakai di event handler
            const table = new DataTable('#tabelTindakanDokter', {
                responsive: true,
                serverSide: true,
                processing: true,
                destroy: true,
                autoWidth: false,
                lengthChange: false,
                ajax: {
                    url: `{{ url('/jenis-perawatan/table') }}`,
                    type: 'GET',
                    // tangkap request params sebelum dikirim
                    data: function(d) {
                        lastRequestStart = d.start || 0;
                        d.status = '1';
                        return d;
                    },
                    // intercept response dari server
                    dataSrc: function(json) {
                        // update cache untuk selected ids yang mungkin ada di response ini
                        json.data.forEach(d => {
                            if (selectedRows.includes(d.kd_jenis_prw)) {
                                selectedDataCache[d.kd_jenis_prw] = d;
                            }
                        });

                        // jika request halaman pertama (start === 0) => gabungkan selected rows di depan
                        if (lastRequestStart === 0) {
                            // buat array checkedData berdasarkan urutan selectedRows
                            const checkedData = selectedRows.map(id => selectedDataCache[id]).filter(Boolean);

                            // hindari duplikat: kumpulkan id yang sudah ada di checkedData
                            const checkedIds = new Set(checkedData.map(d => d.kd_jenis_prw));

                            // sisanya dari response yang bukan selected
                            const otherData = json.data.filter(d => !checkedIds.has(d.kd_jenis_prw));

                            // gabungkan: selected dulu, lalu data lainnya
                            return [...checkedData, ...otherData];
                        } else {
                            // bukan halaman pertama => jangan tampilkan item yg sudah dipindah ke halaman 1
                            return json.data.filter(d => !selectedRows.includes(d.kd_jenis_prw));
                        }
                    },
                    complete: function() {
                    }
                },

                columnDefs: [{
                        targets: [0],
                        orderable: false
                    },
                    {
                        targets: [4],
                        className: 'text-end'
                    }
                ],

                columns: [{
                        name: 'kd_jenis_prw',
                        data: 'kd_jenis_prw',
                        title: '',
                        render: function(data, type, row, meta) {
                            // jangan gunakan onchange inline (kita pakai delegated handler)
                            const checked = selectedRows.includes(data) ? 'checked' : '';
                            return `<input type="checkbox" class="form-check-input tindakan-check" data-id="${data}" ${checked}>`;
                        }
                    },
                    {
                        data: 'kd_jenis_prw',
                        title: 'Kode',
                    },
                    {
                        data: 'nm_perawatan',
                        title: 'Nama Tindakan'
                    },
                    {
                        data: 'kategori.nm_kategori',
                        title: 'Kategori'
                    },
                    {
                        data: 'total_byrdr',
                        title: 'Tarif',
                        render: function(data, type, row, meta) {
                            const kd_petugas = $('#kd_petugas').val();
                            let price = row.total_byrdr;
                            if (kd_petugas) {
                                if (row.total_byrdrpr > 0) {
                                    price = row.total_byrdrpr;
                                } else if (row.total_byrpr > 0) {
                                    price = row.total_byrpr;
                                }
                            }
                            return formatCurrency(price);
                        }
                    },
                    {
                        data: '',
                        title: 'Diskon (%)',
                        width: '10%',
                        render: function(data, type, row, meta) {
                            const checked = selectedRows.includes(row.kd_jenis_prw);
                            const disabled = checked ? '' : 'disabled';
                            const val = diskonValues.persen[row.kd_jenis_prw] ?? "0";

                            return `<input class="form-control w-100 diskonPersen" 
                 type="number" 
                 name="diskonPersen[${row.kd_jenis_prw}]" 
                 value="${val}" ${disabled} 
                 data-id="${row.kd_jenis_prw}"
                 data-tarif="${row.total_byrdr}">`;
                        }
                    },
                    {
                        data: '',
                        title: 'Diskon (Rp.)',
                        width: '10%',
                        render: function(data, type, row, meta) {
                            const checked = selectedRows.includes(row.kd_jenis_prw);
                            const disabled = checked ? '' : 'disabled';
                            const rawVal = diskonValues.rupiah[row.kd_jenis_prw] ?? "0";
                            const formattedVal = rawVal === "0" ? "0" : formatRupiah(rawVal.toString());

                            return `<input class="form-control w-100 diskonRupiah" 
                 type="text" 
                 name="diskonRupiah[${row.kd_jenis_prw}]" 
                 value="${formattedVal}" ${disabled} 
                 data-id="${row.kd_jenis_prw}"
                 data-tarif="${row.total_byrdr}">`;
                        }
                    }


                ],
                initComplete: function(setting, json) {
                    const api = this.api();
                    api.columns.adjust().draw();
                }
            });

            // delegated handler untuk checkbox (satu handler untuk seluruh table)
            $('#tabelTindakanDokter').off('change', '.tindakan-check').on('change', '.tindakan-check', function() {
                const id = $(this).data('id');
                const $tr = $(this).closest('tr');
                const rowApi = table.row($tr);
                const rowData = rowApi.data(); // ambil data baris sekarang (penting untuk cache)

                if (this.checked) {
                    if (!selectedRows.includes(id)) {
                        selectedRows.push(id);
                    }
                    // simpan ke cache segera supaya saat kita draw halaman 1, data tersedia
                    if (rowData) selectedDataCache[id] = rowData;
                } else {
                    // uncheck -> hapus dari selected + cache
                    selectedRows = selectedRows.filter(x => x !== id);
                    delete selectedDataCache[id];
                }

                // pindah ke halaman pertama, lalu redraw (false supaya tidak kehilangan state paging)
                table.page(0).draw(false);
            });


            return table;
        }

        function formatRupiah(angka) {
            return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Checkbox → aktifkan / nonaktifkan input
        $(document).on("change", ".tindakan-check", function() {
            const id = $(this).data("id");
            const isChecked = $(this).is(":checked");

            $(`.diskonPersen[data-id="${id}"], .diskonRupiah[data-id="${id}"]`)
                .prop("disabled", !isChecked);
        });

        // Fokus → kosongkan kalau 0
        $(document).on("focus", ".diskonRupiah, .diskonPersen", function() {
            if ($(this).val() === "0") $(this).val("");
        });

        $(document).on("blur", ".diskonPersen", function() {
            let val = $(this).val().replace(/[^0-9,]/g, "").replace(",", ".");
            let num = parseFloat(val);

            if (isNaN(num) || num === 0) {
                $(this).val("0");
            } else {
                // tampilkan dengan koma sebagai desimal
                // let str = num.toString().replace(".", ",");
                $(this).val(num.toString());
            }
        });


        // Blur rupiah → kembalikan ke 0 kalau kosong, kalau ada format titik
        $(document).on("blur", ".diskonRupiah", function() {
            let val = $(this).val().replace(/[^0-9]/g, "");
            $(this).val(val === "" || val === "0" ? "0" : formatRupiah(val));
        });

        // Input rupiah → update persen + cache
        $(document).on("input", ".diskonRupiah", function() {
            const id = $(this).data("id");
            const tarif = parseFloat($(this).data("tarif")) || 0;
            let val = $(this).val().replace(/[^0-9]/g, "");

            const rupiah = parseFloat(val) || 0;
            const persen = tarif > 0 ? ((rupiah / tarif) * 100).toFixed(2) : 0;

            // tampilkan kembali dengan format ribuan
            $(this).val(rupiah > 0 ? formatRupiah(rupiah.toString()) : "0");

            // update field persen di baris yang sama
            $(this).closest("tr").find(".diskonPersen").val(persen);

            // simpan ke cache
            diskonValues.rupiah[id] = rupiah;
            diskonValues.persen[id] = persen;
        });

        // Input persen → update rupiah + cache
        $(document).on("input", ".diskonPersen", function() {
            const id = $(this).data("id");
            const tarif = parseFloat($(this).data("tarif")) || 0;
            let persen = parseFloat($(this).val()) || 0;

            const rupiah = Math.round((persen / 100) * tarif);

            // update field rupiah di baris yang sama dengan format ribuan
            $(this).closest("tr").find(".diskonRupiah")
                .val(rupiah > 0 ? formatRupiah(rupiah.toString()) : "0");

            // simpan ke cache
            diskonValues.persen[id] = persen;
            diskonValues.rupiah[id] = rupiah;
        });


        function createTindakanDokter() {
            const no_rawat = formTindakanDokter.find('#no_rawat').val();
            const kd_dokter = formTindakanDokter.find('#kd_dokter').val();
            const nm_pasien = formTindakanDokter.find('#nm_pasien').val();
            const no_rkm_medis = formTindakanDokter.find('#no_rkm_medis').val();


            const kd_petugas = formTindakanDokter.find('#kd_petugas').val();

            const selectedData = selectedRows
                .map(id => {
                    const d = selectedDataCache[id];
                    if (!d) return null;

                    let type = 'dr';
                    let price = d.total_byrdr;

                    if (kd_petugas) {
                        if (d.total_byrdrpr > 0) {
                            type = 'drpr';
                            price = d.total_byrdrpr;
                        } else if (d.total_byrpr > 0) {
                            type = 'pr';
                            price = d.total_byrpr;
                        }
                    }

                    return {
                        ...d,
                        type: type,
                        price: price,
                        diskonPersen: diskonValues.persen[id] ?? "0",
                        diskonRupiah: diskonValues.rupiah[id] ?? "0"
                    };
                })
                .filter(Boolean);
            $.post(`{{ url('/pemeriksaan/tindakan-dokter') }}`, {
                no_rawat,
                kd_dokter,
                kd_petugas,
                nm_pasien,
                no_rkm_medis,
                tindakan: selectedData
            }).done((response) => {
                getTindakanDilakukan(no_rawat);
                showToast('Berhasil menambahkan tindakan');
                $('.tindakan-check').prop('checked', false);
            });
        }


        function getTindakanDilakukan(no_rawat) {
            $.get(`{{ url('/pemeriksaan/tindakan-dokter/get') }}`, {
                no_rawat: no_rawat
            }).done((response) => {
                const tbody = modalCppt.find('#tabelTindakanDilakukan tbody');
                tbody.empty();
                const items = response.data || [];
                modalCppt.find('#badgeCountTindakanKunjungan').text(items.length);
                items.forEach((item, index) => {
                    const row = `<tr>
                        <td><input type="checkbox" class="form-check-input tindakan-hasil" name="kode_tindakan[]" id="tindakan${index}" value="${item.kd_jenis_prw}" data-tgl="${item.tgl_perawatan}" data-jam="${item.jam_rawat}" data-rawat="${item.no_rawat}" data-type="${item.type}"/></td>
                        <td>${splitTanggal(item.tgl_perawatan)}</td>
                        <td>${item.jam_rawat}</td>
                        <td>${item.tindakan.nm_perawatan}</td>
                        <td>${item.pelaksana}<br/><small>${item.nama_pelaksana}</small></td>
                        <td class="text-end">${formatCurrency(item.biaya_rawat)}</td>
                    </tr>`;
                    tbody.append(row);
                });
            })
        }

        let riwayatTindakanCache = [];

        function getRiwayatTindakan(no_rkm_medis, exclude_no_rawat) {
            const tbody = modalCppt.find('#tabelRiwayatTindakan tbody');
            const badge = modalCppt.find('#badgeCountRiwayatTindakan');
            if (!no_rkm_medis) {
                riwayatTindakanCache = [];
                badge.text('0');
                tbody.html('<tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat tindakan</td></tr>');
                return;
            }

            tbody.html('<tr><td colspan="5" class="text-center text-muted py-3">Memuat riwayat tindakan...</td></tr>');
            $.get(`{{ url('/pemeriksaan/tindakan-dokter/history') }}`, {
                no_rkm_medis: no_rkm_medis,
                exclude_no_rawat: exclude_no_rawat
            }).done((response) => {
                riwayatTindakanCache = response.data || [];
                badge.text(riwayatTindakanCache.length);
                renderRiwayatTindakan(riwayatTindakanCache);
            }).fail(() => {
                tbody.html('<tr><td colspan="5" class="text-center text-danger py-3">Gagal memuat riwayat tindakan</td></tr>');
            });
        }

        function renderRiwayatTindakan(items) {
            const tbody = modalCppt.find('#tabelRiwayatTindakan tbody');
            tbody.empty();

            if (!items.length) {
                tbody.html('<tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat tindakan sebelumnya</td></tr>');
                return;
            }

            items.forEach((item) => {
                const badgeClass = item.type === 'dr' ? 'bg-blue-lt' : (item.type === 'pr' ? 'bg-teal-lt' : 'bg-purple-lt');
                const safeKode = $('<div>').text(item.kd_jenis_prw || '').html();
                const safeNama = $('<div>').text(item.nm_perawatan || '-').html();
                const safePoli = $('<div>').text(item.nm_poli || '-').html();
                const safePelaksana = $('<div>').text(item.nama_pelaksana || '-').html();
                const safeNoRawat = $('<div>').text(item.no_rawat || '-').html();

                const row = `<tr>
                    <td>
                        <div class="fw-semibold">${splitTanggal(item.tgl_perawatan)} <small class="text-muted">${item.jam_rawat}</small></div>
                        <small class="text-muted">${safeNoRawat} • ${safePoli}</small>
                    </td>
                    <td>
                        <div>${safeNama}</div>
                        <small class="text-muted">${safeKode}</small>
                    </td>
                    <td>
                        <span class="badge ${badgeClass}">${item.pelaksana}</span><br/>
                        <small>${safePelaksana}</small>
                    </td>
                    <td class="text-end">${formatCurrency(item.biaya_rawat)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-ulangi-tindakan" data-kode="${safeKode}" title="Pilih tindakan ini untuk kunjungan sekarang">
                            <i class="ti ti-plus"></i> Pilih
                        </button>
                    </td>
                </tr>`;
                tbody.append(row);
            });
        }

        $(document).on('input', '#searchRiwayatTindakan', function() {
            const q = ($(this).val() || '').toLowerCase().trim();
            if (!q) {
                renderRiwayatTindakan(riwayatTindakanCache);
                return;
            }
            const filtered = riwayatTindakanCache.filter((item) => {
                const haystack = [
                    item.nm_perawatan,
                    item.kd_jenis_prw,
                    item.nm_poli,
                    item.nama_pelaksana,
                    item.pelaksana,
                    item.no_rawat,
                    splitTanggal(item.tgl_perawatan)
                ].join(' ').toLowerCase();
                return haystack.includes(q);
            });
            renderRiwayatTindakan(filtered);
        });

        $(document).on('click', '.btn-ulangi-tindakan', function() {
            const kode = $(this).data('kode');
            if (!kode) return;

            if (selectedRows.includes(kode)) {
                showToast('Tindakan sudah dipilih di tabel kiri');
                return;
            }

            $.get(`{{ url('/jenis-perawatan/table') }}`, {
                'search[value]': kode,
                status: '1',
                start: 0,
                length: 10
            }).done((res) => {
                const match = (res.data || []).find(d => d.kd_jenis_prw === kode);
                if (!match) {
                    showToast('Tindakan tidak ditemukan atau tidak aktif di daftar tarif', 'warning');
                    return;
                }
                selectedRows.push(kode);
                selectedDataCache[kode] = match;
                $('#tabelTindakanDokter').DataTable().page(0).draw(false);
                showToast(`Tindakan ${match.nm_perawatan} ditambahkan ke pilihan`);
            });
        });

        function deleteTindakanDokter() {
            const no_rawat = formTindakanDokter.find('#no_rawat').val();
            const kd_dokter = formTindakanDokter.find('#kd_dokter').val();
            const nm_pasien = formTindakanDokter.find('#nm_pasien').val();
            const no_rkm_medis = formTindakanDokter.find('#no_rkm_medis').val();


            Swal.fire({
                title: 'Yakin ?',
                html: `Anda akan menghapus data tindakan ini ?`,
                icon: 'warning',
                showCancelButton: true,
                cancelButtonColor: '#3085d6',
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',

            }).then((result) => {
                if (result.isConfirmed) {
                    const checkedTindakan = $('.tindakan-hasil:checked').map(function() {
                        const $this = $(this);
                        return {
                            kd_jenis_prw: $this.val(),
                            no_rawat: $this.data('rawat'),
                            jam_rawat: $this.data('jam'),
                            tgl_perawatan: $this.data('tgl'),
                            type: $this.data('type')
                        };
                    }).get();

                    $.ajax({
                        url: `{{ url('/pemeriksaan/tindakan-dokter/delete') }}`,
                        method: 'DELETE',
                        data: {
                            no_rawat: no_rawat,
                            no_rawat: no_rawat,
                            kd_dokter: kd_dokter,
                            nm_pasien: nm_pasien,
                            no_rkm_medis: no_rkm_medis,
                            tindakan: checkedTindakan

                        }
                    }).done((response) => {
                        getTindakanDilakukan(no_rawat)
                        showToast('Berhasil Hapus Tindakan')
                    })
                }
            })


        }
    </script>
@endpush
