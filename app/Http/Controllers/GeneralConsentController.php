<?php

namespace App\Http\Controllers;

use App\Models\RegPeriksa;
use App\Models\Setting;
use App\Models\SuratPersetujuanUmum;
use App\Models\SuratPersetujuanUmumPembuatPernyataan;
use App\Traits\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GeneralConsentController extends Controller
{
    use Track;

    public function getByNoRawat(Request $request, ?string $no_rawat = null): JsonResponse
    {
        $no_rawat = $request->no_rawat ?? $no_rawat;
        if (!$no_rawat) {
            return response()->json(['success' => false, 'message' => 'No rawat diperlukan'], 400);
        }

        $regPeriksa = RegPeriksa::with(['pasien', 'poliklinik', 'dokter'])
            ->where('no_rawat', $no_rawat)
            ->first();

        $data = SuratPersetujuanUmum::with(['petugas', 'bukti', 'regPeriksa.pasien'])
            ->where('no_rawat', $no_rawat)
            ->orderBy('tanggal', 'desc')
            ->orderBy('no_surat', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
            'reg_periksa' => $regPeriksa,
        ]);
    }

    public function show(string $no_surat): JsonResponse
    {
        $data = SuratPersetujuanUmum::with(['petugas', 'bukti', 'regPeriksa.pasien', 'regPeriksa.poliklinik'])
            ->where('no_surat', $no_surat)
            ->first();

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data General Consent tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function generateNoSurat(string $tanggal): string
    {
        $prefix = 'SPU' . date('Ymd', strtotime($tanggal));
        $last = SuratPersetujuanUmum::where('no_surat', 'like', $prefix . '%')
            ->orderBy('no_surat', 'desc')
            ->first();

        if ($last) {
            $lastNum = (int) substr($last->no_surat, -4);
            $nextNum = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '0001';
        }

        return $prefix . $nextNum;
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required|string',
            'tanggal' => 'required|date',
            'pengobatan_kepada' => 'required|in:Suami,Istri,Anak,Ayah,Ibu,Saudara,Keponakan,Adik,Kakak,Orang Tua,Diri Sendiri,-',
            'nama_pj' => 'required|string|max:50',
            'umur_pj' => 'required|string|max:7',
            'no_ktppj' => 'required|string|max:20',
            'jkpj' => 'required|in:L,P',
            'bertindak_atas' => 'required|in:Suami,Istri,Anak,Ayah,Saudara,Keponakan,Cucu,Kakek,Nenek,Kakak,Adik,Diri Sendiri',
            'no_telp' => 'required|string|max:30',
        ]);

        DB::beginTransaction();
        try {
            $isNew = empty($request->no_surat);
            $noSurat = $isNew
                ? $this->generateNoSurat($request->tanggal)
                : $request->no_surat;

            $nip = $request->nip ?: (session()->get('pegawai')->nik ?? session()->get('nik') ?? '-');
            if (!DB::table('petugas')->where('nip', $nip)->exists()) {
                $nip = DB::table('petugas')->where('nip', '-')->exists()
                    ? '-'
                    : (DB::table('petugas')->value('nip') ?? '-');
            }

            $data = [
                'no_surat' => $noSurat,
                'no_rawat' => $request->no_rawat,
                'tanggal' => $request->tanggal,
                'pengobatan_kepada' => $request->pengobatan_kepada,
                'nilai_kepercayaan' => mb_substr(trim((string) ($request->nilai_kepercayaan ?? '-')) ?: '-', 0, 50),
                'nama_pj' => mb_substr(trim($request->nama_pj), 0, 50),
                'umur_pj' => mb_substr(trim($request->umur_pj), 0, 7),
                'no_ktppj' => mb_substr(trim($request->no_ktppj), 0, 20),
                'jkpj' => $request->jkpj,
                'bertindak_atas' => $request->bertindak_atas,
                'no_telp' => mb_substr(trim($request->no_telp), 0, 30),
                'nip' => $nip,
            ];

            $record = SuratPersetujuanUmum::updateOrCreate(
                ['no_surat' => $noSurat],
                $data
            );

            if ($request->filled('ttd_pembuat') && str_contains($request->ttd_pembuat, 'data:image')) {
                $photoPath = $this->saveSignatureImage($request->ttd_pembuat, 'gc_' . $noSurat);
                SuratPersetujuanUmumPembuatPernyataan::updateOrCreate(
                    ['no_surat' => $noSurat],
                    ['photo' => $photoPath]
                );
            }

            if ($isNew) {
                $this->insertSql(new SuratPersetujuanUmum(), $data);
            } else {
                $this->updateSql(new SuratPersetujuanUmum(), $data, ['no_surat' => $noSurat]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'General Consent berhasil disimpan',
                'data' => $record->load(['petugas', 'bukti']),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan General Consent: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request): JsonResponse
    {
        $noSurat = $request->no_surat;
        if (!$noSurat) {
            return response()->json(['success' => false, 'message' => 'Nomor surat diperlukan'], 400);
        }

        $record = SuratPersetujuanUmum::with('bukti')->where('no_surat', $noSurat)->first();
        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        if ($record->bukti && !empty($record->bukti->photo)) {
            $fullPath = public_path($record->bukti->photo);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $this->deleteSql(new SuratPersetujuanUmum(), ['no_surat' => $noSurat]);
        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'General Consent berhasil dihapus',
        ]);
    }

    public function print(string $no_surat)
    {
        $data = SuratPersetujuanUmum::with(['petugas', 'bukti', 'regPeriksa.pasien', 'regPeriksa.poliklinik'])
            ->where('no_surat', $no_surat)
            ->firstOrFail();

        $setting = Setting::first();

        return view('content.erm.print.general_consent', compact('data', 'setting'));
    }

    protected function saveSignatureImage(string $base64Image, string $prefix): string
    {
        $dir = public_path('images/ttd_general_consent');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $parts = explode(',', $base64Image);
        $decoded = base64_decode(end($parts));
        $filename = $prefix . '_' . time() . '.png';
        File::put($dir . DIRECTORY_SEPARATOR . $filename, $decoded);

        return 'images/ttd_general_consent/' . $filename;
    }
}
