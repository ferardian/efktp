<?php

namespace App\Http\Controllers;

use App\Traits\Track;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

use function PHPUnit\Framework\isEmpty;

class KecamatanController extends Controller
{
    use Track;
    function get(Request $request)
    {
        $term = trim((string) $request->kecamatan);
        $query = Kecamatan::where('nm_kec', 'like', "%{$term}%");

        $kdKab = trim((string) $request->kd_kab);
        $kdProp = trim((string) $request->kd_prop);
        if ($kdKab !== '' && !in_array($kdKab, ['1', '-', '0'], true) && strlen($kdKab) >= 4) {
            $query->whereRaw('LEFT(CAST(kd_kec AS CHAR), 4) = ?', [$kdKab]);
        } elseif ($kdProp !== '' && !in_array($kdProp, ['1', '-', '0'], true) && strlen($kdProp) >= 2) {
            $query->whereRaw('LEFT(CAST(kd_kec AS CHAR), 2) = ?', [$kdProp]);
        }

        $kecamatan = $query->orderBy('nm_kec')->limit(30)->get();
        return response()->json($kecamatan);
    }
    function create(Request $request)
    {
        $kecamatan = Kecamatan::where('nm_kec', $request->kecamatan)
            ->orWhere('kd_kec', $request->kecamatan)
            ->first();
        if ($kecamatan->kd_kec == 0 || !$kecamatan) {
            try {
                $data = [
                    'nm_kec' => strtoupper($request->kecamatan)
                ];
                $create = Kecamatan::create($data);
                if ($create) {
                    $this->insertSql(new Kecamatan(), $data);
                }
                return response()->json(['message' => 'SUKSES', 'id' => $create->id], 201);
            } catch (QueryException $e) {
                return response()->json($e->errorInfo, 500);
            }
        }
    }
}
