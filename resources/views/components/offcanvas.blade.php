<div class="offcanvas-header">
    <h2 class="offcanvas-title" id="otherMenuLabel">Menu Lainnya</h2>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body p-0">
    <div class="container-fluid">
        <div class="navbar-collapse" id="sidebar-menu">
            @if(config('app.enable_menu_role'))
                @php
                    \App\Http\Controllers\MenuController::ensureMenusExist();
                    $userRole = session('role');
                    $menus = \App\Models\Menu::whereNull('parent_id')
                                ->where('position', 'sidebar')
                                ->whereHas('roles', function($q) use ($userRole) {
                                    $q->where('role', $userRole);
                                })
                                ->orderBy('order_num')
                                ->with([
                                    'submenus' => function($query) use ($userRole) {
                                        $query->whereHas('roles', function($q) use ($userRole) {
                                            $q->where('role', $userRole);
                                        })->orderBy('order_num');
                                    },
                                    'submenus.submenus' => function($query) use ($userRole) {
                                        $query->whereHas('roles', function($q) use ($userRole) {
                                            $q->where('role', $userRole);
                                        })->orderBy('order_num');
                                    }
                                ])
                                ->get();
                @endphp

                <ul class="navbar-nav pt-lg-3">
                    @foreach($menus as $menu)
                        @php
                            $hasSubmenus = $menu->submenus->isNotEmpty();
                            if (!$hasSubmenus && empty($menu->url)) {
                                continue;
                            }
                        @endphp
                        @if(!$hasSubmenus)
                            @php
                                $menuUrl = !empty($menu->url) ? ($menu->url === '#' ? '#' : url($menu->url)) : 'javascript:void(0);';
                            @endphp
                            <li class="nav-item">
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
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                                   data-bs-auto-close="false" role="button" aria-expanded="false">
                                    @if($menu->icon)
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            {!! $menu->icon !!}
                                        </span>
                                    @endif
                                    <span class="nav-link-title">
                                        {{ $menu->name }}
                                    </span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            @foreach($menu->submenus as $submenu)
                                                @php
                                                    $hasSubchildren = $submenu->submenus && $submenu->submenus->isNotEmpty();
                                                @endphp
                                                @if($hasSubchildren)
                                                    <div class="dropend">
                                                        <a class="dropdown-item dropdown-toggle" href="javascript:void(0)"
                                                           data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                                                           aria-expanded="false">
                                                            {{ $submenu->name }}
                                                        </a>
                                                        <div class="dropdown-menu">
                                                            @foreach($submenu->submenus as $subchild)
                                                                @php
                                                                    $childUrl = !empty($subchild->url) ? ($subchild->url === '#' ? '#' : url($subchild->url)) : 'javascript:void(0);';
                                                                @endphp
                                                                <a href="{{ $childUrl }}" target="{{ $subchild->target ?? '_self' }}" class="dropdown-item">
                                                                    {{ $subchild->name }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @else
                                                    @php
                                                        $subUrl = !empty($submenu->url) ? ($submenu->url === '#' ? '#' : url($submenu->url)) : 'javascript:void(0);';
                                                    @endphp
                                                    <a class="dropdown-item" href="{{ $subUrl }}" target="{{ $submenu->target ?? '_self' }}">
                                                        {{ $submenu->name }}
                                                    </a>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @else
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="./">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="icon">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l-2 0l9 -9l9 9l-2 0"></path>
                                <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
                                <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
                            </svg>
                        </span>
                        <span class="nav-link-title">
                            Home
                        </span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown"
                       data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/package -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="icon">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"></path>
                                <path d="M12 12l8 -4.5"></path>
                                <path d="M12 12l0 9"></path>
                                <path d="M12 12l-8 -4.5"></path>
                                <path d="M16 5.25l-8 4.5"></path>
                            </svg>
                        </span>
                        <span class="nav-link-title">
                            Penunjang Medis
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="{{ url('farmasi/obat') }}">
                                    Obat & BHP
                                </a>
                                <div class="dropend">
                                    <a class="dropdown-item dropdown-toggle" href="#sidebar-authentication"
                                       data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                                       aria-expanded="false">
                                        Laboratorium
                                    </a>
                                    <div class="dropdown-menu">
                                        <a href="{{ url('/lab/permintaan') }}" class="dropdown-item">
                                            Permintaan Lab PK
                                        </a>
                                        <a href="{{ url('/lab/periksa') }}" class="dropdown-item">
                                            Pemeriksaan PK
                                        </a>
                                    </div>
                                </div>
                                <a class="dropdown-item" href="#">
                                    Radiologi
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown"
                       data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-heart-rate-monitor"></i>
                        </span>
                        <span class="nav-link-title">
                            SATU SEHAT
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="{{ url('satusehat/pasien') }}">
                                    Get Pasien
                                </a>
                                <a class="dropdown-item" href="{{ url('satusehat/mapping/organisasi') }}">
                                    Mapping Organisasi
                                </a>
                                <a class="dropdown-item" href="{{ url('satusehat/mapping/lokasi') }}">
                                    Mapping Lokasi
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/mapping/lab*') ? 'active' : '' }}" href="{{ url('satusehat/mapping/lab') }}">
                                    Mapping Laborat (LOINC)
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/servicerequest-lab*') ? 'active' : '' }}" href="{{ url('satusehat/servicerequest-lab') }}">
                                    ServiceRequest Lab
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/medication') ? 'active' : '' }}" href="{{ url('satusehat/medication') }}">
                                    Medication
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/medication-request*') ? 'active' : '' }}" href="{{ url('satusehat/medication-request') }}">
                                    Medication Request
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/medication-dispense*') ? 'active' : '' }}" href="{{ url('satusehat/medication-dispense') }}">
                                    Medication Dispense
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/encounter') ? 'active' : '' }}" href="{{ url('satusehat/encounter') }}">
                                    Encounter
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/condition') ? 'active' : '' }}" href="{{ url('satusehat/condition') }}">
                                    Condition
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/procedure*') ? 'active' : '' }}" href="{{ url('satusehat/procedure') }}">
                                    Procedure
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/immunization*') ? 'active' : '' }}" href="{{ url('satusehat/immunization') }}">
                                    Imunisasi
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/mapping/vaksin*') ? 'active' : '' }}" href="{{ url('satusehat/mapping/vaksin') }}">
                                    Mapping Vaksin
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/allergy*') ? 'active' : '' }}" href="{{ url('satusehat/allergy') }}">
                                    Alergi (AllergyIntolerance)
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/episode-of-care*') ? 'active' : '' }}" href="{{ url('satusehat/episode-of-care') }}">
                                    Episode Perawatan
                                </a>
                                <a class="dropdown-item {{ Request::is('satusehat/observation-ttv') ? 'active' : '' }}" href="{{ url('satusehat/observation-ttv') }}">
                                    Observation TTV
                                </a>
                            </div>
                        </div>
                    </div>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-pcare" data-bs-toggle="dropdown"
                       data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-heartbeat"></i>
                        </span>
                        <span class="nav-link-title">
                            BPJS PCARE
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ Request::is('pcare/pendaftaran*') ? 'active' : '' }}" href="{{ url('pcare/pendaftaran') }}">
                                    Pendaftaran PCare
                                </a>
                                <a class="dropdown-item {{ Request::is('pcare/kunjungan*') ? 'active' : '' }}" href="{{ url('pcare/kunjungan') }}">
                                    Kunjungan PCare
                                </a>
                                <a class="dropdown-item {{ Request::is('pcare/kelompok*') ? 'active' : '' }}" href="{{ url('pcare/kelompok') }}">
                                    Kegiatan & Club Prolanis
                                </a>
                            </div>
                        </div>
                    </div>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-laporan" data-bs-toggle="dropdown"
                       data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-report-medical"></i>
                        </span>
                        <span class="nav-link-title">
                            Laporan
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ Request::is('laporan/kunjungan-ralan*') ? 'active' : '' }}" href="{{ url('laporan/kunjungan-ralan') }}">
                                    Kunjungan Rawat Jalan
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown"
                       data-bs-auto-close="false" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/package -->
                            <i class="ti ti-server-cog"></i>
                        </span>
                        <span class="nav-link-title">
                            Master
                        </span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="{{ url('master/paket-obat') }}">
                                    Paket Obat
                                </a>
                                <a class="dropdown-item" href="{{ url('master/jadwal') }}">
                                    Jadwal Praktek
                                </a>
                                <a class="dropdown-item" href="{{ url('master/dokter') }}">
                                    Data Dokter
                                </a>
                                <a class="dropdown-item" href="{{ url('master/petugas') }}">
                                    Data Petugas
                                </a>
                                <a class="dropdown-item {{ Request::is('master/tarif-ralan*') ? 'active' : '' }}" href="{{ url('master/tarif-ralan') }}">
                                    Tarif Rawat Jalan
                                </a>
                                <a class="dropdown-item {{ Request::is('master/tarif-ranap*') ? 'active' : '' }}" href="{{ url('master/tarif-ranap') }}">
                                    Tarif Rawat Inap
                                </a>
                                <a class="dropdown-item {{ Request::is('kamar*') ? 'active' : '' }}" href="{{ url('kamar') }}">
                                    Data Kamar & Bed
                                </a>
                                <a class="dropdown-item {{ Request::is('setting/jam-ranap*') ? 'active' : '' }}" href="{{ url('setting/jam-ranap') }}">
                                    Set Jam Minimal Ranap
                                </a>
                                <a class="dropdown-item {{ Request::is('setting/nomor-surat*') ? 'active' : '' }}" href="{{ url('setting/nomor-surat') }}">
                                    Set Nomor Surat
                                </a>
                                <a class="dropdown-item" href="{{ url('master/tarif-lab') }}">
                                    Tarif & Tindakan Lab
                                </a>
                                <a class="dropdown-item" href="{{ url('master/poliklinik') }}">
                                    Poliklinik
                                </a>
                                @if (session()->get('role') == 'admin')
                                    <a class="dropdown-item" href="{{ url('master/user') }}">
                                        Set User
                                    </a>
                                    <a class="dropdown-item {{ Request::is('master/menu') ? 'active' : '' }}" href="{{ url('master/menu') }}">
                                        Hak Akses Menu
                                    </a>
                                @endif

                            </div>
                        </div>
                    </div>
                </li>
            </ul>
            @endif
        </div>
    </div>

</div>
