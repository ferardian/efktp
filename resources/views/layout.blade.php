@extends('main')


@section('contents')
    <x-navbar/>
    <div class="page-wrapper">
        <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none sticky-top navbar-top-thin bg-body" style="z-index: 1020;">
            <div class="container-fluid">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-ghost-secondary px-2" id="btnToggleSidebar" title="Perkecil / Perlebar Sidebar">
                        <i class="ti ti-layout-sidebar-left-collapse" id="btnToggleSidebarIcon" style="font-size: 1.2rem;"></i>
                    </button>
                    <h6 class="page-title mb-0" style="font-size:0.9rem">
                        @if (count(Request::segments()))
                            @for ($i = 1; $i <= count(Request::segments()); $i++)
                                {{ ucwords(str_replace('-',' ',Request::segment($i))) }}
                                @if (($i < count(Request::segments())) & ($i >= 1))
                                    >
                                @endif
                            @endfor
                        @else
                            Beranda
                        @endif
                    </h6>
                </div>
                <div class="navbar-nav flex-row order-md-last align-items-center gap-2">
                    <span class="text-muted small me-2 d-none d-xl-inline-flex align-items-center">
                        <i class="ti ti-clock me-1"></i>{{ now()->translatedFormat('j F Y') }}
                        <span id="jam" class="ms-1 fw-semibold">{{ date('H:i:s') }}</span>
                    </span>
                    @include('components.navbar._profile')
                </div>
            </div>
        </header>

        <div class="page-body my-2">
            <div class="container-fluid px-lg-3">
                @yield('body')
            </div>
        </div>
    </div>
@endsection
