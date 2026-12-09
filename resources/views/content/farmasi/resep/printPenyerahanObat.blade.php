<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Telaah &amp; Penyerahan Obat - {{ $resep->no_resep }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; margin: 18px; line-height: 1.35; }
        .toolbar { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 12px; margin-bottom: 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; }
        .btn-print { background: #206bc4; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .header { border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 10px; text-align: center; }
        .header h2 { margin: 0; font-size: 14.5px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 10px; }
        .title { text-align: center; font-size: 13px; font-weight: bold; text-decoration: underline; margin: 6px 0 10px; }
        .section-title { font-weight: bold; font-size: 11px; background: #e2e8f0; padding: 3px 6px; border: 1px solid #333; border-bottom: none; margin-top: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.info td { padding: 2px 4px; vertical-align: top; }
        table.bordered th, table.bordered td { border: 1px solid #333; padding: 3px 6px; }
        table.bordered th { background: #f1f5f9; text-align: left; }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .pio-box { border: 1px solid #333; padding: 6px 8px; margin-bottom: 10px; }
        .pio-grid { display: flex; flex-wrap: wrap; gap: 6px 18px; margin: 4px 0 6px; }
        .pio-grid span { font-size: 10.5px; }
        .sign-table { margin-top: 10px; }
        .sign-table td { width: 50%; text-align: center; vertical-align: top; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <span>Preview Formulir Telaah &amp; Penyerahan Obat — <strong>{{ $resep->no_resep }}</strong></span>
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
        <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
        <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
    </div>

    <div class="title">FORMULIR TELAAH RESEP, TELAAH OBAT &amp; PENYERAHAN OBAT</div>

    <table class="info">
        <tr>
            <td style="width: 130px;"><strong>No. Resep</strong></td>
            <td>: {{ $resep->no_resep }}</td>
            <td style="width: 135px;"><strong>No. Rawat / No. RM</strong></td>
            <td>: {{ $resep->no_rawat }} / {{ $resep->regPeriksa->no_rkm_medis ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Nama Pasien</strong></td>
            <td>: {{ $resep->regPeriksa->pasien->nm_pasien ?? '-' }} ({{ $resep->regPeriksa->pasien->jk ?? '-' }})</td>
            <td><strong>Tgl. Lahir</strong></td>
            <td>: {{ $resep->regPeriksa->pasien->tgl_lahir ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Poliklinik / Unit</strong></td>
            <td>: {{ $resep->regPeriksa->poliklinik->nm_poli ?? '-' }}</td>
            <td><strong>Dokter Peresep</strong></td>
            <td>: {{ $resep->dokter->nm_dokter ?? ($resep->regPeriksa->dokter->nm_dokter ?? '-') }}</td>
        </tr>
        <tr>
            <td><strong>Tgl/Jam Validasi</strong></td>
            <td>: {{ $resep->tgl_perawatan }} {{ $resep->jam }}</td>
            <td><strong>Tgl/Jam Penyerahan</strong></td>
            <td>: {{ ($resep->tgl_penyerahan && $resep->tgl_penyerahan !== '0000-00-00') ? $resep->tgl_penyerahan . ' ' . $resep->jam_penyerahan : '-' }}</td>
        </tr>
    </table>

    {{-- DAFTAR OBAT --}}
    <div class="section-title">DAFTAR OBAT YANG DISERAHKAN</div>
    <table class="bordered">
        <thead>
            <tr>
                <th style="width: 28px;" class="text-center">No</th>
                <th>Nama Obat / Racikan</th>
                <th style="width: 85px;" class="text-right">Jumlah</th>
                <th>Aturan Pakai</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($resep->resepDokter as $rd)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $rd->obat->nama_brng ?? $rd->kode_brng }}</td>
                    <td class="text-right">{{ $rd->jml }} {{ $rd->obat->satuan->satuan ?? '' }}</td>
                    <td>{{ $rd->aturan_pakai ?: '-' }}</td>
                </tr>
            @endforeach
            @foreach($resep->resepRacikan as $rr)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>
                        <strong>{{ $rr->nama_racik }}</strong> ({{ $rr->metode->nm_racik ?? 'Racikan' }})
                        @if($rr->detail && $rr->detail->count())
                            <div style="font-size: 9.5px; color: #444;">
                                Komposisi: {{ $rr->detail->map(fn($d) => ($d->obat->nama_brng ?? $d->kode_brng) . ' (' . $d->jml . ')')->implode(', ') }}
                            </div>
                        @endif
                    </td>
                    <td class="text-right">{{ $rr->jml_dr }}</td>
                    <td>{{ $rr->aturan_pakai ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- TAHAP 1: TELAAH RESEP --}}
    <div class="section-title">TAHAP 1 — TELAAH RESEP (SAAT RESEP DITERIMA / DIVALIDASI)</div>
    @php
        $rLeft = [
            ['resep_identifikasi_pasien', 'resep_ket_identifikasi_pasien', '1. Kejelasan Identitas Pasien'],
            ['resep_tepat_obat', 'resep_ket_tepat_obat', '2. Tepat Obat'],
            ['resep_tepat_dosis', 'resep_ket_tepat_dosis', '3. Tepat Dosis'],
            ['resep_tepat_cara_pemberian', 'resep_ket_tepat_cara_pemberian', '4. Tepat Rute / Cara Pemberian'],
        ];
        $rRight = [
            ['resep_tepat_waktu_pemberian', 'resep_ket_tepat_waktu_pemberian', '5. Tepat Waktu / Frekuensi'],
            ['resep_ada_tidak_duplikasi_obat', 'resep_ket_ada_tidak_duplikasi_obat', '6. Tidak Ada Duplikasi Obat'],
            ['resep_interaksi_obat', 'resep_ket_interaksi_obat', '7. Tidak Ada Interaksi Obat'],
            ['resep_kontra_indikasi_obat', 'resep_ket_kontra_indikasi_obat', '8. Tidak Ada Kontraindikasi'],
        ];
    @endphp
    <table class="bordered">
        <thead>
            <tr>
                <th>Kriteria Telaah Resep (1–4)</th>
                <th style="width: 46px;" class="text-center">Ya/Tdk</th>
                <th style="width: 70px;">Ket</th>
                <th>Kriteria Telaah Resep (5–8)</th>
                <th style="width: 46px;" class="text-center">Ya/Tdk</th>
                <th style="width: 70px;">Ket</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 0; $i < 4; $i++)
                @php
                    [$fL, $kL, $lblL] = $rLeft[$i];
                    [$fR, $kR, $lblR] = $rRight[$i];
                @endphp
                <tr>
                    <td>{{ $lblL }}</td>
                    <td class="text-center">{{ $telaah->$fL ?? '☐ / ☐' }}</td>
                    <td>{{ ($telaah->$kL ?? '-') !== '-' ? $telaah->$kL : '' }}</td>
                    <td>{{ $lblR }}</td>
                    <td class="text-center">{{ $telaah->$fR ?? '☐ / ☐' }}</td>
                    <td>{{ ($telaah->$kR ?? '-') !== '-' ? $telaah->$kR : '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    {{-- TAHAP 2: TELAAH OBAT (5 BENAR) --}}
    <div class="section-title">TAHAP 2 — TELAAH OBAT / 5 BENAR (SEBELUM OBAT DISERAHKAN)</div>
    @php
        $oItems = [
            ['obat_tepat_pasien', '1. Benar Pasien'],
            ['obat_tepat_obat', '2. Benar Obat'],
            ['obat_tepat_dosis', '3. Benar Dosis'],
            ['obat_tepat_cara_pemberian', '4. Benar Cara Pemberian'],
            ['obat_tepat_waktu_pemberian', '5. Benar Waktu Pemberian'],
        ];
    @endphp
    <table class="bordered">
        <thead>
            <tr>
                @foreach($oItems as [$f, $lbl])
                    <th class="text-center">{{ $lbl }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach($oItems as [$f, $lbl])
                    <td class="text-center"><strong>{{ $telaah->$f ?? '☐ Ya  ☐ Tidak' }}</strong></td>
                @endforeach
            </tr>
        </tbody>
    </table>

    {{-- TAHAP 3: BUKTI PENYERAHAN & PIO --}}
    <div class="section-title">TAHAP 3 — BUKTI PENYERAHAN OBAT &amp; PEMBERIAN INFORMASI OBAT (PIO)</div>
    <div class="pio-box">
        <div><strong>Informasi yang Telah Disampaikan kepada Pasien / Keluarga:</strong></div>
        <div class="pio-grid">
            <span>☑ Nama &amp; Kegunaan/Indikasi Obat</span>
            <span>☑ Dosis &amp; Cara Pemakaian</span>
            <span>☑ Waktu &amp; Lama Pemberian</span>
            <span>☑ Cara Penyimpanan Obat</span>
            <span>☑ Kemungkinan Efek Samping / Kontraindikasi</span>
        </div>
        <div style="font-size: 10px; color: #333;">
            <em>Dengan menandatangani formulir ini, pasien/keluarga menyatakan telah menerima obat dalam jumlah dan kondisi baik serta memahami informasi penggunaan obat yang diberikan.</em>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    Petugas Farmasi / Apoteker,<br>
                    <div style="height: 55px;"></div>
                    <strong>({{ $telaah->petugas->nama ?? '..............................' }})</strong>
                </td>
                <td>
                    {{ $setting->kabupaten ?? 'Tempat' }}, {{ date('d-m-Y') }}<br>
                    Penerima Obat (Pasien / Keluarga),<br>
                    <div style="height: 55px;"></div>
                    <strong>({{ $resep->regPeriksa->pasien->nm_pasien ?? '..............................' }})</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
