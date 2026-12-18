<?php

namespace App\Services\Bpjs\Antrian;

class AntrianService extends AntrianClient
{
    /**
     * Tambah antrian pasien ke Mobile JKN FKTP
     *
     * @param array $data
     *   - nomorkartu    : no kartu BPJS (kosong jika non-BPJS)
     *   - nik           : NIK pasien
     *   - nohp          : no HP pasien
     *   - kodepoli      : kode poli PCare
     *   - namapoli      : nama poli
     *   - norm          : no rekam medis
     *   - tanggalperiksa: tanggal periksa (yyyy-mm-dd HH:mm:ss)
     *   - kodedokter    : kode dokter PCare
     *   - namadokter    : nama dokter
     *   - jampraktek    : jam praktek (HH:mm-HH:mm)
     *   - nomorantrean  : no antrian (no_reg)
     *   - angkaantrean  : angka antrian (integer)
     *   - keterangan    : pesan keterangan
     */
    public function add(array $data): array
    {
        $payload = [
            'nomorkartu'    => $data['nomorkartu'] ?? '',
            'nik'           => $data['nik'] ?? '',
            'nohp'          => $data['nohp'] ?? '',
            'kodepoli'      => $data['kodepoli'],
            'namapoli'      => $data['namapoli'],
            'norm'          => $data['norm'],
            'tanggalperiksa'=> $data['tanggalperiksa'],
            'kodedokter'    => $data['kodedokter'],
            'namadokter'    => $data['namadokter'],
            'jampraktek'    => $data['jampraktek'],
            'nomorantrean'  => $data['nomorantrean'],
            'angkaantrean'  => (int) $data['angkaantrean'],
            'keterangan'    => $data['keterangan'] ?? 'Peserta harap 30 menit lebih awal guna pencatatan administrasi.',
        ];

        return $this->post('antrean/add', $payload);
    }

    /**
     * Update status antrian (mulai dilayani atau batal)
     *
     * @param array $data
     *   - tanggalperiksa: yyyy-mm-dd
     *   - kodepoli      : kode poli PCare
     *   - nomorkartu    : no kartu BPJS (kosong jika non-BPJS)
     *   - status        : 1 = mulai dilayani, 2 = batal
     *   - waktu         : Unix timestamp dalam milliseconds
     */
    public function panggil(array $data): array
    {
        $payload = [
            'tanggalperiksa' => $data['tanggalperiksa'],
            'kodepoli'       => $data['kodepoli'],
            'nomorkartu'     => $data['nomorkartu'] ?? '',
            'status'         => (int) $data['status'],
            'waktu'          => (int) $data['waktu'],
        ];

        return $this->post('antrean/panggil', $payload);
    }

    /**
     * Batalkan antrian pasien
     *
     * @param array $data
     *   - tanggalperiksa: yyyy-mm-dd
     *   - kodepoli      : kode poli PCare
     *   - nomorkartu    : no kartu BPJS (kosong jika non-BPJS)
     *   - alasan        : alasan pembatalan
     */
    public function batal(array $data): array
    {
        $payload = [
            'tanggalperiksa' => $data['tanggalperiksa'],
            'kodepoli'       => $data['kodepoli'],
            'nomorkartu'     => $data['nomorkartu'] ?? '',
            'alasan'         => $data['alasan'] ?? 'pasien batal periksa',
        ];

        return $this->post('antrean/batal', $payload);
    }

    /**
     * Kirim antrean/panggil (status 1 = mulai dilayani) maksimal 1x per no_rawat.
     */
    public function panggilSekali(string $noRawat): ?array
    {
        if (!config('bpjs.antrian.enabled', false)) {
            return null;
        }

        $cacheKey = 'antrol_panggil_sent:' . $noRawat;
        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            return [
                'code'    => 200,
                'message' => 'Status mulai dilayani sudah pernah dikirim',
                'skipped' => true,
            ];
        }

        try {
            $regPeriksa = \App\Models\RegPeriksa::where('no_rawat', $noRawat)
                ->with(['pasien', 'poliklinik.maping'])
                ->first();

            if (!$regPeriksa) {
                return null;
            }

            $kdPoliPcare = $regPeriksa->poliklinik->maping->kd_poli_pcare ?? '';
            if (empty($kdPoliPcare)) {
                return null;
            }

            $noPeserta = trim($regPeriksa->pasien->no_peserta ?? '');
            if ($noPeserta === '-' || strtolower($noPeserta) === 'null') {
                $noPeserta = '';
            }

            $payload = [
                'tanggalperiksa' => date('Y-m-d', strtotime($regPeriksa->tgl_registrasi)),
                'kodepoli'       => $kdPoliPcare,
                'nomorkartu'     => $noPeserta,
                'status'         => 1,
                'waktu'          => (int) (microtime(true) * 1000),
            ];

            $res = $this->panggil($payload);

            \Illuminate\Support\Facades\Log::info("[ANTRIAN PANGGIL TASK 1] no_rawat: {$noRawat}", [
                'payload'  => $payload,
                'response' => $res,
            ]);

            $code = (int) ($res['metadata']['code'] ?? $res['metaData']['code'] ?? 500);
            $msg  = $res['metadata']['message'] ?? $res['metaData']['message'] ?? ($res['response'] ?? 'Gagal update status antrean');

            if ($code === 200) {
                \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addDays(2));
                if (\Illuminate\Support\Facades\Schema::hasTable('efktp_antrean_sumber')) {
                    \App\Models\EfktpAntreanSumber::where('no_rawat', $noRawat)
                        ->update(['antrean_panggil_sent' => true]);
                }
            }

            return [
                'code'    => $code,
                'message' => is_string($msg) ? $msg : json_encode($msg),
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("[ANTRIAN PANGGIL TASK 1 ERROR] no_rawat: {$noRawat} - " . $e->getMessage());
            return [
                'code'    => 500,
                'message' => $e->getMessage(),
            ];
        }
    }
}
