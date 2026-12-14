<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep, Telaah &amp; Penyerahan (Terpisah) - {{ $resep->no_resep }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: Arial, sans-serif; font-size: 11.5px; color: #111; margin: 18px; line-height: 1.45; }
        .toolbar { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 12px; margin-bottom: 14px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
        .toolbar-actions { display: flex; align-items: center; gap: 6px; }
        .btn-mode { background: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 11px; font-weight: 600; }
        .btn-mode.active { background: #0f172a; color: #fff; border-color: #0f172a; }
        .btn-print { background: #206bc4; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-weight: bold; }

        .sheet { background: #fff; padding-bottom: 10px; }
        .page-break { page-break-after: always; break-after: page; border-bottom: 2px dashed #cbd5e1; margin-bottom: 24px; padding-bottom: 24px; }
        .header { border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 12px; text-align: center; }
        .header h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 10.5px; }
        .title { text-align: center; font-size: 13.5px; font-weight: bold; text-decoration: underline; margin: 8px 0 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.info td { padding: 2px 4px; vertical-align: top; }
        table.bordered th, table.bordered td { border: 1px solid #333; padding: 5px 7px; }
        table.bordered th { background: #f1f5f9; text-align: left; }
        .text-center { text-align: center !important; }
        .resep-box { border: 1px solid #333; padding: 10px 14px; margin-bottom: 14px; }
        .resep-heading { text-align: center; font-weight: bold; font-size: 13px; letter-spacing: 1px; margin-bottom: 8px; }
        .resep-item { border-bottom: 1px solid #333; padding: 6px 0 7px; }
        .resep-item:last-child { border-bottom: none; padding-bottom: 2px; }
        .resep-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .resep-left { display: flex; align-items: baseline; gap: 10px; flex: 1; }
        .resep-r { font-weight: bold; font-size: 13px; min-width: 20px; }
        .resep-name { font-weight: 600; font-size: 12px; }
        .resep-qty { font-weight: 600; white-space: nowrap; text-align: right; min-width: 90px; }
        .resep-signa { margin-left: 30px; margin-top: 3px; font-size: 11.5px; display: flex; align-items: center; gap: 6px; }
        .resep-signa-dash { display: inline-block; width: 56px; border-bottom: 1.5px dashed #333; height: 1px; }
        .resep-komposisi { margin-left: 30px; font-size: 10px; color: #444; margin-top: 2px; }
        .pio-box { border: 1px solid #333; padding: 10px 12px; margin-bottom: 14px; }
        .pio-list { list-style: none; padding-left: 0; margin: 6px 0 10px; }
        .pio-list li { margin-bottom: 5px; }
        .sign-table { margin-top: 18px; }
        .sign-table td { width: 50%; text-align: center; vertical-align: top; }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
            .page-break { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        }
    </style>
</head>
<body>
    @php
        $sudahSerah = $resep->tgl_penyerahan && $resep->tgl_penyerahan !== '0000-00-00';
        $pioMark = $sudahSerah ? '☑' : '☐';
        $tglPenyerahanText = $sudahSerah ? ($resep->tgl_penyerahan . ' ' . $resep->jam_penyerahan) : '-';
        $dokterNama = $resep->dokter->nm_dokter ?? ($resep->regPeriksa->dokter->nm_dokter ?? '-');
        $pasienNama = $resep->regPeriksa->pasien->nm_pasien ?? '-';
    @endphp

    @if(!request()->boolean('embed'))
    <div class="toolbar no-print">
        <span>Preview Cetak (Model Terpisah 3 Halaman) — <strong>{{ $resep->no_resep }}</strong></span>
        <div class="toolbar-actions">
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep) }}" class="btn-mode">Model 1: Gabung (1 Hal)</a>
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep . '?model=pisah') }}" class="btn-mode active">Model 2: Terpisah (3 Hal)</a>
            <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>
    @endif

    {{-- ==================== HALAMAN 1: RESEP OBAT ==================== --}}
    <div class="sheet page-break">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
        </div>

        <div class="title">RESEP OBAT PASIEN</div>

        <table class="info">
            <tr>
                <td style="width: 130px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td>
                <td style="width: 135px;"><strong>No. Rawat / No. RM</strong></td><td>: {{ $resep->no_rawat }} / {{ $resep->regPeriksa->no_rkm_medis ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Nama Pasien</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->pasien->jk ?? '-' }})</td>
                <td><strong>Tgl. Lahir</strong></td><td>: {{ $resep->regPeriksa->pasien->tgl_lahir ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Poliklinik / Unit</strong></td><td>: {{ $resep->regPeriksa->poliklinik->nm_poli ?? '-' }}</td>
                <td><strong>Dokter Peresep</strong></td><td>: {{ $dokterNama }}</td>
            </tr>
            <tr>
                <td><strong>Tgl. Peresepan</strong></td><td>: {{ $resep->tgl_peresepan }} {{ $resep->jam_peresepan }}</td>
                <td><strong>Penjamin</strong></td><td>: {{ $resep->regPeriksa->penjab->png_jawab ?? '-' }}</td>
            </tr>
        </table>

        <div class="resep-box">
            <div class="resep-heading">RESEP</div>
            @foreach($resep->resepDokter as $rd)
                <div class="resep-item">
                    <div class="resep-row">
                        <div class="resep-left">
                            <span class="resep-r">R/</span>
                            <span class="resep-name">{{ $rd->obat->nama_brng ?? $rd->kode_brng }}</span>
                        </div>
                        <div class="resep-qty">{{ $rd->jml }} {{ $rd->obat->satuan->satuan ?? '' }}</div>
                    </div>
                    <div class="resep-signa">
                        <span>S</span>
                        <span class="resep-signa-dash"></span>
                        <span><strong>{{ $rd->aturan_pakai ?: '-' }}</strong></span>
                    </div>
                </div>
            @endforeach
            @foreach($resep->resepRacikan as $rr)
                <div class="resep-item">
                    <div class="resep-row">
                        <div class="resep-left">
                            <span class="resep-r">R/</span>
                            <span class="resep-name">{{ $rr->nama_racik }} <small style="font-weight: normal;">({{ $rr->metode->nm_racik ?? 'Racikan' }})</small></span>
                        </div>
                        <div class="resep-qty">{{ $rr->jml_dr }} {{ $rr->metode->nm_racik ?? '' }}</div>
                    </div>
                    @if($rr->detail && $rr->detail->count())
                        <div class="resep-komposisi">
                            Komposisi: {{ $rr->detail->map(fn($d) => ($d->obat->nama_brng ?? $d->kode_brng) . ' (' . $d->jml . ')')->implode(', ') }}
                        </div>
                    @endif
                    <div class="resep-signa">
                        <span>S</span>
                        <span class="resep-signa-dash"></span>
                        <span><strong>{{ $rr->aturan_pakai ?: '-' }}</strong></span>
                    </div>
                </div>
            @endforeach
        </div>

        <table class="sign-table">
            <tr>
                <td></td>
                <td>
                    {{ $setting->kabupaten ?? 'Tempat' }}, {{ \Carbon\Carbon::parse($resep->tgl_peresepan)->format('d-m-Y') }}<br>
                    Dokter Peresep,<br>
                    <div style="height: 65px;"></div>
                    <strong>({{ $dokterNama }})</strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- ==================== HALAMAN 2: TELAAH RESEP & TELAAH OBAT ==================== --}}
    <div class="sheet page-break">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
        </div>

        <div class="title">FORMULIR TELAAH RESEP &amp; TELAAH OBAT</div>

        <table class="info">
            <tr>
                <td style="width: 130px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td>
                <td style="width: 135px;"><strong>No. Rawat / No. RM</strong></td><td>: {{ $resep->no_rawat }} / {{ $resep->regPeriksa->no_rkm_medis ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Nama Pasien</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->pasien->jk ?? '-' }})</td>
                <td><strong>Poliklinik / Dokter</strong></td><td>: {{ $resep->regPeriksa->poliklinik->nm_poli ?? '-' }} / {{ $dokterNama }}</td>
            </tr>
        </table>

        <strong>A. Telaah Resep (Saat Resep Diterima / Divalidasi)</strong>
        <table class="bordered" style="margin-top: 5px;">
            <thead>
                <tr>
                    <th style="width: 34px;" class="text-center">No</th>
                    <th>Kriteria Telaah Resep</th>
                    <th style="width: 90px;" class="text-center">Sesuai</th>
                    <th style="width: 170px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rAll = [
                        ['resep_identifikasi_pasien', 'resep_ket_identifikasi_pasien', 'Kejelasan Identitas Pasien'],
                        ['resep_tepat_obat', 'resep_ket_tepat_obat', 'Tepat Obat'],
                        ['resep_tepat_dosis', 'resep_ket_tepat_dosis', 'Tepat Dosis'],
                        ['resep_tepat_cara_pemberian', 'resep_ket_tepat_cara_pemberian', 'Tepat Rute / Cara Pemberian'],
                        ['resep_tepat_waktu_pemberian', 'resep_ket_tepat_waktu_pemberian', 'Tepat Waktu / Frekuensi'],
                        ['resep_ada_tidak_duplikasi_obat', 'resep_ket_ada_tidak_duplikasi_obat', 'Tidak Ada Duplikasi Obat'],
                        ['resep_interaksi_obat', 'resep_ket_interaksi_obat', 'Tidak Ada Interaksi Obat'],
                        ['resep_kontra_indikasi_obat', 'resep_ket_kontra_indikasi_obat', 'Tidak Ada Kontraindikasi'],
                    ];
                @endphp
                @foreach($rAll as $idx => [$f, $k, $lbl])
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $lbl }}</td>
                        <td class="text-center">{{ $telaah->$f ?? '☐ Ya  ☐ Tdk' }}</td>
                        <td>{{ ($telaah->$k ?? '-') !== '-' ? $telaah->$k : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <strong>B. Telaah Obat / 5 Benar (Sebelum Obat Diserahkan)</strong>
        <table class="bordered" style="margin-top: 5px;">
            <thead>
                <tr>
                    <th style="width: 34px;" class="text-center">No</th>
                    <th>Kriteria Telaah Obat</th>
                    <th style="width: 110px;" class="text-center">Sesuai</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $oAll = [
                        ['obat_tepat_pasien', 'Benar Pasien'],
                        ['obat_tepat_obat', 'Benar Obat'],
                        ['obat_tepat_dosis', 'Benar Dosis'],
                        ['obat_tepat_cara_pemberian', 'Benar Cara Pemberian'],
                        ['obat_tepat_waktu_pemberian', 'Benar Waktu Pemberian'],
                    ];
                @endphp
                @foreach($oAll as $idx => [$f, $lbl])
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $lbl }}</td>
                        <td class="text-center"><strong>{{ $telaah->$f ?? '☐ Ya  ☐ Tidak' }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="sign-table">
            <tr>
                <td></td>
                <td>
                    {{ $setting->kabupaten ?? 'Tempat' }}, {{ date('d-m-Y') }}<br>
                    Petugas Penelaah / Apoteker,<br>
                    <div style="height: 65px;"></div>
                    <strong>({{ $telaah->petugas->nama ?? '..............................' }})</strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- ==================== HALAMAN 3: BUKTI PENYERAHAN OBAT & PIO ==================== --}}
    <div class="sheet">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
        </div>

        <div class="title">BUKTI PENYERAHAN OBAT &amp; PEMBERIAN INFORMASI OBAT (PIO)</div>

        <table class="info">
            <tr>
                <td style="width: 130px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td>
                <td style="width: 135px;"><strong>No. Rawat / No. RM</strong></td><td>: {{ $resep->no_rawat }} / {{ $resep->regPeriksa->no_rkm_medis ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Nama Pasien</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->pasien->jk ?? '-' }})</td>
                <td><strong>Tgl/Jam Penyerahan</strong></td><td>: {{ $tglPenyerahanText }}</td>
            </tr>
        </table>

        <div class="resep-box">
            <div class="resep-heading">OBAT YANG DISERAHKAN</div>
            @foreach($resep->resepDokter as $rd)
                <div class="resep-item">
                    <div class="resep-row">
                        <div class="resep-left">
                            <span class="resep-r">R/</span>
                            <span class="resep-name">{{ $rd->obat->nama_brng ?? $rd->kode_brng }}</span>
                        </div>
                        <div class="resep-qty">{{ $rd->jml }} {{ $rd->obat->satuan->satuan ?? '' }}</div>
                    </div>
                    <div class="resep-signa">
                        <span>S</span>
                        <span class="resep-signa-dash"></span>
                        <span><strong>{{ $rd->aturan_pakai ?: '-' }}</strong></span>
                    </div>
                </div>
            @endforeach
            @foreach($resep->resepRacikan as $rr)
                <div class="resep-item">
                    <div class="resep-row">
                        <div class="resep-left">
                            <span class="resep-r">R/</span>
                            <span class="resep-name">{{ $rr->nama_racik }}</span>
                        </div>
                        <div class="resep-qty">{{ $rr->jml_dr }} {{ $rr->metode->nm_racik ?? '' }}</div>
                    </div>
                    <div class="resep-signa">
                        <span>S</span>
                        <span class="resep-signa-dash"></span>
                        <span><strong>{{ $rr->aturan_pakai ?: '-' }}</strong></span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pio-box">
            <strong>Pemberian Informasi Obat (PIO) yang Telah Disampaikan:</strong>
            <ul class="pio-list">
                <li>{{ $pioMark }} Nama, bentuk sediaan, dan kegunaan/indikasi obat</li>
                <li>{{ $pioMark }} Dosis dan cara pemakaian obat yang benar</li>
                <li>{{ $pioMark }} Waktu dan lama pemberian obat (kepatuhan pengobatan)</li>
                <li>{{ $pioMark }} Cara penyimpanan obat yang baik dan benar</li>
                <li>{{ $pioMark }} Kemungkinan efek samping, interaksi, atau kontraindikasi obat</li>
            </ul>
            <div style="font-size: 10.5px; color: #333;">
                <em>Dengan menandatangani bukti ini, pasien/keluarga menyatakan telah menerima obat dalam jumlah dan kondisi baik serta telah memahami informasi penggunaan obat yang diberikan oleh petugas farmasi.</em>
            </div>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    Petugas Farmasi / Apoteker,<br>
                    <div style="height: 65px;"></div>
                    <strong>({{ $telaah->petugas->nama ?? '..............................' }})</strong>
                </td>
                <td>
                    {{ $setting->kabupaten ?? 'Tempat' }}, {{ date('d-m-Y') }}<br>
                    Penerima Obat (Pasien / Keluarga),<br>
                    <div style="height: 65px;"></div>
                    <strong>({{ $pasienNama }})</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
