<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\PemeriksaanRanap;
use App\Models\RegPeriksa;
use App\Models\Setting;
use App\Models\VerifikasiCpptRanap;
use App\Traits\Track;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Milon\Barcode\DNS2D;
use Yajra\DataTables\DataTables;

class PemeriksaanRanapController extends Controller
{
    use Track;
    public function __construct()
    {
    }

    function get(Request $request)
    {
        $relations = ['regPeriksa' => function ($q) {
            return $q->with(['dokter', 'pasien.alergi', 'triaseIgd' => function ($q) {
                $q->with(['skala1.master', 'skala2.master', 'skala3.master', 'skala4.master', 'skala5.master']);
            }, 'penilaianMedisIgd']);
        }, 'pegawai.dokter'];

        if (Schema::hasTable('verifikasi_cppt_ranap')) {
            $relations[] = 'verifikasi';
        }

        $pemeriksaanRanap = PemeriksaanRanap::with($relations)->where('no_rawat', $request->no_rawat)
            ->orderBy('tgl_perawatan', 'DESC')->orderBy('jam_rawat', 'DESC');

        if ($request->tgl_perawatan && $request->jam_rawat) {
            $pemeriksaanRanap = $pemeriksaanRanap
                ->where('tgl_perawatan',  $request->tgl_perawatan)
                ->where('jam_rawat', $request->jam_rawat)
                ->first();
            if ($pemeriksaanRanap && $pemeriksaanRanap->verifikasi) {
                $this->attachQrToVerifikasi($pemeriksaanRanap->verifikasi);
            }
        } else if ($request->tglCppt1 && $request->tglCppt2) {
            $pemeriksaanRanap = $pemeriksaanRanap
                ->whereBetween('tgl_perawatan', [
                    date('Y-m-d', strtotime($request->tglCppt1)),
                    date('Y-m-d', strtotime($request->tglCppt2))])
                ->get();
            $this->attachQrToCollection($pemeriksaanRanap);
            return response()->json($pemeriksaanRanap);
        } else {
            $pemeriksaanRanap = $pemeriksaanRanap->get();
            $this->attachQrToCollection($pemeriksaanRanap);
            if ($request->datatable) {
                return DataTables::of($pemeriksaanRanap)->make(true);
            }
        }
        return response()->json($pemeriksaanRanap);
    }


    function create(Request $request)
    {
        $data = [
            'no_rawat' => $request->no_rawat,
            'tgl_perawatan' => date('Y-m-d', strtotime($request->tgl_perawatan)),
            'jam_rawat' => $request->jam_rawat,
            'nip' => $request->nip,
            'keluhan' => $request->keluhan,
            'penilaian' => $request->penilaian,
            'pemeriksaan' => $request->pemeriksaan,
            'rtl' => $request->rtl,
            'instruksi' => $request->instruksi,
            'suhu_tubuh' => $request->suhu_tubuh,
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'tensi' => $request->tensi,
            'respirasi' => $request->respirasi,
            'nadi' => $request->nadi,
            'spo2' => $request->spo2,
            'gcs' => $request->gcs,
            'kesadaran' => $request->kesadaran,
            'alergi' => $request->alergi,
            'evaluasi' => '-',
        ];

        try {
            $pemeriksaan = PemeriksaanRanap::create($data);
            if ($pemeriksaan) {
                $this->insertSql(new PemeriksaanRanap(), $data);
                if ($request->boolean('konsul_dpjp') && Schema::hasTable('verifikasi_cppt_ranap')) {
                    $kdDpjp = $this->resolveDpjpDokter($data['no_rawat']);
                    VerifikasiCpptRanap::updateOrCreate(
                        [
                            'no_rawat'      => $data['no_rawat'],
                            'tgl_perawatan' => $data['tgl_perawatan'],
                            'jam_rawat'     => $data['jam_rawat'],
                        ],
                        [
                            'kd_dokter_dpjp' => $kdDpjp,
                            'nip_pengaju'    => $data['nip'],
                            'status'         => 'Menunggu Verifikasi',
                        ]
                    );
                }
            }
        } catch (QueryException $e) {
            return response()->json($e->errorInfo, 500);
        }
        return response()->json('SUKSES', 201);
    }

