<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BayarPemesananController extends Controller
{
    public function index()
    {
        $akunBayar = DB::table('akun_bayar_hutang')->orderBy('nama_bayar')->get();
        $suplier   = DB::table('datasuplier')->orderBy('nama_suplier')->get();
        $petugas   = DB::table('petugas')->where('status', '1')->orderBy('nama')->get();

        return view('content.keuangan.bayarPemesanan', compact('akunBayar', 'suplier', 'petugas'));
    }

    public function getHutangBelumLunas(Request $request): JsonResponse
    {
        $tglAwal  = $request->filled('tgl_awal') ? date('Y-m-d', strtotime($request->tgl_awal)) : null;
        $tglAkhir = $request->filled('tgl_akhir') ? date('Y-m-d', strtotime($request->tgl_akhir)) : null;
        $tglCol   = in_array($request->filter_tanggal, ['tgl_faktur', 'tgl_tempo', 'tgl_pesan'])
            ? 'p.' . $request->filter_tanggal
            : 'p.tgl_tempo';

        $query = DB::table('pemesanan as p')
            ->join('datasuplier as s', 's.kode_suplier', '=', 'p.kode_suplier')
            ->join('bangsal as b', 'b.kd_bangsal', '=', 'p.kd_bangsal')
            ->leftJoin('petugas as pt', 'pt.nip', '=', 'p.nip')
            ->whereIn('p.status', ['Belum Dibayar', 'Belum Lunas']);

        if ($tglAwal && $tglAkhir) {
            $query->whereBetween($tglCol, [$tglAwal, $tglAkhir]);
        }

        if ($request->filled('kode_suplier')) {
            $query->where('p.kode_suplier', $request->kode_suplier);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('p.no_faktur', 'like', "%{$q}%")
                    ->orWhere('p.no_order', 'like', "%{$q}%")
                    ->orWhere('s.nama_suplier', 'like', "%{$q}%")
                    ->orWhere('b.nm_bangsal', 'like', "%{$q}%");
            });
        }

        $rows = $query->select(
            'p.no_faktur',
            'p.no_order',
            'p.kode_suplier',
            's.nama_suplier',
            's.nama_bank',
            's.rekening',
            'b.nm_bangsal',
            'p.tgl_pesan',
            'p.tgl_faktur',
            'p.tgl_tempo',
            'p.total2',
            'p.ppn',
            'p.meterai',
            'p.tagihan',
            'p.status',
            DB::raw("COALESCE(pt.nama, '-') as nm_petugas"),
            DB::raw("(SELECT COALESCE(SUM(bp.besar_bayar), 0) FROM bayar_pemesanan bp WHERE bp.no_faktur = p.no_faktur) as sudah_bayar")
        )
            ->orderBy('p.tgl_tempo')
            ->orderBy('p.tgl_faktur')
            ->get()
            ->map(function ($row) {
                $tagihan = (float) $row->tagihan;
                $sudah   = (float) $row->sudah_bayar;
                $row->sisa_hutang = max(0, $tagihan - $sudah);
                return $row;
            });

        return response()->json([
            'data' => $rows,
            'summary' => [
                'count'         => $rows->count(),
                'total_tagihan' => $rows->sum('tagihan'),
                'total_bayar'   => $rows->sum('sudah_bayar'),
                'total_sisa'    => $rows->sum('sisa_hutang'),
            ],
        ]);
    }

    public function getRiwayatBayar(Request $request): JsonResponse
    {
        $tglAwal  = $request->filled('tgl_awal') ? date('Y-m-d', strtotime($request->tgl_awal)) : date('Y-m-01');
        $tglAkhir = $request->filled('tgl_akhir') ? date('Y-m-d', strtotime($request->tgl_akhir)) : date('Y-m-d');

        $query = DB::table('bayar_pemesanan as bp')
            ->join('pemesanan as p', 'p.no_faktur', '=', 'bp.no_faktur')
            ->join('datasuplier as s', 's.kode_suplier', '=', 'p.kode_suplier')
            ->leftJoin('petugas as pt', 'pt.nip', '=', 'bp.nip')
            ->whereBetween('bp.tgl_bayar', [$tglAwal, $tglAkhir]);

        if ($request->filled('kode_suplier')) {
            $query->where('p.kode_suplier', $request->kode_suplier);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('bp.no_faktur', 'like', "%{$q}%")
                    ->orWhere('bp.no_bukti', 'like', "%{$q}%")
                    ->orWhere('bp.nama_bayar', 'like', "%{$q}%")
                    ->orWhere('bp.keterangan', 'like', "%{$q}%")
                    ->orWhere('s.nama_suplier', 'like', "%{$q}%")
                    ->orWhere('pt.nama', 'like', "%{$q}%");
            });
        }

        $rows = $query->select(
            'bp.tgl_bayar',
            'bp.no_bukti',
            'bp.no_faktur',
            'bp.nip',
            'bp.besar_bayar',
            'bp.keterangan',
            'bp.nama_bayar',
            'p.tgl_faktur',
            'p.tgl_tempo',
            'p.tagihan',
            'p.status as status_faktur',
            's.nama_suplier',
            DB::raw("COALESCE(pt.nama, bp.nip, '-') as nm_petugas")
        )
            ->orderByDesc('bp.tgl_bayar')
            ->orderByDesc('bp.no_bukti')
            ->get();

        return response()->json([
            'data'        => $rows,
            'total_bayar' => $rows->sum('besar_bayar'),
        ]);
    }

    public function getNextNoBukti(Request $request): JsonResponse
    {
        $tgl = $request->filled('tgl_bayar') ? date('Ymd', strtotime($request->tgl_bayar)) : date('Ymd');
        $prefix = 'BP' . $tgl;
        $last = DB::table('bayar_pemesanan')
            ->where('no_bukti', 'like', $prefix . '%')
            ->orderByDesc('no_bukti')
            ->value('no_bukti');

        $seq = 1;
        if ($last) {
            $suffix = (int) substr($last, strlen($prefix));
            $seq = $suffix + 1;
        }

        return response()->json([
            'no_bukti' => $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'tgl_bayar'           => 'required|date',
            'nama_bayar'          => 'required|string|exists:akun_bayar_hutang,nama_bayar',
            'no_bukti'            => 'required|string|max:20',
            'items'               => 'required|array|min:1',
            'items.*.no_faktur'   => 'required|string|exists:pemesanan,no_faktur',
            'items.*.besar_bayar' => 'required|numeric|min:1',
        ]);

        $tglBayar   = date('Y-m-d', strtotime($request->tgl_bayar));
        $namaBayar  = $request->nama_bayar;
        $noBukti    = trim($request->no_bukti);
        $keterangan = trim((string) ($request->keterangan ?? '-'));
        $nip        = $request->nip ?: (auth()->user()->username ?? null);

        if (!$nip || !DB::table('petugas')->where('nip', $nip)->exists()) {
            $nip = DB::table('petugas')->where('status', '1')->value('nip');
        }

        $akunBayar = DB::table('akun_bayar_hutang')->where('nama_bayar', $namaBayar)->first();

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                $noFaktur   = $item['no_faktur'];
                $besarBayar = (float) $item['besar_bayar'];

                $exists = DB::table('bayar_pemesanan')
                    ->where('tgl_bayar', $tglBayar)
                    ->where('no_faktur', $noFaktur)
                    ->where('no_bukti', $noBukti)
                    ->exists();

                if ($exists) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Pembayaran untuk faktur {$noFaktur} dengan No. Bukti {$noBukti} pada tanggal tersebut sudah tercatat."
                    ], 422);
                }

                $pemesanan = DB::table('pemesanan')->where('no_faktur', $noFaktur)->first();
                $sudahBayar = (float) DB::table('bayar_pemesanan')
                    ->where('no_faktur', $noFaktur)
                    ->sum('besar_bayar');
                $sisa = max(0, (float) $pemesanan->tagihan - $sudahBayar);

                if ($besarBayar > $sisa + 0.01) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Nominal bayar faktur {$noFaktur} (Rp " . number_format($besarBayar, 0, ',', '.') . ") melebihi sisa hutang (Rp " . number_format($sisa, 0, ',', '.') . ")."
                    ], 422);
                }

                DB::table('bayar_pemesanan')->insert([
                    'tgl_bayar'   => $tglBayar,
                    'no_faktur'   => $noFaktur,
                    'nip'         => $nip,
                    'besar_bayar' => $besarBayar,
                    'keterangan'  => $keterangan ?: '-',
                    'nama_bayar'  => $namaBayar,
                    'no_bukti'    => $noBukti,
                ]);

                $totalSetelah = $sudahBayar + $besarBayar;
                $newStatus = ($totalSetelah >= (float) $pemesanan->tagihan - 0.01)
                    ? 'Sudah Dibayar'
                    : 'Belum Lunas';

                DB::table('pemesanan')
                    ->where('no_faktur', $noFaktur)
                    ->update(['status' => $newStatus]);

                $this->postJurnalBayar($noBukti, $noFaktur, $tglBayar, $besarBayar, $akunBayar?->kd_rek, $namaBayar, $nip);
            }

            DB::commit();
            return response()->json(['message' => 'Pembayaran faktur berhasil disimpan']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menyimpan pembayaran: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'tgl_bayar' => 'required|date',
            'no_faktur' => 'required|string',
            'no_bukti'  => 'required|string',
        ]);

        $tglBayar = date('Y-m-d', strtotime($request->tgl_bayar));

        DB::beginTransaction();
        try {
            $deleted = DB::table('bayar_pemesanan')
                ->where('tgl_bayar', $tglBayar)
                ->where('no_faktur', $request->no_faktur)
                ->where('no_bukti', $request->no_bukti)
                ->delete();

            if (!$deleted) {
                DB::rollBack();
                return response()->json(['message' => 'Data pembayaran tidak ditemukan'], 404);
            }

            // Recalculate status faktur
            $pemesanan = DB::table('pemesanan')->where('no_faktur', $request->no_faktur)->first();
            if ($pemesanan) {
                $totalBayar = (float) DB::table('bayar_pemesanan')
                    ->where('no_faktur', $request->no_faktur)
                    ->sum('besar_bayar');

                $statusBaru = 'Belum Dibayar';
                if ($totalBayar >= (float) $pemesanan->tagihan - 0.01 && $totalBayar > 0) {
                    $statusBaru = 'Sudah Dibayar';
                } elseif ($totalBayar > 0) {
                    $statusBaru = 'Belum Lunas';
                }

                DB::table('pemesanan')
                    ->where('no_faktur', $request->no_faktur)
                    ->update(['status' => $statusBaru]);
            }

            // Hapus jurnal jika ada
            $jurnals = DB::table('jurnal')->where('no_bukti', $request->no_bukti)->pluck('no_jurnal');
            if ($jurnals->count() > 0) {
                DB::table('detailjurnal')->whereIn('no_jurnal', $jurnals)->delete();
                DB::table('jurnal')->whereIn('no_jurnal', $jurnals)->delete();
            }

            DB::commit();
            return response()->json(['message' => 'Pembayaran faktur berhasil dibatalkan/dihapus']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menghapus pembayaran: ' . $e->getMessage()], 500);
        }
    }

    private function postJurnalBayar($noBukti, $noFaktur, $tglBayar, $besarBayar, $kdRekBayar, $namaBayar, $nip)
    {
        try {
            $setAkun = DB::table('set_akun')->first();
            if (!$setAkun || empty($setAkun->Bayar_Pemesanan_Obat) || empty($kdRekBayar)) {
                return;
            }

            $dateFormatted = date('Ymd', strtotime($tglBayar));
            $count = DB::table('jurnal')->whereDate('tgl_jurnal', $tglBayar)->count();
            do {
                $count++;
                $noJurnal = 'JR' . $dateFormatted . str_pad($count, 6, '0', STR_PAD_LEFT);
            } while (DB::table('jurnal')->where('no_jurnal', $noJurnal)->exists());

            DB::table('jurnal')->insert([
                'no_jurnal'  => $noJurnal,
                'no_bukti'   => $noBukti,
                'tgl_jurnal' => $tglBayar,
                'jam_jurnal' => date('H:i:s'),
                'jenis'      => 'U',
                'keterangan' => "BAYAR PELUNASAN HUTANG OBAT/BHP/ALKES NO.FAKTUR {$noFaktur}, OLEH {$nip}",
            ]);

            DB::table('detailjurnal')->insert([
                [
                    'no_jurnal' => $noJurnal,
                    'kd_rek'    => $setAkun->Bayar_Pemesanan_Obat,
                    'debet'     => $besarBayar,
                    'kredit'    => 0,
                ],
                [
                    'no_jurnal' => $noJurnal,
                    'kd_rek'    => $kdRekBayar,
                    'debet'     => 0,
                    'kredit'    => $besarBayar,
                ],
            ]);
        } catch (\Throwable $e) {
            Log::warning('Journal posting for bayar pemesanan failed: ' . $e->getMessage());
        }
    }
}
