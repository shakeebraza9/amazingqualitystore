@php
    $rawLogo = $_s['logo'] ?? '';
    $logoSrc = '';
    if (!empty($rawLogo)) {
        $cleanLogo = ltrim($rawLogo, '/');
        $logoSrc = str_starts_with($cleanLogo, 'filemanager/') || str_starts_with($cleanLogo, 'public/')
            ? asset($cleanLogo)
            : asset('filemanager/' . $cleanLogo);
    }

    // --- MENU FIX: har structure handle kare ga ---
    $menuItems = collect();
    if (!empty($main_menu)) {
        if (isset($main_menu->children) && $main_menu->children instanceof \Illuminate\Support\Collection) {
            $menuItems = $main_menu->children;
        } elseif (isset($main_menu->items) && $main_menu->items instanceof \Illuminate\Support\Collection) {
            $menuItems = $main_menu->items;
        } elseif ($main_menu instanceof \Illuminate\Support\Collection) {
            $menuItems = $main_menu;
        } elseif (is_array($main_menu)) {
            $menuItems = collect($main_menu);
        }
    }
    // sirf top level items lo - parent_id null HO ya 0 HO dono chalenge
    $topMenu = $menuItems->filter(function($m){
        $pid = $m->parent_id ?? $m->parent ?? null;
        return is_null($pid) || $pid == 0 || $pid == '';
    })->values();
    // agar upar wala filter sab kha gaya to saara hi dikha do, khaali mat choro
    if ($topMenu->isEmpty()) { $topMenu = $menuItems->values(); }
@endphp