    function update(Request $request)
    {
        $key = [
            'no_rawat' => $request->no_rawat,
            'tgl_perawatan' => date('Y-m-d', strtotime($request->tgl_perawatan_awal)),
            'nip' => $request->nip,
            'jam_rawat' => $request->jam_rawat_awal,
        ];
        $data = [
            'tgl_perawatan' => date('Y-m-d', strtotime($request->tgl_perawatan)),
            'jam_rawat' => $request->jam_rawat,
            'keluhan' => $request->keluhan,
            'penilaian' => $request->penilaian,
            'pemeriksaan' => $request->pemeriksaan,
            'rtl' => $request->rtl,
            'instruksi' => $request->instruksi,
            'evaluasi' => $request->evaluasi,
            'suhu_tubuh' => $request->suhu_tubuh,
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'tensi' => $request->tensi,
            'respirasi' => $request->respirasi,
            'nadi' => $request->nadi,
            'spo2' => $request->spo2,
            'gcs' => $request->gcs,
            'alergi' => $request->alergi,
            'kesadaran' => $request->kesadaran,
        ];

        $loggedInNik = session()->get('pegawai')->nik ?? session()->get('nik') ?? null;
        if ($loggedInNik && $loggedInNik !== $key['nip']) {
            return response()->json(['message' => 'Hanya pembuat CPPT yang dapat mengubah catatan ini'], 403);
        }

        if (Schema::hasTable('verifikasi_cppt_ranap')) {
            $existingVerif = VerifikasiCpptRanap::where([
                'no_rawat'      => $key['no_rawat'],
                'tgl_perawatan' => $key['tgl_perawatan'],
                'jam_rawat'     => $key['jam_rawat'],
            ])->first();

            if ($existingVerif && $existingVerif->status === 'Terverifikasi') {
                return response()->json(['message' => 'CPPT sudah diverifikasi oleh DPJP dan terkunci'], 403);
            }
        }

        try {
            $pemeriksaan = PemeriksaanRanap::where($key)->update($data);
            if ($pemeriksaan) {
                $this->updateSql(new PemeriksaanRanap(), $data, $key);
                if (Schema::hasTable('verifikasi_cppt_ranap')) {
                    $verifRow = VerifikasiCpptRanap::where([
                        'no_rawat'      => $key['no_rawat'],
                        'tgl_perawatan' => $key['tgl_perawatan'],
                        'jam_rawat'     => $key['jam_rawat'],
                    ])->first();

                    if ($request->boolean('konsul_dpjp')) {
                        $kdDpjp = $this->resolveDpjpDokter($key['no_rawat']);
                        if ($verifRow) {
                            $verifRow->update([
                                'tgl_perawatan'  => $data['tgl_perawatan'],
                                'jam_rawat'      => $data['jam_rawat'],
                                'kd_dokter_dpjp' => $kdDpjp,
                                'status'         => $verifRow->status === 'Terverifikasi' ? 'Terverifikasi' : 'Menunggu Verifikasi',
                            ]);
                        } else {
                            VerifikasiCpptRanap::create([
                                'no_rawat'       => $key['no_rawat'],
                                'tgl_perawatan'  => $data['tgl_perawatan'],
                                'jam_rawat'      => $data['jam_rawat'],
                                'kd_dokter_dpjp' => $kdDpjp,
                                'nip_pengaju'    => $key['nip'],
                                'status'         => 'Menunggu Verifikasi',
                            ]);
                        }
                    } elseif ($verifRow && $verifRow->status !== 'Terverifikasi') {
                        $verifRow->delete();
                    }
                }
            }
            return response()->json('SUKSES', 200);
        } catch (QueryException $e) {
            return response()->json($e->errorInfo, 500);
        }
    }

    function delete(Request $request)
    {
        $key = [
            'no_rawat' => $request->no_rawat,
            'tgl_perawatan' => $request->tgl_perawatan,
            'jam_rawat' => $request->jam_rawat,
        ];
        $loggedInNik = session()->get('pegawai')->nik ?? session()->get('nik') ?? null;
        $cpptOwnerNip = $request->nip ?? PemeriksaanRanap::where($key)->value('nip');
        if ($loggedInNik && $cpptOwnerNip && $loggedInNik !== $cpptOwnerNip) {
            return response()->json(['message' => 'Hanya pembuat CPPT yang dapat menghapus catatan ini'], 403);
        }

        if (Schema::hasTable('verifikasi_cppt_ranap')) {
            $existingVerif = VerifikasiCpptRanap::where($key)->first();
            if ($existingVerif && $existingVerif->status === 'Terverifikasi') {
                return response()->json(['message' => 'CPPT sudah diverifikasi oleh DPJP dan terkunci'], 403);
            }
        }
        try {
            $pemeriksaan = PemeriksaanRanap::where($key)->delete();
            if ($pemeriksaan) {
                $this->deleteSql(new PemeriksaanRanap(), $key);
                if (Schema::hasTable('verifikasi_cppt_ranap')) {
                    VerifikasiCpptRanap::where($key)->delete();
                }
            }
            return response()->json('SUKSES', 200);
        } catch (QueryException $e) {
            return response()->json($e->errorInfo, 500);
        }
    }

