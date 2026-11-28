<?php

namespace App\Http\Controllers\Lab\Permintaan;

use App\Models\Lab\Permintaan\PermintaanLab;
use App\Http\Controllers\Controller;
use App\Traits\ResponseHandlerTrait;
use App\Traits\Track;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermintaanLabController extends Controller
{
    use Track, ResponseHandlerTrait;

    private $permintaan;
    public function __construct()
    {
        $this->permintaan = new PermintaanLab();
    }


	function index()
	{
		return view('content.laboratorium.permintaan');
	}

	function pendingCount(): JsonResponse
	{
		$count = $this->permintaan
			->where('tgl_permintaan', date('Y-m-d'))
			->where(function ($q) {
				$q->where('tgl_hasil', '0000-00-00')
				  ->orWhereNull('tgl_hasil');
			})
			->count();

		return response()->json(['count' => $count]);
	}
    function get(Request $request)
    {
		if($request->dataTable){
			return $this->getDataTable($request);
		}
        $permintaan = $this->permintaan->where('no_rawat', $request->no_rawat)
            ->with(['pemeriksaan' => function ($q) {
                return $q->with([
                    'jenis' => function ($q) {
                        return $q->select(['kd_jenis_prw', 'nm_perawatan']);
                    }, 'detail.item' => function ($q) {
                        return $q->select(['id_template', 'Pemeriksaan as nama', 'kd_jenis_prw', 'satuan', 'nilai_rujukan_la as la', 'nilai_rujukan_pa as pa', 'nilai_rujukan_ld as ld', 'nilai_rujukan_pd as pd']);
                    }
                ]);
            }])->get();
        return response()->json($permintaan);
    }
    function getNoOrder(): JsonResponse
    {
        $permintaan = $this->permintaan
            ->where('tgl_permintaan', date('Y-m-d'))
            ->select('noorder')->orderBy('noorder', 'desc')->first();
        if ($permintaan == null) {
            $now = date('Ymd');
            $nomor = "PK{$now}0001";
        } else {
            $arrString = explode('PK', $permintaan->noorder);
            $nomor =  (int)$arrString[1] + 1;
            $nomor = "PK{$nomor}";
        }
        return response()->json($nomor);
    }
    function create(Request $request): JsonResponse
    {
        $noorder = json_decode($this->getNoOrder()->getContent(), true);
        $data = [
            'noorder' => $noorder,
            'no_rawat' => $request->no_rawat,
            'tgl_permintaan' => date('Y-m-d'),
            'jam_permintaan' => date('H:i:s'),
            'dokter_perujuk' => $request->kd_dokter,
            'status' => $request->status,
            'informasi_tambahan' => $request->informasi_tambahan,
            'diagnosa_klinis' => $request->diagnosa_klinis,
        ];

        try {
            $permintaan = $this->permintaan->create($data);
            if ($permintaan) {
                $this->insertSql($this->permintaan, $data);
            }
        } catch (QueryException $e) {
            return response()->json($e->errorInfo, 500);
        }
        return response()->json([
            'status' => true,
            'data' => $permintaan->noorder
        ]);
    }

    function delete($noorder): JsonResponse
    {
        $find = $this->permintaan->where('noorder', $noorder);

        if ($find->first()) {
            try {
                $delete = $find->delete();
                if ($delete) {
                    $this->deleteSql($this->permintaan, ['noorder' => $noorder]);
                }
            } catch (QueryException $e) {
                return response()->json($e->errorInfo, 500);
            }
            return response()->json('Berhasil');
        }
        return response()->json(['Tidak ditemukan'], 400);
    }
    function createPermintaan(Request $request): JsonResponse
    {
    }

	function getDataTable(Request $request)
	{
		$permintaan = $this->permintaan->with(['registrasi', 'pasien', 'perujuk', 'poliklinik', 'penjab']);

		if ($request->has('dataTable')) {
			$dt = $request->dataTable;
			if (isset($dt['tgl_permintaan']) && is_array($dt['tgl_permintaan']) && count($dt['tgl_permintaan']) == 2) {
				$tglAwal = $dt['tgl_permintaan'][0];
				$tglAkhir = $dt['tgl_permintaan'][1];

				$formatDate = function ($d) {
					if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $d, $m)) {
						return "{$m[3]}-{$m[2]}-{$m[1]}";
					}
					return $d;
				};

				$tglAwalFormatted = $formatDate($tglAwal);
				$tglAkhirFormatted = $formatDate($tglAkhir);

				$permintaan->whereBetween('tgl_permintaan', [$tglAwalFormatted, $tglAkhirFormatted]);
			}

			if (isset($dt['status']) && !empty($dt['status'])) {
				$st = strtolower($dt['status']);
				$permintaan->where(function ($q) use ($st) {
					$q->where('status', $st)->orWhere('status', ucfirst($st));
				});
			}
		}

		$data = $permintaan->get()->map(function ($row) {
			return [
				'noorder'        => $row->noorder,
				'no_rawat'       => $row->no_rawat,
				'tgl_permintaan' => $row->tgl_permintaan,
				'jam_permintaan' => $row->jam_permintaan,
				'tgl_sampel'     => $row->tgl_sampel,
				'jam_sampel'     => $row->jam_sampel,
				'tgl_hasil'      => $row->tgl_hasil,
				'jam_hasil'      => $row->jam_hasil,
				'status'         => $row->status,
				'pasien'         => $row->pasien ? [
					'nm_pasien'    => $row->pasien->nm_pasien,
					'no_rkm_medis' => $row->pasien->no_rkm_medis,
					'jk'           => $row->pasien->jk,
				] : null,
				'registrasi'     => $row->registrasi ? [
					'no_rawat'   => $row->registrasi->no_rawat,
					'umurdaftar' => $row->registrasi->umurdaftar,
					'sttsumur'   => $row->registrasi->sttsumur,
				] : null,
				'perujuk'        => $row->perujuk ? ['nm_dokter' => $row->perujuk->nm_dokter] : null,
				'poliklinik'     => $row->poliklinik ? ['nm_poli' => $row->poliklinik->nm_poli] : null,
				'penjab'         => $row->penjab ? ['nama' => $row->penjab->png_jawab] : null,
			];
		});

		return response()->json(['data' => $data]);
	}

}
