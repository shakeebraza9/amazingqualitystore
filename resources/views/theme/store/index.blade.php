@extends('theme.layout')

@section('content')
@php
    $hdrBg = $_s['header_bg_color'] ?? '#d78bc0';
    $hdrColor = $_s['header_color'] ?? '#ffffff';
    $activeCat = request('category', '');
@endphp

<style>
    .store-wrap{max-width:1280px;margin:0 auto;padding:0 16px 40px}
    /* HERO */
    .store-hero{background:linear-gradient(135deg, {{ $hdrBg }}, #f472b6);color:{{ $hdrColor }};border-radius:20px;padding:42px 30px;margin:22px 0 24px;position:relative;overflow:hidden}
    .store-hero::after{content:'✦';position:absolute;right:28px;top:10px;font-size:90px;opacity:.18}
    .store-hero h1{font-size:36px;font-weight:800;margin:0;line-height:1.1}
    .store-hero p{opacity:.92;margin:8px 0 0;font-size:14.5px;max-width:560px}
    .store-hero .hero-btn{background:#fff;color:{{ $hdrBg }};border-radius:999px;padding:11px 24px;font-weight:800;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;box-shadow:0 8px 20px rgba(0,0,0,.15)}
    .store-hero .hero-btn:hover{transform:translateY(-1px);color:{{ $hdrBg }}}
    /* SEARCH BAR */
    .store-searchbar{background:#fff;border:1px solid #eee;border-radius:999px;padding:6px 6px 6px 18px;display:flex;gap:8px;align-items:center;box-shadow:0 6px 20px rgba(0,0,0,.05);margin-bottom:18px}
    .store-searchbar input{flex:1;border:0;outline:none;font-size:14px;background:transparent}
    .store-searchbar select{border:0;outline:none;font-size:13px;font-weight:600;color:#444;background:transparent;cursor:pointer}
    .store-searchbar button{border:0;background:{{ $hdrBg }};color:{{ $hdrColor }};border-radius:999px;padding:11px 26px;font-size:12px;font-weight:800;letter-spacing:.1em;white-space:nowrap}
    /* PILLS */
    .cat-pills{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 8px}
    .cat-pills a{padding:9px 18px;border-radius:999px;border:1px solid #e5e7eb;background:#fff;color:#333;text-decoration:none;font-size:13px;font-weight:600}
    .cat-pills a.active,.cat-pills a:hover{background:{{ $hdrBg }};color:{{ $hdrColor }};border-color:{{ $hdrBg }}}
    .cat-count{font-size:11px;background:rgba(0,0,0,.08);padding:2px 7px;border-radius:999px;margin-left:4px}
    .cat-pills a.active .cat-count{background:rgba(255,255,255,.25)}
    .result-line{font-size:13px;color:#777;margin:14px 0 16px}
    .result-line b{color:#111}
    /* CARD */
    .ad-card{background:#fff;border:1px solid #eee;border-radius:16px;overflow:hidden;transition:.2s;height:100%;display:flex;flex-direction:column}
    .ad-card:hover{box-shadow:0 14px 32px rgba(0,0,0,.09);transform:translateY(-3px);border-color:#f3d1e6}
    .ad-img-wrap{position:relative;overflow:hidden;background:#f9fafb}
    .ad-img-wrap img{width:100%;height:235px;object-fit:cover;display:block;transition:.3s}
    .ad-card:hover .ad-img-wrap img{transform:scale(1.04)}
    .ad-badge{position:absolute;top:10px;left:10px;background:{{ $hdrBg }};color:{{ $hdrColor }};font-size:11px;font-weight:700;padding:4px 11px;border-radius:999px}
    .ad-gallery-count{position:absolute;bottom:10px;right:10px;background:rgba(0,0,0,.65);color:#fff;font-size:11px;padding:4px 10px;border-radius:999px}
    .ad-card-body{padding:15px;flex:1;display:flex;flex-direction:column}
    .ad-card-body h3{font-size:15px;font-weight:700;margin:0 0 5px;line-height:1.4}
    .ad-card-body h3 a{color:#111;text-decoration:none}
    .ad-card-body h3 a:hover{color:{{ $hdrBg }}}
    .ad-meta{font-size:12px;color:#888;margin-bottom:8px}
    .ad-specs{font-size:12px;color:#666;margin-bottom:10px;line-height:1.6}
    .ad-price{font-size:18px;font-weight:800;color:{{ $hdrBg }};margin-top:auto}
    .ad-price small{font-size:11px;font-weight:600;color:#999}
    .ad-btn{margin-top:11px;background:{{ $hdrBg }};color:{{ $hdrColor }};border-radius:999px;padding:10px;text-align:center;font-size:12px;font-weight:800;letter-spacing:.08em;text-decoration:none;display:block}
    .ad-btn:hover{filter:brightness(.92);color:{{ $hdrColor }}}
    .empty-box{background:#fff;border:1px dashed #ddd;border-radius:16px;padding:56px 20px;text-align:center}
    .cat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px}
    .cat-grid a{background:#fff;border:1px solid #eee;border-radius:14px;padding:14px;text-decoration:none;color:#111;display:flex;justify-content:space-between;align-items:center}
    .cat-grid a:hover{border-color:{{ $hdrBg }};background:#fdf2f8}
    .cat-grid a b{font-size:14px}
    .cat-grid a span{font-size:12px;color:#888}
    @media(max-width:768px){
        .store-hero{padding:28px 20px}
        .store-hero h1{font-size:26px}
        .store-searchbar{flex-wrap:wrap;border-radius:16px;padding:10px}
        .store-searchbar input{flex-basis:100%;padding:8px 4px}
        .store-searchbar select{flex:1}
        .cat-grid{grid-template-columns:repeat(2,1fr)}
    }
</style>

<div class="store-wrap">

    {{-- HERO --}}
    <div class="store-hero">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3" style="position:relative;z-index:1">
            <div>
                <div style="font-size:12px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;opacity:.9">✦ The Rare Perfumes • Store</div>
                <h1>Shop Pre-Loved<br>Perfumes & More</h1>
                <p>Verified sellers, real photos, best prices. Apni pasand ka perfume dhoondo ya apna ad post karo.</p>
            </div>
            <a href="{{ url('/post-ad') }}" class="hero-btn">+ Post an Ad</a>
        </div>
    </div>

    {{-- SEARCH + SORT --}}
    <form method="GET" action="{{ url('/store') }}" class="store-searchbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search perfumes, mobiles, watches...">
        @if($activeCat)<input type="hidden" name="category" value="{{ $activeCat }}">@endif
        <select name="sort" onchange="this.form.submit()">
            <option value="">Sort: Newest</option>
            <option value="price_low" {{ request('sort')=='price_low'?'selected':'' }}>Price: Low → High</option>
            <option value="price_high" {{ request('sort')=='price_high'?'selected':'' }}>Price: High → Low</option>
        </select>
        <button type="submit">SEARCH</button>
    </form>

    {{-- CATEGORY PILLS --}}
    <div class="cat-pills">
        <a href="{{ url('/store') }}" class="{{ !$activeCat && !request()->is('store/*') ? 'active' : '' }}">All Ads</a>
        @foreach($categories as $cat)
            @php $slug = $cat->slug ?? \Illuminate\Support\Str::slug($cat->name); @endphp
            <a href="{{ url('/store/'.$slug) }}" class="{{ $activeCat==$slug || $activeCat==$cat->name ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    {{-- CATEGORY GRID --}}
    @if($categories->count())
    <div class="cat-grid">
        @foreach($categories->take(8) as $cat)
            @php $slug = $cat->slug ?? \Illuminate\Support\Str::slug($cat->name); @endphp
            <a href="{{ url('/store/'.$slug) }}">
                <div><b>{{ $cat->name }}</b><br><span>Explore →</span></div>
                <div style="font-size:22px">→</div>
            </a>
        @endforeach
    </div>
    @endif

    <div class="result-line">Showing <b>{{ $ads->total() }}</b> ads @if(request('search')) for "<b>{{ request('search') }}</b>" @endif @if($activeCat) in <b>{{ $activeCat }}</b> @endif</div>

    {{-- GRID --}}
    @if($ads->count())
        <div class="row g-4">
            @foreach($ads as $ad)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="ad-card">
                    <div class="ad-img-wrap">
                        <a href="{{ route('store.show', $ad->id) }}">
                            <img src="{{ $ad->image ? asset('storage/'.$ad->image) : asset('theme/assets/images/no-image.png') }}" alt="{{ $ad->title }}" loading="lazy">
                        </a>
                        <span class="ad-badge">{{ $ad->category }}</span>
                        @if($ad->gallery && $ad->gallery->count())
                            <span class="ad-gallery-count">📸 {{ $ad->gallery->count() + 1 }} Photos</span>
                        @endif
                    </div>
                    <div class="ad-card-body">
                        <h3><a href="{{ route('store.show', $ad->id) }}">{{ \Illuminate\Support\Str::limit($ad->title, 52) }}</a></h3>
                        <div class="ad-meta">📍 {{ $ad->city ?? 'Pakistan' }} • {{ $ad->created_at->diffForHumans() }}</div>
                        @if(!empty($ad->details))
                            <div class="ad-specs">
                                @foreach(array_slice((array)$ad->details, 0, 2) as $k=>$v)
                                    <span class="me-2"><strong>{{ ucwords(str_replace('_',' ',$k)) }}:</strong> {{ is_array($v) ? implode(', ', array_values($v)) : $v }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="ad-price">Rs. {{ number_format($ad->price, 0) }} <small>• Negotiable</small></div>
                        <a href="{{ route('store.show', $ad->id) }}" class="ad-btn">VIEW DETAILS →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $ads->links() }}</div>
    @else
        <div class="empty-box">
            <div style="font-size:44px">🛍️</div>
            <h4 class="mt-2">No Ads Found</h4>
            <p class="text-muted small mb-3">Is filter me koi ad nahi mila. Filter hata ke dobara try karo ya pehla ad tum post kar do.</p>
            <a href="{{ url('/store') }}" class="btn rounded-pill px-4 me-2" style="border:1px solid #ddd">Clear Filters</a>
            <a href="{{ url('/post-ad') }}" class="btn rounded-pill px-4" style="background:{{ $hdrBg }};color:{{ $hdrColor }}">+ Post an Ad</a>
        </div>
    @endif
</div>
@endsection
