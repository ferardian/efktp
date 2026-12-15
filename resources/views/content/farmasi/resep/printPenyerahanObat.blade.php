<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Telaah &amp; Penyerahan Obat - {{ $resep->no_resep }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; margin: 18px; line-height: 1.35; }
        .toolbar { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 12px; margin-bottom: 12px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
        .toolbar-actions { display: flex; align-items: center; gap: 6px; }
        .btn-mode { background: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 11px; font-weight: 600; }
        .btn-mode.active { background: #0f172a; color: #fff; border-color: #0f172a; }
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
        .resep-box { border: 1px solid #333; padding: 8px 12px 10px; margin-bottom: 8px; }
        .resep-heading { text-align: center; font-weight: bold; font-size: 12.5px; letter-spacing: 1px; margin-bottom: 6px; }
        .resep-item { border-bottom: 1px solid #333; padding: 4px 0 5px; }
        .resep-item:last-child { border-bottom: none; padding-bottom: 2px; }
        .resep-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .resep-left { display: flex; align-items: baseline; gap: 10px; flex: 1; }
        .resep-r { font-weight: bold; font-size: 12px; min-width: 18px; }
        .resep-name { font-weight: 600; font-size: 11.5px; }
        .resep-qty { font-weight: 600; white-space: nowrap; text-align: right; min-width: 85px; }
        .resep-signa { margin-left: 28px; margin-top: 2px; font-size: 11px; display: flex; align-items: center; gap: 6px; }
        .resep-signa-dash { display: inline-block; width: 52px; border-bottom: 1.5px dashed #333; height: 1px; }
        .resep-komposisi { margin-left: 28px; font-size: 9.5px; color: #444; margin-top: 1px; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    @if(!request()->boolean('embed'))
    <div class="toolbar no-print">
        <span>Preview Formulir (Model Gabung 1 Halaman) — <strong>{{ $resep->no_resep }}</strong></span>
        <div class="toolbar-actions">
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep) }}" class="btn-mode active">Model 1: Gabung (1 Hal)</a>
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep . '?model=pisah') }}" class="btn-mode">Model 2: Terpisah (2 Hal)</a>
            <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>
    @endif

    <div class="header">
        <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
        <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
        <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
    </div>

    <div class="title">FORMULIR RESEP, TELAAH &amp; PENYERAHAN OBAT</div>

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

    {{-- DAFTAR OBAT (FORMAT RESEP R/) --}}
    <div class="section-title">DAFTAR OBAT YANG DISERAHKAN</div>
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

    {{-- TELAAH RESEP --}}
    <div class="section-title">TELAAH RESEP (SAAT RESEP DITERIMA / DIVALIDASI)</div>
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

    {{-- TELAAH OBAT (5 BENAR) --}}
    <div class="section-title">TELAAH OBAT / 5 BENAR (SEBELUM OBAT DISERAHKAN)</div>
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

    {{-- BUKTI PENYERAHAN & PIO --}}
    @php $sudahSerah = $resep->tgl_penyerahan && $resep->tgl_penyerahan !== '0000-00-00'; $pioMark = $sudahSerah ? '☑' : '☐'; @endphp
    <div class="section-title">BUKTI PENYERAHAN OBAT &amp; PEMBERIAN INFORMASI OBAT (PIO)</div>
    <div class="pio-box">
        <div><strong>Informasi yang Telah Disampaikan kepada Pasien / Keluarga:</strong></div>
        <div class="pio-grid">
            <span>{{ $pioMark }} Nama &amp; Kegunaan/Indikasi Obat</span>
            <span>{{ $pioMark }} Dosis &amp; Cara Pemakaian</span>
            <span>{{ $pioMark }} Waktu &amp; Lama Pemberian</span>
            <span>{{ $pioMark }} Cara Penyimpanan Obat</span>
            <span>{{ $pioMark }} Kemungkinan Efek Samping / Kontraindikasi</span>
        </div>
        <div style="font-size: 10px; color: #333;">
            <em>Dengan menandatangani formulir ini, pasien/keluarga menyatakan telah menerima obat dalam jumlah dan kondisi baik serta memahami informasi penggunaan obat yang diberikan.</em>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    Petugas Farmasi / Apoteker,<br>
                    <div style="height: 55px;"></div>
                    <strong>({{ $namaPetugas ?? $telaah->petugas->nama ?? '..............................' }})</strong>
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
