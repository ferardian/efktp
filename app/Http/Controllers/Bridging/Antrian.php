<?php

namespace App\Http\Controllers\Bridging;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Bpjs\Antrian\AntrianService;

class Antrian extends Controller
{
    protected AntrianService $antrian;

    public function __construct()
    {
        $this->antrian = new AntrianService();
    }

    /**
     * Tambah antrian pasien ke Mobile JKN FKTP
     */
    public function add(Request $request): JsonResponse
    {
        $noKartu = trim($request->no_peserta ?? $request->nomorkartu ?? '');
        if ($noKartu === '-' || strtolower($noKartu) === 'null') $noKartu = '';

        $nik = trim($request->no_ktp ?? $request->nik ?? '');
        if ($nik === '-' || strtolower($nik) === 'null') $nik = '';

        $noHp = trim($request->no_tlp ?? $request->nohp ?? '');
        if ($noHp === '' || $noHp === '-' || strtolower($noHp) === 'null') {
            $noHp = '08000000000';
        }

        $kdDokter = (string) ($request->kd_dokter ?? $request->kdDokter ?? $request->kodedokter ?? '');
        $tglReg   = (string) ($request->tgl_registrasi ?? $request->tanggalperiksa ?? date('Y-m-d'));
        $pendaftaran = new Pendaftaran();
        $jamPraktek = $pendaftaran->getJamPraktek($kdDokter, $tglReg);

        $kdDokterPcare = (int) ($request->kd_dokter_pcare ?? $request->kodedokter ?? 0);
        if (empty($kdDokterPcare) && !empty($kdDokter)) {
            $mapDokter = \App\Models\MapingDokterPcare::where('kd_dokter', $kdDokter)->first();
            if ($mapDokter) {
                $kdDokterPcare = (int) $mapDokter->kd_dokter_pcare;
            }
        }

        $kdPoliPcare = $request->kd_poli_pcare ?? $request->kodepoli ?? '';
        $nmPoliPcare = $request->nm_poli_pcare ?? $request->namapoli ?? '';
        $kdPoliRs    = $request->kd_poli_rs ?? $request->kd_poli ?? '';
        if (empty($kdPoliPcare) && !empty($kdPoliRs)) {
            $mapPoli = \App\Models\MappingPoliklinikPcare::where('kd_poli_rs', $kdPoliRs)->first();
            if ($mapPoli) {
                $kdPoliPcare = $mapPoli->kd_poli_pcare;
                $nmPoliPcare = $mapPoli->nm_poli_pcare;
            }
        }

        $payload = [
            'nomorkartu'    => $noKartu,
            'nik'           => $nik,
            'nohp'          => $noHp,
            'kodepoli'      => $kdPoliPcare,
            'namapoli'      => $nmPoliPcare,
            'norm'          => $request->no_rkm_medis ?? $request->norm,
            'tanggalperiksa'=> date('Y-m-d', strtotime($request->tgl_registrasi ?? $request->tanggalperiksa ?? date('Y-m-d'))),
            'kodedokter'    => $kdDokterPcare,
            'namadokter'    => $request->nm_dokter ?? $request->namadokter ?? 'Dokter Faskes',
            'jampraktek'    => $jamPraktek,
            'nomorantrean'  => $request->no_reg ?? $request->nomorantrean,
            'angkaantrean'  => (int) ($request->no_reg ?? $request->angkaantrean ?? 0),
            'keterangan'    => $request->keterangan ?? 'Peserta harap 30 menit lebih awal guna pencatatan administrasi.',
        ];

        $result = $this->antrian->add($payload);
        return response()->json($result);
    }

    /**
     * Update status antrian (1 = mulai dilayani, 2 = batal)
     */
    public function panggil(Request $request): JsonResponse
    {
        $result = $this->antrian->panggil($request->all());
        return response()->json($result);
    }

    /**
     * Kirim antrean/panggil (status 1 = mulai dilayani) maksimal 1x per no_rawat
     */
    public function panggilSekali(Request $request): JsonResponse
    {
        $noRawat = $request->input('no_rawat', '');
        if (empty($noRawat)) {
            return response()->json(['code' => 422, 'message' => 'no_rawat wajib diisi'], 422);
        }

        $result = $this->antrian->panggilSekali($noRawat);
        return response()->json($result ?? ['code' => 200, 'message' => 'Antrian BPJS tidak aktif / skipped']);
    }

    /**
     * Batalkan antrian pasien
     */
    public function batal(Request $request): JsonResponse
    {
        $result = $this->antrian->batal($request->all());
        return response()->json($result);
    }
}
