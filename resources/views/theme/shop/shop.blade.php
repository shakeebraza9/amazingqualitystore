@extends('theme.layout')
@section('metatags')
    <title>Shop</title>
    <meta name="description" content="{{ $_s['meta_description'] ?? '' }}">
    <meta name="keywords" content="{{ $_s['meta_keywords'] ?? '' }}">
@endsection

@php
    $themeBg = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#111827';
    $themeText = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';
    $currency = $_s['site_currency'] ?? 'PKR';

    // Strict stock check: sirf tab In Stock jab qty/stock > 0 ya flag == 1 ho
    $isItemInStock = function ($model) {
        $attrs = method_exists($model, 'getAttributes') ? $model->getAttributes() : (array) $model;

        foreach (['is_in_stock', 'in_stock', 'is_available'] as $flagCol) {
            if (array_key_exists($flagCol, $attrs) && $attrs[$flagCol] !== null && $attrs[$flagCol] !== '') {
                return (int) $attrs[$flagCol] === 1 || $attrs[$flagCol] === true;
            }
        }

        foreach (['stock', 'qty', 'quantity'] as $numCol) {
            if (array_key_exists($numCol, $attrs) && $attrs[$numCol] !== null && $attrs[$numCol] !== '') {
                return ((float) $attrs[$numCol]) > 0;
            }
        }

        if (array_key_exists('status', $attrs) && $attrs['status'] !== null) {
            $st = strtolower(trim((string) $attrs['status']));
            if (in_array($st, ['out_of_stock', 'out of stock', '0', 'inactive', 'sold_out'], true)) {
                return false;
            }
            if (in_array($st, ['in_stock', 'in stock', '1', 'active', 'available'], true)) {
                return true;
            }
        }

        return false;
    };
@endphp

