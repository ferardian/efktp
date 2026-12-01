<?php

namespace App\Http\Controllers\Bridging;

use App\Http\Controllers\Controller;
use App\Services\SatuSehat\SatuSehatImmunizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SatuSehatImmunizationController extends Controller
{
    protected SatuSehatImmunizationService $service;

    public function __construct(SatuSehatImmunizationService $service)
    {
        $this->service = $service;
    }

    /**
     * View Immunization monitoring
     */
    public function immunizationIndex()
    {
        return view('content.satusehat.immunization');
    }

    /**
     * Get list of Immunization (JSON)
     */
    public function getImmunizationData(Request $request): JsonResponse
    {
        $params = $request->only(['tgl_awal', 'tgl_akhir', 'search', 'status']);
        try {
            $data = $this->service->getImmunizationList($params);
            return response()->json([
                'success' => true,
                'data'    => $data,
                'message' => 'Data Imunisasi berhasil diambil'
            ]);
        } catch (\Exception $e) {
            Log::channel('satusehat')->error('Gagal mengambil data Imunisasi: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync single Immunization
     */
    public function syncImmunization(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat'      => 'required',
            'tgl_perawatan' => 'required',
            'jam'           => 'required',
            'kode_brng'     => 'required',
        ]);

        $customOverrides = [];
        if ($request->filled('lot_number')) {
            $customOverrides['lot_number'] = $request->lot_number;
        }
        if ($request->filled('dose_number')) {
            $customOverrides['dose_number'] = $request->dose_number;
        }
        if ($request->filled('reason_code')) {
            $customOverrides['reason_code'] = $request->reason_code;
        }
        if ($request->filled('reason_display')) {
            $customOverrides['reason_display'] = $request->reason_display;
        }
        if ($request->filled('expiration_date')) {
            $customOverrides['expiration_date'] = $request->expiration_date;
        }

        $res = $this->service->syncImmunization(
            $request->no_rawat,
            $request->tgl_perawatan,
            $request->jam,
            $request->kode_brng,
            $request->no_batch ?? '',
            $request->no_faktur ?? '',
            $customOverrides
        );

        return response()->json($res, $res['success'] ? 200 : 400);
    }

    /**
     * Batch sync Immunization
     */
    public function syncBatchImmunization(Request $request): JsonResponse
    {
        $request->validate([
            'tgl_awal'  => 'required|date',
            'tgl_akhir' => 'required|date',
            'keys'      => 'nullable|array'
        ]);

        try {
            $res = $this->service->syncBatchImmunization(
                $request->tgl_awal,
                $request->tgl_akhir,
                $request->keys ?? []
            );

            return response()->json([
                'success' => true,
                'message' => "Proses sinkronisasi Imunisasi selesai. Berhasil: {$res['success']}, Gagal: {$res['error']}, Dilewati: {$res['skip']}.",
                'data'    => $res
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan sinkronisasi batch: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View Mapping Vaksin Satu Sehat
     */
    public function mappingVaksinIndex()
    {
        return view('content.satusehat.mapping_vaksin');
    }

    /**
     * Get list of databarang & mapping vaksin
     */
    public function getMappingVaksinData(Request $request): JsonResponse
    {
        $search = $request->search;
        $status = $request->status ?? 'all'; // all, mapped, unmapped

        $query = DB::table('databarang AS db')
            ->leftJoin('satu_sehat_mapping_vaksin AS mv', 'mv.kode_brng', '=', 'db.kode_brng')
            ->leftJoin('kodesatuan AS ks', 'ks.kode_sat', '=', 'db.kode_sat')
            ->where('db.status', '1')
            ->select([
                'db.kode_brng',
                'db.nama_brng',
                'db.expire',
                DB::raw("COALESCE(ks.satuan, db.kode_sat, '-') AS satuan"),
                'mv.vaksin_code',
                'mv.vaksin_system',
                'mv.vaksin_display',
                'mv.route_code',
                'mv.route_system',
                'mv.route_display',
                'mv.dose_quantity_code',
                'mv.dose_quantity_system',
                'mv.dose_quantity_unit',
            ]);

        if ($status === 'mapped') {
            $query->whereNotNull('mv.kode_brng');
        } elseif ($status === 'unmapped') {
            $query->whereNull('mv.kode_brng');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('db.kode_brng', 'LIKE', "%{$search}%")
                  ->orWhere('db.nama_brng', 'LIKE', "%{$search}%")
                  ->orWhere('mv.vaksin_code', 'LIKE', "%{$search}%")
                  ->orWhere('mv.vaksin_display', 'LIKE', "%{$search}%");
            });
        } elseif ($status === 'all') {
            // Default: prioritaskan yang sudah dimapping atau mengandung kata kunci vaksin agar ringan
            $query->where(function ($q) {
                $q->whereNotNull('mv.kode_brng')
                  ->orWhere('db.nama_brng', 'LIKE', '%vaksin%')
                  ->orWhere('db.nama_brng', 'LIKE', '%vaccine%')
                  ->orWhere('db.nama_brng', 'LIKE', '%imunisasi%')
                  ->orWhere('db.nama_brng', 'LIKE', '%bcg%')
                  ->orWhere('db.nama_brng', 'LIKE', '%dpt%')
                  ->orWhere('db.nama_brng', 'LIKE', '%polio%')
                  ->orWhere('db.nama_brng', 'LIKE', '%campak%')
                  ->orWhere('db.nama_brng', 'LIKE', '%hepatitis%')
                  ->orWhere('db.nama_brng', 'LIKE', '%rotavirus%')
                  ->orWhere('db.nama_brng', 'LIKE', '%influenza%')
                  ->orWhere('db.nama_brng', 'LIKE', '%varisela%')
                  ->orWhere('db.nama_brng', 'LIKE', '%pcv%')
                  ->orWhere('db.nama_brng', 'LIKE', '%ipv%')
                  ->orWhere('db.nama_brng', 'LIKE', '%mr %')
                  ->orWhere('db.nama_brng', 'LIKE', '%mmr%');
            });
        }

        $data = $query->orderByRaw('CASE WHEN mv.kode_brng IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('db.nama_brng')
            ->limit(250)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * Save / Update Mapping Vaksin
     */
    public function saveMappingVaksin(Request $request): JsonResponse
    {
        $request->validate([
            'kode_brng'          => 'required|string|exists:databarang,kode_brng',
            'vaksin_code'        => ['required', 'string', 'max:50', 'regex:/93/'],
            'vaksin_system'      => 'required|string|max:150',
            'vaksin_display'     => 'required|string|max:200',
            'route_code'         => 'required|string|max:50',
            'route_system'       => 'required|string|max:150',
            'route_display'      => 'required|string|max:100',
            'dose_quantity_code' => 'required|string|max:20',
            'dose_quantity_unit' => 'required|string|max:50',
        ], [
            'vaksin_code.regex' => 'Kode KFA Vaksin di SATU SEHAT harus mengandung angka "93" (contoh: 93001281).',
        ]);

        DB::table('satu_sehat_mapping_vaksin')->updateOrInsert(
            ['kode_brng' => $request->kode_brng],
            [
                'vaksin_code'          => trim($request->vaksin_code),
                'vaksin_system'        => trim($request->vaksin_system),
                'vaksin_display'       => trim($request->vaksin_display),
                'route_code'           => trim($request->route_code),
                'route_system'         => trim($request->route_system),
                'route_display'        => trim($request->route_display),
                'dose_quantity_code'   => trim($request->dose_quantity_code),
                'dose_quantity_system' => trim($request->dose_quantity_system ?: 'http://unitsofmeasure.org'),
                'dose_quantity_unit'   => trim($request->dose_quantity_unit),
                'updated_at'           => now(),
                'created_at'           => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Mapping vaksin berhasil disimpan.',
        ]);
    }

    /**
     * Delete Mapping Vaksin
     */
    public function deleteMappingVaksin(string $kode_brng): JsonResponse
    {
        DB::table('satu_sehat_mapping_vaksin')->where('kode_brng', $kode_brng)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mapping vaksin berhasil dihapus.',
        ]);
    }
}

