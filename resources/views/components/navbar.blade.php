<aside class="navbar navbar-vertical navbar-expand-lg d-print-none bg-body" id="appSidebar">
    <div class="container-fluid px-2">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="sidebar-brand-wrap py-2 px-2 mb-lg-2">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="data:image/png;base64,{{ base64_encode($data->logo) }}" alt="Logo" width="32" height="32" class="rounded-2 border p-1 bg-white flex-shrink-0">
                <div class="navbar-brand-text overflow-hidden">
                    <div class="fw-bold text-body text-truncate" style="font-size: 0.9rem; letter-spacing: 0.1px;">
                        {{ substr($data->nama_instansi, 0, 22) }}{{ strlen($data->nama_instansi) > 22 ? '...' : '' }}
                    </div>
                    <div class="text-muted" style="font-size: 0.68rem;">RME &amp; e-FKTP</div>
                </div>
            </a>
        </div>

        <div class="sidebar-search-wrap w-100 px-2 mb-2 d-none d-lg-block">
            <div class="input-icon">
                <span class="input-icon-addon text-muted">
                    <i class="ti ti-search" style="font-size: 0.85rem;"></i>
                </span>
                <input type="text" id="sidebarMenuSearch" class="form-control form-control-sm"
                    placeholder="Cari menu..." autocomplete="off"
                    style="background: var(--tblr-bg-surface-secondary, #f8fafc); border-color: var(--tblr-border-color, #e2e8f0); font-size: 0.78rem; border-radius: 8px;">
            </div>
        </div>

        <div class="navbar-nav flex-row d-lg-none">
            @include('components.navbar._profile')
        </div>

        <div class="collapse navbar-collapse px-1" id="sidebar-menu">
            @include('components.navbar._menu')
        </div>
    </div>
</aside>