    /**
     * Cetak Lembar Catatan Perkembangan Pasien Terintegrasi (CPPT) / Kajian Ulang
     */
    public function printCppt(Request $request, ?string $no_rawat = null)
    {
        $no_rawat = $no_rawat ? urldecode($no_rawat) : $request->get('no_rawat');
        if (!$no_rawat) {
            abort(404, 'Nomor rawat tidak ditemukan');
        }

        $regPeriksa = RegPeriksa::with([
            'pasien',
            'dokter',
            'poliklinik',
            'kamarInap.kamar.bangsal',
        ])->where('no_rawat', $no_rawat)->firstOrFail();

        $relations = ['pegawai.dokter'];
        if (Schema::hasTable('verifikasi_cppt_ranap')) {
            $relations[] = 'verifikasi';
        }
        $query = PemeriksaanRanap::with($relations)
            ->where('no_rawat', $no_rawat);

        if ($request->tglCppt1 && $request->tglCppt2) {
            $query->whereBetween('tgl_perawatan', [
                date('Y-m-d', strtotime($request->tglCppt1)),
                date('Y-m-d', strtotime($request->tglCppt2)),
            ]);
        }

        $listCppt = $query->orderBy('tgl_perawatan', 'ASC')
            ->orderBy('jam_rawat', 'ASC')
            ->get();

        $setting = Setting::first();

        return view('content.print.cpptRanapPdf', compact('regPeriksa', 'listCppt', 'setting', 'request'));
    }

    /**
     * Verifikasi 1 entri CPPT konsulan oleh DPJP
     */
    public function verifikasi(Request $request)
    {
        if (!Schema::hasTable('verifikasi_cppt_ranap')) {
            return response()->json(['message' => 'Tabel verifikasi_cppt_ranap belum dimigrasi'], 500);
        }

        $request->validate([
            'no_rawat'      => 'required|string',
            'tgl_perawatan' => 'required|date',
            'jam_rawat'     => 'required|string',
            'status'        => 'required|in:Terverifikasi,Perlu Revisi',
        ]);

        $tglPerawatan = date('Y-m-d', strtotime($request->tgl_perawatan));
        $cppt = PemeriksaanRanap::where([
            'no_rawat'      => $request->no_rawat,
            'tgl_perawatan' => $tglPerawatan,
            'jam_rawat'     => $request->jam_rawat,
        ])->first();

        if (!$cppt) {
            return response()->json(['message' => 'Data CPPT tidak ditemukan'], 404);
        }

        $verif = VerifikasiCpptRanap::where([
            'no_rawat'      => $request->no_rawat,
            'tgl_perawatan' => $tglPerawatan,
            'jam_rawat'     => $request->jam_rawat,
        ])->first();

        $kdDokterLogin = $this->getLoggedInDokterCode();
        if (!$kdDokterLogin || !$this->isAuthorizedDpjp($request->no_rawat, $verif->kd_dokter_dpjp ?? null)) {
            return response()->json(['message' => 'Hanya DPJP pasien yang berhak memverifikasi CPPT ini'], 403);
        }

        $verif = VerifikasiCpptRanap::updateOrCreate(
            [
                'no_rawat'      => $request->no_rawat,
                'tgl_perawatan' => $tglPerawatan,
                'jam_rawat'     => $request->jam_rawat,
            ],
            [
                'kd_dokter_dpjp'        => $verif->kd_dokter_dpjp ?? $this->resolveDpjpDokter($request->no_rawat),
                'nip_pengaju'           => $verif->nip_pengaju ?? $cppt->nip,
                'status'                => $request->status,
                'catatan_dpjp'          => $request->input('catatan_dpjp'),
                'kd_dokter_verifikator' => $kdDokterLogin,
                'verified_at'           => now(),
            ]
        );

        $freshVerif = $verif->fresh(['dpjp', 'verifikator']);
        if ($freshVerif) {
            $this->attachQrToVerifikasi($freshVerif);
        }

        return response()->json([
            'status'  => 'SUKSES',
            'message' => $request->status === 'Terverifikasi' ? 'CPPT berhasil diverifikasi' : 'CPPT ditandai perlu revisi',
            'data'    => $freshVerif,
        ]);
    }

