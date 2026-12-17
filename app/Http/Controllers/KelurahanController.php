<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Traits\Track;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class KelurahanController extends Controller
{
    use Track;
    function get(Request $request)
    {
        $term = trim((string) $request->kelurahan);
        $isHierarchical = Cache::remember('region_is_hierarchical', 3600, function () {
            return DB::table('kelurahan')
                ->whereRaw('CHAR_LENGTH(CAST(kd_kel AS CHAR)) >= 10')
                ->exists();
        });

        if ($isHierarchical) {
            $query = DB::table('kelurahan')
                ->select(['kd_kel', 'nm_kel']);

            if ($term !== '') {
                $query->where('nm_kel', 'like', "%{$term}%");
            }

            $kdKec = trim((string) $request->kd_kec);
            $kdKab = trim((string) $request->kd_kab);
            $kdProp = trim((string) $request->kd_prop);

            if ($kdKec !== '' && !in_array($kdKec, ['1', '-', '0'], true) && ctype_digit($kdKec) && strlen($kdKec) >= 6) {
                $prefix = substr($kdKec, 0, 6);
                $query->whereBetween('kd_kel', [(int) ($prefix . '0000'), (int) ($prefix . '9999')]);
            } elseif ($kdKab !== '' && !in_array($kdKab, ['1', '-', '0'], true) && ctype_digit($kdKab) && strlen($kdKab) >= 4) {
                $prefix = substr($kdKab, 0, 4);
                $query->whereBetween('kd_kel', [(int) ($prefix . '000000'), (int) ($prefix . '999999')]);
            } elseif ($kdProp !== '' && !in_array($kdProp, ['1', '-', '0'], true) && ctype_digit($kdProp) && strlen($kdProp) >= 2) {
                $prefix = substr($kdProp, 0, 2);
                $query->whereBetween('kd_kel', [(int) ($prefix . '00000000'), (int) ($prefix . '99999999')]);
            }

            $rows = $query->orderBy('nm_kel')->limit(30)->get();

            $kecIds = [];
            $kabIds = [];
            $propIds = [];
            foreach ($rows as $row) {
                $kdStr = (string) $row->kd_kel;
                if (strlen($kdStr) >= 10) {
                    $kecIds[] = substr($kdStr, 0, 6);
                    $kabIds[] = substr($kdStr, 0, 4);
                    $propIds[] = substr($kdStr, 0, 2);
                }
            }

            $kecMap = !empty($kecIds) ? DB::table('kecamatan')->whereIn('kd_kec', array_unique($kecIds))->pluck('nm_kec', 'kd_kec') : collect();
            $kabMap = !empty($kabIds) ? DB::table('kabupaten')->whereIn('kd_kab', array_unique($kabIds))->pluck('nm_kab', 'kd_kab') : collect();
            $propMap = !empty($propIds) ? DB::table('propinsi')->whereIn('kd_prop', array_unique($propIds))->pluck('nm_prop', 'kd_prop') : collect();

            $result = $rows->map(function ($row) use ($kecMap, $kabMap, $propMap) {
                $kdStr = (string) $row->kd_kel;
                $kdKecRow = strlen($kdStr) >= 10 ? substr($kdStr, 0, 6) : null;
                $kdKabRow = strlen($kdStr) >= 10 ? substr($kdStr, 0, 4) : null;
                $kdPropRow = strlen($kdStr) >= 10 ? substr($kdStr, 0, 2) : null;

                return [
                    'kd_kel'          => $row->kd_kel,
                    'nm_kel'          => $row->nm_kel,
                    'kd_kec'          => $kdKecRow,
                    'nm_kec'          => $kdKecRow ? ($kecMap->get($kdKecRow) ?? $kecMap->get((int) $kdKecRow)) : null,
                    'kd_kab'          => $kdKabRow,
                    'nm_kab'          => $kdKabRow ? ($kabMap->get($kdKabRow) ?? $kabMap->get((int) $kdKabRow)) : null,
                    'kd_prop'         => $kdPropRow,
                    'nm_prop'         => $kdPropRow ? ($propMap->get($kdPropRow) ?? $propMap->get((int) $kdPropRow)) : null,
                    'is_hierarchical' => true,
                ];
            });

            return response()->json($result);
        }

        // Fallback untuk DB legacy (kode wilayah auto-increment / non-hierarki)
        $kelurahan = Kelurahan::where('nm_kel', 'like', "%{$term}%")
            ->orderBy('nm_kel')
            ->limit(50)
            ->get();

        $kdKelList = $kelurahan->pluck('kd_kel')->filter(fn ($v) => !in_array((string) $v, ['0', '1', '-'], true))->values();
        $historyMap = collect();
        if ($kdKelList->isNotEmpty()) {
            $historyRows = DB::table('pasien as ps')
                ->leftJoin('kecamatan as kc', 'ps.kd_kec', '=', 'kc.kd_kec')
                ->leftJoin('kabupaten as kb', 'ps.kd_kab', '=', 'kb.kd_kab')
                ->leftJoin('propinsi as p', 'ps.kd_prop', '=', 'p.kd_prop')
                ->whereIn('ps.kd_kel', $kdKelList)
                ->whereNotIn('ps.kd_kec', ['0', '1', '-'])
                ->select([
                    'ps.kd_kel',
                    'ps.kd_kec',
                    'kc.nm_kec',
                    'ps.kd_kab',
                    'kb.nm_kab',
                    'ps.kd_prop',
                    'p.nm_prop',
                    DB::raw('COUNT(*) as total'),
                ])
                ->groupBy('ps.kd_kel', 'ps.kd_kec', 'kc.nm_kec', 'ps.kd_kab', 'kb.nm_kab', 'ps.kd_prop', 'p.nm_prop')
                ->orderByDesc('total')
                ->get();

            $historyMap = $historyRows->unique('kd_kel')->keyBy('kd_kel');
        }

        $result = $kelurahan->map(function ($row) use ($historyMap) {
            $item = $row->toArray();
            $hint = $historyMap->get($row->kd_kel);
            $item['kd_kec'] = $hint->kd_kec ?? null;
            $item['nm_kec'] = $hint->nm_kec ?? null;
            $item['kd_kab'] = $hint->kd_kab ?? null;
            $item['nm_kab'] = $hint->nm_kab ?? null;
            $item['kd_prop'] = $hint->kd_prop ?? null;
            $item['nm_prop'] = $hint->nm_prop ?? null;
            $item['is_hierarchical'] = false;
            return $item;
        });

        return response()->json($result);
    }
    function create(Request $request)
    {
        $kelurahan = Kelurahan::where('nm_kel', $request->kelurahan)
            ->orWhere('kd_kel', $request->kelurahan)->first();
        if (!$kelurahan) {
            try {
                $data = [
                    'nm_kel' => strtoupper($request->kelurahan)
                ];
                $create = Kelurahan::create($data);
                if ($create) {
                    $this->insertSql(new Kelurahan(), $data);
                }
                return response()->json(['message' => 'SUKSES', 'id' => $create->id], 201);
            } catch (QueryException $e) {
                return response()->json($e->errorInfo, 500);
            }
        }
    }
}
