<?php
    $main_menu = $_s['menus']->where('slug','main-menu')->first();
    $footer_menu1 = $_s['menus']->where('slug','footer-menu-1')->first();
    $footer_menu2 = $_s['menus']->where('slug','footer-menu-2')->first();
    $storeAdCategories = \App\Models\AdCategory::where('is_active', true)->orderBy('id')->get();

    $hdrBg = $_s['header_bg_color'] ?? '#d78bc0';
    $hdrColor = $_s['header_color'] ?? '#ffffff';

    $rawLogo = $_s['logo'] ?? '';
    $logoSrc = '';
    if (!empty($rawLogo)) {
        $cleanLogo = ltrim($rawLogo, '/');
        $logoSrc = (str_starts_with($cleanLogo, 'filemanager/') || str_starts_with($cleanLogo, 'public/'))
            ? asset($cleanLogo) : asset('filemanager/' . $cleanLogo);
    }

    $menuItems = collect();
    if (!empty($main_menu)) {
        if (isset($main_menu->children) && $main_menu->children instanceof \Illuminate\Support\Collection) $menuItems = $main_menu->children;
        elseif (isset($main_menu->items) && $main_menu->items instanceof \Illuminate\Support\Collection) $menuItems = $main_menu->items;
        elseif ($main_menu instanceof \Illuminate\Support\Collection) $menuItems = $main_menu;
        elseif (is_array($main_menu)) $menuItems = collect($main_menu);
    }
    $topMenu = $menuItems->filter(function($m){
        $pid = $m->parent_id ?? $m->parent ?? null;
        return is_null($pid) || $pid == 0 || $pid == '';
    })->values();
    if ($topMenu->isEmpty()) $topMenu = $menuItems->values();

    // Baaki menu items - Home/Shop/Store skip taake duplicate na ho
    $otherMenu = $topMenu->filter(function($m){
        $t = strtolower(trim($m->title ?? $m->name ?? ''));
        return !in_array($t, ['home','shop','store']);
    })->values();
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
        footer h4{font-size:19px!important;margin-bottom:17px!important}
        footer ul li a{font-size:15px}
        img.logo-web{margin-left:0!important}
        .grid__item{float:none!important;padding-left:0!important;width:100%!important}

        /* ===== HEADER - CLEAN ===== */
        .new-header{position:sticky;top:0;z-index:1050;background:#fff;box-shadow:0 1px 0 #eee}
        /* Top strip */
        .new-topbar{background:{{$hdrBg}};color:{{$hdrColor}};font-size:12.5px}
        .new-topbar-inner{max-width:1280px;margin:0 auto;padding:8px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px}
        .new-topbar a{color:{{$hdrColor}};text-decoration:none;font-weight:600}
        .new-topbar a:hover{opacity:.8}
        .new-topbar-links{display:flex;gap:20px}
        /* Main row */
        .new-header-inner{max-width:1280px;margin:0 auto;padding:16px 20px;display:flex;align-items:center;gap:32px}
        .new-logo{flex-shrink:0}
        .new-logo img{height:68px;width:auto;object-fit:contain;display:block;transform: scale(1.7);}
        .brand-name{font-weight:800;font-size:22px;color:#111;text-decoration:none;white-space:nowrap}
        /* Search - sirf 1 bar, koi alag icon nhi */
        .new-search{flex:1;max-width:580px;display:flex;border:1.5px solid #e8e8e8;border-radius:999px;overflow:hidden;background:#fafafa;margin:0 auto}
        .new-search:focus-within{border-color:{{$hdrBg}};background:#fff;box-shadow:0 0 0 3px {{ $hdrBg }}22}
        .new-search input{flex:1;border:0;outline:none;padding:12px 18px;background:transparent;font-size:14px}
        .new-search input::placeholder{color:#9ca3af}
        .new-search button{border:0;background:{{$hdrBg}};color:{{$hdrColor}};padding:0 28px;font-size:12px;font-weight:800;letter-spacing:.12em;cursor:pointer;white-space:nowrap}
        .new-search button:hover{filter:brightness(.95)}
        /* Actions */
        .header-actions{display:flex;align-items:center;gap:10px;margin-left:auto;flex-shrink:0}
        .login-btn{height:42px;padding:0 22px;display:inline-flex;align-items:center;gap:8px;background:{{$hdrBg}}!important;color:{{$hdrColor}}!important;border:1px solid {{$hdrBg}};border-radius:999px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap}
        .login-btn:hover{filter:brightness(.95)}
        .user-dot{width:7px;height:7px;border-radius:50%;background:{{$hdrColor}};display:inline-block}
        .icon-btn{width:42px;height:42px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #eee;background:#fff;color:#111!important;border-radius:50%;font-size:17px;cursor:pointer;position:relative;text-decoration:none;transition:.2s}
        .icon-btn:hover{border-color:{{$hdrBg}};background:#fdf2f8}
        .cart-count{position:absolute;top:-5px;right:-5px;min-width:20px;height:20px;padding:0 4px;background:{{$hdrBg}}!important;color:{{$hdrColor}}!important;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;border:2px solid #fff}
        .editorial-dropdown-menu{min-width:210px;border:1px solid #eee;border-radius:14px;padding:6px;box-shadow:0 18px 40px rgba(0,0,0,.12)}
        .editorial-dropdown-menu .dropdown-item{border-radius:10px;padding:10px 12px;font-size:13.5px;color:#111!important}
        .editorial-dropdown-menu .dropdown-item:hover{background:#fdf2f8}
        /* Nav - saaf, centered, underline hover */
        .new-nav{border-top:1px solid #f1f1f1}
        .site-nav{display:flex;justify-content:center;align-items:center;gap:8px;list-style:none;margin:0;padding:0 20px;flex-wrap:wrap}
        .site-nav > li{position:relative;list-style:none}
        .site-nav > li > a{display:inline-flex;align-items:center;gap:6px;padding:14px 16px;font-size:12.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#222!important;text-decoration:none;white-space:nowrap;position:relative}
        .site-nav > li > a::after{content:'';position:absolute;left:16px;right:16px;bottom:8px;height:2px;background:{{$hdrBg}};transform:scaleX(0);transition:.25s;transform-origin:left}
        .site-nav > li > a:hover::after,.site-nav > li > a.active::after{transform:scaleX(1)}
        .site-nav > li > a:hover,.site-nav > li > a.active{color:{{$hdrBg}}!important}
        .site-nav > li > a i{font-size:10px}
        .site-nav .nav-cta{color:{{$hdrBg}}!important}
        /* Dropdown */
        .sub-menu{position:absolute;top:100%;left:50%;transform:translate(-50%,10px);min-width:230px;background:#fff;border:1px solid #f0f0f0;border-radius:14px;box-shadow:0 20px 40px rgba(0,0,0,.12);list-style:none;margin:0;padding:8px;opacity:0;visibility:hidden;transition:.2s;z-index:50}
        .site-nav > li:hover .sub-menu{opacity:1;visibility:visible;transform:translate(-50%,0)}
        .sub-menu a{display:block;padding:10px 14px;font-size:13.5px;color:#333!important;text-decoration:none;border-radius:10px;text-transform:none;letter-spacing:0;font-weight:600}
        .sub-menu a:hover{background:#fdf2f8;color:{{$hdrBg}}!important}
        .sub-menu .sub-head{padding:8px 14px 4px;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#9ca3af}
        /* Mobile */
        .new-search-mobile{display:none;padding:0 16px 14px}
        .new-search-mobile form{display:flex;border:1.5px solid #e8e8e8;border-radius:999px;overflow:hidden;background:#fafafa}
        .new-search-mobile input{flex:1;border:0;outline:none;padding:11px 14px;background:transparent}
        .new-search-mobile button{border:0;background:{{$hdrBg}};color:{{$hdrColor}};padding:0 20px;font-weight:800;font-size:12px}
        .new-mobile-menu{position:fixed;top:0;left:-300px;width:285px;height:100%;background:#fff;z-index:9999;transition:.3s;overflow-y:auto;padding:20px;box-shadow:20px 0 40px rgba(0,0,0,.15)}
        .new-mobile-menu.open{left:0}
        .new-mobile-menu a{display:block;padding:12px 0;border-bottom:1px solid #f3f4f6;color:#111;text-decoration:none;font-weight:600;font-size:14px}
        .new-mobile-label{font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#9ca3af;margin:16px 0 4px}
        .new-mobile-sub{padding-left:14px!important;color:#4b5563!important}
        .new-mobile-post{background:{{$hdrBg}};color:{{$hdrColor}}!important;text-align:center;border-radius:999px;margin-top:16px;border:0}
        .new-mobile-head{display:flex;justify-content:space-between;align-items:center;font-weight:800;font-size:16px;padding-bottom:12px;border-bottom:1px solid #e5e7eb}
        .new-mobile-head button{border:0;background:none;font-size:20px;cursor:pointer}
        .new-mobile-overlay{display:none}
        .new-mobile-menu.open + .new-mobile-overlay{display:block;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:9998}
        @media(max-width:991.98px){
            .new-header-inner{padding:12px 14px;gap:12px}
            .new-logo img{height:52px}
            .login-btn{padding:0 14px;height:38px;font-size:12px}
            .icon-btn{width:38px;height:38px}
            .desktop-nav,.new-search{display:none}
            .new-search-mobile{display:block}
            .new-topbar-links a:nth-child(n+2){display:none}
            .new-topbar-inner{padding:8px 14px}
        }
        @media(min-width:992px){.mobile-only{display:none!important}}
        @media(max-width:480px){.new-topbar-inner{justify-content:center}.new-topbar-inner > span{display:none}.login-btn span:last-child{display:none}.login-btn{padding:0 14px}}
    </style>
    @yield('css')
</head>
<body class="template-index diva home8-simple">
<div id="pre-loader"><img src="{{asset('theme/assets/images/loader.gif')}}" /></div>
<div class="pageWrapper">
    <div class="search"><div class="search__form"><form class="search-bar__form" action="{{URL::to('/shop')}}"><button class="go-btn search__button" type="submit"><i class="icon an an-search"></i></button><input class="search__input" type="search" name="search" value="{{request()->has('search') ? request()->search : ''}}" placeholder="Search entire store..." aria-label="Search" autocomplete="off" /></form><button type="button" class="search-trigger close-btn"><i class="icon an an-times"></i></button></div></div>

    <!-- ===== HEADER START ===== -->
    <header class="new-header">
        <div class="new-topbar">
            <div class="new-topbar-inner">
                <span>📞 <a href="tel:{{ $_s['phone_number'] ?? '' }}">{{ $_s['phone_number'] ?? '' }}</a> &nbsp;•&nbsp; {{ $_s['topbar_title'] ?? 'Welcome to The Rare Perfumes' }}</span>
                <div class="new-topbar-links">
                    <a href="{{ URL::to('/post-ad') }}">+ Post an Ad</a>
                    <a href="{{ URL::to('/profile') }}">My Account</a>
                    <a href="{{ URL::to('/your-orders') }}">Track Order</a>
                </div>
            </div>
        </div>

        <div class="new-header-inner">
            <button type="button" class="icon-btn mobile-only" onclick="document.getElementById('newMobileMenu').classList.add('open')" aria-label="Menu"><i class="icon an an-bars"></i></button>
            <a href="{{ URL::to('/') }}" class="new-logo">
                @if($logoSrc)<img class="logo-web" src="{{ $logoSrc }}" alt="{{ $_s['site_title'] ?? 'Logo' }}" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';" /><span class="brand-name" style="display:none;">{{ $_s['site_title'] ?? 'Home' }}</span>
                @else<span class="brand-name">{{ $_s['site_title'] ?? 'Home' }}</span>@endif
            </a>

            {{-- SEARCH - sirf yehi 1 ha, alag 🔍 icon hata diya --}}
            <form class="new-search" action="{{ URL::to('/shop') }}" method="GET">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search entire store..." autocomplete="off">
                <button type="submit">SEARCH</button>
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
                <a href="{{ URL::to('/cart') }}" class="icon-btn site-header-cart btn-minicart" data-bs-toggle="modal" data-bs-target="#minicart-drawer" aria-label="Cart"><i class="icon an an-shopping-bag"></i><span id="CartCount" class="cart-count">0</span></a>
            </div>
        </div>

        <div class="new-search-mobile">
            <form action="{{ URL::to('/shop') }}" method="GET"><input type="search" name="search" value="{{ request('search') }}" placeholder="Search entire store..."><button type="submit">SEARCH</button></form>
        </div>

        {{-- NAV - sahi order: HOME SHOP STORE ABOUT CONTACT --}}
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
                            <li><a href="{{ URL::to('/store?category='.urlencode($catSlug)) }}" class="{{ request()->is('store*') && request('category')==$catSlug ? 'active' : '' }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <!-- @foreach($otherMenu as $page)
                    @php $kids = $page->children ?? collect(); if(!($kids instanceof \Illuminate\Support\Collection)) $kids = collect($kids); @endphp
                    <li>
                        <a href="{{ URL::to($page->link ?? $page->url ?? '/') }}">{{ $page->title ?? $page->name ?? 'Link' }} @if($kids->count()>0)<i class="an an-angle-down"></i>@endif</a>
                        @if($kids->count()>0)<ul class="sub-menu">@foreach($kids as $child)<li><a href="{{ URL::to($child->link ?? $child->url ?? '/') }}">{{ $child->title ?? $child->name }}</a></li>@endforeach</ul>@endif
                    </li>
                @endforeach -->
                <!-- @if($otherMenu->isEmpty()) -->
                   
                <!-- @endif -->
                  <li><a href="{{ URL::to('pages/about-us') }}">About</a></li>
                    <li><a href="{{ URL::to('pages/contact-us') }}">Contact</a></li>
                <li><a href="{{ URL::to('/post-ad') }}" class="nav-cta">Post an Ad</a></li>
            </ul>
        </nav>
    </header>
    <!-- ===== HEADER END ===== -->

    <div class="new-mobile-menu" id="newMobileMenu">
        <div class="new-mobile-head"><span>Menu</span><button type="button" onclick="document.getElementById('newMobileMenu').classList.remove('open')">✕</button></div>
        <a href="{{ URL::to('/') }}">Home</a>
        <a href="{{ URL::to('/shop') }}">Shop</a>
        <a href="{{ URL::to('/store') }}">Store</a>
        <p class="new-mobile-label">Store Categories</p>
        @foreach($storeAdCategories as $cat)<a href="{{ URL::to('/store?category='.urlencode($cat->slug ?? \Str::slug($cat->name))) }}" class="new-mobile-sub">— {{ $cat->name }}</a>@endforeach
        @foreach($otherMenu as $page)<a href="{{ URL::to($page->link ?? '/') }}">{{ $page->title ?? $page->name }}</a>@endforeach
        <a href="{{ URL::to('/post-ad') }}" class="new-mobile-post">+ Post an Ad</a>
        <a href="{{ URL::to('/profile') }}">My Account</a>
        <a href="{{ URL::to('/cart') }}">Cart</a>
    </div>
    <div class="new-mobile-overlay" onclick="document.getElementById('newMobileMenu').classList.remove('open')"></div>

    @yield('content')

    <footer id="footer" class="footer-4"><div class="site-footer"><div class="footer-top"><div class="container"><div class="row">
        <div class="col-md-4 footer-links"><a href="{{URL::to('/')}}"><img style="width:166px" src="{{asset($_s['logo'])}}" class="pb-3" /></a><p>{{$_s['site_short_details']}}</p></div>
        <div class="col-md-8"><div class="row">
            @if($footer_menu1)<div class="col-12 col-sm-12 col-md-3 col-lg-4 footer-links"><h4 class="h4">Important Link</h4><ul>@foreach($footer_menu1->children as $item)<li><a target="{{$item->target}}" href="{{URL::to($item->link)}}">{{$item->title}}</a></li>@endforeach</ul></div>@endif
            @if($footer_menu2)<div class="col-12 col-sm-12 col-md-3 col-lg-4 footer-links"><h4 class="h4">Help & Policies</h4><ul>@foreach($footer_menu2->children as $item)<li><a target="{{$item->target}}" href="{{URL::to($item->link)}}">{{$item->title}}</a></li>@endforeach</ul></div>@endif
            <div class="col-12 col-sm-12 col-md-3 col-lg-4 newsletter"><h4 class="h4">Newsletter</h4>@include('theme.components.newsletter')@include('theme.components.social_media')</div>
        </div></div>
    </div></div></div>
    <div class="footer-bottom" style="background-color:{{$_s['home_page_bg_color']}};"><div class="container"><div class="row"><div class="col-12 copyright text-center" style="color:{{$_s['home_page_text_color']}};"><span>&copy; 2026 incivis it solution</span> All Rights Reserved.</div></div></div></div>
    </div></footer>
    <div id="site-scroll"><i class="icon an an-angle-up"></i></div>
    <div class="minicart-right-drawer right modal fade" id="minicart-drawer" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="minicart-header"><button type="button" class="close" data-bs-dismiss="modal"><i class="an an-times"></i></button><h4 class="modal-title">Shopping Cart <strong>0</strong> items</h4></div><div class="minicart-body"><div id="drawer-minicart" class="block block-cart"><ul class="mini-products-list"></ul></div></div><div class="minicart-footer minicart-action"><div class="total-in"><p class="label"><b>Subtotal:</b><span class="item product-price"><span class="subtotal"></span></span></p><p class="label"><b>Delivery Charges:</b><span class="item product-price"><span class="delivery_charges"></span></span></p><p class="label"><b>Grand Total:</b><span class="item product-price"><span class="grand_totals"></span></span></p></div><div class="buttonSet d-flex flex-row align-items-center text-center"><a href="{{URL::to('/cart')}}" class="btn btn-secondary w-50 me-3">View Cart</a><a href="{{URL::to('/checkout')}}" class="btn btn-secondary w-50">Checkout</a></div></div></div></div></div>
</div>
<script src="{{asset('theme/assets/js/plugins.js')}}"></script>
<script src="{{asset('theme/assets/js/main.js')}}"></script>
<script src="{{asset('admin/assets/node_modules/toast-master/js/jquery.toast.js')}}"></script>
<script>
    let site_url = "{{URL::to('')}}";
    $(document).ready(function() {
        $('.site-header-cart').click(function(){ $.ajax({ url: site_url+"/getCart", success: function(r){ $('.minicart-right-drawer').html(r.html); $('#CartCount').text('('+r.count+')'); }}); }).trigger('click');
        $('#newsletter-form').submit(function(e){ e.preventDefault(); $.ajax({ type:'POST', url:'{{route('newslettertSubmit')}}', data:$(this).serialize(), success:function(){ $('<p>Subscription successful!</p>').css('color','green').appendTo('#newsletter-form'); }, error:function(){ $('<p>Subscription failed</p>').css('color','red').appendTo('#newsletter-form'); } }); });
    });
</script>
@if(Session::get('success'))<script>$.toast({heading:"{{Session::get('success')}}",position:'top-right',loaderBg:'#ff6849',icon:'success',hideAfter:3500,stack:6});</script>@endif
@if(Session::get('error'))<script>$.toast({heading:"{{Session::get('error')}}",position:'top-right',loaderBg:'#ff6849',icon:'error',hideAfter:3500,stack:6});</script>@endif
@yield('js')
</body>
</html>