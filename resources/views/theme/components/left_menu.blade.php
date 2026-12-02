@php
    $rawLogo = $_s['logo'] ?? '';
    $logoSrc = '';
    if (!empty($rawLogo)) {
        $cleanLogo = ltrim($rawLogo, '/');
        $logoSrc = str_starts_with($cleanLogo, 'filemanager/') || str_starts_with($cleanLogo, 'public/')
            ? asset($cleanLogo)
            : asset('filemanager/' . $cleanLogo);
    }
    $headerBg = !empty($_s['header_bg_color']) ? $_s['header_bg_color'] : '#ffffff';
    $headerColor = !empty($_s['header_color']) ? $_s['header_color'] : '#111827';
@endphp

<style>
    .main-header-row {
  
        color: {{ $headerColor }};
        min-height: 62px;
        padding: 8px 0;
        width: 100%;
    }

    .main-header-row a,
    .main-header-row button,
    .main-header-row i,
    .main-header-row span {
        color: {{ $headerColor }};
    }

    .main-header-row .logo-web {
        max-height: 44px;
        max-width: 120px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: inline-block;
    }

    .main-header-row .right-action {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: nowrap;
    }

    .main-header-row .site-cart a {
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        text-decoration: none;
    }

    @media (max-width: 991.98px) {
        .main-header-row .logo-web {
            max-height: 36px;
            max-width: 92px;
        }
    }
</style>

<div class="row align-items-center main-header-row mx-0">
    <!-- Left: Mobile Menu Toggle + Desktop Logo -->
    <div class="logo col-3 col-sm-3 col-md-3 col-lg-2 align-self-center d-flex align-items-center">
        <button type="button"
                class="d-lg-none btn--link site-header__menu js-mobile-nav-toggle mobile-nav--open p-1"
                data-bs-toggle="tooltip"
                data-bs-placement="bottom"
                title="Menu"
                aria-label="Menu">
            <i class="icon an an-times"></i>
            <i class="icon an an-bars"></i>
        </button>

        <a class="d-none d-lg-inline-flex align-items-center text-decoration-none" href="{{ URL::to('/') }}">
            @if($logoSrc)
                <img class="logo-web"
                     src="{{ $logoSrc }}"
                     alt="{{ $_s['site_title'] ?? 'Logo' }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';" />
                <span style="display:none; font-weight:700;">{{ $_s['site_title'] ?? 'Home' }}</span>
            @else
                <span style="font-weight:700;">{{ $_s['site_title'] ?? 'Home' }}</span>
            @endif
        </a>
    </div>

    <!-- Center: Mobile/Tablet Logo (< lg) & Desktop Navigation (>= lg) -->
    <div class="col-6 col-sm-6 col-md-6 d-lg-none text-center align-self-center">
        <a class="d-inline-flex align-items-center justify-content-center text-decoration-none" href="{{ URL::to('/') }}">
            @if($logoSrc)
                <img class="logo-web"
                     src="{{ $logoSrc }}"
                     alt="{{ $_s['site_title'] ?? 'Logo' }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';" />
                <span style="display:none; font-weight:700; font-size:15px;">{{ $_s['site_title'] ?? 'Home' }}</span>
            @else
                <span style="font-weight:700; font-size:15px;">{{ $_s['site_title'] ?? 'Home' }}</span>
            @endif
        </a>
    </div>

    <div class="col-lg-8 d-none d-lg-block text-center align-self-center">
        <nav class="grid__item" id="AccessibleNav">
            <ul id="siteNav" class="d-flex flex-wrap site-nav medium hidearrow justify-content-center m-0 p-0">
                @if($main_menu)
                    @foreach ($main_menu->children->where('parent_id', null) as $page)
                        <li class="lvl1 parent dropdown">
                            <a href="{{ URL::to($page->link) }}">{{ $page->title }}
                                @if(count($page->children) > 0)
                                    <i class="an an-angle-down"></i>
                                @endif
                            </a>
                            @if(count($page->children) > 0)
                                <ul class="dropdown">
                                    @foreach ($page->children as $chil_page)
                                        <li>
                                            <a href="{{ URL::to($chil_page->link) }}" class="site-nav">{{ $chil_page->title }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
        </nav>
    </div>

    <!-- Right: Search + Cart -->
    <div class="col-3 col-sm-3 col-md-3 col-lg-2 align-self-center">
        <div class="right-action text-action">
            <div class="item site-header__search d-inline-block">
                <button type="button"
                        class="search-trigger p-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="bottom"
                        title="Search"
                        aria-label="Search">
                    <i class="icon an an-search"></i>
                </button>
            </div>
<style>
    .site-cart .store-cart-black,
    .site-cart .store-cart-black i,
    .site-cart .store-cart-black span {
        color: #000000 !important;
    }
</style>

<div class="item site-cart">
    <a href="{{ URL::to('/cart') }}"
       class="icon-cart site-header-cart btn-minicart text-capitalize store-cart-black"
       data-bs-toggle="modal"
       data-bs-target="#minicart-drawer">
        <i class="icon an an-shopping-bag"></i>
        <span class="text align-middle ms-1 d-none d-md-inline-block">Cart</span>
        <span id="CartCount" class="site-header__cart-count1 ms-1" data-cart-render="item_count">(0)</span>
    </a>
</div>
        </div>
    </div>
</div>