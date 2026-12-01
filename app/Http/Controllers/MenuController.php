<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        self::ensureMenusExist();
        return view('content.master.menu');
    }

    public function getPermissions(Request $request)
    {
        self::ensureMenusExist();
        $request->validate([
            'role' => 'required|string',
        ]);

        $role = $request->role;

        // Fetch all root menus grouped by position
        $menus = Menu::whereNull('parent_id')
            ->orderBy('position', 'asc')
            ->orderBy('order_num', 'asc')
            ->with([
                'submenus' => function($q) {
                    $q->orderBy('order_num', 'asc');
                },
                'submenus.submenus' => function($q) {
                    $q->orderBy('order_num', 'asc');
                }
            ])
            ->get();

        // Get currently assigned menu IDs for the role
        $assignedMenuIds = MenuRole::where('role', $role)
            ->pluck('menu_id')
            ->toArray();

        return response()->json([
            'menus' => $menus,
            'assigned' => $assignedMenuIds
        ]);
    }

    public function updatePermissions(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
            'menu_ids' => 'nullable|array',
            'menu_ids.*' => 'integer|exists:menus,id',
        ]);

        $role = $request->role;
        $menuIds = $request->menu_ids ?? [];

        try {
            DB::transaction(function () use ($role, $menuIds) {
                // Delete existing mappings
                MenuRole::where('role', $role)->delete();

                // Insert new mappings
                $data = [];
                foreach ($menuIds as $menuId) {
                    $data[] = [
                        'menu_id' => $menuId,
                        'role' => $role
                    ];
                }

                if (!empty($data)) {
                    MenuRole::insert($data);
                }
            });

            return response()->json([
                'message' => 'Hak akses menu berhasil diperbarui untuk role: ' . ucfirst($role)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui hak akses menu: ' . $e->getMessage()
            ], 500);
        }
    }

    public static function ensureMenusExist()
    {
        try {
            $pcareParent = Menu::where('name', 'Pcare')->whereNull('parent_id')->first();
            if ($pcareParent) {
                $existing = Menu::where('url', 'pcare/kelompok')->first();
                if (!$existing) {
                    $newMenu = Menu::create([
                        'name'      => 'Kegiatan & Club Prolanis',
                        'url'       => 'pcare/kelompok',
                        'icon'      => null,
                        'parent_id' => $pcareParent->id,
                        'order_num' => 3,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'dokter', 'petugas', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMenu->id, 'role' => $r]);
                    }
                }
            }

            // Ensure Farmasi submenus: Penjualan Bebas & Data Supplier
            $farmasiParent = Menu::where('name', 'Farmasi')->whereNull('parent_id')->first();
            if ($farmasiParent) {
                $existingPenjualan = Menu::where('url', 'farmasi/penjualan')->first();
                if (!$existingPenjualan) {
                    $newPenjualan = Menu::create([
                        'id'        => 50,
                        'name'      => 'Penjualan Bebas',
                        'url'       => 'farmasi/penjualan',
                        'icon'      => null,
                        'parent_id' => $farmasiParent->id,
                        'order_num' => 3,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'apoteker', 'petugas', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newPenjualan->id, 'role' => $r]);
                    }
                }

                $existingSuplier = Menu::where('url', 'farmasi/suplier')->first();
                if (!$existingSuplier) {
                    $newSuplier = Menu::create([
                        'id'        => 49,
                        'name'      => 'Data Supplier',
                        'url'       => 'farmasi/suplier',
                        'icon'      => null,
                        'parent_id' => $farmasiParent->id,
                        'order_num' => 4,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'apoteker', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newSuplier->id, 'role' => $r]);
                    }
                }

                $existingSetHarga = Menu::where('url', 'farmasi/set-harga')->first();
                if (!$existingSetHarga) {
                    $newSetHarga = Menu::create([
                        'name'      => 'Set Harga Obat',
                        'url'       => 'farmasi/set-harga',
                        'icon'      => null,
                        'parent_id' => $farmasiParent->id,
                        'order_num' => 6,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'apoteker', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newSetHarga->id, 'role' => $r]);
                    }
                }

                $existingLapPenjualan = Menu::where('url', 'farmasi/laporan-penjualan-item')->first();
                if (!$existingLapPenjualan) {
                    $newLapPenjualan = Menu::create([
                        'name'      => 'Laporan Penjualan Obat',
                        'url'       => 'farmasi/laporan-penjualan-item',
                        'icon'      => null,
                        'parent_id' => $farmasiParent->id,
                        'order_num' => 7,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'apoteker', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newLapPenjualan->id, 'role' => $r]);
                    }
                }

                $existingMutasi = Menu::where('url', 'farmasi/mutasi')->first();
                if (!$existingMutasi) {
                    $newMutasi = Menu::create([
                        'name'      => 'Mutasi Obat & BHP',
                        'url'       => 'farmasi/mutasi',
                        'icon'      => null,
                        'parent_id' => $farmasiParent->id,
                        'order_num' => 5,
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);

                    $roles = ['admin', 'apoteker', 'petugas', 'owner'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMutasi->id, 'role' => $r]);
                    }
                }
            }

            // Ensure Laporan parent & Kunjungan Rawat Jalan menu
            $laporanParent = Menu::where('name', 'Laporan')->whereNull('parent_id')->first();
            if (!$laporanParent) {
                $laporanParent = Menu::create([
                    'name'      => 'Laporan',
                    'url'       => null,
                    'icon'      => '<i class="ti ti-report-medical fs-2"></i>',
                    'parent_id' => null,
                    'order_num' => 9,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);

                $roles = ['admin', 'dokter', 'petugas', 'owner', 'apoteker'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $laporanParent->id, 'role' => $r]);
                }
            }

            $existingKunjunganRalan = Menu::where('url', 'laporan/kunjungan-ralan')->first();
            if (!$existingKunjunganRalan && $laporanParent) {
                $newKunjunganRalan = Menu::create([
                    'name'      => 'Kunjungan Rawat Jalan',
                    'url'       => 'laporan/kunjungan-ralan',
                    'icon'      => null,
                    'parent_id' => $laporanParent->id,
                    'order_num' => 1,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);

                $roles = ['admin', 'dokter', 'petugas', 'owner'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $newKunjunganRalan->id, 'role' => $r]);
                }
            }

            $existingKunjunganRanap = Menu::where('url', 'laporan/kunjungan-ranap')->first();
            if (!$existingKunjunganRanap && $laporanParent) {
                $newKunjunganRanap = Menu::create([
                    'name'      => 'Kunjungan Rawat Inap',
                    'url'       => 'laporan/kunjungan-ranap',
                    'icon'      => '<i class="ti ti-bed me-1 text-teal"></i>',
                    'parent_id' => $laporanParent->id,
                    'order_num' => 2,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);

                foreach (['admin', 'dokter', 'petugas', 'owner'] as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $newKunjunganRanap->id, 'role' => $r]);
                }
            }

            // Ensure Lab navbar parent right after Farmasi (order_num = 5)
            $labNavbarParent = Menu::where('name', 'Lab')->whereNull('parent_id')->where('position', 'navbar')->first();
            if (!$labNavbarParent) {
                $labNavbarParent = Menu::create([
                    'name'      => 'Lab',
                    'url'       => null,
                    'icon'      => '<i class="ti ti-flask fs-2"></i>',
                    'parent_id' => null,
                    'order_num' => 5,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);
                foreach (['admin', 'petugas', 'dokter', 'owner', 'analis'] as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $labNavbarParent->id, 'role' => $r]);
                }
            } else {
                $labNavbarParent->update(['order_num' => 5]);
            }

            $labSubmenus = [
                ['name' => 'Permintaan Lab PK',    'url' => 'lab/permintaan',   'icon' => '<i class="ti ti-flask me-1 text-primary"></i>',       'order_num' => 1],
                ['name' => 'Pemeriksaan PK',       'url' => 'lab/periksa',      'icon' => '<i class="ti ti-microscope me-1 text-teal"></i>',      'order_num' => 2],
                ['name' => 'Tarif & Template Lab', 'url' => 'master/tarif-lab', 'icon' => '<i class="ti ti-list-details me-1 text-warning"></i>', 'order_num' => 3],
            ];
            foreach ($labSubmenus as $lSub) {
                $exLabSub = Menu::where('url', $lSub['url'])->where('position', 'navbar')->where('parent_id', $labNavbarParent->id)->first();
                if (!$exLabSub) {
                    $exLabSub = Menu::create([
                        'name'      => $lSub['name'],
                        'url'       => $lSub['url'],
                        'icon'      => $lSub['icon'],
                        'parent_id' => $labNavbarParent->id,
                        'order_num' => $lSub['order_num'],
                        'target'    => '_self',
                        'position'  => 'navbar',
                    ]);
                }
                foreach (['admin', 'petugas', 'dokter', 'owner', 'analis'] as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $exLabSub->id, 'role' => $r]);
                }
            }

            // Fix legacy sidebar Pemeriksaan PK url '#' -> 'lab/periksa'
            Menu::where('name', 'Pemeriksaan PK')->where('url', '#')->update(['url' => 'lab/periksa']);

            // Ensure Keuangan parent (order_num = 6)
            $keuanganParent = Menu::where('name', 'Keuangan')->whereNull('parent_id')->first();
            if (!$keuanganParent) {
                $keuanganParent = Menu::create([
                    'name'      => 'Keuangan',
                    'url'       => 'keuangan',
                    'icon'      => '<i class="ti ti-report-money fs-2"></i>',
                    'parent_id' => null,
                    'order_num' => 6,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);
                $roles = ['admin', 'petugas', 'owner'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $keuanganParent->id, 'role' => $r]);
                }
            } else {
                $keuanganParent->update(['order_num' => 6]);
            }

            // Adjust menus after Lab (5): Keuangan (6), Pcare (7), KYC (8), Antrean (9), Laporan (10)
            Menu::where('name', 'Pcare')->whereNull('parent_id')->update(['order_num' => 7]);
            Menu::where('name', 'KYC')->whereNull('parent_id')->update(['order_num' => 8]);
            Menu::where('name', 'Antrean')->whereNull('parent_id')->update(['order_num' => 9]);
            Menu::where('name', 'Laporan')->whereNull('parent_id')->update(['order_num' => 10]);

            $existingKasirRalan = Menu::where('url', 'kasir/ralan')->first();
            if (!$existingKasirRalan && $keuanganParent) {
                $newKasirRalan = Menu::create([
                    'name'      => 'Kasir Rawat Jalan',
                    'url'       => 'kasir/ralan',
                    'icon'      => '<i class="ti ti-cash me-1"></i>',
                    'parent_id' => $keuanganParent->id,
                    'order_num' => 1,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);

                $roles = ['admin', 'petugas', 'owner', 'kasir'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $newKasirRalan->id, 'role' => $r]);
                }
            } else if ($existingKasirRalan) {
                $existingKasirRalan->update(['order_num' => 1]);
                $roles = ['admin', 'petugas', 'owner', 'kasir'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $existingKasirRalan->id, 'role' => $r]);
                }
            }

            $existingKasirRanap = Menu::where('url', 'kasir/ranap')->first();
            if (!$existingKasirRanap && $keuanganParent) {
                $newKasirRanap = Menu::create([
                    'name'      => 'Kasir Rawat Inap',
                    'url'       => 'kasir/ranap',
                    'icon'      => '<i class="ti ti-bed me-1"></i>',
                    'parent_id' => $keuanganParent->id,
                    'order_num' => 2,
                    'target'    => '_self',
                    'position'  => 'navbar',
                ]);

                $roles = ['admin', 'petugas', 'owner', 'kasir'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $newKasirRanap->id, 'role' => $r]);
                }
            } else if ($existingKasirRanap) {
                $existingKasirRanap->update(['order_num' => 2]);
                $roles = ['admin', 'petugas', 'owner', 'kasir'];
                foreach ($roles as $r) {
                    MenuRole::firstOrCreate(['menu_id' => $existingKasirRanap->id, 'role' => $r]);
                }
            }

            $pembayaranRalan = Menu::where('url', 'keuangan/pembayaran-ralan')->first();
            if ($pembayaranRalan) {
                $pembayaranRalan->update([
                    'order_num' => 3,
                    'name'      => 'Rekap Pembayaran Rawat Jalan',
                ]);
            }

            if ($keuanganParent) {
                $keuanganExtras = [
                    ['name' => 'Rekap Pembayaran Ranap Per Hari', 'url' => 'keuangan/pembayaran-ranap-perhari', 'icon' => '<i class="ti ti-calendar-stats me-1 text-teal"></i>', 'order_num' => 4],
                    ['name' => 'Hutang & Bayar Faktur Obat',     'url' => 'keuangan/hutang-obat',               'icon' => '<i class="ti ti-file-invoice me-1 text-warning"></i>',  'order_num' => 5],
                ];
                foreach ($keuanganExtras as $kSub) {
                    $exKeu = Menu::where('url', $kSub['url'])->where('position', 'navbar')->first();
                    if (!$exKeu) {
                        $exKeu = Menu::create([
                            'name'      => $kSub['name'],
                            'url'       => $kSub['url'],
                            'icon'      => $kSub['icon'],
                            'parent_id' => $keuanganParent->id,
                            'order_num' => $kSub['order_num'],
                            'target'    => '_self',
                            'position'  => 'navbar',
                        ]);
                    }
                    foreach (['admin', 'petugas', 'owner', 'kasir'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $exKeu->id, 'role' => $r]);
                    }
                }
            }

            // Ensure Master Tarif Lab menu exists
            $masterParent = Menu::where('name', 'Master')->whereNull('parent_id')->first();
            if ($masterParent) {
                $existingTarifRanap = Menu::where('url', 'master/tarif-ranap')->first();
                if (!$existingTarifRanap) {
                    $newTarifRanap = Menu::create([
                        'name'      => 'Tarif Rawat Inap',
                        'url'       => 'master/tarif-ranap',
                        'icon'      => '<i class="ti ti-bed me-1"></i>',
                        'parent_id' => $masterParent->id,
                        'order_num' => 6,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);

                    $roles = ['admin', 'owner', 'petugas', 'dokter'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newTarifRanap->id, 'role' => $r]);
                    }
                } else {
                    $existingTarifRanap->update([
                        'parent_id' => $masterParent->id,
                        'position'  => 'sidebar',
                    ]);
                    $roles = ['admin', 'owner', 'petugas', 'dokter'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingTarifRanap->id, 'role' => $r]);
                    }
                }

                $existingKamar = Menu::where('url', 'kamar')->first();
                if (!$existingKamar) {
                    $newKamar = Menu::create([
                        'name'      => 'Data Kamar & Bed',
                        'url'       => 'kamar',
                        'icon'      => '<i class="ti ti-bed-filled me-1"></i>',
                        'parent_id' => $masterParent->id,
                        'order_num' => 6,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);

                    $roles = ['admin', 'owner', 'petugas', 'dokter', 'perawat'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newKamar->id, 'role' => $r]);
                    }
                } else {
                    $existingKamar->update([
                        'parent_id' => $masterParent->id,
                        'position'  => 'sidebar',
                    ]);
                    $roles = ['admin', 'owner', 'petugas', 'dokter', 'perawat'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingKamar->id, 'role' => $r]);
                    }
                }

                $existingSetJam = Menu::where('url', 'setting/jam-ranap')->first();
                if (!$existingSetJam) {
                    $newSetJam = Menu::create([
                        'name'      => 'Set Jam Minimal Ranap',
                        'url'       => 'setting/jam-ranap',
                        'icon'      => '<i class="ti ti-clock-cog me-1"></i>',
                        'parent_id' => $masterParent->id,
                        'order_num' => 7,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);

                    $roles = ['admin', 'owner', 'petugas'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newSetJam->id, 'role' => $r]);
                    }
                } else {
                    $existingSetJam->update([
                        'parent_id' => $masterParent->id,
                        'position'  => 'sidebar',
                    ]);
                    $roles = ['admin', 'owner', 'petugas'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingSetJam->id, 'role' => $r]);
                    }
                }

                $existingSetNomorSurat = Menu::where('url', 'setting/nomor-surat')->first();
                if (!$existingSetNomorSurat) {
                    $newSetNomorSurat = Menu::create([
                        'name'      => 'Set Nomor Surat',
                        'url'       => 'setting/nomor-surat',
                        'icon'      => '<i class="ti ti-file-text-ai me-1"></i>',
                        'parent_id' => $masterParent->id,
                        'order_num' => 8,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);

                    $roles = ['admin', 'owner', 'petugas'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newSetNomorSurat->id, 'role' => $r]);
                    }
                } else {
                    $existingSetNomorSurat->update([
                        'parent_id' => $masterParent->id,
                        'position'  => 'sidebar',
                    ]);
                    $roles = ['admin', 'owner', 'petugas'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingSetNomorSurat->id, 'role' => $r]);
                    }
                }

                $existingTarifLab = Menu::where('url', 'master/tarif-lab')->first();
                if (!$existingTarifLab) {
                    $newTarifLab = Menu::create([
                        'name'      => 'Tarif & Tindakan Lab',
                        'url'       => 'master/tarif-lab',
                        'icon'      => '<i class="ti ti-test-pipe me-1"></i>',
                        'parent_id' => $masterParent->id,
                        'order_num' => 7,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);

                    $roles = ['admin', 'owner', 'petugas', 'dokter', 'laborat'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newTarifLab->id, 'role' => $r]);
                    }
                } else {
                    $existingTarifLab->update([
                        'parent_id' => $masterParent->id,
                        'position'  => 'sidebar',
                    ]);
                    $roles = ['admin', 'owner', 'petugas', 'dokter', 'laborat'];
                    foreach ($roles as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingTarifLab->id, 'role' => $r]);
                    }
                }
            }

            // Ensure SATU SEHAT Lab menus exist
            $satusehatParent = Menu::where(function($q) {
                $q->where('name', 'SATU SEHAT')->orWhere('name', 'Satu Sehat');
            })->whereNull('parent_id')->first();

            if ($satusehatParent) {
                $existingMapLab = Menu::where('url', 'satusehat/mapping/lab')->first();
                if (!$existingMapLab) {
                    $newMapLab = Menu::create([
                        'name'      => 'Mapping Laborat (LOINC)',
                        'url'       => 'satusehat/mapping/lab',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 8,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'laborat'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMapLab->id, 'role' => $r]);
                    }
                }

                $existingSRLab = Menu::where('url', 'satusehat/servicerequest-lab')->first();
                if (!$existingSRLab) {
                    $newSRLab = Menu::create([
                        'name'      => 'ServiceRequest Lab',
                        'url'       => 'satusehat/servicerequest-lab',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 9,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'laborat'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newSRLab->id, 'role' => $r]);
                    }
                }

                // Ensure Medication Request menu exists
                $existingMedReq = Menu::where('url', 'satusehat/medication-request')->first();
                if (!$existingMedReq) {
                    $newMedReq = Menu::create([
                        'name'      => 'Medication Request',
                        'url'       => 'satusehat/medication-request',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 10,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMedReq->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingMedReq->id, 'role' => $r]);
                    }
                }

                // Ensure Medication Dispense menu exists
                $existingMedDisp = Menu::where('url', 'satusehat/medication-dispense')->first();
                if (!$existingMedDisp) {
                    $newMedDisp = Menu::create([
                        'name'      => 'Medication Dispense',
                        'url'       => 'satusehat/medication-dispense',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 11,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMedDisp->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingMedDisp->id, 'role' => $r]);
                    }
                }

                // Ensure Procedure menu exists
                $existingProcedure = Menu::where('url', 'satusehat/procedure')->first();
                if (!$existingProcedure) {
                    $newProcedure = Menu::create([
                        'name'      => 'Procedure',
                        'url'       => 'satusehat/procedure',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 12,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newProcedure->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingProcedure->id, 'role' => $r]);
                    }
                }

                // Ensure Immunization menu exists
                $existingImmunization = Menu::where('url', 'satusehat/immunization')->first();
                if (!$existingImmunization) {
                    $newImmunization = Menu::create([
                        'name'      => 'Imunisasi',
                        'url'       => 'satusehat/immunization',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 13,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newImmunization->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingImmunization->id, 'role' => $r]);
                    }
                }

                // Ensure Mapping Vaksin menu exists
                $existingMapVaksin = Menu::where('url', 'satusehat/mapping/vaksin')->first();
                if (!$existingMapVaksin) {
                    $newMapVaksin = Menu::create([
                        'name'      => 'Mapping Vaksin',
                        'url'       => 'satusehat/mapping/vaksin',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 14,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newMapVaksin->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingMapVaksin->id, 'role' => $r]);
                    }
                }

                // Ensure Allergy menu exists
                $existingAllergy = Menu::where('url', 'satusehat/allergy')->first();
                if (!$existingAllergy) {
                    $newAllergy = Menu::create([
                        'name'      => 'Alergi (AllergyIntolerance)',
                        'url'       => 'satusehat/allergy',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 14,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newAllergy->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingAllergy->id, 'role' => $r]);
                    }
                }

                // Ensure EpisodeOfCare menu exists
                $existingEoc = Menu::where('url', 'satusehat/episode-of-care')->first();
                if (!$existingEoc) {
                    $newEoc = Menu::create([
                        'name'      => 'Episode Perawatan',
                        'url'       => 'satusehat/episode-of-care',
                        'icon'      => null,
                        'parent_id' => $satusehatParent->id,
                        'order_num' => 15,
                        'target'    => '_self',
                        'position'  => 'sidebar',
                    ]);
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $newEoc->id, 'role' => $r]);
                    }
                } else {
                    foreach (['admin', 'petugas', 'owner', 'dokter'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $existingEoc->id, 'role' => $r]);
                    }
                }
            }

            // Ensure Antrean Loket submenus under Antrean
            $antreanParent = Menu::where('name', 'Antrean')->whereNull('parent_id')->first();
            if ($antreanParent) {
                $loketMenus = [
                    [
                        'name'      => 'Pemanggil Antrean Loket',
                        'url'       => 'antrean/loket/panggil',
                        'icon'      => 'ti ti-speakerphone',
                        'order_num' => 1,
                        'target'    => '_self',
                    ],
                    [
                        'name'      => 'Display Antrean Loket',
                        'url'       => 'antrean/loket',
                        'icon'      => 'ti ti-device-tv',
                        'order_num' => 2,
                        'target'    => '_blank',
                    ],
                ];
                foreach ($loketMenus as $lm) {
                    $m = Menu::where('url', $lm['url'])->first();
                    if (!$m) {
                        $m = Menu::create([
                            'name'      => $lm['name'],
                            'url'       => $lm['url'],
                            'icon'      => $lm['icon'],
                            'parent_id' => $antreanParent->id,
                            'order_num' => $lm['order_num'],
                            'target'    => $lm['target'],
                            'position'  => 'navbar',
                        ]);
                    }
                    foreach (['admin', 'petugas', 'owner', 'dokter', 'apoteker'] as $r) {
                        MenuRole::firstOrCreate(['menu_id' => $m->id, 'role' => $r]);
                    }
                }
            }

            $newRolesDefaults = [
                'perawat' => [
                    Menu::where('url', '/')->value('id'),
                    Menu::where('url', '/registrasi')->value('id'),
                    Menu::where('url', '/ranap')->value('id'),
                    Menu::where('name', 'Antrean')->whereNull('parent_id')->value('id'),
                    Menu::where('url', 'antrean/poliklinik')->value('id'),
                    Menu::where('url', 'antrean/poliklinik/v2')->value('id'),
                ],
                'laborat' => [
                    Menu::where('url', '/')->value('id'),
                    Menu::where('url', '/registrasi')->value('id'),
                    Menu::where('name', 'Penunjang Medis')->whereNull('parent_id')->value('id'),
                    Menu::where('name', 'Laboratorium')->value('id'),
                    Menu::where('url', '/lab/permintaan')->value('id'),
                    Menu::where('name', 'Pemeriksaan PK')->value('id'),
                ],
                'kasir' => [
                    Menu::where('url', '/')->value('id'),
                    Menu::where('url', '/registrasi')->value('id'),
                    Menu::where('name', 'Keuangan')->whereNull('parent_id')->value('id'),
                    Menu::where('url', 'kasir/ralan')->value('id'),
                    Menu::where('url', 'kasir/ranap')->value('id'),
                    Menu::where('url', 'keuangan/pembayaran-ralan')->value('id'),
                ],
                'rekam_medis' => [
                    Menu::where('url', '/')->value('id'),
                    Menu::where('url', '/registrasi')->value('id'),
                    Menu::where('url', '/ranap')->value('id'),
                    Menu::where('name', 'Laporan')->whereNull('parent_id')->value('id'),
                    Menu::where('url', 'laporan/kunjungan-ralan')->value('id'),
                ],
            ];

            foreach ($newRolesDefaults as $roleName => $menuIds) {
                $exists = MenuRole::where('role', $roleName)->exists();
                if (!$exists) {
                    $insertData = [];
                    foreach (array_filter($menuIds) as $mId) {
                        $insertData[] = [
                            'menu_id' => $mId,
                            'role'    => $roleName,
                        ];
                    }
                    if (!empty($insertData)) {
                        MenuRole::insert($insertData);
                    }
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
