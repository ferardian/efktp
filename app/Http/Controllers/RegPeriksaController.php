<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RegPeriksa;
use App\Models\Setting;
use App\Traits\Track;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RegPeriksaController extends Controller
{
	use Track;

	protected $regPeriksa;
	protected $poliklinik;
	protected $relation = [];

	function __construct()
	{
		$this->regPeriksa = new RegPeriksa();
		$this->poliklinik = new PoliklinikController();
		$this->relation = [
			'dokter',
			'pasien' => function ($q) {
				return $q->with(['kel', 'kec', 'kab', 'prop']);
			},
			'penjab',
			'pemeriksaanRalan',
			'diagnosa' => function ($query) {
				return $query->orderBy('prioritas', 'ASC')->with('penyakit');
			},
			'prosedur' => function ($query) {
				return $query->orderBy('prioritas', 'ASC')->with('icd9');
			},
			'poliklinik.maping',
			'dokter.maping',
			'pcarePendaftaran',
			'pasien.alergi',
			'pasien.catatanPasien',
			'pasien.prolanisPrb',
			'pcareRujukSubspesialis',
			'pasien.cacatFisik',
			'kamarInap' => function ($q) {
				return $q->where('stts_pulang', '!=', 'Pindah Kamar')
					->with('kamar.bangsal');
			},
			'penilaianMedisIgd',
			'triaseIgd' => function ($q) {
				return $q->with(['skala1.master', 'skala2.master', 'skala3.master', 'skala4.master', 'skala5.master']);
			},
			'triaseUgd' => function ($q) {
				return $q->with('petugas');
			},
			'persetujuanPenolakanTindakan' => function ($q) {
				return $q->select('no_rawat', 'no_pernyataan', 'pernyataan');
			},
		];
		if (config('bpjs.antrian.enabled', false) && \Illuminate\Support\Facades\Schema::hasTable('efktp_antrean_sumber')) {
			$this->relation[] = 'antreanSumber';
		}
	}

	function setNoReg(Request $request): string
	{
		$tgl_registrasi = $request->tgl_registrasi ? $request->tgl_registrasi : date('Y-m-d');
		$kd_dokter = $request->kd_dokter;
		$kd_poli = $request->kd_poli;

		$regPeriksa = $this->regPeriksa->select('no_reg')
			->where('tgl_registrasi', $tgl_registrasi)
			->orderBy('no_reg', 'DESC');

		if ($request->kd_dokter) {
			$regPeriksa = $regPeriksa->where('kd_dokter', $kd_dokter);
		}

		if ($request->kd_poli) {
			$regPeriksa = $regPeriksa->where('kd_poli', $kd_poli);
		}

		if (!$regPeriksa->first()) {
			$no = 1;
		} else {
			$urut = $regPeriksa->first();
			$no = (int)$urut->no_reg + 1;
		}
		$no_reg = sprintf('%03d', $no);
		return $no_reg;
	}

	function setNoRawat(Request $request)
	{
		return \App\Services\RegPeriksaServices::setNoRawat($this->regPeriksa, $request->tgl_registrasi);
	}

	function setStatusPoli(Request $request): string
	{
		$poli = RegPeriksa::where(['no_rkm_medis' => $request->no_rkm_medis, 'kd_poli' => $request->kd_poli])->first();
		if (!$poli) {
			return 'Baru';
		}
		return 'Lama';
	}

	function setStatusLayanan(Request $request): JsonResponse
	{
		$data = [
			'stts' => $request->stts,
			'no_rawat' => $request->no_rawat,
		];

		$isValidated = $request->validate([
			'stts' => 'required',
			'no_rawat' => 'required',
		]);

		try {
			$poli = RegPeriksa::where('no_rawat', $request->no_rawat)->update($data);
			if ($poli) {
				if (!$request->stts == 'Dirawat') {
					$this->updateSql(new RegPeriksa(), $data, ['no_rawat' => $request->no_rawat]);
				}
				if ($request->stts === 'Berkas Diterima') {
					(new \App\Services\Bpjs\Antrian\AntrianService())->panggilSekali($request->no_rawat);
				}
			}
		} catch (QueryException $e) {
			return response()->json($e->errorInfo, 500);
		}
		return response()->json('SUKSES', 201);
	}


	function get(Request $req): JsonResponse
	{

		$tglAwal = $req->tglAwal ? date('Y-m-d', strtotime($req->tglAwal)) : date('Y-m-d');
		$tglAkhir = $req->tglAkhir ? date('Y-m-d', strtotime($req->tglAkhir)) : date('Y-m-d');
		$isPrioritasBelum = $req->prioritas_belum === 'true' || $req->prioritas_belum === true || $req->prioritas_belum == '1' || $req->prioritas_belum === 1;

		$regPeriksa = $this->regPeriksa->with($this->relation)
			->whereBetween('tgl_registrasi', [$tglAwal, $tglAkhir]);

		if ($isPrioritasBelum) {
			$regPeriksa = $regPeriksa->orderByRaw("CASE 
				WHEN stts = 'Belum' THEN 0 
				WHEN stts = 'Berkas Diterima' THEN 1 
				WHEN stts = 'Dirawat' THEN 2 
				WHEN stts = 'Sudah' THEN 3 
				ELSE 4 
			END ASC");
		}

		$regPeriksa = $regPeriksa->orderBy('tgl_registrasi', 'DESC')
			->orderBy('no_reg', 'ASC')
			->orderBy('jam_reg', 'ASC');

		if ($req->dokter) {
			$regPeriksa = $regPeriksa->where('kd_dokter', $req->dokter);
		}
		if ($req->stts) {
		 	$regPeriksa = $regPeriksa->where('stts', $req->stts);
		}

		if ($req->poli) {
			$regPeriksa = $regPeriksa->where('kd_poli', $req->poli);
		}

		$antrianActive = config('bpjs.antrian.enabled', false) && \Illuminate\Support\Facades\Schema::hasTable('efktp_antrean_sumber');
		$startedAtDate = null;
		$mjknNoRawats = [];
		$hasMjknTable = false;

		if ($antrianActive) {
			$startedAtDate = DB::table('efktp_antrean_sumber')->min(DB::raw('DATE(created_at)')) ?: date('Y-m-d');
			$hasMjknTable = \Illuminate\Support\Facades\Schema::hasTable('referensi_mobilejkn_bpjs');
			if ($hasMjknTable) {
				$mjknNoRawats = DB::table('referensi_mobilejkn_bpjs')
					->whereBetween('tanggalperiksa', [$tglAwal, $tglAkhir])
					->whereNotNull('no_rawat')
					->pluck('no_rawat')
					->flip()
					->all();
			}

			if ($req->sumber_antrean === 'MJKN') {
				$regPeriksa->where(function ($q) use ($hasMjknTable, $startedAtDate) {
					$q->whereHas('antreanSumber', fn ($sq) => $sq->where('sumber', 'MJKN'))
					  ->orWhere(function ($sub) use ($startedAtDate) {
						  $sub->where('tgl_registrasi', '>=', $startedAtDate)
							  ->whereDoesntHave('antreanSumber')
							  ->whereHas('penjab', fn ($pq) => $pq->where('png_jawab', 'like', '%BPJS%'));
					  });
					if ($hasMjknTable) {
						$q->orWhereIn('no_rawat', function ($sub) {
							$sub->select('no_rawat')->from('referensi_mobilejkn_bpjs')->whereNotNull('no_rawat');
						});
					}
				});
			} elseif ($req->sumber_antrean === 'NON_MJKN') {
				$regPeriksa->whereHas('antreanSumber', fn ($sq) => $sq->whereIn('sumber', ['LOKET', 'APM']));
			}
		}

		if ($req->dataTable) {
			$regPeriksa = $regPeriksa->withCount([
				'persetujuanPenolakanTindakan',
				'suratPersetujuanUmum',
				'penilaianPreOperasi',
				'penilaianPreAnestesi',
				'laporanAnestesi',
				'buktiAnestesiSignin',
				'perencanaanPemulangan',
				'penilaianMedisRalan',
				'penilaianAwalKeperawatanRalan',
				'triaseUgd',
				'pengkajianPrimerAbcde',
				'triaseIgd',
				'penilaianMedisIgd',
				'persetujuanPenolakanRujukan',
			]);
			$dt = DataTables::of($regPeriksa)
				->filter(function ($query) use ($req) {
					if ($req->has('search') && $req->get('search')['value']) {
						$searchValue = $req->get('search')['value'];
						
						$query->where(function ($q) use ($searchValue) {
							// Search in reg_periksa table
							$q->where('no_rawat', 'like', '%' . $searchValue . '%')
							  ->orWhere('no_rkm_medis', 'like', '%' . $searchValue . '%')
							  ->orWhere('no_reg', 'like', '%' . $searchValue . '%')
							  
							  // Search in pasien table
							  ->orWhereHas('pasien', function ($pasienQuery) use ($searchValue) {
								  $pasienQuery->where('nm_pasien', 'like', '%' . $searchValue . '%')
											  ->orWhere('alamat', 'like', '%' . $searchValue . '%')
											  ->orWhere('no_ktp', 'like', '%' . $searchValue . '%')
											  ->orWhere('no_peserta', 'like', '%' . $searchValue . '%');
							  })
							  
							  // Search in dokter table
							  ->orWhereHas('dokter', function ($dokterQuery) use ($searchValue) {
								  $dokterQuery->where('nm_dokter', 'like', '%' . $searchValue . '%');
							  })
							  
							  // Search in poliklinik table
							  ->orWhereHas('poliklinik', function ($poliQuery) use ($searchValue) {
								  $poliQuery->where('nm_poli', 'like', '%' . $searchValue . '%');
							  })
							  
							  // Search in penjab table
							  ->orWhereHas('penjab', function ($penjabQuery) use ($searchValue) {
								  $penjabQuery->where('png_jawab', 'like', '%' . $searchValue . '%');
							  });
						});
					}
				});

			if ($isPrioritasBelum) {
				$dt->order(function ($query) {
					$query->orderByRaw("CASE 
						WHEN stts = 'Belum' THEN 0 
						WHEN stts = 'Berkas Diterima' THEN 1 
						WHEN stts = 'Dirawat' THEN 2 
						WHEN stts = 'Sudah' THEN 3 
						ELSE 4 
					END ASC")
					->orderBy('tgl_registrasi', 'DESC')
					->orderBy('no_reg', 'ASC')
					->orderBy('jam_reg', 'ASC');
				});
			}

			if ($antrianActive) {
				$dt->addColumn('sumber_antrean', function ($row) use ($mjknNoRawats, $startedAtDate) {
					if ($row->antreanSumber) {
						return $row->antreanSumber->sumber;
					}
					if (isset($mjknNoRawats[$row->no_rawat])) {
						return 'MJKN';
					}
					$isBpjs = str_contains(strtoupper($row->penjab->png_jawab ?? ''), 'BPJS');
					if ($isBpjs && $row->tgl_registrasi >= $startedAtDate) {
						return 'MJKN';
					}
					return null;
				});
			}

			return $dt->make(true);
		}
		return response()->json($regPeriksa->get(), 200);
	}

	function show(Request $req): JsonResponse
	{
		$regPeriksa = $this->regPeriksa->where('no_rawat', $req->no_rawat)
			->with($this->relation)
			->with('riwayatPemeriksaan.pegawai.dokter', 'pemeriksaanRanap.pegawai.dokter')
			->first();

		if ($regPeriksa && $regPeriksa->pasien && (!$regPeriksa->pasien->relationLoaded('alergi') || $regPeriksa->pasien->alergi->isEmpty())) {
			$lastAlergi = DB::table('pemeriksaan_ralan as pr')
				->join('reg_periksa as rp', 'rp.no_rawat', '=', 'pr.no_rawat')
				->where('rp.no_rkm_medis', $regPeriksa->no_rkm_medis)
				->whereNotNull('pr.alergi')
				->whereNotIn(DB::raw('TRIM(LOWER(pr.alergi))'), ['', '-', '--', 'tidak ada', 'tdk ada', 'disangkal', 'nihil', 'n', 'y', '0'])
				->orderBy('pr.tgl_perawatan', 'desc')
				->orderBy('pr.jam_rawat', 'desc')
				->value('pr.alergi');

			if (!$lastAlergi) {
				$lastAlergi = DB::table('pemeriksaan_ranap as pr')
					->join('reg_periksa as rp', 'rp.no_rawat', '=', 'pr.no_rawat')
					->where('rp.no_rkm_medis', $regPeriksa->no_rkm_medis)
					->whereNotNull('pr.alergi')
					->whereNotIn(DB::raw('TRIM(LOWER(pr.alergi))'), ['', '-', '--', 'tidak ada', 'tdk ada', 'disangkal', 'nihil', 'n', 'y', '0'])
					->orderBy('pr.tgl_perawatan', 'desc')
					->orderBy('pr.jam_rawat', 'desc')
					->value('pr.alergi');
			}

			if ($lastAlergi) {
				$parts = array_filter(array_map('trim', explode(',', $lastAlergi)), function ($v) {
					return $v !== '' && $v !== '-';
				});
				$alergiItems = [];
				foreach ($parts as $p) {
					$alergiItems[] = (object) [
						'no_rkm_medis' => $regPeriksa->no_rkm_medis,
						'alergi'       => $p,
					];
				}
				$regPeriksa->pasien->setRelation('alergi', collect($alergiItems));
			}
		}

		return response()->json($regPeriksa, 200);
	}

	function update(Request $request): JsonResponse
	{
		$data = $request->except(['token', 'umur', 'no_rkm_medis', 'no_rawat']);
		$data['tgl_registrasi'] = date('Y-m-d', strtotime($request->tgl_registrasi));

		$isValidate = $request->validate([
			'kd_poli' => 'required',
			'kd_dokter' => 'required',
			'no_rawat' => 'required',
			'kd_pj' => 'required',
		]);

		try {
			$regPeriksa = $this->regPeriksa->where('no_rawat', $request->no_rawat)->update($data);
			if ($regPeriksa) {
				Pasien::where('no_rkm_medis', $request->no_rkm_medis)
					->update(['umur' => $request->umur]);
				$this->updateSql(new RegPeriksa(), $data, [
					'no_rawat' => $request->no_rawat,
				]);
			}
		} catch (QueryException $e) {
			return response()->json($e->errorInfo, 500);
		}
		return response()->json(['Berhasil mengubah data registrasi', $request->no_rawat]);
	}

	function delete(Request $request): JsonResponse
	{
		$isValidate = $request->validate([
			'no_rawat' => 'required',
		]);

		try {
			$regPeriksa = $this->regPeriksa->where('no_rawat', $request->no_rawat)
				->with(['pasien', 'poliklinik.maping', 'pcarePendaftaran'])
				->first();

			if ($regPeriksa) {
				// 1. --- Hapus Pendaftaran PCare BPJS (jika sudah terdaftar) ---
				if ($regPeriksa->pcarePendaftaran) {
					try {
						$pcarePendaftaran = $regPeriksa->pcarePendaftaran;
						$pcareService     = new \App\Services\Bpjs\PCare\PCarePendaftaran();

						// Hapus dari server PCare BPJS
						$pcareService->hapus(
							$pcarePendaftaran->noKartu,
							date('d-m-Y', strtotime($pcarePendaftaran->tglDaftar)),
							$pcarePendaftaran->noUrut,
							$pcarePendaftaran->kdPoli
						);

						// Hapus dari tabel lokal pcare_pendaftaran
						\App\Models\PcarePendaftaran::where('no_rawat', $request->no_rawat)->delete();
						$this->deleteSql(new \App\Models\PcarePendaftaran(), ['no_rawat' => $request->no_rawat]);
					} catch (\Throwable $e) {
						\Illuminate\Support\Facades\Log::error("Gagal hapus pendaftaran PCare BPJS: " . $e->getMessage());
					}
				}

				// 2. --- Pembatalan Antrol BPJS Otomatis (jika enabled) ---
				$antrianEnabled = config('bpjs.antrian.enabled', false);
				$noPeserta      = $regPeriksa->pasien->no_peserta ?? '';

				if ($antrianEnabled && !empty($noPeserta) && $noPeserta !== '-') {
					try {
						$kdPoliPcare = $regPeriksa->poliklinik->maping->kd_poli_pcare ?? '';
						if (!empty($kdPoliPcare)) {
							$antrianService = new \App\Services\Bpjs\Antrian\AntrianService();
							$antrianService->batal([
								'tanggalperiksa' => date('Y-m-d', strtotime($regPeriksa->tgl_registrasi)),
								'kodepoli'       => $kdPoliPcare,
								'nomorkartu'     => $noPeserta,
								'alasan'         => $request->alasan ?? 'Pasien batal periksa / Registrasi dihapus',
							]);
						}
					} catch (\Throwable $e) {
						\Illuminate\Support\Facades\Log::error("Gagal batal antrol BPJS: " . $e->getMessage());
					}
				}

				// 3. --- Hapus Registrasi Lokal ---
				$this->regPeriksa->where('no_rawat', $request->no_rawat)->delete();
				$this->deleteSql(new RegPeriksa(), [
					'no_rawat' => $request->no_rawat,
				]);
				return response()->json('SUKSES');
			}
			return response()->json('Data tidak ditemukan', 404);
		} catch (QueryException $e) {
			return response()->json($e->errorInfo, 500);
		}
	}

	function create(Request $request): JsonResponse
	{
		$data = [
			'no_rawat' => $request->no_rawat,
			'no_reg' => $request->no_reg,
			'tgl_registrasi' => date('Y-m-d', strtotime($request->tgl_registrasi)),
			'jam_reg' => $request->jam_reg,
			'kd_dokter' => $request->kd_dokter,
			'kd_poli' => $request->kd_poli,
			'kd_pj' => $request->kd_pj,
			'no_rkm_medis' => $request->no_rkm_medis,
			'umurdaftar' => explode(' ', $request->umurdaftar)[0],
			'sttsumur' => explode(' ', $request->umurdaftar)[1],
			'p_jawab' => $request->p_jawab,
			'hubunganpj' => $request->hubungan_pj,
			'almt_pj' => $request->alamatpj,
			'stts' => 'Belum',
			'stts_daftar' => $request->status,
			'biaya_reg' => $this->poliklinik->getTarifPoliklinik($request->kd_poli, $request->status, $request->kd_pj),
			'status_lanjut' => 'Ralan',
			'status_bayar' => 'Belum Bayar',
			'status_poli' => $this->setStatusPoli(new Request([
				'no_rkm_medis' => $request->no_rkm_medis,
				'kd_poli' => $request->kd_poli,
			])),
		];


		$isValidate = $request->validate([
			'kd_poli' => 'required',
			'kd_dokter' => 'required',
			'no_rawat' => 'required',
			'kd_pj' => 'required',
		]);

		// $regPeriksa = RegPeriksa::where([
		//     'no_rkm_medis' => $data['no_rkm_medis'],
		//     'kd_dokter' => $data['kd_dokter'],
		//     'kd_poli' => $data['kd_poli'],
		//     'tgl_registrasi' => $data['tgl_registrasi'],
		// ])->first();


		// if ($regPeriksa) {
		//     return response()->json("Pasien sudah terdaftar di Poli yang sama dengan dokter yang sama", 409);
		// }

		try {
			$regPeriksa = RegPeriksa::create($data);
			$this->insertSql(new RegPeriksa(), $data);

			if (\Illuminate\Support\Facades\Schema::hasTable('efktp_antrean_sumber')) {
				\App\Models\EfktpAntreanSumber::updateOrCreate(
					['no_rawat' => $data['no_rawat']],
					['sumber' => 'LOKET']
				);
			}

			Pasien::where('no_rkm_medis', $request->no_rkm_medis)
				->update(['umur' => $request->umur]);
			return response()->json('SUKSES');
		} catch (QueryException $e) {
			return response()->json($e->errorInfo, 500);
		}
	}

	function getPanggil(Request $request): JsonResponse
	{
		$panggil = RegPeriksa::where('tgl_registrasi', date('Y-m-d'))
			->where('stts', 'Berkas Diterima')
			->with($this->relation)
			->with([
				'pcarePendaftaran' => function ($q) {
					return $q->select(['no_rawat', 'noUrut']);
				}
			])
			->first();
		return response()->json($panggil);
	}

	function getKecamatan(Request $request): JsonResponse
	{
		$grafikKelurahan = $this->getGrafik($request);
		$regPeriksa = collect($grafikKelurahan)->groupBy(['pasien.kec.nm_kec'])->map->count()->sortDesc()->take(10);
		return response()->json($regPeriksa);
	}

	function getKelurahan(Request $request): JsonResponse
	{
		$grafikKelurahan = $this->getGrafik($request);
		$regPeriksa = collect($grafikKelurahan)->groupBy(['pasien.kel.nm_kel'])->map->count()->sortDesc()->take(10);
		return response()->json($regPeriksa);
	}

	function getGrafik(Request $request): object
	{
		$regPeriksa = $this->regPeriksa->with($this->relation);

		if ($request->tgl1 && $request->tgl2) {
			$tgl1 = date("Y-m-d", strtotime($request->tgl1));
			$tgl2 = date("Y-m-d", strtotime($request->tgl2));

			$regPeriksa = $regPeriksa->whereBetween('tgl_registrasi', [$tgl1, $tgl2]);
		} else {
			$regPeriksa->whereYear('tgl_registrasi', date('Y'))
				->whereMonth('tgl_registrasi', date('m'));
		}
		return $regPeriksa->get();
	}

	function getAllRegPasien($no_rkm_medis): JsonResponse
	{
		$regPeriksa = $this->regPeriksa->where('no_rkm_medis', $no_rkm_medis)
			->whereNotIn('stts', ['Belum', 'Batal'])
			->orderBy('tgl_registrasi', 'DESC')
			->get();

		if ($regPeriksa->count()) {
			return response()->json($regPeriksa, 200);
		}
		return response()->json([''], 204);
	}

	function getGrafikTahunan(Request $request): JsonResponse
	{
		if ($request->tahun) {
			$tahun = $request->tahun;
		} else {
			$tahun = date('Y');
		}
		$regPeriksa = $this->regPeriksa
			->select([DB::raw('YEAR(tgl_registrasi) as tahun, MONTH(tgl_registrasi) as bulan, count(*) as jumlah')])
			->whereYear('tgl_registrasi', $tahun)
			->with($this->relation)
			->groupBy('bulan')
			->get();
		return response()->json($regPeriksa, 200);
	}

	function print(Request $request)
	{
		$regPeriksa = RegPeriksa::select(['tgl_registrasi', 'jam_reg', 'kd_poli', 'kd_dokter', 'no_rkm_medis', 'no_reg', 'no_rawat', 'umurdaftar', 'sttsumur', 'kd_pj'])
			->where('no_rawat', $request->no_rawat)
			->with([
				'pasien' => function ($q) {
					return $q->select(['nm_pasien', 'alamat', 'kd_kel', 'kd_kec', 'kd_kab', 'no_rkm_medis', 'alamatpj', 'jk', 'tgl_lahir', 'no_peserta'])
						->with(['kel', 'kec', 'kab']);
				},
				'poliklinik',
				'dokter',
				'penjab',
				'pcarePendaftaran'
			])->first();
		$setting = Setting::first();

		if ($request->width == '4') {
			$pdf = PDF::loadView('content.print.buktiRegister4', ['data' => $regPeriksa, 'setting' => $setting]);
			$pdf->setPaper(array(0, 0, ($request->width * 28.3465), 180))->setOptions(['defaultFont' => 'sherif', 'isRemoteEnabled' => true]);
		} else {
			$pdf = PDF::loadView('content.print.buktiRegister', ['data' => $regPeriksa, 'setting' => $setting]);
			$pdf->setPaper(array(0, 0, (8 * 28.3465), 250))->setOptions(['defaultFont' => 'sherif', 'isRemoteEnabled' => true]);
		}
		return $pdf->stream('Bukti-Registrasi-' . date('Ymd') . $regPeriksa->no_rkm_medis . '.pdf');
	}

    public function printGelang(Request $request)
    {
        $regPeriksa = RegPeriksa::where('no_rawat', $request->no_rawat)
            ->with([
                'pasien' => function ($q) {
                    return $q->with(['kel', 'kec', 'kab']);
                }
            ])->first();

        if (!$regPeriksa) {
            return "Data tidak ditemukan";
        }

        $usia = $regPeriksa->umurdaftar . ' ' . $regPeriksa->sttsumur;

        return view('content.print.gelang', [
            'pasien' => $regPeriksa->pasien,
            'usia' => $usia,
            'no_rawat' => $regPeriksa->no_rawat
        ]);
    }
}
