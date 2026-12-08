<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>General Consent - {{ $data->no_surat }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; line-height: 1.45; }
        .header { border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; }
        .title { text-align: center; font-size: 14px; font-weight: bold; text-decoration: underline; margin: 12px 0 4px; }
        .subtitle { text-align: center; font-size: 11px; margin-bottom: 14px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.info td { padding: 3px 6px; vertical-align: top; }
        table.info td.label { width: 190px; font-weight: bold; }
        ol.terms { padding-left: 18px; margin: 8px 0 18px; }
        ol.terms li { margin-bottom: 6px; text-align: justify; }
        .sign-grid { width: 100%; margin-top: 24px; }
        .sign-grid td { width: 50%; text-align: center; vertical-align: top; }
        .ttd-img { max-height: 75px; margin: 6px auto; display: block; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Cetak</button>
    </div>

    <div class="header">
        <h2>{{ $setting->nama_instansi ?? 'FASILITAS PELAYANAN KESEHATAN' }}</h2>
        <p>{{ $setting->alamat_instansi ?? '' }} {{ $setting->kabupaten ?? '' }} {{ $setting->propinsi ?? '' }}</p>
        <p>Telp: {{ $setting->kontak ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
    </div>

    <div class="title">PERSETUJUAN UMUM (GENERAL CONSENT)</div>
    <div class="subtitle">Nomor: {{ $data->no_surat }}</div>

    <table class="info">
        <tr>
            <td class="label">No. Rawat / No. RM</td>
            <td>: {{ $data->no_rawat }} / {{ $data->regPeriksa->no_rkm_medis ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pasien</td>
            <td>: {{ $data->regPeriksa->pasien->nm_pasien ?? '-' }} ({{ $data->regPeriksa->pasien->jk ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label">Tanggal Lahir</td>
            <td>: {{ $data->regPeriksa->pasien->tgl_lahir ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Poliklinik / Unit</td>
            <td>: {{ $data->regPeriksa->poliklinik->nm_poli ?? '-' }}</td>
        </tr>
    </table>

    <p>Yang bertanda tangan di bawah ini:</p>
    <table class="info">
        <tr><td class="label">Nama Pembuat Pernyataan</td><td>: {{ $data->nama_pj }} ({{ $data->jkpj == 'L' ? 'Laki-laki' : 'Perempuan' }}, {{ $data->umur_pj }})</td></tr>
        <tr><td class="label">No. KTP / Identitas</td><td>: {{ $data->no_ktppj }}</td></tr>
        <tr><td class="label">No. Telepon / HP</td><td>: {{ $data->no_telp }}</td></tr>
        <tr><td class="label">Bertindak Atas / Hubungan</td><td>: {{ $data->bertindak_atas }} (Pengobatan kepada: {{ $data->pengobatan_kepada }})</td></tr>
        <tr><td class="label">Nilai / Keyakinan Khusus</td><td>: {{ $data->nilai_kepercayaan ?: '-' }}</td></tr>
    </table>

    <p>Dengan ini menyatakan telah menerima informasi dan menyetujui ketentuan pelayanan sebagai berikut:</p>
    <ol class="terms">
        <li><strong>Persetujuan Perawatan dan Pengobatan:</strong> Saya menyetujui untuk dilakukan pemeriksaan, perawatan, dan pengobatan yang diperlukan sesuai standar pelayanan medis.</li>
        <li><strong>Hak dan Kewajiban Pasien:</strong> Saya telah memahami hak dan kewajiban pasien serta tata tertib yang berlaku di fasilitas pelayanan kesehatan.</li>
        <li><strong>Kerahasiaan &amp; Pelepasan Informasi:</strong> Saya memberi wewenang kepada fasilitas kesehatan untuk menjaga kerahasiaan rekam medis serta melepaskan informasi medis yang diperlukan kepada pihak penjamin/asuransi/BPJS Kesehatan atau fasilitas rujukan sesuai peraturan perundang-undangan.</li>
        <li><strong>Barang Berharga:</strong> Saya memahami bahwa fasilitas kesehatan tidak bertanggung jawab atas kehilangan atau kerusakan barang berharga milik pasien/keluarga yang dibawa selama pelayanan.</li>
        <li><strong>Kewajiban Biaya:</strong> Saya memahami dan menyetujui ketentuan pembiayaan atas pelayanan kesehatan yang diberikan sesuai tarif atau ketentuan penjaminan yang berlaku.</li>
    </ol>

    <table class="sign-grid">
        <tr>
            <td>
                Petugas Pemberi Informasi,<br>
                <div style="height: 80px;"></div>
                <strong>({{ $data->petugas->nama ?? $data->nip }})</strong>
            </td>
            <td>
                {{ $setting->kabupaten ?? 'Tempat' }}, {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}<br>
                Pembuat Pernyataan,
                @if($data->bukti && $data->bukti->photo)
                    <img src="{{ asset($data->bukti->photo) }}" alt="TTD" class="ttd-img">
                @else
                    <div style="height: 80px;"></div>
                @endif
                <strong>({{ $data->nama_pj }})</strong>
            </td>
        </tr>
    </table>
</body>
</html>
