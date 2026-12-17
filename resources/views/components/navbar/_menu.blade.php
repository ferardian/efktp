@if(config('app.enable_menu_role'))
    @php
        \App\Http\Controllers\MenuController::ensureMenusExist();
        $userRole = session('role');
        $menus = \App\Models\Menu::whereNull('parent_id')
            ->where('position', 'navbar')
            ->whereHas('roles', function ($q) use ($userRole) {
                $q->where('role', $userRole);
            })
            ->orderBy('order_num')
            ->with([
                'submenus' => function ($query) use ($userRole) {
                    $query->whereHas('roles', function ($q) use ($userRole) {
                        $q->where('role', $userRole);
                    })->orderBy('order_num');
                }
            ])
            ->get();
    @endphp

    <ul class="navbar-nav">
        @foreach($menus as $menu)
            @php
                $hasSubmenus = $menu->submenus->isNotEmpty();
                // Jika menu parent tidak memiliki URL dan tidak memiliki submenu untuk role ini, jangan tampilkan
                if (!$hasSubmenus && empty($menu->url)) {
                    continue;
                }
            @endphp

            @if(!$hasSubmenus)
                @php
                    $menuUrl = !empty($menu->url) ? ($menu->url === '#' ? '#' : url($menu->url)) : 'javascript:void(0);';
                    $cleanUrl = ltrim($menu->url ?? '', '/');
                    $isActive = (!empty($cleanUrl) && (Request::is($cleanUrl) || Request::is($cleanUrl . '/*'))) || (Request::is('/') && $menu->url == '/');
                @endphp
                <li class="nav-item {{ $isActive ? 'active' : '' }}">
                    <a class="nav-link" href="{{ $menuUrl }}" target="{{ $menu->target ?? '_self' }}">
                        @if($menu->icon)
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                {!! $menu->icon !!}
                            </span>
                        @endif
                        <span class="nav-link-title">
                            {{ $menu->name }}
                        </span>
                    </a>
                </li>
            @else
                @php
                    $isDropdownActive = $menu->submenus->contains(function ($sub) {
                        $subClean = ltrim($sub->url ?? '', '/');
                        return !empty($subClean) && (Request::is($subClean) || Request::is($subClean . '/*'));
                    });
                @endphp
                <li class="nav-item dropdown {{ $isDropdownActive ? 'active' : '' }}">
                    <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside" role="button" aria-expanded="false">
                        @if($menu->icon)
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                {!! $menu->icon !!}
                            </span>
                        @endif
                        <span class="nav-link-title">
                            {{ $menu->name }}
                        </span>
                    </a>
                    <div class="dropdown-menu" data-bs-popper="static">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                @foreach($menu->submenus as $submenu)
                                    @php
                                        $subUrl = !empty($submenu->url) ? ($submenu->url === '#' ? '#' : url($submenu->url)) : 'javascript:void(0);';
                                        $subClean = ltrim($submenu->url ?? '', '/');
                                        $hasMoreSpecificMatch = $menu->submenus->contains(function ($other) use ($subClean) {
                                            $otherClean = ltrim($other->url ?? '', '/');
                                            return strlen($otherClean) > strlen($subClean)
                                                && !empty($otherClean)
                                                && (Request::is($otherClean) || Request::is($otherClean . '/*'));
                                        });
                                        $isSubActive = !empty($subClean)
                                            && !$hasMoreSpecificMatch
                                            && (Request::is($subClean) || Request::is($subClean . '/*'));
                                    @endphp
                                    <a href="{{ $subUrl }}" target="{{ $submenu->target ?? '_self' }}"
                                        class="dropdown-item {{ $isSubActive ? 'active' : '' }}">
                                        {{ $submenu->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>
            @endif
        @endforeach
    </ul>
@else
    <ul class="navbar-nav">
        <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                        stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                    </svg>
                </span>
                <span class="nav-link-title">
                    Beranda
                </span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('registrasi') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/registrasi') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-pencil" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"></path>
                        <path d="M10 18l5 -5a1.414 1.414 0 0 0 -2 -2l-5 5v2h2z"></path>
                    </svg>
                </span>
                <span class="nav-link-title">
                    Registrasi
                </span>
            </a>
        </li>
        <li class="nav-item dropdown {{ Request::is('ranap*') || Request::is('kamar*') ? 'active' : '' }}">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="false">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bed-filled" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M3 6a1 1 0 0 1 .993 .883l.007 .117v6h6v-5a1 1 0 0 1 .883 -.993l.117 -.007h8a3 3 0 0 1 2.995 2.824l.005 .176v8a1 1 0 0 1 -1.993 .117l-.007 -.117v-3h-16v3a1 1 0 0 1 -1.993 .117l-.007 -.117v-11a1 1 0 0 1 1 -1z"
                            stroke-width="0" fill="currentColor" />
                        <path d="M7 8a2 2 0 1 1 -1.995 2.15l-.005 -.15l.005 -.15a2 2 0 0 1 1.995 -1.85z" stroke-width="0"
                            fill="currentColor" />
                    </svg>
                </span>
                <span class="nav-link-title">
                    Rawat Inap
                </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <a class="dropdown-item {{ Request::is('ranap*') ? 'active' : '' }}" href="{{ url('/ranap') }}">
                    Pasien Rawat Inap
                </a>
                <a class="dropdown-item {{ Request::is('kamar*') ? 'active' : '' }}" href="{{ url('/kamar') }}">
                    Data Kamar & Bed
                </a>
            </div>
        </li>
        <li class="nav-item  {{ Request::segment(1) == 'farmasi' ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pill" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4.5 12.5l8 -8a4.94 4.94 0 0 1 7 7l-8 8a4.94 4.94 0 0 1 -7 -7" />
                        <path d="M8.5 8.5l7 7" />
                    </svg>
                </span>
                <span class="nav-link-title">
                    Farmasi
                </span>
                <span class="badge bg-danger text-white rounded-pill align-items-center justify-content-center d-none"
                    id="badge-farmasi-resep"
                    style="position: absolute; top: 4px; right: 2px; min-width: 16px; height: 16px; padding: 0 4px; font-size: 9px; line-height: 1; font-weight: 700;">0</span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <div class="px-2 pt-1 pb-1 text-uppercase fw-bold text-muted"
                            style="font-size: 0.64rem; letter-spacing: 0.05em;">Pelayanan Farmasi</div>
                        <a href="{{ url('farmasi/resep') }}"
                            class="dropdown-item d-flex align-items-center justify-content-between {{ Request::is('farmasi/resep') ? 'active' : '' }}">
                            <span><i class="ti ti-file-text me-1 text-azure"></i> Resep Obat</span>
                            <span
                                class="badge bg-danger text-white rounded-pill ms-2 align-items-center justify-content-center d-none"
                                id="badge-resep-masuk"
                                style="min-width: 16px; height: 16px; padding: 0 4px; font-size: 9px; line-height: 1; font-weight: 700;">0</span>
                        </a>
                        <a href="{{ url('farmasi/penjualan') }}"
                            class="dropdown-item {{ Request::is('farmasi/penjualan*') ? 'active' : '' }}">
                            <i class="ti ti-shopping-cart me-1 text-info"></i> Penjualan Bebas
                        </a>
                        <a href="{{ url('farmasi/racik/template') }}"
                            class="dropdown-item {{ Request::is('template') ? 'active' : '' }}">
                            <i class="ti ti-flask me-1 text-indigo"></i> Template Racikan
                        </a>
                        <a href="{{ url('master/paket-obat') }}"
                            class="dropdown-item {{ Request::is('master/paket-obat*') ? 'active' : '' }}">
                            <i class="ti ti-package me-1 text-secondary"></i> Paket Obat
                        </a>
                        <a href="{{ url('farmasi/resep/rekap') }}"
                            class="dropdown-item {{ Request::is('farmasi/resep/rekap') ? 'active' : '' }}">
                            <i class="ti ti-list me-1 text-cyan"></i> Rekap Resep
                        </a>
                        <a href="{{ url('farmasi/laporan-penjualan-item') }}"
                            class="dropdown-item {{ Request::is('farmasi/laporan-penjualan-item*') ? 'active' : '' }}">
                            <i class="ti ti-chart-bar me-1 text-danger"></i> Laporan Penjualan Obat
                        </a>

                        <div class="dropdown-divider my-1 opacity-50"></div>
                        <div class="px-2 pt-1 pb-1 text-uppercase fw-bold text-muted"
                            style="font-size: 0.64rem; letter-spacing: 0.05em;">Perbekalan &amp; Gudang</div>
                        <a href="{{ url('farmasi/obat') }}"
                            class="dropdown-item {{ Request::is('farmasi/obat*') ? 'active' : '' }}">
                            <i class="ti ti-pill me-1 text-primary"></i> Obat &amp; BHP
                        </a>
                        <a href="{{ url('farmasi/penerimaan') }}"
                            class="dropdown-item {{ Request::is('farmasi/penerimaan') ? 'active' : '' }}">
                            <i class="ti ti-truck me-1 text-success"></i> Penerimaan Obat &amp; BHP
                        </a>
                        <a href="{{ url('farmasi/mutasi') }}"
                            class="dropdown-item {{ Request::is('farmasi/mutasi*') ? 'active' : '' }}">
                            <i class="ti ti-arrows-exchange me-1 text-purple"></i> Mutasi Obat &amp; BHP
                        </a>
                        <a href="{{ url('farmasi/opname') }}"
                            class="dropdown-item {{ Request::is('farmasi/opname') ? 'active' : '' }}">
                            <i class="ti ti-clipboard-check me-1 text-teal"></i> Stok Opname
                        </a>
                        <a href="{{ url('farmasi/set-harga') }}"
                            class="dropdown-item {{ Request::is('farmasi/set-harga*') ? 'active' : '' }}">
                            <i class="ti ti-tag me-1 text-orange"></i> Set Harga Obat
                        </a>
                        <a href="{{ url('farmasi/suplier') }}"
                            class="dropdown-item {{ Request::is('farmasi/suplier') ? 'active' : '' }}">
                            <i class="ti ti-building-store me-1 text-warning"></i> Data Supplier
                        </a>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item {{ Request::is('lab*') || Request::is('master/tarif-lab*') ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle position-relative" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block mt-1">
                    <i class="ti ti-flask fs-2"></i>
                </span>
                <span class="nav-link-title">
                    Lab
                </span>
                <span class="badge bg-danger text-white rounded-pill align-items-center justify-content-center d-none"
                    id="badge-lab-permintaan"
                    style="position: absolute; top: 4px; right: 2px; min-width: 16px; height: 16px; padding: 0 4px; font-size: 9px; line-height: 1; font-weight: 700;">0</span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <a href="{{ url('lab/permintaan') }}"
                            class="dropdown-item d-flex align-items-center justify-content-between {{ Request::is('lab/permintaan*') ? 'active' : '' }}">
                            <span><i class="ti ti-flask me-1 text-primary"></i> Permintaan Lab PK</span>
                            <span
                                class="badge bg-danger text-white rounded-pill ms-2 align-items-center justify-content-center d-none"
                                id="badge-lab-masuk"
                                style="min-width: 16px; height: 16px; padding: 0 4px; font-size: 9px; line-height: 1; font-weight: 700;">0</span>
                        </a>
                        <a href="{{ url('lab/periksa') }}"
                            class="dropdown-item {{ Request::is('lab/periksa*') ? 'active' : '' }}">
                            <i class="ti ti-microscope me-1 text-teal"></i> Pemeriksaan PK
                        </a>
                        <a href="{{ url('master/tarif-lab') }}"
                            class="dropdown-item {{ Request::is('master/tarif-lab*') ? 'active' : '' }}">
                            <i class="ti ti-list-details me-1 text-warning"></i> Tarif &amp; Template Lab
                        </a>
                    </div>
                </div>
            </div>
        </li>
        <li
            class="nav-item {{ Request::segment(1) == 'keuangan' || Request::segment(1) == 'kasir' ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block mt-1">
                    <i class="ti ti-report-money fs-2"></i>
                </span>
                <span class="nav-link-title">
                    Keuangan
                </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <a href="{{ url('kasir/ralan') }}"
                            class="dropdown-item {{ Request::is('kasir/ralan*') ? 'active' : '' }}">
                            <i class="ti ti-cash me-1 text-primary"></i> Kasir Rawat Jalan
                        </a>
                        <a href="{{ url('kasir/ranap') }}"
                            class="dropdown-item {{ Request::is('kasir/ranap*') ? 'active' : '' }}">
                            <i class="ti ti-bed me-1 text-success"></i> Kasir Rawat Inap
                        </a>
                        <a href="{{ url('keuangan/pembayaran-ralan') }}"
                            class="dropdown-item {{ Request::is('keuangan/pembayaran-ralan') ? 'active' : '' }}">
                            <i class="ti ti-receipt me-1 text-info"></i> Rekap Pembayaran Rawat Jalan
                        </a>
                        <a href="{{ url('keuangan/pembayaran-ranap-perhari') }}"
                            class="dropdown-item {{ Request::is('keuangan/pembayaran-ranap-perhari*') ? 'active' : '' }}">
                            <i class="ti ti-calendar-stats me-1 text-teal"></i> Rekap Pembayaran Ranap Per Hari
                        </a>
                        <a href="{{ url('keuangan/hutang-obat') }}"
                            class="dropdown-item {{ Request::is('keuangan/hutang-obat*') ? 'active' : '' }}">
                            <i class="ti ti-file-invoice me-1 text-warning"></i> Hutang &amp; Bayar Faktur Obat
                        </a>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item  {{ Request::segment(1) == 'pcare' ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plug-connected" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M7 12l5 5l-1.5 1.5a3.536 3.536 0 1 1 -5 -5l1.5 -1.5z" />
                        <path d="M17 12l-5 -5l1.5 -1.5a3.536 3.536 0 1 1 5 5l-1.5 1.5z" />
                        <path d="M3 21l2.5 -2.5" />
                        <path d="M18.5 5.5l2.5 -2.5" />
                        <path d="M10 11l-2 2" />
                        <path d="M13 14l-2 2" />
                    </svg>
                </span>
                <span class="nav-link-title">
                    Pcare
                </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <a href="{{ url('pcare/pendaftaran') }}"
                            class="dropdown-item {{ Request::is('pcare/pendaftaran') ? 'active' : '' }}">
                            Pendaftaran
                        </a>
                        <a href="{{ url('pcare/kunjungan') }}"
                            class="dropdown-item {{ Request::is('pcare/kunjungan') ? 'active' : '' }}">
                            Kunjungan
                        </a>
                        <a href="{{ url('pcare/kelompok') }}"
                            class="dropdown-item {{ Request::is('pcare/kelompok*') ? 'active' : '' }}">
                            Kegiatan & Club Prolanis
                        </a>
                        {{-- <a href="{{ url('pcare/rujukan') }}"
                            class="dropdown-item {{ Request::is('pcare/rujukan') ? 'active' : '' }}">
                            Rujuk Keluar
                        </a> --}}
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item {{ Request::is('kyc') ? 'active' : '' }}">
            @php
                $pegawaiSession = session('pegawai');
                $pegawaiNik = $pegawaiSession->no_ktp ?? $pegawaiSession->nik ?? '';
                $pegawaiNama = $pegawaiSession->nama ?? '';
            @endphp
            <a class="nav-link" href="{{ url('kyc') }}?nama={{ urlencode($pegawaiNama) }}&nik={{ $pegawaiNik }}"
                target="_blank">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-key" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" />
                        <path d="M15 9h.01" />
                    </svg>
                </span>
                <span class="nav-link-title">
                    KYC
                </span>
            </a>
        </li>
        <li class="nav-item {{ Request::segment(1) == 'laporan' ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block mt-1">
                    <i class="ti ti-report-medical fs-2"></i>
                </span>
                <span class="nav-link-title">
                    Laporan
                </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <a href="{{ url('laporan/kunjungan-ralan') }}"
                            class="dropdown-item {{ Request::is('laporan/kunjungan-ralan*') ? 'active' : '' }}">
                            <i class="ti ti-stethoscope me-1 text-primary"></i> Kunjungan Rawat Jalan
                        </a>
                        <a href="{{ url('laporan/kunjungan-ranap') }}"
                            class="dropdown-item {{ Request::is('laporan/kunjungan-ranap*') ? 'active' : '' }}">
                            <i class="ti ti-bed me-1 text-teal"></i> Kunjungan Rawat Inap
                        </a>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item {{ Request::is('antrean') ? 'active' : '' }} dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                data-bs-auto-close="outside" role="button" aria-expanded="true">
                <span class="nav-link-icon d-md-none d-lg-inline-block mt-1">
                    <i class="ti ti-screen-share fw-2"></i>
                </span>
                <span class="nav-link-title">
                    Antrean
                </span>
            </a>
            <div class="dropdown-menu" data-bs-popper="static">
                <div class="dropdown-menu-columns">
                    <div class="dropdown-menu-column">
                        <a href="{{ route('anjungan.index') }}" target="_blank" class="dropdown-item">
                            <i class="ti ti-hand-click me-1"></i> Anjungan Mandiri (APM)
                        </a>
                        <a href="{{ url('antrean/loket/panggil') }}"
                            class="dropdown-item {{ Request::is('antrean/loket/panggil') ? 'active' : '' }}">
                            <i class="ti ti-speakerphone me-1"></i> Pemanggil Antrean Loket
                        </a>
                        <a href="{{ url('antrean/loket') }}" target="_blank" class="dropdown-item">
                            <i class="ti ti-device-tv me-1"></i> Display Antrean Loket
                        </a>
                        <a href="{{ url('antrean/poliklinik') }}" target="_blank" class="dropdown-item">
                            <i class="ti ti-screen-share me-1"></i> Poliklinik
                        </a>
                        <a href="{{ url('antrean/poliklinik/v2') }}" target="_blank" class="dropdown-item">
                            <i class="ti ti-screen-share me-1"></i> Poliklinik v2
                        </a>
                        <a href="{{ url('antrean/farmasi') }}" target="_blank" class="dropdown-item">
                            <i class="ti ti-pill me-1"></i> Farmasi
                        </a>
                    </div>
                </div>
            </div>
        </li>
    </ul>
    @push('script')
        <script>
            function refreshBadgeResepMasuk() {
                $.get('{{ url("farmasi/resep/pending-count") }}').done(function (res) {
                    const count = parseInt(res?.count || 0, 10);
                    const badges = $('#badge-farmasi-resep, #badge-resep-masuk');
                    if (count > 0) {
                        badges.text(count > 99 ? '99+' : count).removeClass('d-none').addClass('d-inline-flex');
                    } else {
                        badges.removeClass('d-inline-flex').addClass('d-none').text('0');
                    }
                });
            }
            function refreshBadgeLabMasuk() {
                $.get('{{ url("lab/permintaan/pending-count") }}').done(function (res) {
                    const count = parseInt(res?.count || 0, 10);
                    const badges = $('#badge-lab-permintaan, #badge-lab-masuk');
                    if (count > 0) {
                        badges.text(count > 99 ? '99+' : count).removeClass('d-none').addClass('d-inline-flex');
                    } else {
                        badges.removeClass('d-inline-flex').addClass('d-none').text('0');
                    }
                });
            }
            $(document).ready(function () {
                refreshBadgeResepMasuk();
                refreshBadgeLabMasuk();
                setInterval(function () {
                    refreshBadgeResepMasuk();
                    refreshBadgeLabMasuk();
                }, 15000);
            });
        </script>
    @endpush
@endif