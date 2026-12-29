<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep POS 58mm - {{ $data->no_resep }}</title>
    <style>
        @page {
            size: 58mm auto;
            margin: 2px 2px 2px 0px;
        }
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
            font-size: 8px;
            line-height: 1.25;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        .header-title {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }
        .header-sub {
            font-size: 7px;
            margin: 1px 0 0 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
        }
        .info-table td {
            padding: 1px 0;
            vertical-align: top;
        }
        .rx-item {
            margin-bottom: 4px;
            padding-bottom: 3px;
            border-bottom: 1px dotted #999;
        }
        .rx-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .rx-name {
            font-weight: bold;
            font-size: 8px;
        }
        .rx-meta {
            font-size: 7.5px;
            padding-left: 8px;
        }
        .racik-list {
            margin: 2px 0 0 10px;
            padding-left: 8px;
            font-size: 7px;
        }
    </style>
</head>
<body>
    @php
        $pasien = $data->regPeriksa->pasien ?? null;
        $penjab = $data->regPeriksa->penjab->png_jawab ?? '-';
        $alamat = $pasien ? trim($pasien->alamat . ($pasien->kel->nm_kel ?? '' ? ', ' . $pasien->kel->nm_kel : '')) : '-';
        $tglResep = (!empty($data->tgl_peresepan) && $data->tgl_peresepan !== '0000-00-00') ? date('d-m-Y', strtotime($data->tgl_peresepan)) : date('d-m-Y');
        $tglLahir = $pasien && !empty($pasien->tgl_lahir) ? date('d-m-Y', strtotime($pasien->tgl_lahir)) : '-';
    @endphp

    <div class="text-center">
        <p class="header-title">{!! nl2br(e(str_replace('|', "\n", $setting->nama_instansi ?? 'KLINIK'))) !!}</p>
        <p class="header-sub">{!! nl2br(e(str_replace('|', "\n", trim(($setting->alamat_instansi ?? '') . ', ' . ($setting->kabupaten ?? ''), ', ')))) !!}</p>
        @if(!empty($setting->kontak))
            <p class="header-sub">Telp: {{ $setting->kontak }}</p>
        @endif
    </div>

    <div class="divider"></div>
    <div class="text-center fw-bold" style="font-size: 8.5px; letter-spacing: 0.4px;">RESEP OBAT</div>
    <div class="divider"></div>

    <table class="info-table">
        <tr>
            <td style="width: 30%;">No. Resep</td>
            <td style="width: 5%;">:</td>
            <td><strong>{{ $data->no_resep }}</strong></td>
        </tr>
        @if(!empty($noKunjungan))
        <tr>
            <td>No. Kunjungan</td>
            <td>:</td>
            <td>{{ $noKunjungan }}</td>
        </tr>
        @endif
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ $tglResep }} {{ $data->jam_peresepan ?? '' }}</td>
        </tr>
        <tr>
            <td>Pasien</td>
            <td>:</td>
            <td><strong>{{ $pasien->nm_pasien ?? '-' }}</strong> ({{ $pasien->jk ?? '-' }})</td>
        </tr>
        <tr>
            <td>Tgl. Lahir</td>
            <td>:</td>
            <td>{{ $tglLahir }} ({{ $data->regPeriksa->umurdaftar ?? '-' }} {{ $data->regPeriksa->sttsumur ?? '' }})</td>
        </tr>
        <tr>
            <td>Penjamin</td>
            <td>:</td>
            <td>{{ $penjab }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $alamat }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    @if($data->resepDokter && count($data->resepDokter))
        @foreach($data->resepDokter as $rd)
            <div class="rx-item">
                <div class="rx-name">R/ {{ $rd->obat->nama_brng ?? $rd->kode_brng }}</div>
                <div class="rx-meta">
                    Jml: <strong>{{ $rd->jml }}</strong> &bull; S: <strong>{{ $rd->aturan_pakai ?: '-' }}</strong>
                </div>
            </div>
        @endforeach
    @endif

    @if($data->resepRacikan && count($data->resepRacikan))
        @if($data->resepDokter && count($data->resepDokter))
            <div class="divider"></div>
        @endif
        <div class="fw-bold" style="font-size: 7.5px; margin-bottom: 2px;">RESEP RACIKAN:</div>
        @foreach($data->resepRacikan as $rr)
            <div class="rx-item">
                <div class="rx-name">R/ {{ $rr->nama_racik }} ({{ $rr->jml_dr }} {{ $rr->metode->nm_racik ?? 'Racikan' }})</div>
                <div class="rx-meta">S: <strong>{{ $rr->aturan_pakai ?: '-' }}</strong></div>
                @if($rr->detail && count($rr->detail))
                    <ul class="racik-list">
                        @foreach($rr->detail as $detail)
                            <li>{{ $detail->obat->nama_brng ?? $detail->kode_brng }} ({{ $detail->kandungan }} mg) x {{ $detail->jml }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    @endif

    <div class="divider"></div>

    <div class="text-center" style="margin-top: 4px;">
        <div style="font-size: 7.5px;">Dokter Penulis Resep,</div>
        <div style="margin: 3px 0;">
            <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG('Ditandatangani oleh ' . ($data->dokter->nm_dokter ?? '-') . ' pada ' . ($data->tgl_peresepan ?? '') . ' ' . ($data->jam_peresepan ?? ''), 'QRCODE') }}" height="44" width="44" alt="QR" />
        </div>
        <div class="fw-bold" style="font-size: 8px; text-decoration: underline;">{{ $data->dokter->nm_dokter ?? '-' }}</div>
        @if(!empty($data->dokter->no_ijn_praktek))
            <div style="font-size: 7px;">SIP: {{ $data->dokter->no_ijn_praktek }}</div>
        @endif
    </div>
</body>
</html>
