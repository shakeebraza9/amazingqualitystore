<?php
    $main_menu = $_s['menus']->where('slug','main-menu')->first();
    $footer_menu1 = $_s['menus']->where('slug','footer-menu-1')->first();
    $footer_menu2 = $_s['menus']->where('slug','footer-menu-2')->first();
    $storeAdCategories = \App\Models\AdCategory::where('is_active', true)->orderBy('id')->get();

    $hdrBg = $_s['header_bg_color'] ?? '#d78bc0';
    $hdrColor = $_s['header_color'] ?? '#ffffff';
    $ftBg = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#111827';
    $ftFg = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';

    $rawLogo = $_s['logo'] ?? '';
    $logoSrc = '';
    if (!empty($rawLogo)) {
        $cleanLogo = ltrim($rawLogo, '/');
        $logoSrc = (str_starts_with($cleanLogo, 'filemanager/') || str_starts_with($cleanLogo, 'public/'))
            ? asset($cleanLogo) : asset('filemanager/' . $cleanLogo);
    }

    // ===== WHATSAPP (backend: whatsapp_number, na ho to phone_number) =====
    $waRaw = $_s['whatsapp_number'] ?? ($_s['whatsapp'] ?? ($_s['phone_number'] ?? ''));
    $waNum = preg_replace('/\D+/', '', (string) $waRaw);
    if (str_starts_with($waNum, '00')) { $waNum = substr($waNum, 2); }
    elseif (str_starts_with($waNum, '0')) { $waNum = '92' . substr($waNum, 1); }
    $waLink = $waNum ? 'https://wa.me/' . $waNum . '?text=' . rawurlencode("Hello! I need help with this page: " . url()->current()) : null;

    $siteName = $_s['site_title'] ?? 'Home';
    $phone = $_s['phone_number'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    @yield('metatags')
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="google-site-verification" content="kXnfg4pPGlr_-AERUwMmhGQRXOg5M1RfxyN4vMfwKHQ"/>
    <link rel="shortcut icon" href="{{asset($_s['fav_icon'])}}">
    <link rel="stylesheet" href="{{asset('theme/assets/css/plugins.css')}}" />
    <link href="{{asset('admin/assets/node_modules/toast-master/css/jquery.toast.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('theme/assets/css/style.css')}}" />
    <link rel="stylesheet" href="{{asset('theme/assets/css/responsive.css')}}" />
    <style>
        :root{
            --hdr-bg:{{$hdrBg}}; --hdr-fg:{{$hdrColor}};
            --ft-bg:{{$ftBg}}; --ft-fg:{{$ftFg}};
            --ink:#14171f; --muted:#6b7280; --line:#ececf1;
            --ease:cubic-bezier(.22,.9,.3,1);
        }
        img.logo-web{margin-left:0!important}
        .grid__item{float:none!important;padding-left:0!important;width:100%!important}
        body.menu-open{overflow:hidden}

        /* ================= HEADER ================= */
        .new-header{position:sticky;top:0;z-index:1050;background:rgba(255,255,255,.96);backdrop-filter:saturate(1.4) blur(10px);box-shadow:0 1px 0 var(--line);transition:box-shadow .3s}
        .new-header.scrolled{box-shadow:0 12px 30px -18px rgba(15,23,42,.35)}

        /* Top bar: Karachi only */
        .new-topbar{background:var(--hdr-bg);color:var(--hdr-fg);font-size:12.5px;overflow:hidden;max-height:44px;transition:max-height .3s var(--ease),opacity .3s}
        .new-header.scrolled .new-topbar{max-height:0;opacity:0}
        .new-topbar-inner{max-width:1280px;margin:0 auto;padding:8px 20px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px}
        .new-topbar a{color:var(--hdr-fg);text-decoration:none;font-weight:600}
        .new-topbar a:hover{opacity:.8}
        .topbar-left{justify-self:start;white-space:nowrap}
        .topbar-msg{justify-self:center;display:inline-flex;align-items:center;gap:8px;font-weight:700;background:rgba(255,255,255,.18);padding:5px 16px;border-radius:999px;white-space:nowrap}
        .topbar-msg .pin{display:inline-block;animation:pinBob 2.2s ease-in-out infinite}
        @keyframes pinBob{0%,100%{transform:translateY(0)}50%{transform:translateY(-3px)}}
        .new-topbar-links{justify-self:end;display:flex;gap:18px}

        .new-header-inner{max-width:1280px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;gap:32px}
        .new-logo{flex-shrink:0}
        .new-logo img{height:68px;width:auto;object-fit:contain;display:block;transform:scale(1.7);transition:transform .3s var(--ease)}
        .new-header.scrolled .new-logo img{transform:scale(1.4)}
        .brand-name{font-weight:800;font-size:22px;color:#111;text-decoration:none;white-space:nowrap}

        .new-search{flex:1;max-width:580px;display:flex;border:1.5px solid #e8e8ee;border-radius:999px;overflow:hidden;background:#fafafc;margin:0 auto;transition:box-shadow .25s,border-color .25s,background .25s}
        .new-search:focus-within{border-color:var(--hdr-bg);background:#fff;box-shadow:0 0 0 4px {{$hdrBg}}26}
        .new-search input{flex:1;border:0;outline:none;padding:12px 18px;background:transparent;font-size:14px}
        .new-search input::placeholder{color:#9ca3af}
        .new-search button{border:0;background:var(--hdr-bg);color:var(--hdr-fg);padding:0 26px;font-size:13px;font-weight:800;cursor:pointer;white-space:nowrap;transition:filter .2s}
        .new-search button:hover{filter:brightness(.93)}

        .header-actions{display:flex;align-items:center;gap:10px;margin-left:auto;flex-shrink:0}
        .login-btn{height:42px;padding:0 22px;display:inline-flex;align-items:center;gap:8px;background:var(--hdr-bg)!important;color:var(--hdr-fg)!important;border:1px solid var(--hdr-bg);border-radius:999px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;transition:transform .2s var(--ease),box-shadow .2s}
        .login-btn:hover{transform:translateY(-2px);box-shadow:0 10px 20px -10px {{$hdrBg}}}
        .user-dot{width:7px;height:7px;border-radius:50%;background:var(--hdr-fg);display:inline-block}
        .icon-btn{width:42px;height:42px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #eee;background:#fff;color:#111!important;border-radius:50%;font-size:17px;cursor:pointer;position:relative;text-decoration:none;transition:border-color .2s,transform .2s var(--ease)}
        .icon-btn:hover{border-color:var(--hdr-bg);transform:translateY(-2px)}
        .cart-count{position:absolute;top:-5px;right:-5px;min-width:20px;height:20px;padding:0 4px;background:var(--hdr-bg)!important;color:var(--hdr-fg)!important;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;border:2px solid #fff}
        .cart-count.is-empty{display:none}
        .cart-count.bump{animation:bump .45s var(--ease)}
        @keyframes bump{0%{transform:scale(.6)}60%{transform:scale(1.3)}100%{transform:scale(1)}}
        .editorial-dropdown-menu{min-width:210px;border:1px solid #eee;border-radius:14px;padding:6px;box-shadow:0 18px 40px rgba(0,0,0,.12)}
        .editorial-dropdown-menu .dropdown-item{border-radius:10px;padding:10px 12px;font-size:13.5px;color:#111!important}
        .editorial-dropdown-menu .dropdown-item:hover{background:#f6f7fa}

        /* Nav */
        .new-nav{border-top:1px solid #f1f1f4}
        .site-nav{display:flex;justify-content:center;align-items:center;gap:6px;list-style:none;margin:0;padding:0 20px;flex-wrap:wrap}
        .site-nav > li{position:relative;list-style:none}
        .site-nav > li > a{display:inline-flex;align-items:center;gap:6px;padding:13px 16px;font-size:12.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#222!important;text-decoration:none;white-space:nowrap;position:relative;transition:color .2s}
        .site-nav > li > a::after{content:'';position:absolute;left:16px;right:16px;bottom:7px;height:2px;background:var(--hdr-bg);transform:scaleX(0);transition:transform .25s var(--ease);transform-origin:left}
        .site-nav > li > a:hover::after,.site-nav > li > a.active::after{transform:scaleX(1)}
        .site-nav > li > a:hover,.site-nav > li > a.active{color:var(--hdr-bg)!important}
        .site-nav > li > a i{font-size:10px;transition:transform .25s}
        .site-nav > li:hover > a i{transform:rotate(180deg)}
        .site-nav .nav-cta{color:var(--hdr-bg)!important}
        .sub-menu{position:absolute;top:100%;left:50%;transform:translate(-50%,10px);min-width:230px;background:#fff;border:1px solid #f0f0f3;border-radius:16px;box-shadow:0 24px 44px -16px rgba(15,23,42,.25);list-style:none;margin:0;padding:8px;opacity:0;visibility:hidden;transition:opacity .2s,transform .25s var(--ease),visibility .2s;z-index:50}
        .site-nav > li:hover .sub-menu,.site-nav > li:focus-within .sub-menu{opacity:1;visibility:visible;transform:translate(-50%,0)}
        .sub-menu a{display:block;padding:10px 14px;font-size:13.5px;color:#333!important;text-decoration:none;border-radius:10px;text-transform:none;letter-spacing:0;font-weight:600;transition:background .2s,padding-left .2s}
        .sub-menu a:hover{background:#f6f7fa;color:var(--hdr-bg)!important;padding-left:18px}
        .sub-menu .sub-head{padding:8px 14px 4px;font-size:11px;font-weight:800;color:#9ca3af}

        /* Mobile */
        .new-search-mobile{display:none;padding:0 16px 14px}
        .new-search-mobile form{display:flex;border:1.5px solid #e8e8ee;border-radius:999px;overflow:hidden;background:#fafafc}
        .new-search-mobile input{flex:1;border:0;outline:none;padding:11px 14px;background:transparent}
        .new-search-mobile button{border:0;background:var(--hdr-bg);color:var(--hdr-fg);padding:0 20px;font-weight:800;font-size:12px}
        .new-mobile-menu{position:fixed;top:0;left:0;width:290px;max-width:86vw;height:100%;background:#fff;z-index:9999;transform:translateX(-102%);transition:transform .35s var(--ease);overflow-y:auto;padding:20px;box-shadow:20px 0 40px rgba(0,0,0,.15)}
        .new-mobile-menu.open{transform:none}
        .new-mobile-menu a{display:block;padding:13px 0;border-bottom:1px solid #f3f4f6;color:#111;text-decoration:none;font-weight:600;font-size:14px}
        .new-mobile-label{font-size:11px;font-weight:800;color:#9ca3af;margin:16px 0 4px}
        .new-mobile-sub{padding-left:14px!important;color:#4b5563!important}
        .new-mobile-note{background:#f6f7fa;border-radius:12px;padding:10px 12px;font-size:12.5px;color:#374151;margin:14px 0 4px;line-height:1.5}
        .new-mobile-post{background:var(--hdr-bg);color:var(--hdr-fg)!important;text-align:center;border-radius:999px;margin-top:16px;border:0!important}
        .new-mobile-head{display:flex;justify-content:space-between;align-items:center;font-weight:800;font-size:16px;padding-bottom:12px;border-bottom:1px solid #e5e7eb}
        .new-mobile-head button{border:0;background:none;font-size:20px;cursor:pointer}
        .new-mobile-overlay{position:fixed;inset:0;background:rgba(10,12,18,.45);z-index:9998;opacity:0;visibility:hidden;transition:opacity .3s,visibility .3s}
        .new-mobile-overlay.open{opacity:1;visibility:visible}

        /* ================= PERKS STRIP ================= */
        .ft-perks{background:#f6f7fa;border-top:1px solid var(--line);margin-top:40px}
        .ft-perks-inner{max-width:1280px;margin:0 auto;padding:22px 20px;display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .perk{display:flex;align-items:center;gap:14px}
        .perk-ic{width:46px;height:46px;border-radius:14px;background:var(--hdr-bg);color:var(--hdr-fg);display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0}
        .perk b{display:block;font-size:14.5px;color:var(--ink)}
        .perk span{font-size:12.5px;color:var(--muted)}

        /* ================= FOOTER ================= */
        #footer.ft{background:var(--ft-bg)!important;color:var(--ft-fg);padding:0!important;margin:0!important;--ft-line:rgba(128,128,128,.28);--ft-soft:rgba(128,128,128,.14)}
        @supports (color:color-mix(in srgb,red 10%,transparent)){
            #footer.ft{--ft-line:color-mix(in srgb,var(--ft-fg) 18%,transparent);--ft-soft:color-mix(in srgb,var(--ft-fg) 8%,transparent)}
        }
        .ft-main{max-width:1280px;margin:0 auto;padding:56px 20px 34px}
        .ft-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.3fr;gap:40px}
        .ft-brand img{width:150px;height:auto;margin-bottom:16px;display:block}
        .ft-brand p{font-size:14px;line-height:1.75;opacity:.8;margin:0 0 18px;max-width:340px;color:var(--ft-fg)}
        #footer.ft h4{font-size:15px!important;font-weight:800;margin:0 0 18px!important;color:var(--ft-fg)!important;letter-spacing:.01em}
        #footer.ft ul{list-style:none;margin:0;padding:0}
        #footer.ft ul li{margin:0 0 11px}
        #footer.ft ul li a{font-size:14px;color:var(--ft-fg);opacity:.78;text-decoration:none;display:inline-block;transition:opacity .2s,transform .25s var(--ease)}
        #footer.ft ul li a:hover{opacity:1;transform:translateX(5px)}
        .ft-contact a{display:flex;align-items:center;gap:10px;color:var(--ft-fg);text-decoration:none;font-size:14px;margin-bottom:10px;opacity:.9}
        .ft-contact a:hover{opacity:1}
        .ft-contact .ci{width:34px;height:34px;border-radius:10px;background:var(--ft-soft);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
        .ft-khi{display:inline-flex;align-items:center;gap:8px;margin-top:6px;padding:8px 14px;border:1px solid var(--ft-line);border-radius:999px;font-size:12.5px;font-weight:700}
        .ft-news p{font-size:13.5px;opacity:.78;line-height:1.65;margin:0 0 14px;color:var(--ft-fg)}
        .ft-news input[type=email],.ft-news input[type=text]{width:100%;border:1px solid var(--ft-line);background:var(--ft-soft);color:var(--ft-fg);border-radius:12px;padding:12px 14px;font-size:14px;outline:none;margin-bottom:10px}
        .ft-news input::placeholder{color:var(--ft-fg);opacity:.55}
        .ft-news input:focus{border-color:var(--ft-fg)}
        .ft-news button,.ft-news .btn{background:var(--ft-fg)!important;color:var(--ft-bg)!important;border:0!important;border-radius:12px!important;padding:12px 22px!important;font-weight:800;cursor:pointer}
        .ft-social{margin-top:18px}
        .ft-social a{color:var(--ft-fg)!important;transition:transform .2s var(--ease)}
        .ft-social a:hover{transform:translateY(-3px)}
        .ft-bottom{border-top:1px solid var(--ft-line)}
        .ft-bottom-inner{max-width:1280px;margin:0 auto;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;font-size:13px;color:var(--ft-fg)}
        .ft-bottom-inner span{opacity:.8}

        /* ================= WHATSAPP FLOATING ================= */
        .wa-float{position:fixed;right:22px;bottom:22px;z-index:9990;display:flex;align-items:center;gap:12px;flex-direction:row-reverse;text-decoration:none}
        .wa-btn{position:relative;width:62px;height:62px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 28px -8px rgba(37,211,102,.7);animation:waFloat 3.2s ease-in-out infinite;transition:transform .25s var(--ease)}
        .wa-btn svg{width:34px;height:34px;fill:#fff;animation:waWiggle 6s ease-in-out infinite;transform-origin:50% 60%}
        .wa-btn::before,.wa-btn::after{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid #25d366;animation:waRing 2.4s ease-out infinite}
        .wa-btn::after{animation-delay:1.2s}
        .wa-float:hover .wa-btn{transform:scale(1.1)}
        @keyframes waFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
        @keyframes waRing{0%{transform:scale(1);opacity:.7}100%{transform:scale(1.8);opacity:0}}
        @keyframes waWiggle{0%,86%,100%{transform:rotate(0)}89%{transform:rotate(-14deg)}92%{transform:rotate(12deg)}95%{transform:rotate(-8deg)}98%{transform:rotate(4deg)}}
        .wa-label{background:#fff;color:var(--ink);font-size:13px;font-weight:700;padding:10px 16px;border-radius:14px;box-shadow:0 14px 30px -12px rgba(15,23,42,.35);white-space:nowrap;opacity:0;transform:translateX(12px) scale(.96);visibility:hidden;transition:opacity .3s,transform .35s var(--ease),visibility .3s;position:relative}
        .wa-label::after{content:"";position:absolute;right:-5px;top:50%;width:10px;height:10px;background:#fff;transform:translateY(-50%) rotate(45deg)}
        .wa-label small{display:block;font-weight:500;color:var(--muted);font-size:11.5px}
        .wa-float:hover .wa-label,.wa-float.peek .wa-label{opacity:1;transform:none;visibility:visible}
        #site-scroll{bottom:98px!important}

        /* ================= RESPONSIVE ================= */
        @media(max-width:991.98px){
            .new-header-inner{padding:12px 14px;gap:12px}
            .new-logo img{height:52px}
            .login-btn{padding:0 14px;height:38px;font-size:12px}
            .icon-btn{width:38px;height:38px}
            .desktop-nav,.new-search{display:none}
            .new-search-mobile{display:block}
            .new-topbar-inner{grid-template-columns:1fr;padding:7px 14px}
            .topbar-left,.new-topbar-links{display:none}
            .ft-grid{grid-template-columns:1fr 1fr;gap:32px}
            .ft-perks-inner{grid-template-columns:1fr;gap:14px}
        }
        @media(min-width:992px){.mobile-only{display:none!important}}
        @media(max-width:560px){
            .ft-grid{grid-template-columns:1fr}
            .ft-main{padding:40px 18px 24px}
            .topbar-msg{font-size:12px;padding:5px 12px}
            .login-btn span:last-child{display:none}
            .wa-btn{width:56px;height:56px}
            .wa-float{right:16px;bottom:16px}
            .wa-label{display:none}
            #site-scroll{bottom:88px!important}
        }
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
    </style>
    @yield('css')
</head>
<body class="template-index diva home8-simple">
<div id="pre-loader"><img src="{{asset('theme/assets/images/loader.gif')}}" /></div>
<div class="pageWrapper">
    <div class="search"><div class="search__form"><form class="search-bar__form" action="{{URL::to('/shop')}}"><button class="go-btn search__button" type="submit"><i class="icon an an-search"></i></button><input class="search__input" type="search" name="search" value="{{request()->has('search') ? request()->search : ''}}" placeholder="Search entire store..." aria-label="Search" autocomplete="off" /></form><button type="button" class="search-trigger close-btn"><i class="icon an an-times"></i></button></div></div>

    <!-- ===== HEADER ===== -->
    <header class="new-header" id="siteHeader">
        <div class="new-topbar">
            <div class="new-topbar-inner">
                <span class="topbar-left">@if($phone)📞 <a href="tel:{{ $phone }}">{{ $phone }}</a>@endif</span>
                <span class="topbar-msg"><span class="pin">📍</span>This website is available in Karachi only</span>
                <div class="new-topbar-links">
                    <a href="{{ URL::to('/post-ad') }}">+ Post an Ad</a>
                    <a href="{{ URL::to('/profile') }}">My Account</a>
                    <a href="{{ URL::to('/your-orders') }}">Track Order</a>
                </div>
            </div>
        </div>

        <div class="new-header-inner">
            <button type="button" class="icon-btn mobile-only" onclick="openMobileMenu()" aria-label="Open menu"><i class="icon an an-bars"></i></button>
            <a href="{{ URL::to('/') }}" class="new-logo">
                @if($logoSrc)<img class="logo-web" src="{{ $logoSrc }}" alt="{{ $siteName }}" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';" /><span class="brand-name" style="display:none;">{{ $siteName }}</span>
                @else<span class="brand-name">{{ $siteName }}</span>@endif
            </a>

            <form class="new-search" action="{{ URL::to('/shop') }}" method="GET">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search entire store..." autocomplete="off" aria-label="Search">
                <button type="submit">Search</button>
            </form>

            <div class="header-actions">
                <div class="dropdown d-inline-block">
                    @guest<a href="{{ URL::to('/login') }}" class="login-btn">Login</a>
                    @else
                        <button type="button" class="login-btn dropdown-toggle" id="userAccountMenu" data-bs-toggle="dropdown" aria-expanded="false"><span class="user-dot"></span><span>{{ \Illuminate\Support\Str::words(Auth::user()->name, 1, '') }}</span></button>
                        <ul class="dropdown-menu dropdown-menu-end editorial-dropdown-menu" aria-labelledby="userAccountMenu">
                            <li><a class="dropdown-item" href="{{ url('/profile') }}">👤 Profile</a></li>
                            <li><a class="dropdown-item" href="{{ url('/post-ad') }}">➕ Post an Ad</a></li>
                            <li><a class="dropdown-item" href="{{ url('/your-orders') }}">🛍 Your Orders</a></li>
                            <li><a class="dropdown-item" href="{{ url('/customers-orders') }}">📋 Customers Orders</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button type="submit" class="dropdown-item">🚪 Logout</button></form></li>
                        </ul>
                    @endguest
                </div>
                <a href="{{ URL::to('/cart') }}" class="icon-btn site-header-cart btn-minicart" data-bs-toggle="modal" data-bs-target="#minicart-drawer" aria-label="Cart"><i class="icon an an-shopping-bag"></i><span id="CartCount" class="cart-count is-empty">0</span></a>
            </div>
        </div>

        <div class="new-search-mobile">
            <form action="{{ URL::to('/shop') }}" method="GET"><input type="search" name="search" value="{{ request('search') }}" placeholder="Search entire store..." aria-label="Search"><button type="submit">Search</button></form>
        </div>

        <nav class="new-nav desktop-nav">
            <ul class="site-nav">
                <li><a href="{{ URL::to('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                <li>
                    <a href="{{ URL::to('/shop') }}" class="{{ request()->is('shop*') ? 'active' : '' }}">Shop <i class="an an-angle-down"></i></a>
                    <ul class="sub-menu">
                        <li class="sub-head">Shop</li>
                        <li><a href="{{ URL::to('/shop') }}">All Products</a></li>
                        <li><a href="{{ URL::to('/shop?sort=newest') }}">New Arrivals</a></li>
                        <li><a href="{{ URL::to('/shop?sort=popular') }}">Best Sellers</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ URL::to('/store') }}" class="{{ request()->is('store*') ? 'active' : '' }}">Store <i class="an an-angle-down"></i></a>
                    <ul class="sub-menu">
                        <li class="sub-head">Store / Ads</li>
                        <li><a href="{{ URL::to('/store') }}">All Ads</a></li>
                        @foreach($storeAdCategories as $cat)
                            @php $catSlug = $cat->slug ?? \Illuminate\Support\Str::slug($cat->name); @endphp
                            <li><a href="{{ URL::to('/store?category='.urlencode($catSlug)) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ URL::to('pages/about-us') }}" class="{{ request()->is('pages/about-us') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ URL::to('pages/contact-us') }}" class="{{ request()->is('pages/contact-us') ? 'active' : '' }}">Contact</a></li>
                <li><a href="{{ URL::to('/post-ad') }}" class="nav-cta">Post an Ad</a></li>
            </ul>
        </nav>
    </header>
    <!-- ===== HEADER END ===== -->

    <div class="new-mobile-menu" id="newMobileMenu" role="dialog" aria-label="Menu">
        <div class="new-mobile-head"><span>Menu</span><button type="button" onclick="closeMobileMenu()" aria-label="Close menu">✕</button></div>
        <div class="new-mobile-note">📍 This website is available in Karachi only.</div>
        <a href="{{ URL::to('/') }}">Home</a>
        <a href="{{ URL::to('/shop') }}">Shop</a>
        <a href="{{ URL::to('/store') }}">Store</a>
        <p class="new-mobile-label">Store categories</p>
        @foreach($storeAdCategories as $cat)<a href="{{ URL::to('/store?category='.urlencode($cat->slug ?? \Illuminate\Support\Str::slug($cat->name))) }}" class="new-mobile-sub">— {{ $cat->name }}</a>@endforeach
        <a href="{{ URL::to('pages/about-us') }}">About</a>
        <a href="{{ URL::to('pages/contact-us') }}">Contact</a>
        <a href="{{ URL::to('/post-ad') }}" class="new-mobile-post">+ Post an Ad</a>
        <a href="{{ URL::to('/profile') }}">My Account</a>
        <a href="{{ URL::to('/your-orders') }}">Track Order</a>
        <a href="{{ URL::to('/cart') }}">Cart</a>
    </div>
    <div class="new-mobile-overlay" id="newMobileOverlay" onclick="closeMobileMenu()"></div>

    @yield('content')

    <!-- ===== PERKS ===== -->
    <section class="ft-perks">
        <div class="ft-perks-inner">
            <div class="perk"><div class="perk-ic">📍</div><div><b>Karachi only</b><span>We deliver within Karachi</span></div></div>
            <div class="perk"><div class="perk-ic">⚡</div><div><b>Same-day delivery</b><span>Available in Karachi</span></div></div>
            <div class="perk"><div class="perk-ic">💬</div><div><b>Support on WhatsApp</b><span>Message us any time</span></div></div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer id="footer" class="ft">
        <div class="ft-main">
            <div class="ft-grid">
                <div class="ft-brand">
                    <a href="{{ URL::to('/') }}">@if($logoSrc)<img src="{{ $logoSrc }}" alt="{{ $siteName }}">@else<b style="font-size:22px;color:var(--ft-fg)">{{ $siteName }}</b>@endif</a>
                    <p>{{ $_s['site_short_details'] ?? '' }}</p>
                    <div class="ft-contact">
                        @if($phone)<a href="tel:{{ $phone }}"><span class="ci">📞</span>{{ $phone }}</a>@endif
                        @if($waLink)<a href="{{ $waLink }}" target="_blank" rel="noopener"><span class="ci">💬</span>Chat on WhatsApp</a>@endif
                    </div>
                    <span class="ft-khi">📍 Delivering in Karachi only</span>
                </div>

                <div>
                    @if($footer_menu1)<h4>Important links</h4><ul>@foreach($footer_menu1->children as $item)<li><a target="{{$item->target}}" href="{{URL::to($item->link)}}">{{$item->title}}</a></li>@endforeach</ul>@endif
                </div>
                <div>
                    @if($footer_menu2)<h4>Help & policies</h4><ul>@foreach($footer_menu2->children as $item)<li><a target="{{$item->target}}" href="{{URL::to($item->link)}}">{{$item->title}}</a></li>@endforeach</ul>@endif
                </div>
                <div class="ft-news">
                    <h4>Newsletter</h4>
                    @include('theme.components.newsletter')
                    <div class="ft-social">@include('theme.components.social_media')</div>
                </div>
            </div>
        </div>
        <div class="ft-bottom">
            <div class="ft-bottom-inner">
                <span>&copy; {{ date('Y') }} incivis it solution. All rights reserved.</span>
                <span>📍 This website is available in Karachi only</span>
            </div>
        </div>
    </footer>

    <div id="site-scroll"><i class="icon an an-angle-up"></i></div>

    @if($waLink)
    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="wa-float" id="waFloat" aria-label="Chat on WhatsApp">
        <span class="wa-btn">
            <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.04 3C9.4 3 4 8.4 4 15.03c0 2.12.55 4.18 1.6 6L4 29l8.17-1.57a12 12 0 0 0 3.87.64C22.67 28.07 28 22.67 28 16.04 28 9.4 22.68 3 16.04 3zm0 22.04c-1.2 0-2.38-.2-3.5-.6l-.5-.18-4.85.93.96-4.7-.2-.5a9.9 9.9 0 0 1-1.5-5.22c0-5.5 4.5-10 10.05-10 5.5 0 9.96 4.5 9.96 10.06 0 5.5-4.47 10.2-9.97 10.2zm5.5-7.45c-.3-.15-1.8-.9-2.08-1-.28-.1-.48-.15-.68.15-.2.3-.78 1-.96 1.2-.18.2-.35.22-.65.07-.3-.15-1.28-.47-2.43-1.5-.9-.8-1.5-1.8-1.67-2.1-.17-.3-.02-.47.13-.62.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.52-.08-.15-.68-1.65-.93-2.25-.25-.58-.5-.5-.68-.5h-.58c-.2 0-.52.08-.8.38-.27.3-1.05 1.03-1.05 2.5 0 1.48 1.08 2.9 1.23 3.1.15.2 2.1 3.2 5.1 4.5.72.3 1.28.5 1.7.63.72.23 1.37.2 1.88.12.58-.08 1.8-.74 2.05-1.45.25-.72.25-1.33.18-1.45-.08-.13-.28-.2-.58-.35z"/></svg>
        </span>
        <span class="wa-label">Chat with us on WhatsApp<small>Karachi orders &amp; support</small></span>
    </a>
    @endif

    <div class="minicart-right-drawer right modal fade" id="minicart-drawer" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="minicart-header"><button type="button" class="close" data-bs-dismiss="modal"><i class="an an-times"></i></button><h4 class="modal-title">Shopping Cart <strong>0</strong> items</h4></div><div class="minicart-body"><div id="drawer-minicart" class="block block-cart"><ul class="mini-products-list"></ul></div></div><div class="minicart-footer minicart-action"><div class="total-in"><p class="label"><b>Subtotal:</b><span class="item product-price"><span class="subtotal"></span></span></p><p class="label"><b>Delivery Charges:</b><span class="item product-price"><span class="delivery_charges"></span></span></p><p class="label"><b>Grand Total:</b><span class="item product-price"><span class="grand_totals"></span></span></p></div><div class="buttonSet d-flex flex-row align-items-center text-center"><a href="{{URL::to('/cart')}}" class="btn btn-secondary w-50 me-3">View Cart</a><a href="{{URL::to('/checkout')}}" class="btn btn-secondary w-50">Checkout</a></div></div></div></div></div>
</div>
<script src="{{asset('theme/assets/js/plugins.js')}}"></script>
<script src="{{asset('theme/assets/js/main.js')}}"></script>
<script src="{{asset('admin/assets/node_modules/toast-master/js/jquery.toast.js')}}"></script>
<script>
    let site_url = "{{URL::to('')}}";

    function openMobileMenu(){ $('#newMobileMenu,#newMobileOverlay').addClass('open'); $('body').addClass('menu-open'); }
    function closeMobileMenu(){ $('#newMobileMenu,#newMobileOverlay').removeClass('open'); $('body').removeClass('menu-open'); }
    $(document).on('keydown', function(e){ if(e.key === 'Escape') closeMobileMenu(); });

    // Header: scroll par compact
    (function(){
        const h = document.getElementById('siteHeader'); if(!h) return;
        const on = () => h.classList.toggle('scrolled', window.scrollY > 40);
        window.addEventListener('scroll', on, { passive: true }); on();
    })();

    // WhatsApp: ek baar session me label khud dikhao
    (function(){
        const w = document.getElementById('waFloat'); if(!w) return;
        let seen = false; try { seen = sessionStorage.getItem('waPeek') === '1'; } catch(e){}
        if(seen) return;
        setTimeout(() => { w.classList.add('peek'); setTimeout(() => w.classList.remove('peek'), 5500); try { sessionStorage.setItem('waPeek', '1'); } catch(e){} }, 4000);
    })();

    $(document).ready(function() {
        $('.site-header-cart').click(function(){
            $.ajax({ url: site_url+"/getCart", success: function(r){
                $('.minicart-right-drawer').html(r.html);
                const n = parseInt(r.count) || 0, $c = $('#CartCount');
                const changed = $c.text() != n;
                $c.text(n).toggleClass('is-empty', n === 0);
                if(changed && n > 0){ $c.removeClass('bump'); void $c[0].offsetWidth; $c.addClass('bump'); }
            }});
        }).trigger('click');
        $('#newsletter-form').submit(function(e){ e.preventDefault(); $.ajax({ type:'POST', url:'{{route('newslettertSubmit')}}', data:$(this).serialize(), success:function(){ $('<p>Subscription successful!</p>').css('color','#22c55e').appendTo('#newsletter-form'); }, error:function(){ $('<p>Subscription failed</p>').css('color','#ef4444').appendTo('#newsletter-form'); } }); });
    });
</script>
@if(Session::get('success'))<script>$.toast({heading:"{{Session::get('success')}}",position:'top-right',loaderBg:'#ff6849',icon:'success',hideAfter:3500,stack:6});</script>@endif
@if(Session::get('error'))<script>$.toast({heading:"{{Session::get('error')}}",position:'top-right',loaderBg:'#ff6849',icon:'error',hideAfter:3500,stack:6});</script>@endif
@yield('js')
</body>
</html>