@section('css')
<style>
    :root {
        --shop-primary-bg: {{ $themeBg }};
        --shop-primary-text: {{ $themeText }};
    }

    .pager {
        list-style: none;
        display: flex;
        justify-content: center;
        gap: 6px;
        padding-left: 0;
    }

    .pager li {
        margin: 0 4px;
    }

    .pager .active span {
        color: var(--shop-primary-bg) !important;
        font-weight: 700;
    }

    .pager li a {
        color: #212529;
    }

    .nice-select {
        display: inline !important;
        padding: 5px 26px !important;
    }

    /* Sidebar Filter & Top Rated Boxes */
    .sidebar-widget-box {
        margin-top: 22px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #eceef2;
        border-radius: 14px;
    }

    .sidebar-widget-title {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .sidebar-widget-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eceef2;
    }

    .sidebar-stock-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        color: #1f2937;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .sidebar-stock-btn:hover {
        border-color: var(--shop-primary-bg);
        color: var(--shop-primary-bg);
    }

    .sidebar-stock-btn.active {
        background-color: var(--shop-primary-bg);
        border-color: var(--shop-primary-bg);
        color: var(--shop-primary-text);
    }

    .sidebar-swatch-circle {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-block;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #d1d5db;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .sidebar-swatch-circle:hover,
    .sidebar-swatch-circle.active {
        transform: scale(1.15);
        box-shadow: 0 0 0 2px var(--shop-primary-bg);
    }

    .sidebar-swatch-pill {
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        background: #f3f4f6;
        color: #374151;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .sidebar-swatch-pill:hover,
    .sidebar-swatch-pill.active {
        background-color: var(--shop-primary-bg);
        border-color: var(--shop-primary-bg);
        color: var(--shop-primary-text);
    }

    .sidebar-rated-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .sidebar-rated-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .sidebar-rated-item img {
        width: 58px;
        height: 58px;
        object-fit: cover;
        border-radius: 10px;
        background: #f8f9fb;
        flex-shrink: 0;
    }

    .sidebar-rated-info {
        flex-grow: 1;
        min-width: 0;
    }

    .sidebar-rated-name {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #1f2937;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 4px;
    }

    .sidebar-rated-name:hover {
        color: var(--shop-primary-bg);
    }

    .sidebar-rated-price {
        font-size: 13px;
        font-weight: 700;
        color: var(--shop-primary-bg);
    }

    /* Modern Shop Card UI */
    .modern-product-card {
        background: #ffffff;
        border: 1px solid #eceef2;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .modern-product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.09);
        border-color: rgba(17, 24, 39, 0.18);
    }

    .modern-card-media {
        position: relative;
        background: #f8f9fb;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }

    .modern-card-media a {
        display: block;
        width: 100%;
        height: 100%;
    }

    .modern-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.35s ease, transform 0.4s ease;
    }

    .modern-card-media img.hover-img {
        position: absolute;
        inset: 0;
        opacity: 0;
    }

    .modern-product-card:hover .modern-card-media img.hover-img {
        opacity: 1;
        transform: scale(1.04);
    }

    .modern-product-card:hover .modern-card-media img.primary-img {
        transform: scale(1.03);
    }

    .modern-sale-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.4px;
        background-color: var(--shop-primary-bg);
        color: var(--shop-primary-text);
    }

    .modern-stock-pill {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .modern-stock-pill.in-stock {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .modern-stock-pill.out-of-stock {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .modern-card-body {
        padding: 16px 14px 18px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-grow: 1;
        justify-content: space-between;
    }

    .modern-card-title {
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .modern-card-title a {
        color: #1f2937;
        text-decoration: none;
    }

    .modern-card-title a:hover {
        color: var(--shop-primary-bg);
    }

    /* Card Swatches & Variation Chips */
    .modern-swatches-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 24px;
    }

    .modern-color-swatch {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #d1d5db;
        cursor: pointer;
        padding: 0;
        position: relative;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .modern-color-swatch:hover,
    .modern-color-swatch.active {
        transform: scale(1.15);
        box-shadow: 0 0 0 2px var(--shop-primary-bg);
    }

    .modern-color-swatch.is-out-of-stock {
        opacity: 0.45;
    }

    .modern-color-swatch.is-out-of-stock::after {
        content: "";
        position: absolute;
        top: 50%;
        left: -2px;
        right: -2px;
        height: 2px;
        background: #dc2626;
        transform: rotate(-45deg);
    }

    .modern-var-chip {
        font-size: 11px;
        font-weight: 500;
        padding: 3px 9px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s ease;
        line-height: 1.25;
    }

    .modern-var-chip:hover,
    .modern-var-chip.active {
        background-color: var(--shop-primary-bg);
        color: var(--shop-primary-text);
        border-color: var(--shop-primary-bg);
    }

    .modern-var-chip.is-out-of-stock {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fecaca;
        text-decoration: line-through;
        opacity: 0.8;
    }

    .modern-card-price {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .modern-price-current {
        font-size: 15px;
        font-weight: 700;
        color: var(--shop-primary-bg);
    }

    .modern-price-old {
        font-size: 13px;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .modern-stock-label-inline {
        font-size: 11px;
        font-weight: 600;
    }

    .modern-stock-label-inline.in-stock {
        color: #15803d;
    }

    .modern-stock-label-inline.out-of-stock {
        color: #b91c1c;
    }

    .modern-view-more-btn {
        display: inline-block;
        width: 100%;
        text-align: center;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background-color: var(--shop-primary-bg);
        color: var(--shop-primary-text);
        border: 1px solid var(--shop-primary-bg);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .modern-view-more-btn:hover {
        opacity: 0.92;
        color: var(--shop-primary-text);
        transform: translateY(-1px);
    }

    .modern-theme-btn {
        background-color: var(--shop-primary-bg) !important;
        color: var(--shop-primary-text) !important;
        border: 1px solid var(--shop-primary-bg) !important;
        border-radius: 8px;
        padding: 9px 22px;
        font-weight: 600;
    }

    .suggestions-section {
        margin-top: 48px;
        padding-top: 32px;
        border-top: 1px solid #e5e7eb;
    }

    .suggestions-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .suggestions-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
    }
</style>
@endsection

@section('content')
<div id="page-content" class="template-collection">

   <!-- Breadcrumbs -->
   <div class="bredcrumbWrap bredcrumb-style2">
      <div class="container breadcrumbs">
          <a href="{{ URL::to('/') }}" title="Back to the home page">Home</a>
          <span aria-hidden="true">|</span>
          <a href="{{ URL::to('/shop') }}" title="Back to the shop page">Shop</a>
      </div>
   </div>
   <!-- End Breadcrumbs -->

   <!-- Collection Banner -->
   @include('theme.shop.banner')
   <!-- End Collection Banner -->

   <div class="container">
     <div class="row">
       <!-- Sidebar -->
       <div class="col-12 col-sm-12 col-md-3 col-lg-3 sidebar filterbar">
         <div class="closeFilter d-block d-md-block d-lg-none">
             <i class="icon an an-times"></i>
         </div>
         <div class="sidebar_tags">
             <form action="{{ URL::to('/shop') }}" method="GET">
                 @if(request()->filled('sort'))
                     <input type="hidden" name="sort" value="{{ request()->sort }}">
                 @endif
                 @if(request()->filled('category'))
                     <input type="hidden" name="category" value="{{ request()->category }}">
                 @endif
                 @if(request()->filled('collection'))
                     <input type="hidden" name="collection" value="{{ request()->collection }}">
                 @endif
                 @if(request()->filled('stock'))
                     <input type="hidden" name="stock" value="{{ request()->stock }}">
                 @endif
                 @if(request()->filled('variation'))
                     <input type="hidden" name="variation" value="{{ request()->variation }}">
                 @endif

                 <div class="input-group mb-3">
                     <input type="text"
                            class="form-control"
                            name="search"
                            value="{{ request()->has('search') ? request()->search : '' }}"
                            placeholder="Search Here" />
                     <button type="submit" class="input-group-text modern-theme-btn">
                         <i class="icon an an-search" style="color: {{ $themeText }};"></i>
                     </button>
                 </div>
             </form>

             <!-- Categories -->
             @include('theme.shop.category')
             <!-- End Categories -->

             <!-- Collections -->
             @include('theme.shop.collection')
             <!-- End Collections -->

             <!-- Availability (In Stock / Out of Stock) Filter -->
             <div class="sidebar-widget-box">
                 <div class="sidebar-widget-header">
                     <h4 class="sidebar-widget-title">Availability</h4>
                     @if(request()->filled('stock') || request()->filled('variation') || request()->filled('search') || request()->filled('category') || request()->filled('collection'))
                         <a href="{{ URL::to('/shop') }}" style="font-size: 12px; color: {{ $themeBg }}; font-weight: 600; text-decoration: none;">
                             Reset All
                         </a>
                     @endif
                 </div>

                 <div class="d-flex flex-column gap-2">
                     <a href="{{ request()->fullUrlWithQuery(['stock' => request('stock') === 'in_stock' ? null : 'in_stock', 'page' => null]) }}"
                        class="sidebar-stock-btn {{ request('stock') === 'in_stock' ? 'active' : '' }}">
                         <span>
                             <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#22c55e; margin-right:8px;"></span>
                             In Stock
                         </span>
                         @if(request('stock') === 'in_stock')
                             <span>✓</span>
                         @endif
                     </a>

                     <a href="{{ request()->fullUrlWithQuery(['stock' => request('stock') === 'out_of_stock' ? null : 'out_of_stock', 'page' => null]) }}"
                        class="sidebar-stock-btn {{ request('stock') === 'out_of_stock' ? 'active' : '' }}">
                         <span>
                             <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#ef4444; margin-right:8px;"></span>
                             Out of Stock
                         </span>
                         @if(request('stock') === 'out_of_stock')
                             <span>✓</span>
                         @endif
                     </a>
                 </div>
             </div>
             <!-- End Availability Filter -->

             <!-- Variations / Swatches Filter -->
             @if(isset($availableVariations) && $availableVariations->isNotEmpty())
               <div class="sidebar-widget-box">
                   <div class="sidebar-widget-header">
                       <h4 class="sidebar-widget-title">Variations & Swatches</h4>
                       @if(request()->filled('variation'))
                           <a href="{{ request()->fullUrlWithQuery(['variation' => null, 'page' => null]) }}" style="font-size: 12px; color: {{ $themeBg }}; font-weight: 600; text-decoration: none;">
                               Clear
                           </a>
                       @endif
                   </div>

                   <div class="d-flex flex-wrap gap-2">
                       @foreach($availableVariations as $vItem)
                           @php
                               $vLabel = $vItem->title ?? $vItem->name ?? $vItem->size ?? $vItem->color ?? $vItem->value ?? '';
                               $vColor = $vItem->color_code ?? $vItem->hex ?? (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $vLabel) ? $vLabel : null);
                               $isActiveVar = request('variation') === $vLabel;
                               $varFilterUrl = request()->fullUrlWithQuery([
                                   'variation' => $isActiveVar ? null : $vLabel,
                                   'page' => null
                               ]);
                           @endphp

                           @if(!empty($vLabel))
                               @if($vColor)
                                   <a href="{{ $varFilterUrl }}"
                                      title="{{ $vLabel }}"
                                      class="sidebar-swatch-circle {{ $isActiveVar ? 'active' : '' }}"
                                      style="background-color: {{ $vColor }};">
                                   </a>
                               @else
                                   <a href="{{ $varFilterUrl }}"
                                      class="sidebar-swatch-pill {{ $isActiveVar ? 'active' : '' }}">
                                       {{ $vLabel }}
                                   </a>
                               @endif
                           @endif
                       @endforeach
                   </div>
               </div>
             @endif
             <!-- End Variations / Swatches Filter -->

             <!-- Top Rated Products (Filter Ke Neeche) -->
             @if(isset($topRatedProducts) && $topRatedProducts->isNotEmpty())
               <div class="sidebar-widget-box">
                 <div class="sidebar-widget-header">
                     <h4 class="sidebar-widget-title">Top Rated Products</h4>
                 </div>
                 @foreach ($topRatedProducts as $rated)
                   @php $ratedInStock = $isItemInStock($rated); @endphp
                   <div class="sidebar-rated-item">
                     <a href="{{ URL::to('/products') }}/{{ $rated->slug }}">
                       <img src="{{ asset($rated->image) }}" alt="{{ $rated->title }}">
                     </a>
                     <div class="sidebar-rated-info">
                       <a href="{{ URL::to('/products') }}/{{ $rated->slug }}" class="sidebar-rated-name">
                         {{ $rated->title }}
                       </a>
                       <div class="d-flex align-items-center justify-content-between gap-2">
                         <span class="sidebar-rated-price">{{ $currency }} {{ $rated->price }}</span>
                         <span class="modern-stock-label-inline {{ $ratedInStock ? 'in-stock' : 'out-of-stock' }}">
                           {{ $ratedInStock ? 'In Stock' : 'Out of Stock' }}
                         </span>
                       </div>
                     </div>
                   </div>
                 @endforeach
               </div>
             @endif
             <!-- End Top Rated Products -->
         </div>
       </div>
       <!-- End Sidebar -->

       <!-- Main Content -->
       <div class="col-12 col-sm-12 col-md-12 col-lg-9 main-col">
         <div class="productList">

           <!-- Toolbar -->
           <div class="toolbar">
               <div class="filters-toolbar-wrapper">
                   <div class="row align-items-center">
                       <div class="col-6 col-md-6 col-lg-6 filters-toolbar__item collection-view-as d-flex justify-content-start align-items-center">
                           <button type="button" class="btn-filter d-block d-md-block d-lg-none icon an an-sliders-h me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Filters"></button>
                           @if($data instanceof \Illuminate\Pagination\AbstractPaginator && $data->total() > 0)
                               Showing {{ $data->firstItem() }} - {{ $data->lastItem() }} of {{ $data->total() }}
                           @else
                               Showing {{ $data->count() }} products
                           @endif
                       </div>

                       <div class="col-6 col-md-6 col-lg-6 d-flex justify-content-end align-items-center text-end">
                           <div class="filters-toolbar__item">
                               <label for="SortBy" class="d-inline me-1">Sort By</label>
                               <select name="SortBy" id="SortBy" class="filters-toolbar__input filters-toolbar__input--sort sortby" onchange="redirectTo(this)">
                                   <option @if(request()->sort == 'latest') selected @endif value="latest">Latest</option>
                                   <option @if(request()->sort == 'best_selling') selected @endif value="best_selling">Best Selling</option>
                                   <option @if(request()->sort == 'ascending') selected @endif value="ascending">Alphabetically, A-Z</option>
                                   <option @if(request()->sort == 'descending') selected @endif value="descending">Alphabetically, Z-A</option>
                                   <option @if(request()->sort == 'low_to_high') selected @endif value="low_to_high">Price, low to high</option>
                                   <option @if(request()->sort == 'high_to_low') selected @endif value="high_to_low">Price, high to low</option>
                               </select>
                               <input class="collection-header__default-sort" type="hidden" value="manual">
                           </div>
                       </div>
                   </div>
               </div>
           </div>
           <!-- End Toolbar -->

           <!-- 12 Products Grid -->
           <div class="grid-products grid--view-items product-three-load-more mt-3">
             <div id="shop_data" class="row g-4">
               @forelse ($data as $item)
                 @php
                     $hasDiscount = !empty($item->selling_price) && is_numeric($item->selling_price) && is_numeric($item->price) && $item->selling_price > $item->price;
                     $discountPercent = $hasDiscount ? round((($item->selling_price - $item->price) / $item->selling_price) * 100) : 0;
                     $productVars = $item->variations ?? ($item->variants ?? collect());
                     $itemInStock = $isItemInStock($item);
                 @endphp
                 <div class="col-6 col-sm-6 col-md-4 col-lg-4 item">
                   <div class="modern-product-card">
                     <div class="modern-card-media">
                       @if($hasDiscount && $discountPercent > 0)
                         <span class="modern-sale-badge">-{{ $discountPercent }}%</span>
                       @endif

                       <span class="modern-stock-pill {{ $itemInStock ? 'in-stock' : 'out-of-stock' }}">
                         {{ $itemInStock ? 'In Stock' : 'Out of Stock' }}
                       </span>

                       <a href="{{ URL::to('/products') }}/{{ $item->slug }}">
                         <img class="primary-img blur-up lazyload"
                              data-src="{{ asset($item->image) }}"
                              src="{{ asset($item->image) }}"
                              alt="{{ $item->title }}"
                              title="{{ $item->title }}" />

                         @if(!empty($item->hover_image))
                           <img class="hover-img blur-up lazyload"
                                data-src="{{ asset($item->hover_image) }}"
                                src="{{ asset($item->hover_image) }}"
                                alt="{{ $item->title }}"
                                title="{{ $item->title }}" />
                         @endif
                       </a>
                     </div>

                     <div class="modern-card-body">
                       <h4 class="modern-card-title">
                         <a href="{{ URL::to('/products') }}/{{ $item->slug }}">{{ $item->title }}</a>
                       </h4>

                       @if(count($productVars) > 0)
                         <div class="modern-swatches-wrap">
                           @foreach($productVars->take(5) as $vIndex => $var)
                             @php
                                 $varLabel = $var->title ?? $var->name ?? $var->size ?? $var->color ?? $var->value ?? 'Option';
                                 $varColor = $var->color_code ?? $var->hex ?? (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) ($var->color ?? '')) ? $var->color : null);
                                 $varPrice = $var->price ?? $item->price;
                                 $varOldPrice = $var->selling_price ?? $item->selling_price;
                                 $varInStock = $isItemInStock($var);
                             @endphp

                             @if($varColor)
                               <button type="button"
                                       class="modern-color-swatch {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
                                       style="background-color: {{ $varColor }};"
                                       title="{{ $varLabel }} ({{ $varInStock ? 'In Stock' : 'Out of Stock' }})"
                                       data-price="{{ $varPrice }}"
                                       data-old-price="{{ $varOldPrice }}"
                                       data-in-stock="{{ $varInStock ? '1' : '0' }}">
                               </button>
                             @else
                               <button type="button"
                                       class="modern-var-chip {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
                                       title="{{ $varInStock ? 'In Stock' : 'Out of Stock' }}"
                                       data-price="{{ $varPrice }}"
                                       data-old-price="{{ $varOldPrice }}"
                                       data-in-stock="{{ $varInStock ? '1' : '0' }}">
                                 {{ $varLabel }}
                               </button>
                             @endif
                           @endforeach
                         </div>
                       @endif

                       <div class="modern-card-price">
                         @if(!empty($item->selling_price) && $item->selling_price != $item->price)
                           <span class="modern-price-old">{{ $currency }} {{ $item->selling_price }}</span>
                         @endif
                         <span class="modern-price-current">{{ $currency }} {{ $item->price }}</span>
                       </div>

                       <a href="{{ URL::to('/products') }}/{{ $item->slug }}" class="modern-view-more-btn">
                         {{ $itemInStock ? 'View More' : 'View Details (Out of Stock)' }}
                       </a>
                     </div>
                   </div>
                 </div>
               @empty
                 <div class="col-12 py-5 text-center">
                   <h4 class="text-muted">No products found.</h4>
                 </div>
               @endforelse
             </div>

             <!-- Clean Pagination -->
             @if($data instanceof \Illuminate\Pagination\AbstractPaginator && $data->hasPages())
               <div class="col-12 pt-5">
                 <div class="paginate text-center">
                   {{ $data->appends(request()->query())->links('pagination.custom') }}
                 </div>
               </div>
             @endif

             <!-- Related Products / Suggestions Section -->
             @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
               <div class="suggestions-section">
                 <div class="suggestions-header">
                   <h3>Suggested For You</h3>
                   <span class="text-muted small">Related products</span>
                 </div>

                 <div class="row g-4">
                   @foreach ($relatedProducts as $relItem)
                     @php
                         $relDiscount = !empty($relItem->selling_price) && is_numeric($relItem->selling_price) && is_numeric($relItem->price) && $relItem->selling_price > $relItem->price;
                         $relPercent = $relDiscount ? round((($relItem->selling_price - $relItem->price) / $relItem->selling_price) * 100) : 0;
                         $relVars = $relItem->variations ?? ($relItem->variants ?? collect());
                         $relInStock = $isItemInStock($relItem);
                     @endphp
                     <div class="col-6 col-sm-6 col-md-4 col-lg-3 item">
                       <div class="modern-product-card">
                         <div class="modern-card-media">
                           @if($relDiscount && $relPercent > 0)
                             <span class="modern-sale-badge">-{{ $relPercent }}%</span>
                           @endif

                           <span class="modern-stock-pill {{ $relInStock ? 'in-stock' : 'out-of-stock' }}">
                             {{ $relInStock ? 'In Stock' : 'Out of Stock' }}
                           </span>

                           <a href="{{ URL::to('/products') }}/{{ $relItem->slug }}">
                             <img class="primary-img blur-up lazyload"
                                  data-src="{{ asset($relItem->image) }}"
                                  src="{{ asset($relItem->image) }}"
                                  alt="{{ $relItem->title }}"
                                  title="{{ $relItem->title }}" />

                             @if(!empty($relItem->hover_image))
                               <img class="hover-img blur-up lazyload"
                                    data-src="{{ asset($relItem->hover_image) }}"
                                    src="{{ asset($relItem->hover_image) }}"
                                    alt="{{ $relItem->title }}"
                                    title="{{ $relItem->title }}" />
                             @endif
                           </a>
                         </div>

                         <div class="modern-card-body">
                           <h4 class="modern-card-title">
                             <a href="{{ URL::to('/products') }}/{{ $relItem->slug }}">{{ $relItem->title }}</a>
                           </h4>

                           @if(count($relVars) > 0)
                             <div class="modern-swatches-wrap">
                               @foreach($relVars->take(4) as $vIndex => $var)
                                 @php
                                     $varLabel = $var->title ?? $var->name ?? $var->size ?? $var->color ?? $var->value ?? 'Option';
                                     $varColor = $var->color_code ?? $var->hex ?? (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) ($var->color ?? '')) ? $var->color : null);
                                     $varPrice = $var->price ?? $relItem->price;
                                     $varOldPrice = $var->selling_price ?? $relItem->selling_price;
                                     $varInStock = $isItemInStock($var);
                                 @endphp

                                 @if($varColor)
                                   <button type="button"
                                           class="modern-color-swatch {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
                                           style="background-color: {{ $varColor }};"
                                           title="{{ $varLabel }} ({{ $varInStock ? 'In Stock' : 'Out of Stock' }})"
                                           data-price="{{ $varPrice }}"
                                           data-old-price="{{ $varOldPrice }}"
                                           data-in-stock="{{ $varInStock ? '1' : '0' }}">
                                   </button>
                                 @else
                                   <button type="button"
                                           class="modern-var-chip {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
                                           title="{{ $varInStock ? 'In Stock' : 'Out of Stock' }}"
                                           data-price="{{ $varPrice }}"
                                           data-old-price="{{ $varOldPrice }}"
                                           data-in-stock="{{ $varInStock ? '1' : '0' }}">
                                     {{ $varLabel }}
                                   </button>
                                 @endif
                               @endforeach
                             </div>
                           @endif

                           <div class="modern-card-price">
                             @if(!empty($relItem->selling_price) && $relItem->selling_price != $relItem->price)
                               <span class="modern-price-old">{{ $currency }} {{ $relItem->selling_price }}</span>
                             @endif
                             <span class="modern-price-current">{{ $currency }} {{ $relItem->price }}</span>
                           </div>

                           <a href="{{ URL::to('/products') }}/{{ $relItem->slug }}" class="modern-view-more-btn">
                             {{ $relInStock ? 'View More' : 'View Details (Out of Stock)' }}
                           </a>
                         </div>
                       </div>
                     </div>
                   @endforeach
                 </div>
               </div>
             @endif
           </div>

         </div>
       </div>
       <!-- End Main Content -->
     </div>
   </div>
</div>
@endsection

@section('js')
<script>
function redirectTo(selectElement) {
    var selectedValue = selectElement.value;
    if (selectedValue !== "") {
        var url = new URL(window.location.href);
        url.searchParams.set('sort', selectedValue);
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var currency = @json($currency);

    document.querySelectorAll('.modern-product-card').forEach(function (card) {
        var swatches = card.querySelectorAll('.modern-color-swatch, .modern-var-chip');
        var currentPriceEl = card.querySelector('.modern-price-current');
        var oldPriceEl = card.querySelector('.modern-price-old');
        var stockPill = card.querySelector('.modern-stock-pill');
        var viewMoreBtn = card.querySelector('.modern-view-more-btn');

        swatches.forEach(function (swatch) {
            swatch.addEventListener('click', function () {
                swatches.forEach(function (s) { s.classList.remove('active'); });
                swatch.classList.add('active');

                var newPrice = swatch.getAttribute('data-price');
                var newOldPrice = swatch.getAttribute('data-old-price');
                var inStock = swatch.getAttribute('data-in-stock') === '1';

                if (currentPriceEl && newPrice) {
                    currentPriceEl.textContent = currency + ' ' + newPrice;
                }
                if (oldPriceEl && newOldPrice && parseFloat(newOldPrice) > parseFloat(newPrice)) {
                    oldPriceEl.textContent = currency + ' ' + newOldPrice;
                    oldPriceEl.style.display = 'inline';
                } else if (oldPriceEl) {
                    oldPriceEl.style.display = 'none';
                }

                if (stockPill) {
                    stockPill.textContent = inStock ? 'In Stock' : 'Out of Stock';
                    stockPill.classList.toggle('in-stock', inStock);
                    stockPill.classList.toggle('out-of-stock', !inStock);
                }

                if (viewMoreBtn) {
                    viewMoreBtn.textContent = inStock ? 'View More' : 'View Details (Out of Stock)';
                }
            });
        });
    });
});
</script>
@endsection