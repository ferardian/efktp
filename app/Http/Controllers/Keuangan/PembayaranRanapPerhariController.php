<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranRanapPerhariController extends Controller
{
    public function index()
    {
        $bangsal = DB::table('bangsal')->where('status', '1')->orderBy('nm_bangsal')->get();
        $penjab  = DB::table('penjab')->orderBy('png_jawab')->get();

        return view('content.keuangan.pembayaranRanapPerhari', compact('bangsal', 'penjab'));
    }

    public function getData(Request $request): JsonResponse
    {
        $tglAwal    = $request->filled('tgl_awal') ? Carbon::parse($request->tgl_awal)->format('Y-m-d') : date('Y-m-01');
        $tglAkhir   = $request->filled('tgl_akhir') ? Carbon::parse($request->tgl_akhir)->format('Y-m-d') : date('Y-m-d');
        $jenisBayar = $request->input('jenis_bayar', 'non_piutang'); // non_piutang | piutang | semua

        $query = DB::table('kamar_inap as ki')
            ->join('reg_periksa as rp', 'ki.no_rawat', '=', 'rp.no_rawat')
            ->join('pasien as p', 'rp.no_rkm_medis', '=', 'p.no_rkm_medis')
            ->join('penjab as pj', 'rp.kd_pj', '=', 'pj.kd_pj')
            ->join('nota_inap as ni', 'rp.no_rawat', '=', 'ni.no_rawat')
            ->join('kamar as k', 'ki.kd_kamar', '=', 'k.kd_kamar')
            ->join('bangsal as b', 'k.kd_bangsal', '=', 'b.kd_bangsal')
            ->where('ki.stts_pulang', '<>', 'Pindah Kamar')
            ->where('ki.stts_pulang', '<>', '-')
            ->whereBetween('ki.tgl_keluar', [$tglAwal, $tglAkhir]);

        if ($jenisBayar === 'non_piutang') {
            $query->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien as pp')
                    ->whereColumn('pp.no_rawat', 'rp.no_rawat');
            });
        } elseif ($jenisBayar === 'piutang') {
            $query->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('piutang_pasien as pp')
                    ->whereColumn('pp.no_rawat', 'rp.no_rawat');
            });
        }

        if ($request->filled('kd_bangsal')) {
            $query->where('k.kd_bangsal', $request->kd_bangsal);
        }
        if ($request->filled('kd_pj')) {
            $query->where('rp.kd_pj', $request->kd_pj);
        }

        $rows = $query->select(
            'ki.no_rawat',
            'ki.tgl_keluar',
            'ki.stts_pulang',
            'rp.no_rkm_medis',
            'p.nm_pasien',
            'pj.png_jawab',
            'b.nm_bangsal',
            'ki.kd_kamar',
            'ni.no_nota'
        )
            ->orderBy('ki.tgl_keluar')
            ->orderBy('ki.no_rawat')
            ->get();

        $noRawatList = $rows->pluck('no_rawat')->unique()->values()->all();

        $billingMap = [];
        if (!empty($noRawatList)) {
            $billings = DB::table('billing')
                ->whereIn('no_rawat', $noRawatList)
                ->select(
                    'no_rawat',
                    DB::raw("CASE WHEN (status = '' OR status IS NULL) AND no = 'Kamar' THEN 'Kamar' ELSE status END as status"),
                    DB::raw('SUM(totalbiaya) as total')
                )
                ->groupBy('no_rawat', DB::raw("CASE WHEN (status = '' OR status IS NULL) AND no = 'Kamar' THEN 'Kamar' ELSE status END"))
                ->get();

            foreach ($billings as $b) {
                $billingMap[$b->no_rawat][$b->status] = (float) $b->total;
            }
        }

        $perTanggal = [];
        $totals = [
            'jumlah_pasien' => 0,
            'registrasi'    => 0,
            'kamar'         => 0,
            'tindakan'      => 0,
            'obat'          => 0,
            'laborat'       => 0,
            'radiologi'     => 0,
            'operasi'       => 0,
            'tambahan'      => 0,
            'potongan'      => 0,
            'total'         => 0,
        ];

        foreach ($rows as $row) {
            $tgl = $row->tgl_keluar;
            if (!isset($perTanggal[$tgl])) {
                $perTanggal[$tgl] = [
                    'tgl_keluar'    => $tgl,
                    'jumlah_pasien' => 0,
                    'registrasi'    => 0,
                    'kamar'         => 0,
                    'tindakan'      => 0,
                    'obat'          => 0,
                    'laborat'       => 0,
                    'radiologi'     => 0,
                    'operasi'       => 0,
                    'tambahan'      => 0,
                    'potongan'      => 0,
                    'total'         => 0,
                    'pasien_list'   => [],
                ];
            }

            $b = $billingMap[$row->no_rawat] ?? [];
            $registrasi = (float) ($b['Registrasi'] ?? 0);
            $kamar      = (float) ($b['Kamar'] ?? 0) + (float) ($b['Harian'] ?? 0) + (float) ($b['Service'] ?? 0);
            $tindakan   = (float) ($b['Ranap Dokter'] ?? 0)
                        + (float) ($b['Ranap Dokter Paramedis'] ?? 0)
                        + (float) ($b['Ranap Paramedis'] ?? 0)
                        + (float) ($b['Ralan Dokter'] ?? 0)
                        + (float) ($b['Ralan Dokter Paramedis'] ?? 0)
                        + (float) ($b['Ralan Paramedis'] ?? 0);
            $obat       = (float) ($b['Obat'] ?? 0) + (float) ($b['Retur Obat'] ?? 0) + (float) ($b['Resep Pulang'] ?? 0);
            $laborat    = (float) ($b['Laborat'] ?? 0);
            $radiologi  = (float) ($b['Radiologi'] ?? 0);
            $operasi    = (float) ($b['Operasi'] ?? 0);
            $tambahan   = (float) ($b['Tambahan'] ?? 0);
            $potongan   = (float) ($b['Potongan'] ?? 0);

            $totalPasien = $registrasi + $kamar + $tindakan + $obat + $laborat + $radiologi + $operasi + $tambahan + $potongan;

            $perTanggal[$tgl]['jumlah_pasien']++;
            $perTanggal[$tgl]['registrasi'] += $registrasi;
            $perTanggal[$tgl]['kamar']      += $kamar;
            $perTanggal[$tgl]['tindakan']   += $tindakan;
            $perTanggal[$tgl]['obat']       += $obat;
            $perTanggal[$tgl]['laborat']    += $laborat;
            $perTanggal[$tgl]['radiologi']  += $radiologi;
            $perTanggal[$tgl]['operasi']    += $operasi;
            $perTanggal[$tgl]['tambahan']   += $tambahan;
            $perTanggal[$tgl]['potongan']   += $potongan;
            $perTanggal[$tgl]['total']      += $totalPasien;

            $perTanggal[$tgl]['pasien_list'][] = [
                'no_rawat'     => $row->no_rawat,
                'no_nota'      => $row->no_nota,
                'no_rkm_medis' => $row->no_rkm_medis,
                'nm_pasien'    => $row->nm_pasien,
                'nm_bangsal'   => $row->nm_bangsal . ' (' . $row->kd_kamar . ')',
                'png_jawab'    => $row->png_jawab,
                'total'        => $totalPasien,
            ];

            $totals['jumlah_pasien']++;
            $totals['registrasi'] += $registrasi;
            $totals['kamar']      += $kamar;
            $totals['tindakan']   += $tindakan;
            $totals['obat']       += $obat;
            $totals['laborat']    += $laborat;
            $totals['radiologi']  += $radiologi;
            $totals['operasi']    += $operasi;
            $totals['tambahan']   += $tambahan;
            $totals['potongan']   += $potongan;
            $totals['total']      += $totalPasien;
        }

        return response()->json([
            'data'   => array_values($perTanggal),
            'totals' => $totals,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $res    = $this->getData($request)->getData(true);
        $data   = $res['data'];
        $totals = $res['totals'];

        $tglAwal  = $request->filled('tgl_awal') ? Carbon::parse($request->tgl_awal)->format('d-m-Y') : date('01-m-Y');
        $tglAkhir = $request->filled('tgl_akhir') ? Carbon::parse($request->tgl_akhir)->format('d-m-Y') : date('d-m-Y');
        $fileName = "Pembayaran_Ranap_Perhari_{$tglAwal}_sd_{$tglAkhir}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($data, $totals) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No', 'Tgl Keluar', 'Jml Pasien', 'Registrasi', 'Kamar & Harian',
                'Tindakan', 'Obat & BHP', 'Laborat', 'Radiologi', 'Operasi',
                'Tambahan', 'Potongan', 'Total Pembayaran'
            ], ';');

            foreach ($data as $idx => $row) {
                fputcsv($file, [
                    $idx + 1,
                    $row['tgl_keluar'],
                    $row['jumlah_pasien'],
                    $row['registrasi'],
                    $row['kamar'],
                    $row['tindakan'],
                    $row['obat'],
                    $row['laborat'],
                    $row['radiologi'],
                    $row['operasi'],
                    $row['tambahan'],
                    $row['potongan'],
                    $row['total'],
                ], ';');
            }

            fputcsv($file, [
                'TOTAL', '',
                $totals['jumlah_pasien'],
                $totals['registrasi'],
                $totals['kamar'],
                $totals['tindakan'],
                $totals['obat'],
                $totals['laborat'],
                $totals['radiologi'],
                $totals['operasi'],
                $totals['tambahan'],
                $totals['potongan'],
                $totals['total'],
            ], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

