<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep, Telaah &amp; Penyerahan (10x20cm) - {{ $resep->no_resep }}</title>
    <style>
        @page { size: 10cm 20cm; margin: 5mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 9px; color: #111; margin: 10px; line-height: 1.3; background: #e2e8f0; }
        .toolbar { background: #f8fafc; border: 1px solid #cbd5e1; padding: 6px 10px; margin: 0 auto 12px; max-width: 10cm; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; gap: 6px; flex-wrap: wrap; }
        .toolbar-actions { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
        .btn-mode { background: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 4px 7px; border-radius: 4px; text-decoration: none; font-size: 9px; font-weight: 600; }
        .btn-mode.active { background: #0f172a; color: #fff; border-color: #0f172a; }
        .btn-print { background: #206bc4; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 9px; }

        .sheet {
            background: #fff;
            width: 10cm;
            min-height: 20cm;
            margin: 0 auto 14px;
            padding: 5mm;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        }
        .page-break { page-break-after: always; break-after: page; }
        .header { border-bottom: 1.5px solid #000; padding-bottom: 4px; margin-bottom: 6px; text-align: center; }
        .header h2 { margin: 0; font-size: 11px; text-transform: uppercase; }
        .header p { margin: 1px 0; font-size: 8px; }
        .title { text-align: center; font-size: 10px; font-weight: bold; text-decoration: underline; margin: 4px 0 6px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.info td { padding: 1px 2px; vertical-align: top; font-size: 8.5px; }
        table.bordered th, table.bordered td { border: 1px solid #333; padding: 2.5px 4px; font-size: 8px; }
        table.bordered th { background: #f1f5f9; text-align: left; }
        .text-center { text-align: center !important; }

        .resep-box { border: 1px solid #333; padding: 5px 7px; margin-bottom: 8px; }
        .resep-heading { text-align: center; font-weight: bold; font-size: 9.5px; letter-spacing: 0.8px; margin-bottom: 4px; }
        .resep-item { border-bottom: 1px solid #333; padding: 3px 0 4px; }
        .resep-item:last-child { border-bottom: none; padding-bottom: 1px; }
        .resep-row { display: flex; justify-content: space-between; align-items: baseline; gap: 6px; }
        .resep-left { display: flex; align-items: baseline; gap: 5px; flex: 1; min-width: 0; }
        .resep-r { font-weight: bold; font-size: 9.5px; min-width: 14px; }
        .resep-name { font-weight: 600; font-size: 9px; word-break: break-word; }
        .resep-qty { font-weight: 600; white-space: nowrap; text-align: right; font-size: 8.5px; }
        .resep-signa { margin-left: 19px; margin-top: 2px; font-size: 8.5px; display: flex; align-items: center; gap: 4px; }
        .resep-signa-dash { display: inline-block; width: 32px; border-bottom: 1px dashed #333; height: 1px; }
        .resep-komposisi { margin-left: 19px; font-size: 7.5px; color: #444; margin-top: 1px; }

        .pio-box { border: 1px solid #333; padding: 5px 7px; margin-bottom: 8px; font-size: 8.5px; }
        .pio-list { list-style: none; padding-left: 0; margin: 4px 0 6px; }
        .pio-list li { margin-bottom: 3px; }
        .sign-table { margin-top: 8px; }
        .sign-table td { width: 50%; text-align: center; vertical-align: top; font-size: 8.5px; }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; background: #fff; }
            .sheet { width: 100%; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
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
        <span>Preview (10 × 20 cm) — <strong>{{ $resep->no_resep }}</strong></span>
        <div class="toolbar-actions">
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep) }}" class="btn-mode">Model 1 (A4)</a>
            <a href="{{ url('/farmasi/resep/penyerahan/print/' . $resep->no_resep . '?model=pisah') }}" class="btn-mode active">Model 2 (10×20)</a>
            <button class="btn-print" onclick="window.print()">Cetak</button>
        </div>
    </div>
    @endif

    {{-- ==================== HALAMAN 1: RESEP OBAT ==================== --}}
    <div class="sheet page-break">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }}</p>
        </div>

        <div class="title">RESEP OBAT PASIEN</div>

        <table class="info">
            <tr><td style="width: 78px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td></tr>
            <tr><td><strong>No. Rawat / RM</strong></td><td>: {{ $resep->no_rawat }} / {{ $resep->regPeriksa->no_rkm_medis ?? '-' }}</td></tr>
            <tr><td><strong>Nama Pasien</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->pasien->jk ?? '-' }})</td></tr>
            <tr><td><strong>Tgl. Lahir</strong></td><td>: {{ $resep->regPeriksa->pasien->tgl_lahir ?? '-' }}</td></tr>
            <tr><td><strong>Poliklinik</strong></td><td>: {{ $resep->regPeriksa->poliklinik->nm_poli ?? '-' }}</td></tr>
            <tr><td><strong>Dokter</strong></td><td>: {{ $dokterNama }}</td></tr>
            <tr><td><strong>Tgl. Resep</strong></td><td>: {{ $resep->tgl_peresepan }} {{ $resep->jam_peresepan }}</td></tr>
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
                    <div style="height: 38px;"></div>
                    <strong>({{ $dokterNama }})</strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- ==================== HALAMAN 2: TELAAH RESEP & TELAAH OBAT ==================== --}}
    <div class="sheet page-break">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }}</p>
        </div>

        <div class="title">FORMULIR TELAAH RESEP &amp; TELAAH OBAT</div>

        <table class="info">
            <tr><td style="width: 78px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td></tr>
            <tr><td><strong>Pasien / RM</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->no_rkm_medis ?? '-' }})</td></tr>
            <tr><td><strong>Poli / Dokter</strong></td><td>: {{ $resep->regPeriksa->poliklinik->nm_poli ?? '-' }} / {{ $dokterNama }}</td></tr>
        </table>

        <strong style="font-size: 8.5px;">A. Telaah Resep</strong>
        <table class="bordered" style="margin-top: 3px;">
            <thead>
                <tr>
                    <th style="width: 18px;" class="text-center">No</th>
                    <th>Kriteria Telaah Resep</th>
                    <th style="width: 48px;" class="text-center">Sesuai</th>
                    <th style="width: 58px;">Ket</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rAll = [
                        ['resep_identifikasi_pasien', 'resep_ket_identifikasi_pasien', 'Identitas Pasien'],
                        ['resep_tepat_obat', 'resep_ket_tepat_obat', 'Tepat Obat'],
                        ['resep_tepat_dosis', 'resep_ket_tepat_dosis', 'Tepat Dosis'],
                        ['resep_tepat_cara_pemberian', 'resep_ket_tepat_cara_pemberian', 'Tepat Rute/Cara'],
                        ['resep_tepat_waktu_pemberian', 'resep_ket_tepat_waktu_pemberian', 'Tepat Waktu'],
                        ['resep_ada_tidak_duplikasi_obat', 'resep_ket_ada_tidak_duplikasi_obat', 'Tidak Duplikasi'],
                        ['resep_interaksi_obat', 'resep_ket_interaksi_obat', 'Tidak Interaksi'],
                        ['resep_kontra_indikasi_obat', 'resep_ket_kontra_indikasi_obat', 'Tidak Kontraindikasi'],
                    ];
                @endphp
                @foreach($rAll as $idx => [$f, $k, $lbl])
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $lbl }}</td>
                        <td class="text-center">{{ $telaah->$f ?? '☐Y ☐T' }}</td>
                        <td>{{ ($telaah->$k ?? '-') !== '-' ? $telaah->$k : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <strong style="font-size: 8.5px;">B. Telaah Obat (5 Benar)</strong>
        <table class="bordered" style="margin-top: 3px;">
            <thead>
                <tr>
                    <th style="width: 18px;" class="text-center">No</th>
                    <th>Kriteria Telaah Obat</th>
                    <th style="width: 58px;" class="text-center">Sesuai</th>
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
                        <td class="text-center"><strong>{{ $telaah->$f ?? '☐ Ya ☐ Tdk' }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="sign-table">
            <tr>
                <td></td>
                <td>
                    {{ $setting->kabupaten ?? 'Tempat' }}, {{ date('d-m-Y') }}<br>
                    Petugas Penelaah,<br>
                    <div style="height: 36px;"></div>
                    <strong>({{ $telaah->petugas->nama ?? '.....................' }})</strong>
                </td>
            </tr>
        </table>
    </div>

    {{-- ==================== HALAMAN 3: BUKTI PENYERAHAN OBAT & PIO ==================== --}}
    <div class="sheet">
        <div class="header">
            <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
            <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }}</p>
            <p>Telp: {{ $setting->kontak ?? '-' }}</p>
        </div>

        <div class="title">BUKTI PENYERAHAN OBAT &amp; PIO</div>

        <table class="info">
            <tr><td style="width: 78px;"><strong>No. Resep</strong></td><td>: {{ $resep->no_resep }}</td></tr>
            <tr><td><strong>Pasien / RM</strong></td><td>: {{ $pasienNama }} ({{ $resep->regPeriksa->no_rkm_medis ?? '-' }})</td></tr>
            <tr><td><strong>Tgl. Serah</strong></td><td>: {{ $tglPenyerahanText }}</td></tr>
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
            <strong>Informasi Obat (PIO) yang Disampaikan:</strong>
            <ul class="pio-list">
                <li>{{ $pioMark }} Nama, bentuk, &amp; indikasi obat</li>
                <li>{{ $pioMark }} Dosis &amp; cara pemakaian</li>
                <li>{{ $pioMark }} Waktu &amp; lama pemberian</li>
                <li>{{ $pioMark }} Cara penyimpanan obat</li>
                <li>{{ $pioMark }} Efek samping / kontraindikasi</li>
            </ul>
            <div style="font-size: 7.8px; color: #333;">
                <em>Pasien/keluarga menyatakan telah menerima obat sesuai jumlah &amp; memahami informasi penggunaan obat.</em>
            </div>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    Petugas Farmasi,<br>
                    <div style="height: 36px;"></div>
                    <strong>({{ $telaah->petugas->nama ?? '.....................' }})</strong>
                </td>
                <td>
                    Penerima Obat,<br>
                    <div style="height: 36px;"></div>
                    <strong>({{ $pasienNama }})</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
