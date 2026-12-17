<?php

namespace App\Http\Controllers;

use App\Traits\Track;
use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class KabupatenController extends Controller
{
    use Track;
    function get(Request $request)
    {
        $term = trim((string) $request->kabupaten);
        $query = Kabupaten::where('nm_kab', 'like', "%{$term}%");

        $kdProp = trim((string) $request->kd_prop);
        if ($kdProp !== '' && !in_array($kdProp, ['1', '-', '0'], true) && strlen($kdProp) >= 2) {
            $query->whereRaw('LEFT(CAST(kd_kab AS CHAR), 2) = ?', [$kdProp]);
        }

        $kabupaten = $query->orderBy('nm_kab')->limit(30)->get();
        return response()->json($kabupaten);
    }
    function create(Request $request)
    {
        $kabupaten = Kabupaten::where('nm_kab', $request->kabupaten)
            ->orWhere('kd_kab', $request->kabupaten)->first();
        if (!$kabupaten) {
            try {
                $data = [
                    'nm_kab' => strtoupper($request->kabupaten)
                ];
                $create = Kabupaten::create($data);
                if ($create) {
                    $this->insertSql(new Kabupaten(), $data);
                }
                return response()->json(['message' => 'SUKSES', 'id' => $create->id], 201);
            } catch (QueryException $e) {
                return response()->json($e->errorInfo, 500);
            }
        }
    }
}
