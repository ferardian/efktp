<?php

namespace App\Http\Controllers;

use App\Models\SetAkunRalan;
use App\Models\TindakanDokter;
use App\Traits\ResponseHandlerTrait;
use App\Traits\Track;
use DB;
use Exception;
use Illuminate\Http\Request;

class TindakanDokterController extends Controller
{
    use ResponseHandlerTrait, Track;
    function create(Request $request)
    {
        $data = $request->all();

        try {
            $tindakan = (new \App\Action\TindakanDokterAction())->handleCreate($data);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);

        }
        return $this->success($tindakan['data']);
    }

    function delete(Request $request)
    {
        $data = $request->all();
        try {
            $tindakan = (new \App\Action\TindakanDokterAction())->handleDelete($data);
            return $this->success($tindakan);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    function get(Request $request)
    {
        $no_rawat = $request->no_rawat;
        
        $dr = \App\Models\TindakanDokter::with(['tindakan', 'dokter'])
            ->where('no_rawat', $no_rawat)->get()->map(function($item) {
                $item->pelaksana = 'Dokter';
                $item->nama_pelaksana = $item->dokter->nm_dokter ?? '-';
                $item->type = 'dr';
                return $item;
            });

        $pr = \App\Models\TindakanPetugas::with(['tindakan', 'petugas'])
            ->where('no_rawat', $no_rawat)->get()->map(function($item) {
                $item->pelaksana = 'Petugas';
                $item->nama_pelaksana = $item->petugas->nama ?? '-';
                $item->type = 'pr';
                return $item;
            });

        $drpr = \App\Models\TindakanDokterPetugas::with(['tindakan', 'dokter', 'petugas'])
            ->where('no_rawat', $no_rawat)->get()->map(function($item) {
                $item->pelaksana = 'Dokter & Petugas';
                $item->nama_pelaksana = ($item->dokter->nm_dokter ?? '-') . ' & ' . ($item->petugas->nama ?? '-');
                $item->type = 'drpr';
                return $item;
            });

        $data = $dr->concat($pr)->concat($drpr);
        
        return $this->success($data);
    }

    function history(Request $request)
    {
        $noRkmMedis = $request->input('no_rkm_medis');
        $excludeNoRawat = $request->input('exclude_no_rawat');

        if (empty($noRkmMedis)) {
            return $this->success([]);
        }

        $baseQuery = function (string $table, string $type, string $pelaksana) use ($noRkmMedis, $excludeNoRawat) {
            $q = DB::table("{$table} as t")
                ->join('reg_periksa as rp', 't.no_rawat', '=', 'rp.no_rawat')
                ->join('jns_perawatan as jp', 't.kd_jenis_prw', '=', 'jp.kd_jenis_prw')
                ->leftJoin('poliklinik as pol', 'rp.kd_poli', '=', 'pol.kd_poli')
                ->where('rp.no_rkm_medis', $noRkmMedis);

            if (!empty($excludeNoRawat)) {
                $q->where('t.no_rawat', '!=', $excludeNoRawat);
            }

            $select = [
                't.no_rawat',
                't.kd_jenis_prw',
                't.tgl_perawatan',
                't.jam_rawat',
                't.biaya_rawat',
                'jp.nm_perawatan',
                DB::raw("COALESCE(pol.nm_poli, '-') as nm_poli"),
                DB::raw("'{$type}' as type"),
                DB::raw("'{$pelaksana}' as pelaksana"),
            ];

            if ($type === 'dr') {
                $q->leftJoin('dokter as d', 't.kd_dokter', '=', 'd.kd_dokter');
                $select[] = DB::raw("COALESCE(d.nm_dokter, '-') as nama_pelaksana");
            } elseif ($type === 'pr') {
                $q->leftJoin('petugas as p', 't.nip', '=', 'p.nip');
                $select[] = DB::raw("COALESCE(p.nama, '-') as nama_pelaksana");
            } else {
                $q->leftJoin('dokter as d', 't.kd_dokter', '=', 'd.kd_dokter')
                  ->leftJoin('petugas as p', 't.nip', '=', 'p.nip');
                $select[] = DB::raw("CONCAT(COALESCE(d.nm_dokter, '-'), ' & ', COALESCE(p.nama, '-')) as nama_pelaksana");
            }

            return $q->select($select)
                ->orderByDesc('t.tgl_perawatan')
                ->orderByDesc('t.jam_rawat')
                ->limit(100)
                ->get();
        };

        $merged = $baseQuery('rawat_jl_dr', 'dr', 'Dokter')
            ->concat($baseQuery('rawat_jl_pr', 'pr', 'Petugas'))
            ->concat($baseQuery('rawat_jl_drpr', 'drpr', 'Dokter & Petugas'))
            ->sortByDesc(fn ($item) => $item->tgl_perawatan . ' ' . $item->jam_rawat)
            ->take(100)
            ->values();

        return $this->success($merged);
    }






}