    /**
     * Verifikasi semua CPPT konsulan yang menunggu pada no_rawat tertentu oleh DPJP
     */
    public function verifikasiSemua(Request $request)
    {
        if (!Schema::hasTable('verifikasi_cppt_ranap')) {
            return response()->json(['message' => 'Tabel verifikasi_cppt_ranap belum dimigrasi'], 500);
        }

        $request->validate([
            'no_rawat' => 'required|string',
        ]);

        $kdDokterLogin = $this->getLoggedInDokterCode();
        if (!$kdDokterLogin || !$this->isAuthorizedDpjp($request->no_rawat)) {
            return response()->json(['message' => 'Hanya DPJP pasien yang berhak memverifikasi CPPT konsulan ini'], 403);
        }

        $kdDpjpDefault = $this->resolveDpjpDokter($request->no_rawat);
        $now = now();

        $updated = VerifikasiCpptRanap::where('no_rawat', $request->no_rawat)
            ->whereIn('status', ['Menunggu Verifikasi', 'Perlu Revisi'])
            ->update([
                'status'                => 'Terverifikasi',
                'kd_dokter_verifikator' => $kdDokterLogin,
                'verified_at'           => $now,
            ]);

        $allCppt = PemeriksaanRanap::where('no_rawat', $request->no_rawat)->get();
        foreach ($allCppt as $row) {
            if ($row->nip === $kdDokterLogin || ($kdDpjpDefault && $row->nip === $kdDpjpDefault)) {
                continue;
            }
            $exists = VerifikasiCpptRanap::where([
                'no_rawat'      => $row->no_rawat,
                'tgl_perawatan' => $row->tgl_perawatan,
                'jam_rawat'     => $row->jam_rawat,
            ])->exists();

            if (!$exists) {
                VerifikasiCpptRanap::create([
                    'no_rawat'              => $row->no_rawat,
                    'tgl_perawatan'         => $row->tgl_perawatan,
                    'jam_rawat'             => $row->jam_rawat,
                    'kd_dokter_dpjp'        => $kdDpjpDefault,
                    'nip_pengaju'           => $row->nip,
                    'status'                => 'Terverifikasi',
                    'kd_dokter_verifikator' => $kdDokterLogin,
                    'verified_at'           => $now,
                ]);
                $updated++;
            }
        }

        return response()->json([
            'status'  => 'SUKSES',
            'message' => $updated > 0 ? "{$updated} CPPT berhasil diverifikasi" : 'Tidak ada CPPT yang menunggu verifikasi',
            'updated' => $updated,
        ]);
    }

    private function resolveDpjpDokter(string $noRawat): ?string
    {
        $kdDokter = RegPeriksa::where('no_rawat', $noRawat)->value('kd_dokter');
        if (!empty($kdDokter) && $kdDokter !== '-') {
            return $kdDokter;
        }
        return DB::table('dpjp_ranap')->where('no_rawat', $noRawat)->value('kd_dokter');
    }

    private function getLoggedInDokterCode(): ?string
    {
        $nik = session()->get('pegawai')->nik ?? session()->get('nik') ?? null;
        if (!$nik) {
            return null;
        }
        return Dokter::where('kd_dokter', $nik)->value('kd_dokter');
    }

    private function isAuthorizedDpjp(string $noRawat, ?string $targetDpjp = null): bool
    {
        $kdDokterLogin = $this->getLoggedInDokterCode();
        if (!$kdDokterLogin) {
            return false;
        }

        if ($targetDpjp && $kdDokterLogin === $targetDpjp) {
            return true;
        }

        $regDpjp = RegPeriksa::where('no_rawat', $noRawat)->value('kd_dokter');
        if ($regDpjp && $kdDokterLogin === $regDpjp) {
            return true;
        }

        return DB::table('dpjp_ranap')
            ->where('no_rawat', $noRawat)
            ->where('kd_dokter', $kdDokterLogin)
            ->exists();
    }

    private function attachQrToCollection($collection): void
    {
        if (!$collection || $collection->isEmpty()) {
            return;
        }
        $instansi = Setting::value('nama_instansi') ?? 'e-FKTP';
        foreach ($collection as $item) {
            if ($item->verifikasi ?? null) {
                $this->attachQrToVerifikasi($item->verifikasi, $instansi);
            }
        }
    }

    private function attachQrToVerifikasi($verif, ?string $instansi = null): void
    {
        if (!$verif || $verif->status !== 'Terverifikasi') {
            return;
        }
        $instansi = $instansi ?: (Setting::value('nama_instansi') ?? 'e-FKTP');
        $dpjpNama = $verif->verifikator->nm_dokter ?? $verif->dpjp->nm_dokter ?? '-';
        $dpjpKode = $verif->kd_dokter_verifikator ?? $verif->kd_dokter_dpjp ?? '-';
        $waktu = $verif->verified_at ? $verif->verified_at->format('d/m/Y H:i:s') : '-';

        $qrText = "TERVERIFIKASI DPJP\nFaskes: {$instansi}\nNo. Rawat: {$verif->no_rawat}\nDPJP: {$dpjpNama} ({$dpjpKode})\nWaktu: {$waktu}";
        try {
            $png = (new DNS2D())->getBarcodePNG($qrText, 'QRCODE', 3, 3, [21, 128, 61]);
            $verif->setAttribute('qr_png', 'data:image/png;base64,' . $png);
        } catch (\Throwable $e) {
            $verif->setAttribute('qr_png', null);
        }
    }
}