@push('style')
<style>
    #appSidebar.navbar-vertical {
        background: var(--tblr-bg-surface, #ffffff) !important;
        border-right: 1px solid var(--tblr-border-color, #e2e8f0);
        box-shadow: none;
    }
    .sidebar-brand-wrap {
        border-bottom: 1px solid var(--tblr-border-color, #e2e8f0);
    }
    #appSidebar .navbar-nav {
        gap: 2px;
        padding-bottom: 1rem;
    }
    #appSidebar .navbar-nav > .nav-item.active::after,
    #appSidebar .navbar-nav > .nav-item.active > .nav-link::before {
        display: none !important;
        content: none !important;
    }
    #appSidebar .navbar-nav > .nav-item > .nav-link {
        border-radius: 8px;
        margin: 1px 4px;
        padding: 0.5rem 0.75rem;
        color: var(--tblr-secondary, #475569);
        font-size: 0.84rem;
        font-weight: 500;
        transition: background-color 0.15s ease, color 0.15s ease;
        position: relative;
    }
    #appSidebar .navbar-nav > .nav-item > .nav-link:hover {
        background: var(--tblr-bg-surface-secondary, #f1f5f9);
        color: var(--tblr-body-color, #0f172a);
    }
    #appSidebar .navbar-nav > .nav-item > .nav-link:focus {
        box-shadow: none;
    }
    #appSidebar .navbar-nav > .nav-item.active > .nav-link {
        background: rgba(32, 107, 196, 0.1);
        color: #1d4ed8;
        font-weight: 600;
    }
    #appSidebar .navbar-nav > .nav-item.active > .nav-link .nav-link-icon {
        color: #1d4ed8;
    }
    #appSidebar .navbar-nav > .nav-item > .nav-link.show {
        background: var(--tblr-bg-surface-secondary, #f1f5f9);
        color: var(--tblr-body-color, #0f172a);
    }
    #appSidebar .nav-link-icon {
        width: 1.25rem;
        margin-right: 0.6rem;
        color: #64748b;
    }
    #appSidebar .nav-link:hover .nav-link-icon {
        color: var(--tblr-body-color, #0f172a);
    }
    #appSidebar .nav-link .badge {
        position: static !important;
        transform: none !important;
        margin-left: 8px;
        margin-right: auto;
        font-size: 0.65rem;
        padding: 2px 6px;
        border-radius: 999px;
    }
    #appSidebar #sidebar-menu .dropdown-menu {
        background: transparent;
        border: none;
        border-left: 1px solid var(--tblr-border-color, #e2e8f0);
        margin: 2px 0 4px 1.35rem;
        padding: 2px 0 2px 6px;
        box-shadow: none;
    }
    #appSidebar .navbar-nav.flex-row .dropdown-menu {
        position: absolute;
        background: var(--tblr-bg-surface, #ffffff);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 10px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        margin: 0.35rem 0 0;
        padding: 0.35rem;
        z-index: 1060;
    }
    #appSidebar #sidebar-menu .dropdown-item {
        border-radius: 6px;
        padding: 0.4rem 0.65rem;
        font-size: 0.8rem;
        color: var(--tblr-secondary, #475569);
        transition: background-color 0.12s ease, color 0.12s ease;
        white-space: normal;
        display: flex;
        align-items: flex-start;
        line-height: 1.35;
    }
    #appSidebar #sidebar-menu .dropdown-item > i {
        flex-shrink: 0;
        margin-top: 2px;
    }
    #appSidebar .nav-link-title {
        white-space: normal;
        line-height: 1.3;
    }
    #appSidebar #sidebar-menu .dropdown-item:hover,
    #appSidebar #sidebar-menu .dropdown-item.active {
        background: rgba(32, 107, 196, 0.08);
        color: #1d4ed8;
    }
    @media (min-width: 992px) {
        #appSidebar .sidebar-brand-wrap {
            width: 100%;
        }
        #appSidebar.navbar-vertical {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1030;
            width: 15rem;
            transition: width 0.2s ease;
        }
        #appSidebar.navbar-vertical ~ .page-wrapper {
            margin-left: 15rem !important;
            width: calc(100% - 15rem) !important;
            transition: margin-left 0.2s ease, width 0.2s ease;
        }
        body.sidebar-collapsed #appSidebar.navbar-vertical {
            width: 4.25rem;
        }
        body.sidebar-collapsed #appSidebar.navbar-vertical ~ .page-wrapper {
            margin-left: 4.25rem !important;
            width: calc(100% - 4.25rem) !important;
        }
        body.sidebar-collapsed #appSidebar .navbar-brand-text,
        body.sidebar-collapsed #appSidebar .sidebar-search-wrap,
        body.sidebar-collapsed #appSidebar .nav-link-title,
        body.sidebar-collapsed #appSidebar .dropdown-toggle::after {
            display: none !important;
        }
        body.sidebar-collapsed #appSidebar .sidebar-brand-wrap a {
            justify-content: center;
        }
        body.sidebar-collapsed #appSidebar .nav-link {
            justify-content: center;
            padding: 0.6rem 0.4rem;
        }
        body.sidebar-collapsed #appSidebar .nav-link-icon {
            margin-right: 0 !important;
        }
        body.sidebar-collapsed #appSidebar .nav-link .badge {
            position: absolute !important;
            top: 4px;
            right: 6px;
            margin: 0;
            padding: 1px 4px;
            font-size: 0.6rem;
        }
        body.sidebar-collapsed #appSidebar .dropdown-menu {
            position: fixed !important;
            left: 4.35rem !important;
            top: auto !important;
            min-width: 220px;
            margin: 0;
            padding: 6px;
            background: var(--tblr-bg-surface, #ffffff);
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            border-radius: 8px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
            z-index: 1060;
        }
    }
    @media (max-width: 991.98px) {
        #appSidebar > .container-fluid {
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
        }
        #appSidebar .sidebar-brand-wrap {
            flex: 1 1 0%;
            min-width: 0;
            border-bottom: none;
            margin-bottom: 0;
            padding-top: 0.25rem !important;
            padding-bottom: 0.25rem !important;
        }
        #appSidebar .navbar-nav.flex-row {
            flex-shrink: 0;
            align-items: center;
            gap: 0.25rem;
        }
        #appSidebar #sidebar-menu {
            width: 100%;
            flex-basis: 100%;
        }
    }
    #appSidebar .navbar-collapse {
        overflow-y: auto;
        overflow-x: hidden;
    }
    #appSidebar .navbar-collapse::-webkit-scrollbar {
        width: 4px;
    }
    #appSidebar .navbar-collapse::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2);
        border-radius: 4px;
    }
    .navbar-top-thin {
        min-height: 3rem;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }
</style>
@endpush

@push('script')
    <script>
        let getSessionDokter = `{!! session()->get('pegawai')->dokter !!}`;
        var isDokter = getSessionDokter.length ? JSON.parse(getSessionDokter) : '';

        $(document).ready(function() {
            if (localStorage.getItem('efktp_sidebar_collapsed') === '1') {
                $('body').addClass('sidebar-collapsed');
                $('#btnToggleSidebarIcon').removeClass('ti-layout-sidebar-left-collapse').addClass('ti-layout-sidebar-left-expand');
            }

            // Set native title tooltip on sidebar links for collapsed mode
            $('#appSidebar .navbar-nav > .nav-item > .nav-link').each(function() {
                const title = $(this).find('.nav-link-title').text().trim();
                if (title && !$(this).attr('title')) {
                    $(this).attr('title', title);
                }
            });

            // Auto-expand parent menu when a submenu item is active (if sidebar not collapsed)
            if (!$('body').hasClass('sidebar-collapsed')) {
                $('#appSidebar .navbar-nav > .nav-item').each(function() {
                    const $li = $(this);
                    if ($li.find('.dropdown-item.active').length > 0) {
                        $li.find('> .nav-link').addClass('show').attr('aria-expanded', 'true');
                        $li.find('> .dropdown-menu').addClass('show');
                    }
                });
            }

            // Prevent clicking outside the sidebar (e.g. datepicker/table) from closing expanded sidebar submenus
            $(document).on('hide.bs.dropdown', '#appSidebar .nav-item', function(e) {
                if (!$('body').hasClass('sidebar-collapsed') && e.clickEvent && !$(e.clickEvent.target).closest('#appSidebar').length) {
                    e.preventDefault();
                }
            });

            // Quick search filter menu in sidebar
            $('#sidebarMenuSearch').on('input', function() {
                const q = ($(this).val() || '').toLowerCase().trim();
                $('#appSidebar .navbar-nav > .nav-item').each(function() {
                    const $li = $(this);
                    if (!q) {
                        $li.show();
                        $li.find('.dropdown-item').show();
                        return;
                    }
                    const parentText = $li.find('> .nav-link .nav-link-title').text().toLowerCase();
                    const $subItems = $li.find('.dropdown-item');
                    let subMatch = false;
                    $subItems.each(function() {
                        const match = $(this).text().toLowerCase().includes(q) || parentText.includes(q);
                        $(this).toggle(match);
                        if (match) subMatch = true;
                    });
                    const visible = parentText.includes(q) || subMatch;
                    $li.toggle(visible);
                });
            });

            $('#btnToggleSidebar').on('click', function() {
                const collapsed = $('body').toggleClass('sidebar-collapsed').hasClass('sidebar-collapsed');
                localStorage.setItem('efktp_sidebar_collapsed', collapsed ? '1' : '0');
                $('#btnToggleSidebarIcon')
                    .toggleClass('ti-layout-sidebar-left-collapse', !collapsed)
                    .toggleClass('ti-layout-sidebar-left-expand', collapsed);
            });
        });
    </script>
@endpush