<style>
    .new-header{ position: sticky; top: 0; z-index: 1050; background: #ffffff !important; color: #111111; border-bottom: 1px solid #ececec; width: 100%; }
    .new-header-inner{ max-width: 1320px; margin: 0 auto; padding: 12px 18px; display: flex; align-items: center; gap: 20px; background: #ffffff !important; }
    .new-header .logo-web{ max-height: 42px; max-width: 150px; width: auto; object-fit: contain; display: block; }
    .new-header .brand-name{ font-weight: 800; font-size: 20px; color: #111111; text-decoration: none; white-space: nowrap; }
    .new-header nav{ flex: 1; }
    .new-header .site-nav{ display: flex; justify-content: center; align-items: center; gap: 4px; list-style: none; margin: 0; padding: 0; }
    .new-header .site-nav > li{ position: relative; list-style: none; }
    .new-header .site-nav > li > a{ display: inline-flex; align-items: center; gap: 5px; padding: 10px 13px; font-size: 13px; font-weight: 600; color: #111111 !important; text-decoration: none; border-radius: 8px; white-space: nowrap; }
    .new-header .site-nav > li > a:hover{ background: #f3f4f6; }
    .new-header .site-nav > li > a i{ font-size: 10px; }
    /* dropdown ka naam badal diya taake Bootstrap se takraye na */
    .new-header .sub-menu{ position: absolute; top: 100%; left: 50%; transform: translate(-50%, 8px); min-width: 210px; background: #ffffff; border: 1px solid #ececec; border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,.10); list-style: none; margin: 0; padding: 8px; opacity: 0; visibility: hidden; transition: .2s; z-index: 50; }
    .new-header .site-nav > li:hover .sub-menu{ opacity: 1; visibility: visible; transform: translate(-50%, 0); }
    .new-header .sub-menu a{ display: block; padding: 9px 12px; font-size: 13px; color: #111111 !important; text-decoration: none; border-radius: 8px; }
    .new-header .sub-menu a:hover{ background: #f3f4f6; }
    .new-header .header-actions{ display: flex; align-items: center; gap: 8px; margin-left: auto; }
    .new-header .icon-btn{ width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #ececec; background: #ffffff; color: #111111 !important; border-radius: 50%; font-size: 16px; cursor: pointer; position: relative; text-decoration: none; }
    .new-header .icon-btn:hover{ background: #f3f4f6; }
    .new-header .login-btn{ height: 40px; padding: 0 20px; display: inline-flex; align-items: center; gap: 7px; background: #111111 !important; color: #ffffff !important; border: 1px solid #111111; border-radius: 999px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; }
    .new-header .login-btn:hover{ background: #000000 !important; }
    .new-header .user-dot{ width: 7px; height: 7px; border-radius: 50%; background: #ffffff; display: inline-block; }
    .new-header .cart-count{ position: absolute; top: -4px; right: -4px; min-width: 19px; height: 19px; padding: 0 4px; background: #111111 !important; color: #ffffff !important; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; border: 2px solid #ffffff; }
    .new-header .editorial-dropdown-menu{ min-width: 190px; border: 1px solid #ececec; border-radius: 12px; padding: 6px; box-shadow: 0 15px 40px rgba(0,0,0,.10); }
    .new-header .editorial-dropdown-menu .dropdown-item{ border-radius: 8px; padding: 9px 10px; font-size: 13px; color: #111111 !important; }
    .new-header .editorial-dropdown-menu .dropdown-item:hover{ background: #f3f4f6; }
    @media (max-width: 991.98px){
        .new-header-inner{ padding: 10px 12px; gap: 10px; }
        .new-header .logo-web{ max-height: 34px; max-width: 110px; }
        .new-header .login-btn{ padding: 0 12px; height: 36px; font-size: 12px; }
        .new-header .icon-btn{ width: 36px; height: 36px; }
        .new-header .desktop-nav{ display: none; }
    }
    @media (min-width: 992px){ .new-header .mobile-only{ display: none !important; } }
</style>

<header class="new-header">
    <div class="new-header-inner">
        <button type="button" class="icon-btn mobile-only js-mobile-nav-toggle mobile-nav--open" aria-label="Menu">
            <i class="icon an an-bars"></i>
        </button>

        <a href="{{ URL::to('/') }}" class="d-inline-flex align-items-center text-decoration-none">
            @if($logoSrc)
                <img class="logo-web" src="{{ $logoSrc }}" alt="{{ $_s['site_title'] ?? 'Logo' }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';" />
                <span class="brand-name" style="display:none;">{{ $_s['site_title'] ?? 'Home' }}</span>
            @else
                <span class="brand-name">{{ $_s['site_title'] ?? 'Home' }}</span>
            @endif
        </a>

        <nav class="desktop-nav" id="AccessibleNav">
            <ul id="siteNav" class="site-nav">
                @if($topMenu->isNotEmpty())
                    @foreach ($topMenu as $page)
                        @php
                            $kids = $page->children ?? collect();
                            if (!($kids instanceof \Illuminate\Support\Collection)) $kids = collect($kids);
                            $pLink = $page->link ?? $page->url ?? $page->slug ?? '/';
                            $pTitle = $page->title ?? $page->name ?? 'Link';
                        @endphp
                        <li>
                            <a href="{{ URL::to($pLink) }}">{{ $pTitle }}
                                @if($kids->count() > 0) <i class="an an-angle-down"></i> @endif
                            </a>
                            @if($kids->count() > 0)
                                <ul class="sub-menu">
                                    @foreach ($kids as $child)
                                        @php
                                            $cLink = $child->link ?? $child->url ?? $child->slug ?? '/';
                                            $cTitle = $child->title ?? $child->name ?? 'Link';
                                        @endphp
                                        <li><a href="{{ URL::to($cLink) }}">{{ $cTitle }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @else
                    {{-- FALLBACK: menu khaali ho to bhi nav khaali nahi dikhe ga --}}
                    <li><a href="{{ URL::to('/') }}">Home</a></li>
                    <li><a href="{{ URL::to('/shop') }}">Shop</a></li>
                    <li><a href="{{ URL::to('/shop') }}">Categories</a></li>
                    <li><a href="{{ URL::to('/about') }}">About</a></li>
                    <li><a href="{{ URL::to('/contact') }}">Contact</a></li>
                @endif
            </ul>
        </nav>

        <div class="header-actions">
            <button type="button" class="icon-btn search-trigger" aria-label="Search">
                <i class="icon an an-search"></i>
            </button>
            <div class="dropdown d-inline-block">
                @guest
                    <a href="{{ URL::to('/login') }}" class="login-btn" style="background: {{ $_s['header_bg_color'] ?? '#000000' }} !important; border-color: {{ $_s['header_bg_color'] ?? '#000000' }} !important; color: {{ $_s['header_color'] ?? '#ffffff' }} !important;">Login</a>
                @else
<button style="background: {{ $_s['header_bg_color'] ?? '#000000' }} !important; border-color: {{ $_s['header_bg_color'] ?? '#000000' }} !important; color: {{ $_s['header_color'] ?? '#ffffff' }} !important;"
        type="button"
        class="login-btn dropdown-toggle"
        id="userAccountMenu"
        data-bs-toggle="dropdown"
        aria-expanded="false">
    <span class="user-dot"></span>
    <span>{{ \Illuminate\Support\Str::words(Auth::user()->name, 1, '') }}</span>
</button>

<ul class="dropdown-menu dropdown-menu-end editorial-dropdown-menu" aria-labelledby="userAccountMenu">
    <li>
        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/profile') }}">
            <i class="icon an an-user"></i>
            <span>Profile</span>
        </a>
    </li>
    <li>
        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/post-ad') }}">
            <i class="icon an an-plus-circle"></i>
            <span>Post an Ad</span>
        </a>
    </li>
    <li>
        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/your-orders') }}">
            <i class="icon an an-shopping-bag"></i>
            <span>Your Orders</span>
        </a>
    </li>
    <li>
        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/customers-orders') }}">
            <i class="icon an an-list-alt"></i>
            <span>Customers Orders</span>
        </a>
    </li>
    <li><hr class="dropdown-divider my-1"></li>
    <li>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                <i class="icon an an-sign-out"></i>
                <span>Logout</span>
            </button>
        </form>
    </li>
</ul>
                @endguest
            </div>
            <a href="{{ URL::to('/cart') }}" class="icon-btn site-header-cart btn-minicart" data-bs-toggle="modal" data-bs-target="#minicart-drawer" aria-label="Cart">
                <i class="icon an an-shopping-bag"></i>
                <span id="CartCount" class="cart-count" data-cart-render="item_count" style="background: {{ $_s['header_bg_color'] ?? '#000000' }} !important; border-color: {{ $_s['header_bg_color'] ?? '#000000' }} !important; color: {{ $_s['header_color'] ?? '#ffffff' }} !important;">0</span>
            </a>
        </div>
    </div>
</header>