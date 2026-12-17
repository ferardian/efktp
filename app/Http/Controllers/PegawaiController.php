<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Pegawai;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    function get(Request $request): object
    {
        $pegawai = Pegawai::where('nama', 'like', "%{$request->pegawai}%")
            ->with(['departemen', 'dokter'])
            ->limit(10)
            ->get();
        return response()->json($pegawai);
    }
    function getPegawai(Request $request): object
    {
        $pegawai = Pegawai::where('nik', $request->nik)->first();
        return response()->json($pegawai);
    }

    function search(Request $request)
    {
        $keyword = trim((string) $request->keyword);

        $existingUsernames = DB::table('user')
            ->select(DB::raw("AES_DECRYPT(id_user, 'nur') as username"))
            ->pluck('username')
            ->filter()
            ->flip();

        $petugasNips = Petugas::where('status', '1')->pluck('nip')->flip();

        $pegawaiQuery = Pegawai::with(['departemen', 'dokter'])
            ->select('nik', 'nama', 'jbtn', 'departemen')
            ->where('stts_aktif', 'AKTIF');

        if ($keyword !== '') {
            $pegawaiQuery->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('nik', 'like', "%{$keyword}%")
                  ->orWhere('jbtn', 'like', "%{$keyword}%");
            });
        }

        $items = [];
        $seen = [];

        foreach ($pegawaiQuery->limit(150)->get() as $p) {
            $nik = (string) $p->nik;
            $seen[$nik] = true;
            $kategori = $p->dokter ? 'dokter' : ($petugasNips->has($nik) ? 'petugas' : 'pegawai');
            $items[] = [
                'nik'        => $nik,
                'nama'       => $p->nama,
                'jbtn'       => $p->jbtn ?: '-',
                'departemen' => $p->departemen ? ['nm_dep' => $p->departemen->nm_dep] : null,
                'kategori'   => $kategori,
                'has_user'   => $existingUsernames->has($nik),
            ];
        }

        // Lengkapi dokter yang belum ada di tabel pegawai
        $dokterQuery = Dokter::where('status', '1')->select('kd_dokter', 'nm_dokter');
        if ($keyword !== '') {
            $dokterQuery->where(function ($q) use ($keyword) {
                $q->where('nm_dokter', 'like', "%{$keyword}%")
                  ->orWhere('kd_dokter', 'like', "%{$keyword}%");
            });
        }
        foreach ($dokterQuery->limit(50)->get() as $d) {
            $kd = (string) $d->kd_dokter;
            if ($kd === '-' || isset($seen[$kd])) {
                continue;
            }
            $seen[$kd] = true;
            $items[] = [
                'nik'        => $kd,
                'nama'       => $d->nm_dokter,
                'jbtn'       => 'Dokter',
                'departemen' => null,
                'kategori'   => 'dokter',
                'has_user'   => $existingUsernames->has($kd),
            ];
        }

        // Lengkapi petugas yang belum ada di tabel pegawai
        $petugasQuery = Petugas::with('jabatan')->where('status', '1')->select('nip', 'nama', 'kd_jbtn');
        if ($keyword !== '') {
            $petugasQuery->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('nip', 'like', "%{$keyword}%");
            });
        }
        foreach ($petugasQuery->limit(50)->get() as $pt) {
            $nip = (string) $pt->nip;
            if ($nip === '-' || isset($seen[$nip])) {
                continue;
            }
            $seen[$nip] = true;
            $items[] = [
                'nik'        => $nip,
                'nama'       => $pt->nama,
                'jbtn'       => $pt->jabatan->nm_jbtn ?? 'Petugas',
                'departemen' => null,
                'kategori'   => 'petugas',
                'has_user'   => $existingUsernames->has($nip),
            ];
        }

        usort($items, function ($a, $b) {
            if ($a['has_user'] !== $b['has_user']) {
                return $a['has_user'] <=> $b['has_user'];
            }
            return strcasecmp($a['nama'], $b['nama']);
        });

        return response()->json(array_slice($items, 0, 150));
    }
}
