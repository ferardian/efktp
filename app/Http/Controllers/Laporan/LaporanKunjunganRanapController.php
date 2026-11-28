<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Bangsal;
use App\Models\Dokter;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Penjab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKunjunganRanapController extends Controller
{
    public function index()
    {
        $bangsal   = Bangsal::where('status', '1')->orderBy('nm_bangsal')->get();
        $dokter    = Dokter::where('status', '1')->orderBy('nm_dokter')->get();
        $penjab    = Penjab::where('status', '1')->orderBy('png_jawab')->get();
        $kabupaten = Kabupaten::orderBy('nm_kab')->get();
        $kecamatan = Kecamatan::orderBy('nm_kec')->get();

        return view('content.laporan.kunjunganRanap', compact('bangsal', 'dokter', 'penjab', 'kabupaten', 'kecamatan'));
    }

    public function getData(Request $request)
    {
        $tglAwal    = $request->tglAwal ? date('Y-m-d', strtotime($request->tglAwal)) : date('Y-m-d');
        $tglAkhir   = $request->tglAkhir ? date('Y-m-d', strtotime($request->tglAkhir)) : date('Y-m-d');
        $filterTgl  = $request->filter_tanggal === 'keluar' ? 'ki.tgl_keluar' : 'ki.tgl_masuk';

        $query = DB::table('kamar_inap as ki')
            ->join('reg_periksa as rp', 'ki.no_rawat', '=', 'rp.no_rawat')
            ->join('pasien as p', 'rp.no_rkm_medis', '=', 'p.no_rkm_medis')
            ->join('kamar as k', 'ki.kd_kamar', '=', 'k.kd_kamar')
            ->join('bangsal as b', 'k.kd_bangsal', '=', 'b.kd_bangsal')
            ->join('dokter as d', 'rp.kd_dokter', '=', 'd.kd_dokter')
            ->join('penjab as pj', 'rp.kd_pj', '=', 'pj.kd_pj')
            ->leftJoin('kelurahan as kel', 'p.kd_kel', '=', 'kel.kd_kel')
            ->leftJoin('kecamatan as kec', 'p.kd_kec', '=', 'kec.kd_kec')
            ->leftJoin('kabupaten as kab', 'p.kd_kab', '=', 'kab.kd_kab')
            ->where('rp.stts', '<>', 'Batal')
            ->where('ki.stts_pulang', '<>', 'Pindah Kamar')
            ->whereBetween($filterTgl, [$tglAwal, $tglAkhir]);

        if ($request->filled('kd_bangsal') && $request->kd_bangsal !== '-') {
            $query->where('k.kd_bangsal', $request->kd_bangsal);
        }

        if ($request->filled('kd_dokter') && $request->kd_dokter !== '-') {
            $kdDokter = $request->kd_dokter;
            $query->where(function ($q) use ($kdDokter) {
                $q->where('rp.kd_dokter', $kdDokter)
                  ->orWhereExists(function ($sub) use ($kdDokter) {
                      $sub->select(DB::raw(1))
                          ->from('dpjp_ranap as dp')
                          ->whereColumn('dp.no_rawat', 'rp.no_rawat')
                          ->where('dp.kd_dokter', $kdDokter);
                  });
            });
        }

        if ($request->filled('kd_pj') && $request->kd_pj !== '-') {
            $query->where('rp.kd_pj', $request->kd_pj);
        }

        if ($request->filled('stts_daftar') && $request->stts_daftar !== '-') {
            $query->where('rp.stts_daftar', $request->stts_daftar);
        }

        if ($request->stts_pulang === 'masih_dirawat') {
            $query->where('ki.stts_pulang', '-');
        } elseif ($request->stts_pulang === 'sudah_pulang') {
            $query->where('ki.stts_pulang', '<>', '-');
        }

        if ($request->filled('kd_kab')) {
            $query->where('p.kd_kab', $request->kd_kab);
        }
        if ($request->filled('kd_kec')) {
            $query->where('p.kd_kec', $request->kd_kec);
        }

        if ($request->filled('keyword')) {
            $kw = '%' . $request->keyword . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('rp.no_rawat', 'like', $kw)
                  ->orWhere('rp.no_rkm_medis', 'like', $kw)
                  ->orWhere('p.nm_pasien', 'like', $kw)
                  ->orWhere('p.alamat', 'like', $kw)
                  ->orWhere('d.nm_dokter', 'like', $kw)
                  ->orWhere('ki.kd_kamar', 'like', $kw)
                  ->orWhere('b.nm_bangsal', 'like', $kw);
            });
        }

        $records = $query->select(
            'rp.no_rawat',
            'rp.no_rkm_medis',
            'rp.stts_daftar',
            'rp.umurdaftar',
            'rp.sttsumur',
            'p.nm_pasien',
            'p.jk',
            'p.alamat',
            'kel.nm_kel',
            'kec.nm_kec',
            'kab.nm_kab',
            'ki.kd_kamar',
            'b.nm_bangsal',
            'ki.tgl_masuk',
            'ki.jam_masuk',
            'ki.tgl_keluar',
            'ki.jam_keluar',
            'ki.lama',
            'ki.stts_pulang',
            'd.nm_dokter',
            'pj.png_jawab'
        )
            ->orderBy($filterTgl, 'asc')
            ->orderBy('ki.jam_masuk', 'asc')
            ->get();

        $noRawatList = $records->pluck('no_rawat')->unique()->values()->all();

        // Batch lookup primary diagnosa & DPJP ranap
        $diagnosaMap = [];
        $dpjpMap     = [];
        if (!empty($noRawatList)) {
            $diags = DB::table('diagnosa_pasien as dp')
                ->join('penyakit as py', 'dp.kd_penyakit', '=', 'py.kd_penyakit')
                ->whereIn('dp.no_rawat', $noRawatList)
                ->orderBy('dp.prioritas', 'asc')
                ->select('dp.no_rawat', 'py.kd_penyakit', 'py.nm_penyakit')
                ->get();
            foreach ($diags as $dg) {
                if (!isset($diagnosaMap[$dg->no_rawat])) {
                    $diagnosaMap[$dg->no_rawat] = $dg;
                }
            }

            $dpjps = DB::table('dpjp_ranap as dr')
                ->join('dokter as dk', 'dr.kd_dokter', '=', 'dk.kd_dokter')
                ->whereIn('dr.no_rawat', $noRawatList)
                ->select('dr.no_rawat', 'dk.nm_dokter')
                ->get();
            foreach ($dpjps as $dp) {
                if (!isset($dpjpMap[$dp->no_rawat])) {
                    $dpjpMap[$dp->no_rawat] = $dp->nm_dokter;
                }
            }
        }

        $totalPasien = $records->count();
        $pasienBaru  = 0;
        $pasienLama  = 0;
        $lakiLaki    = 0;
        $perempuan   = 0;
        $formatted   = [];
        $no          = 1;

        foreach ($records as $row) {
            if (strtolower($row->stts_daftar) === 'baru') {
                $pasienBaru++;
            } else {
                $pasienLama++;
            }

            if ($row->jk === 'L') {
                $lakiLaki++;
            } elseif ($row->jk === 'P') {
                $perempuan++;
            }

            $alamatParts = array_filter([
                $row->alamat,
                $row->nm_kel && $row->nm_kel !== '-' ? $row->nm_kel : null,
                $row->nm_kec && $row->nm_kec !== '-' ? $row->nm_kec : null,
                $row->nm_kab && $row->nm_kab !== '-' ? $row->nm_kab : null,
            ]);

            $diag = $diagnosaMap[$row->no_rawat] ?? null;

            $formatted[] = [
                'no'             => $no++,
                'stts_daftar'    => $row->stts_daftar,
                'no_rawat'       => $row->no_rawat,
                'no_rkm_medis'   => $row->no_rkm_medis,
                'nm_pasien'      => $row->nm_pasien,
                'jk'             => $row->jk ?: '-',
                'umur'           => trim(($row->umurdaftar ?? '') . ' ' . ($row->sttsumur ?? '')),
                'alamat'         => implode(', ', $alamatParts) ?: '-',
                'kd_kamar'       => $row->kd_kamar,
                'nm_bangsal'     => $row->nm_bangsal,
                'tgl_masuk'      => $row->tgl_masuk . ' ' . substr($row->jam_masuk ?? '', 0, 5),
                'tgl_keluar'     => ($row->tgl_keluar && $row->tgl_keluar !== '0000-00-00')
                    ? ($row->tgl_keluar . ' ' . substr($row->jam_keluar ?? '', 0, 5))
                    : '-',
                'lama'           => (int) $row->lama,
                'stts_pulang'    => $row->stts_pulang === '-' ? 'Masih Dirawat' : $row->stts_pulang,
                'kd_penyakit'    => $diag->kd_penyakit ?? '-',
                'nm_penyakit'    => $diag->nm_penyakit ?? '-',
                'nm_dokter'      => $dpjpMap[$row->no_rawat] ?? $row->nm_dokter,
                'png_jawab'      => $row->png_jawab,
            ];
        }

        return response()->json([
            'summary' => [
                'total'       => $totalPasien,
                'pasien_baru' => $pasienBaru,
                'pasien_lama' => $pasienLama,
                'laki_laki'   => $lakiLaki,
                'perempuan'   => $perempuan,
            ],
            'data' => $formatted,
        ]);
    }
}
