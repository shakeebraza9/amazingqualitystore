@extends('theme.layout')

@php
    $gallery = $product->images ? explode(',', $product->images) : [];
    $themeBg = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#111827';
    $themeText = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';
    $currency = $_s['site_currency'] ?? 'PKR';

    // ===== PRICE + DISCOUNT =====
    $discount = isset($discount) ? (float) $discount : 0;
    $originalPrice = isset($originalPrice) ? (float) $originalPrice : (float) $product->price;
    $fmt = function ($v) { $v = (float) $v; return number_format($v, $v == floor($v) ? 0 : 2); };
    $hasDiscount = $discount > 0 && $originalPrice > (float) $product->price;
    $strikePrice = null;
    if ($hasDiscount) { $strikePrice = $originalPrice; }
    elseif ($product->selling_price && (float) $product->selling_price > (float) $product->price) { $strikePrice = (float) $product->selling_price; }
    $savePct = ($strikePrice && $product->price > 0) ? round((1 - ((float) $product->price / $strikePrice)) * 100) : 0;
    $saveAmt = $strikePrice ? ($strikePrice - (float) $product->price) : 0;

    // ===== MEASUREMENT - IS PRODUCT KE APNE FIELDS SE - ADMIN SE AAYEGA =====
    $mEnabled = !empty($product->measure_enabled);
    $mType = strtolower($product->measure_type ?? 'shoes');
    $mTitle = $product->measure_title ?: ($mType == 'cloth' ? 'Size & Measurement Guide' : ($mType == 'perfume' ? 'Size & Measurement Guide' : 'Shoe Size & Measurement Guide'));
    $mText = $product->measure_text ?: 'Place your foot on a paper, mark the heel and the longest toe. Measure the distance in CM. Match your foot length with the chart below. If you are between two sizes, choose the larger size.';
    $mImage = $product->measure_image ?? null;
    $mUnit = strtoupper($product->measure_unit ?? 'CM');

    $mChart = [];
    if(!empty($product->measure_data)){
        $mChart = is_array($product->measure_data) ? $product->measure_data : (json_decode($product->measure_data, true) ?: []);
    }
    // Agar chart khali ha to default shoes chart - taake purane product khali na lagen
    if(empty($mChart)){
        $mChart = [
            ['uk'=>4,'eu'=>37,'us'=>5,'cm'=>22.5], ['uk'=>5,'eu'=>38,'us'=>6,'cm'=>23.5],
            ['uk'=>6,'eu'=>39,'us'=>7,'cm'=>24.5], ['uk'=>7,'eu'=>40,'us'=>8,'cm'=>25.5],
            ['uk'=>8,'eu'=>41,'us'=>9,'cm'=>26.5], ['uk'=>9,'eu'=>43,'us'=>10,'cm'=>27.5],
            ['uk'=>10,'eu'=>44,'us'=>11,'cm'=>28.5], ['uk'=>11,'eu'=>46,'us'=>12,'cm'=>29.5],
        ];
    }
    $hasMeasure = $mEnabled && ($mImage || $mText || $mTitle || count($mChart));
    // Table headers - Type ke hisab se
    if($mType == 'cloth'){ $col1='Size'; $col2='Chest'; $col3='Length'; $col4='Value'; $typeLabel='👕 Cloth Size Guide'; $typeEmoji='👕'; }
    elseif($mType == 'perfume'){ $col1='Size'; $col2='Volume'; $col3='Type'; $col4='Value'; $typeLabel='🌸 Perfume Guide'; $typeEmoji='🌸'; }
    elseif($mType == 'general'){ $col1='Col 1'; $col2='Col 2'; $col3='Col 3'; $col4='Value'; $typeLabel='📦 Measurement Guide'; $typeEmoji='📦'; }
    else{ $col1='UK'; $col2='EU'; $col3='US'; $col4='Foot (CM)'; $typeLabel='👟 Size Guide'; $typeEmoji='👟'; }

    $measureTitle = $mTitle;
    $measureText = $mText;
    $measureImage = $mImage;
    $chart = $mChart;
    $cmList = array_map(fn($r) => (float) ($r['cm'] ?? 0), $chart);
    $cmList = array_filter($cmList, fn($v)=> $v>0);
    $minCm = !empty($product->measure_min) ? (float)$product->measure_min : (count($cmList) ? floor(min($cmList)) : 22.5);
    $maxCm = !empty($product->measure_max) ? (float)$product->measure_max : (count($cmList) ? ceil(max($cmList)) : 29.5);
    $first = reset($chart); $last = end($chart);

    // ===== REVIEWS - DB SE =====
    $reviews = collect([]);
    try{
        if(\Illuminate\Support\Facades\Schema::hasTable('reviews')){
            $reviews = \App\Models\Review::where(function($q) use ($product){
                $q->where('product_id', $product->id)->orWhere('ad_id', $product->id);
            })->where('status', '!=', 'rejected')->latest()->get();
        }
    }catch(\Exception $e){
        try{ $reviews = \App\Models\Review::where('product_id', $product->id)->latest()->get(); }catch(\Exception $e2){ $reviews = collect([]); }
    }
    if($reviews->isEmpty()){
        try{ $reviews = \App\Models\Review::where('ad_id', $product->id)->latest()->get(); }catch(\Exception $e){}
    }
    $totalReviews = $reviews->count();
    $avgRating = $totalReviews ? round($reviews->avg('rating'), 1) : 0;
    $isLoggedIn = auth()->check();
    $loginUrl = route('login');
@endphp

@section('metatags')
    <title>{{ $product->title }}</title>
    <meta name="description" content="{{ $product->meta_description }}">
    <meta name="keywords" content="{{ $product->meta_keywords }}">
@endsection

@section('css')
<style>
    :root { --pdp-primary-bg: {{ $themeBg }}; --pdp-primary-text: {{ $themeText }}; --pdp-ink: #14171f; --pdp-muted: #6b7280; --pdp-line: #e8eaf0; --pdp-soft: #f6f7fa; --pdp-sale: #d6336c; --pdp-ease: cubic-bezier(.22,.9,.3,1); }
    .product-info p span { padding-left: 0 !important; }
    @keyframes pdpRise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    .pdp-meta-card > * { animation: pdpRise .6s var(--pdp-ease) both; }
    .pdp-meta-card > *:nth-child(1) { animation-delay: .05s; } .pdp-meta-card > *:nth-child(2) { animation-delay: .11s; } .pdp-meta-card > *:nth-child(3) { animation-delay: .17s; } .pdp-meta-card > *:nth-child(4) { animation-delay: .23s; } .pdp-meta-card > *:nth-child(5) { animation-delay: .29s; } .pdp-meta-card > *:nth-child(n+6) { animation-delay: .35s; }
    .pdp-meta-card { background: #fff; border: 1px solid var(--pdp-line); border-radius: 22px; padding: 28px; box-shadow: 0 18px 44px -22px rgba(15,23,42,.25); }
    .product-single__title { font-size: 28px; line-height: 1.25; font-weight: 800; color: var(--pdp-ink); margin: 0 0 12px; letter-spacing: -.01em; }
    .pdp-rating-row { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; } .pdp-rating-row .stars { color: var(--pdp-primary-bg); font-size: 16px; letter-spacing: 1px; } .pdp-rating-row a { color: var(--pdp-primary-bg); font-size: 13px; font-weight: 700; text-decoration: none; }
    .karachi-banner { display: flex; align-items: center; gap: 12px; background: var(--pdp-soft); border: 1px solid var(--pdp-line); border-left: 4px solid var(--pdp-primary-bg); border-radius: 12px; padding: 12px 14px; margin-bottom: 16px; }
    .karachi-banner .k-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--pdp-primary-bg); color: var(--pdp-primary-text); display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .karachi-banner b { color: var(--pdp-ink); font-size: 14px; display: block; } .karachi-banner span { color: var(--pdp-muted); font-size: 12.5px; line-height: 1.5; }
    .pdp-price-box { position: relative; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 16px 18px; background: linear-gradient(135deg, var(--pdp-soft), #fff); border-radius: 16px; border: 1px solid var(--pdp-line); margin-bottom: 16px; overflow: hidden; }
    .pdp-price-box .r-price { font-size: 28px; font-weight: 900; color: var(--pdp-primary-bg); letter-spacing: -.01em; display: inline-block; }
    .pdp-price-box .old-price { font-size: 15px !important; color: #9ca3af; text-decoration: line-through; margin-right: 10px; }
    .pdp-price-box .r-price.pop { animation: pdpPop .45s var(--pdp-ease); } @keyframes pdpPop { 0% { transform: scale(.88); opacity: .3; } 60% { transform: scale(1.06); } 100% { transform: scale(1); opacity: 1; } }
    .pdp-off-badge { background: var(--pdp-sale); color: #fff; font-size: 12px; font-weight: 800; padding: 5px 11px; border-radius: 999px; white-space: nowrap; }
    .pdp-save-note { width: 100%; font-size: 12.5px; color: #15803d; font-weight: 700; margin-top: -4px; }
    .pdp-price-box.has-sale::after { content: ""; position: absolute; top: 0; left: -60%; width: 40%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.7), transparent); transform: skewX(-18deg); animation: pdpShine 1.4s .6s ease-out 1 both; pointer-events: none; } @keyframes pdpShine { to { left: 130%; } }
    .pdp-info-bar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 11px 14px; border-radius: 12px; background: var(--pdp-soft); border: 1px solid var(--pdp-line); margin-bottom: 16px; font-size: 13px; } .pdp-info-bar p { margin: 0; font-weight: 600; color: #374151; }
    .pdp-swatch-group { background: #fff; border: 1px solid var(--pdp-line); border-radius: 16px; padding: 14px; margin-bottom: 14px; } .pdp-swatch-label { display: block; font-size: 13px; font-weight: 700; color: var(--pdp-ink); margin-bottom: 10px; } .pdp-swatch-options { display: flex; flex-wrap: wrap; gap: 8px; } .pdp-swatch-options .swatch-element { margin: 0 !important; } .pdp-swatch-options .swatchLbl { border-radius: 999px !important; padding: 7px 16px !important; min-width: 46px; height: auto !important; line-height: 1.3 !important; font-size: 12.5px !important; font-weight: 700 !important; border: 1.5px solid #d9dce3 !important; background: #fff !important; color: #374151 !important; transition: transform .18s var(--pdp-ease), background-color .2s, color .2s, border-color .2s, box-shadow .2s; cursor: pointer; } .pdp-swatch-options .swatchLbl:hover { transform: translateY(-2px); border-color: var(--pdp-primary-bg) !important; } .pdp-swatch-options .swatchLbl:active { transform: scale(.94); } .pdp-swatch-options .swatchInput:checked + .swatchLbl { background-color: var(--pdp-primary-bg) !important; border-color: var(--pdp-primary-bg) !important; color: var(--pdp-primary-text) !important; box-shadow: 0 8px 18px -6px rgba(15,23,42,.45); transform: translateY(-1px); }
    .measure-link-btn { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: #fff; border: 1px dashed #c8ccd6; border-radius: 14px; padding: 13px 15px; text-decoration: none; color: var(--pdp-ink); margin-bottom: 16px; transition: border-color .2s, transform .2s var(--pdp-ease), box-shadow .2s; } .measure-link-btn:hover { border-color: var(--pdp-primary-bg); color: var(--pdp-ink); transform: translateY(-2px); box-shadow: 0 10px 24px -14px rgba(15,23,42,.4); } .measure-link-btn .go { background: var(--pdp-primary-bg); color: var(--pdp-primary-text); border-radius: 999px; padding: 6px 14px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .pdp-action-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 18px; } .pdp-action-row .product-form__item--quantity { margin: 0 !important; } .pdp-action-row .qtyField { border-radius: 12px; overflow: hidden; border: 1.5px solid #d9dce3; background: #fff; } .pdp-action-row .product-form__item--submit { flex: 1; min-width: 180px; margin: 0 !important; }
    .pdp-add-btn { position: relative; overflow: hidden; width: 100%; border-radius: 13px !important; padding: 14px 24px !important; font-size: 14.5px !important; font-weight: 800 !important; letter-spacing: .01em; background-color: var(--pdp-primary-bg) !important; border: 1px solid var(--pdp-primary-bg) !important; color: var(--pdp-primary-text) !important; transition: transform .2s var(--pdp-ease), box-shadow .2s; } .pdp-add-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 14px 28px -12px rgba(15,23,42,.55); } .pdp-add-btn:active:not(:disabled) { transform: scale(.98); } .pdp-add-btn:disabled { opacity: .55; cursor: not-allowed; } .pdp-add-btn .ripple { position: absolute; border-radius: 50%; background: rgba(255,255,255,.35); transform: scale(0); animation: pdpRipple .6s ease-out forwards; pointer-events: none; } @keyframes pdpRipple { to { transform: scale(4); opacity: 0; } }
    .loader { border: 3px solid rgba(255,255,255,.35); border-top: 3px solid var(--pdp-primary-text); border-radius: 50%; width: 18px; height: 18px; animation: spin .8s linear infinite; display: inline-block; vertical-align: middle; margin-left: 8px; } @keyframes spin { to { transform: rotate(360deg); } }
    .shoe-measure-sec { margin-top: 40px; background: #fff; border: 1px solid var(--pdp-line); border-radius: 24px; padding: 30px; box-shadow: 0 18px 44px -26px rgba(15,23,42,.3); scroll-margin-top: 80px; } .shoe-measure-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; } .shoe-measure-tag { background: var(--pdp-primary-bg); color: var(--pdp-primary-text); font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 999px; display: inline-block; } .shoe-measure-head h2 { font-size: 26px; font-weight: 800; margin: 10px 0 6px; color: var(--pdp-ink); letter-spacing: -.01em; } .shoe-measure-head p { font-size: 13.5px; color: var(--pdp-muted); margin: 0; line-height: 1.65; max-width: 540px; } .shoe-measure-badge { background: var(--pdp-soft); border: 1px solid var(--pdp-line); border-radius: 16px; padding: 12px 20px; text-align: center; flex-shrink: 0; } .shoe-measure-badge b { display: block; font-size: 19px; color: var(--pdp-primary-bg); } .shoe-measure-badge span { font-size: 12px; color: #888; } .shoe-measure-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 24px; align-items: start; } .measure-img-wrap { border-radius: 16px; overflow: hidden; border: 1px solid var(--pdp-line); margin-bottom: 14px; background: var(--pdp-soft); } .measure-img-wrap img { width: 100%; height: auto; display: block; transition: transform .6s var(--pdp-ease); } .measure-img-wrap:hover img { transform: scale(1.03); } .measure-note-box { background: var(--pdp-soft); border: 1px solid var(--pdp-line); border-radius: 14px; padding: 15px; } .measure-note-box b { font-size: 13px; } .measure-note-box p { font-size: 13px; color: #555; line-height: 1.75; margin: 6px 0 0; } .measure-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; } .measure-steps div { background: var(--pdp-soft); border: 1px solid var(--pdp-line); border-radius: 12px; padding: 11px 10px; text-align: center; font-size: 11.5px; line-height: 1.5; color: #444; } .measure-steps b { display: block; color: var(--pdp-primary-bg); font-size: 13px; margin-bottom: 3px; } .shoe-measure-right h4 { font-size: 14px; font-weight: 800; margin: 0 0 10px; color: var(--pdp-ink); } .measure-scale { display: flex; align-items: center; gap: 8px; } .scale-bar { flex: 1; height: 10px; background: #eef1f5; border-radius: 999px; position: relative; overflow: hidden; } .scale-fill { position: absolute; inset: 0 auto 0 0; width: 0; background: var(--pdp-primary-bg); border-radius: 999px; transition: width .7s var(--pdp-ease); } .scale-mark { font-size: 11px; font-weight: 700; color: var(--pdp-muted); white-space: nowrap; } .measure-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 12.5px; border: 1px solid var(--pdp-line); border-radius: 14px; overflow: hidden; } .measure-table th { background: var(--pdp-soft); text-align: left; padding: 10px; font-size: 11px; color: var(--pdp-muted); border-bottom: 1px solid var(--pdp-line); font-weight: 700; } .measure-table td { padding: 10px; border-bottom: 1px solid #f1f2f6; color: #374151; font-weight: 600; transition: background-color .25s, color .25s; } .measure-table tr { cursor: pointer; } .measure-table tr:hover td { background: var(--pdp-soft); } .measure-table tr:last-child td { border-bottom: 0; } .measure-table tr.active-row td { background: var(--pdp-primary-bg); color: var(--pdp-primary-text); } .measure-tip { font-size: 12px; color: #888; line-height: 1.65; margin: 12px 0 0; }
    .review-sec { margin-top: 40px; scroll-margin-top: 80px; } .review-sec h2 { font-size: 24px; font-weight: 800; margin-bottom: 16px; color: var(--pdp-ink); } .review-summary { background: #fff; border: 1px solid var(--pdp-line); border-radius: 20px; padding: 24px; display: grid; grid-template-columns: 180px 1fr; gap: 24px; margin-bottom: 16px; } .review-big { font-size: 50px; font-weight: 900; line-height: 1; text-align: center; } .review-big small { display: block; font-size: 12px; color: #888; font-weight: 600; margin-top: 6px; } .review-stars { color: var(--pdp-primary-bg); font-size: 18px; letter-spacing: 2px; text-align: center; } .bar-row { display: flex; align-items: center; gap: 10px; font-size: 12px; color: #666; margin: 7px 0; } .bar-row .bar { flex: 1; height: 8px; background: #eef1f5; border-radius: 999px; overflow: hidden; } .bar-row .bar i { display: block; height: 100%; width: 0; background: var(--pdp-primary-bg); border-radius: 999px; transition: width .9s var(--pdp-ease); } .review-summary.in .bar-row .bar i { width: var(--w); } .review-card { background: #fff; border: 1px solid var(--pdp-line); border-radius: 18px; padding: 18px; margin-bottom: 12px; transition: transform .25s var(--pdp-ease), box-shadow .25s; } .review-card:hover { transform: translateY(-2px); box-shadow: 0 14px 30px -20px rgba(15,23,42,.4); } .review-head { display: flex; gap: 12px; align-items: center; } .review-ava { width: 44px; height: 44px; border-radius: 50%; background: var(--pdp-primary-bg); color: var(--pdp-primary-text); display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; } .review-badge { font-size: 11px; background: #f3f4f6; border: 1px solid #e5e7eb; color: var(--pdp-ink); padding: 3px 9px; border-radius: 999px; font-weight: 700; } .review-form { background: #fff; border: 1px solid var(--pdp-line); border-radius: 18px; padding: 22px; margin-top: 16px; } .review-form input, .review-form textarea { width: 100%; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 12px 14px; font-size: 14px; outline: none; margin-bottom: 10px; transition: border-color .2s, box-shadow .2s; } .review-form input:focus, .review-form textarea:focus { border-color: var(--pdp-primary-bg); box-shadow: 0 0 0 4px rgba(17,24,39,.07); } .star-input { font-size: 32px; cursor: pointer; letter-spacing: 4px; color: #e5e7eb; } .star-input span { display: inline-block; transition: transform .15s var(--pdp-ease), color .15s; } .star-input span:hover { transform: scale(1.25) rotate(-6deg); } .star-input span.active { color: var(--pdp-primary-bg); } .btn-submit-review { background: var(--pdp-primary-bg); color: var(--pdp-primary-text); border: 0; border-radius: 999px; padding: 13px 28px; font-weight: 800; cursor: pointer; transition: transform .2s var(--pdp-ease), box-shadow .2s; } .btn-submit-review:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -12px rgba(15,23,42,.6); } .login-to-review { background: #fff; border: 1px dashed #d5d9e0; border-radius: 18px; padding: 22px; margin-top: 16px; text-align: center; } .login-to-review p { font-size: 13.5px; color: #666; margin: 0 0 12px; } .login-to-review a { display: inline-block; background: var(--pdp-primary-bg); color: var(--pdp-primary-text); text-decoration: none; border-radius: 999px; padding: 11px 26px; font-weight: 800; font-size: 13px; }
    .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s var(--pdp-ease), transform .6s var(--pdp-ease); } .reveal.in { opacity: 1; transform: none; }
    .khi-modal-bg { position: fixed; inset: 0; background: rgba(10,12,18,.55); backdrop-filter: blur(3px); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 16px; opacity: 0; visibility: hidden; transition: opacity .25s, visibility .25s; } .khi-modal-bg.open { opacity: 1; visibility: visible; } .khi-modal { background: #fff; border-radius: 24px; max-width: 440px; width: 100%; padding: 30px 26px; text-align: center; transform: translateY(24px) scale(.94); transition: transform .35s cubic-bezier(.34,1.4,.5,1); } .khi-modal-bg.open .khi-modal { transform: none; } .khi-modal .khi-big { width: 74px; height: 74px; border-radius: 50%; background: var(--pdp-soft); display: flex; align-items: center; justify-content: center; font-size: 34px; margin: 0 auto 14px; } .khi-modal h3 { font-size: 21px; font-weight: 800; margin: 0 0 8px; } .khi-modal p { font-size: 13.5px; color: #666; line-height: 1.7; margin: 0 0 20px; } .khi-modal p b { color: var(--pdp-primary-bg); } .khi-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; } .khi-btns button { border-radius: 999px; padding: 13px; font-weight: 800; cursor: pointer; border: 0; font-size: 14px; transition: transform .15s; } .khi-btns button:active { transform: scale(.96); } .khi-cancel { background: #f1f5f9; color: #111; } .khi-confirm { background: var(--pdp-primary-bg); color: var(--pdp-primary-text); }
    .pdp-meta-card button:focus-visible, .pdp-meta-card a:focus-visible, .swatchInput:focus-visible + .swatchLbl { outline: 3px solid rgba(59,130,246,.55); outline-offset: 2px; }
    @media (max-width: 768px) { .review-summary, .shoe-measure-grid { grid-template-columns: 1fr; } .measure-steps { grid-template-columns: 1fr; } .shoe-measure-sec { padding: 18px; } .pdp-meta-card { padding: 20px; } .product-single__title { font-size: 23px; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } .reveal { opacity: 1; transform: none; } .bar-row .bar i { width: var(--w) !important; } }
</style>
@endsection

@section('content')
<div id="page-content" class="template-product">
  @include('theme.product.breadcrums')
  <div class="container py-3">
    <div id="ProductSection-product-template" class="product-template__container prstyle2">
      <div class="product-single product-single-1">
        <div class="row g-4 align-items-start">
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="product-details-img product-single__photos bottom">
              <div class="zoompro-wrap product-zoom-right pl-20">
                <div class="zoompro-span">
                  @if(count($gallery) > 0)
                    <img class="blur-up lazyload zoompro" data-zoom-image="{{ asset($gallery[0]) }}" src="{{ asset($gallery[0]) }}" alt="{{ $product->title }}" />
                  @endif
                </div>
                <div class="product-buttons"><a href="#" class="btn prlightbox" data-bs-toggle="tooltip" data-bs-placement="left" title="Zoom Image"><i class="icon an an-expand-arrows-alt" aria-hidden="true"></i></a></div>
              </div>
              <div class="product-thumb product-thumb-1"><div id="gallery" class="product-dec-slider-1 product-tab-left">
                  @foreach ($gallery as $img)
                    <a data-image="{{ asset($img) }}" data-zoom-image="{{ asset($img) }}" class="slick-slide slick-cloned active" data-slick-index="-4" aria-hidden="true" tabindex="-1"><img class="blur-up lazyload" src="{{ asset($img) }}" alt="{{ $product->title }}" /></a>
                  @endforeach
              </div></div>
              <div class="lightboximages">@foreach ($gallery as $img)<a href="{{ asset($img) }}" data-size="1462x2048"></a>@endforeach</div>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="product-single__meta pdp-meta-card">
              <h1 class="product-single__title">{{ $product->title }}</h1>
              @if($totalReviews > 0)
              <div class="pdp-rating-row"><span class="stars">{{ str_repeat('★', round($avgRating)) }}{{ str_repeat('☆', 5 - round($avgRating)) }}</span><b>{{ $avgRating }}</b><a href="#reviews">({{ $totalReviews }} reviews) - See reviews ↓</a></div>
              @else <div></div> @endif
              <div class="karachi-banner"><div class="k-icon">📍</div><div><b>Only Available in Karachi</b><span>This product is currently delivered only within Karachi. Same-day delivery available.</span></div></div>
              <div class="product-single__price product-single__price-product-template pdp-price-box {{ $savePct > 0 ? 'has-sale' : '' }}" id="priceBox">
                <span class="product-price__price product-price__price-product-template product-price__sale product-price__sale--single"><span id="ProductPrice-product-template"><span class="money"><span class="old-price" id="oldPrice" @if(!$strikePrice) style="display:none" @endif>{{ $currency }} {{ $strikePrice ? $fmt($strikePrice) : '' }}</span><span class="r-price">{{ $currency }} {{ $fmt($product->price) }}</span></span></span></span>
                <span class="pdp-off-badge" id="offBadge" @if($savePct <= 0) style="display:none" @endif>{{ $savePct }}% OFF</span>
                <span class="pdp-save-note" id="saveNote" @if($saveAmt <= 0) style="display:none" @endif>You save {{ $currency }} {{ $fmt($saveAmt) }}</span>
              </div>
              <div class="product-single__description rte"><p class="mb-3 text-muted">{{ $product->short_des }}</p></div>
              <div class="product-info pdp-info-bar"><p class="product-stock">Availability: <span class="instock badge rounded-pill bg-success-subtle text-success px-3 py-1">In Stock</span><span class="outstock hide">Unavailable</span></p><p class="product-sku">SKU: <span class="variant-sku">-</span></p></div>
              <div class="product-description mb-3">{!! $product->description !!}</div>
              <form method="post" action="{{ URL::to('/cart/add_to_cart') }}" id="product_form_10508262282" accept-charset="UTF-8" class="product-form product-form-product-template product-form-border hidedropdown" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="product_id" value="{{ Crypt::encryptString($product->id) }}" /><input type="hidden" name="sku" /><input type="hidden" name="price" />
                @foreach ($attributes as $key => $attribute)
                  @php $rowKey = 0; @endphp
                  <div class="swatch clearfix swatch-1 option2 w-100 pdp-swatch-group" data-option-index="1">
                    <div class="product-form__item" data-attribute-id="{{ $attribute['id'] }}">
                      <label class="pdp-swatch-label">{{ $attribute['title'] }}:</label>
                      <div class="pdp-swatch-options">
                        @foreach ($values as $value)
                          @if($value['attribute_id'] == $attribute['id'])
                            <div data-value="{{ $value['id'] }}" class="swatch-element {{ $value['title'] }} available">
                              <input class="variation_change swatchInput" @if($rowKey == 0) checked @endif id="variation_id-{{ $value['id'] }}" type="radio" name="attr[{{ $attribute['id'] }}]" value="{{ $value['id'] }}" />
                              <label class="swatchLbl medium" for="variation_id-{{ $value['id'] }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $value['title'] }}">{{ $value['title'] }}</label>
                            </div>
                            @php $rowKey += 1; @endphp
                          @endif
                        @endforeach
                      </div>
                    </div>
                  </div>
                @endforeach
                @if($hasMeasure)
                <a href="#shoe-measure-section" class="measure-link-btn"><span style="display:flex;align-items:center;gap:10px"><span style="font-size:20px">{{ $typeEmoji }}</span><span><b style="font-size:14px;display:block">{{ $measureTitle }}</b><span style="font-size:12px;color:#888">Not sure about your size? Check measurement in {{ $mUnit }}</span></span></span><span class="go">View chart ↓</span></a>
                @endif
                <div class="product-action clearfix pdp-action-row">
                  <div class="product-form__item--quantity"><div class="wrapQtyBtn"><div class="qtyField"><a class="qtyBtn minus" href="javascript:void(0);"><i class="icon an an-minus" aria-hidden="true"></i></a><input type="text" name="quantity" value="1" class="variation_change product-form__input qty" /><a class="qtyBtn plus" href="javascript:void(0);"><i class="icon an an-plus" aria-hidden="true"></i></a></div></div></div>
                  <div class="product-form__item--submit"><button id="addToCartButton" name="cart-type" type="button" value="cart" class="btn product-form__cart-submit pdp-add-btn"><span class="cart_text">Add to cart</span><span class="loader" style="display: none;"></span></button></div>
                  <div class="payment-button" data-shopify="payment-button"></div>
                </div>
              </form>
              <div class="mt-4">@include('theme.product.featuresBox')</div>
            </div>
          </div>
        </div>
      </div>

      {{-- ===== MEASUREMENT: AB IS PRODUCT KA APNA - ADMIN SE ===== --}}
      @if($hasMeasure)
      <div id="shoe-measure-section" class="shoe-measure-sec reveal" data-min="{{ $minCm }}" data-max="{{ $maxCm }}">
        <div class="shoe-measure-head">
          <div><span class="shoe-measure-tag">{{ $typeLabel }}</span><h2>{{ $measureTitle }}</h2><p>Measure in {{ $mUnit }} and find your perfect size.</p></div>
          <div class="shoe-measure-badge"><b>{{ $minCm }} - {{ $maxCm }} {{ $mUnit }}</b><span>{{ $col1 }} {{ $first['uk'] ?? '' }} to {{ $col1 }} {{ $last['uk'] ?? '' }}</span></div>
        </div>
        <div class="shoe-measure-grid">
          <div class="shoe-measure-left">
            @if($measureImage)
            <div class="measure-img-wrap"><img src="{{ asset($measureImage) }}" alt="{{ $measureTitle }}" loading="lazy" onerror="this.closest('.measure-img-wrap').style.display='none'"></div>
            @endif
            <div class="measure-note-box"><b>📝 How to measure</b><p>{{ $measureText }}</p></div>
            <div class="measure-steps"><div><b>1. Trace</b><span>Mark heel & longest point</span></div><div><b>2. Measure</b><span>Measure in {{ $mUnit }} with a ruler</span></div><div><b>3. Match</b><span>Match with chart, between sizes pick larger</span></div></div>
          </div>
          <div class="shoe-measure-right">
            <h4>Measurement scale</h4>
            <div class="measure-scale"><span class="scale-mark">{{ $minCm }} {{ $mUnit }}</span><div class="scale-bar"><div class="scale-fill" id="scaleFill"></div></div><span class="scale-mark">{{ $maxCm }} {{ $mUnit }}</span></div>
            <div style="display:flex;justify-content:space-between;font-size:11px;color:#888;margin:6px 0 14px"><span>{{ $col1 }} {{ $first['uk'] ?? '' }} • {{ $col2 }} {{ $first['eu'] ?? '' }}</span><span id="scaleSelectedLabel2" style="font-weight:800;color:var(--pdp-primary-bg)">Select your size above</span><span>{{ $col1 }} {{ $last['uk'] ?? '' }} • {{ $col2 }} {{ $last['eu'] ?? '' }}</span></div>
            <h4 style="margin-top:18px">Size chart</h4>
            <table class="measure-table"><thead><tr><th>{{ $col1 }}</th><th>{{ $col2 }}</th><th>{{ $col3 }}</th><th>{{ $col4 }}</th><th>Inch</th></tr></thead><tbody>
                @foreach($chart as $row)
                  @php $cm = (float) ($row['cm'] ?? 0); @endphp
                  <tr data-uk="{{ $row['uk'] ?? '' }}" data-eu="{{ $row['eu'] ?? '' }}" data-cm="{{ $cm }}">
                    <td><b>{{ $row['uk'] ?? '-' }}</b></td><td>{{ $row['eu'] ?? '-' }}</td><td>{{ $row['us'] ?? '-' }}</td><td>{{ $cm }} {{ $mUnit }}</td><td>{{ $cm ? number_format($cm / 2.54, 1).'"' : '-' }}</td>
                  </tr>
                @endforeach
            </tbody></table>
            <p class="measure-tip">💡 <b style="color:#111">Tip:</b> Measure in the evening, wear the socks you plan to wear.</p>
          </div>
        </div>
      </div>
      @endif

      {{-- ===== REVIEWS ===== --}}
      <div class="review-sec reveal" id="reviews">
        <h2>Customer Reviews @if($totalReviews > 0) ({{ $totalReviews }}) @endif</h2>
        @if($totalReviews > 0)
        <div class="review-summary" id="reviewSummary"><div><div class="review-big">{{ $avgRating }}<small>out of 5</small></div><div class="review-stars">{{ str_repeat('★', round($avgRating)) }}{{ str_repeat('☆', 5 - round($avgRating)) }}</div><div style="text-align:center;font-size:12px;color:#888;margin-top:6px">Based on {{ $totalReviews }} reviews</div></div><div>
            @for($s = 5; $s >= 1; $s--) @php $pct = round($reviews->where('rating', $s)->count() / $totalReviews * 100); @endphp
              <div class="bar-row"><span style="width:28px">{{ $s }} ★</span><div class="bar"><i style="--w:{{ $pct }}%"></i></div><span style="width:36px;text-align:right">{{ $pct }}%</span></div>
            @endfor
        </div></div>
        @foreach($reviews as $rv)
          @php $rvName = $rv->user->name ?? $rv->name ?? $rv->customer_name ?? 'Customer'; $rvText = $rv->comment ?? $rv->review ?? $rv->message ?? $rv->description ?? ''; $rvVar = $rv->variation ?? $rv->size ?? $rv->variant ?? ''; $rvDate = $rv->created_at ? \Carbon\Carbon::parse($rv->created_at)->format('d M Y') : ''; @endphp
          <div class="review-card"><div class="review-head"><div class="review-ava">{{ strtoupper(mb_substr($rvName, 0, 1)) }}</div><div style="flex:1"><b>{{ $rvName }}</b> @if($rvVar)<span class="review-badge">Bought: {{ $rvVar }}</span>@endif<div style="font-size:12px;color:#888">{{ $rvDate }} @if($rvDate) • @endif Verified Purchase ✓</div></div><span style="color:var(--pdp-primary-bg);font-size:15px;letter-spacing:1px">{{ str_repeat('★', (int)($rv->rating ?? 5)) }}{{ str_repeat('☆', 5 - (int)($rv->rating ?? 5)) }}</span></div>@if($rvText)<p style="font-size:14.5px;line-height:1.7;color:#444;margin:12px 0 0">{{ $rvText }}</p>@endif</div>
        @endforeach
        @else <p style="font-size:13.5px;color:#888;margin:0 0 4px">No reviews yet for this product. Be the first to share your experience.</p> @endif
        @if($isLoggedIn)
        <form class="review-form" method="POST" action="{{ url('/product/review/store') }}" id="reviewForm">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="rating" id="reviewRatingInput" value="5"><h3 style="margin:0 0 4px;font-size:17px;font-weight:800">✍ Write a review</h3><p style="font-size:13px;color:#888;margin:0 0 14px">Logged in as <b>{{ auth()->user()->name }}</b></p><div style="margin-bottom:10px"><span style="font-size:12px;font-weight:800">Your rating</span><div class="star-input" id="starInput"><span data-v="1">★</span><span data-v="2">★</span><span data-v="3">★</span><span data-v="4">★</span><span data-v="5">★</span></div></div><input type="text" name="variation" placeholder="Which size did you buy? e.g. UK 7"><textarea name="comment" rows="3" placeholder="How was the fit, quality, comfort and delivery?" required></textarea><button type="submit" class="btn-submit-review">Submit review</button>@if(session('success'))<span style="font-size:13px;color:#16a34a;font-weight:700;margin-left:10px">{{ session('success') }}</span>@endif</form>
        @else <div class="login-to-review"><p>🔒 Log in to write a review.</p><a href="{{ $loginUrl }}?redirect={{ urlencode(url()->current() . '#reviews') }}">Log in to review</a></div> @endif
      </div>
    </div>
  </div>
  @include('theme.product.releated')
</div>
<div class="khi-modal-bg" id="karachiModal" onclick="if(event.target===this) closeKarachiModal()"><div class="khi-modal" role="dialog" aria-modal="true" aria-labelledby="khiTitle"><div class="khi-big">📍</div><h3 id="khiTitle">Only Available in Karachi</h3><p>This product is currently <b>only delivered within Karachi.</b><br>Same-day delivery available in Karachi.<br>Are you located in Karachi?</p><div class="khi-btns"><button type="button" class="khi-cancel" onclick="closeKarachiModal()">No, cancel</button><button type="button" class="khi-confirm" onclick="confirmKarachiAndAdd()">Yes, I'm in Karachi</button></div></div></div>
@endsection

@section('js')
<script>
    const variations = @json($variations);
    const currencySymbol = @json($currency);
    const DISCOUNT = {{ $discount }};
    let karachiConfirmed = false; let curRating = 5;
    function fmtMoney(v){ v = Number(v); return v.toLocaleString('en-US', { minimumFractionDigits: (v % 1 === 0 ? 0 : 2), maximumFractionDigits: 2 }); }
    $(".qtyBtn").on("click", function () { var qtyField = $(this).parent(".qtyField"); var oldValue = $(qtyField).find(".qty").val(); var newVal = 1; if ($(this).is(".plus")) { newVal = parseInt(oldValue) + 1; } else if (oldValue > 1) { newVal = parseInt(oldValue) - 1; } $(qtyField).find(".qty").val(newVal); $(qtyField).find(".qty").trigger('change'); });
    function highlightMeasure(){ const $sec = $('.shoe-measure-sec'); if(!$sec.length) return; const selected = $('.swatchInput:checked').closest('.swatch-element').find('.swatchLbl').text().trim(); const m = selected.match(/(UK|EU|US)?\s*(\d+(?:\.\d+)?)/i); $sec.find('.measure-table tbody tr').removeClass('active-row'); if(!m) return; const type = (m[1] || '').toUpperCase(), num = parseFloat(m[2]); let $hit = null; $sec.find('.measure-table tbody tr').each(function(){ const uk = parseFloat($(this).data('uk')), eu = parseFloat($(this).data('eu')); if((type === 'UK' && uk === num) || (type === 'EU' && eu === num) || (!type && (num >= 30 ? eu === num : uk === num))){ $hit = $(this); return false; } }); if($hit){ $hit.addClass('active-row'); const cm = parseFloat($hit.data('cm')), min = parseFloat($sec.data('min')), max = parseFloat($sec.data('max')); const pct = Math.min(100, Math.max(6, ((cm - min) / (max - min)) * 100)); $('#scaleSelectedLabel2').text('Your size: ' + selected + ' • Foot: ' + cm + ' CM'); $('#scaleFill').css('width', pct + '%'); } }
    $('.measure-table tbody tr').on('click', function(){ const uk = String($(this).data('uk')), eu = String($(this).data('eu')); let done = false; $('.swatchLbl').each(function(){ const t = $(this).text().trim(); if(!done && (t === uk || t === 'UK ' + uk || t === 'UK' + uk || t === eu || t === 'EU ' + eu)){ $('#' + $(this).attr('for')).prop('checked', true).trigger('change'); done = true; } }); });
    document.querySelectorAll('#starInput span').forEach(s=>{ s.addEventListener('click', ()=>{ curRating = parseInt(s.dataset.v); document.getElementById('reviewRatingInput').value = curRating; document.querySelectorAll('#starInput span').forEach((x,i)=>{ x.classList.toggle('active', i < curRating); }); }); });
    document.querySelectorAll('#starInput span').forEach(x=>x.classList.add('active'));
    (function(){ const targets = document.querySelectorAll('.reveal, #reviewSummary'); if(!('IntersectionObserver' in window)){ targets.forEach(t=>t.classList.add('in')); return; } const io = new IntersectionObserver(es=>{ es.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 }); targets.forEach(t=>io.observe(t)); })();
    $('#addToCartButton').on('pointerdown', function(e){ const r = this.getBoundingClientRect(), d = Math.max(r.width, r.height); const $s = $('<span class="ripple"></span>').css({ width: d, height: d, left: e.clientX - r.left - d/2, top: e.clientY - r.top - d/2 }); $(this).append($s); setTimeout(()=> $s.remove(), 650); });
</script>
<script src="{{ asset('public/theme/assets/js/vendor/photoswipe.min.js') }}"></script>
<script src="{{ asset('public/theme/assets/js/vendor/photoswipe-ui-default.min.js') }}"></script>
<script>
    $(function () { var $pswp = $('.pswp')[0], image = [], getItems = function () { var items = []; $('.lightboximages a').each(function () { var $href = $(this).attr('href'), $size = $(this).data('size').split('x'), item = { src: $href, w: $size[0], h: $size[1] }; items.push(item); }); return items; }; var items = getItems(); $.each(items, function (index, value) { image[index] = new Image(); image[index].src = value['src']; }); $('.prlightbox').on('click', function (event) { event.preventDefault(); var $index = $(".active-thumb").parent().attr('data-slick-index'); $index++; $index = $index - 1; var options = { index: $index, bgOpacity: 0.9, showHideOpacity: true }; var lightBox = new PhotoSwipe($pswp, PhotoSwipeUI_Default, items, options); lightBox.init(); }); });
</script>
<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true"><div class="pswp__bg"></div><div class="pswp__scroll-wrap"><div class="pswp__container"><div class="pswp__item"></div><div class="pswp__item"></div><div class="pswp__item"></div></div><div class="pswp__ui pswp__ui--hidden"><div class="pswp__top-bar"><div class="pswp__counter"></div><button class="pswp__button pswp__button--close" title="Close (Esc)"></button><button class="pswp__button pswp__button--share" title="Share"></button><button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button><button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button><div class="pswp__preloader"><div class="pswp__preloader__icn"><div class="pswp__preloader__cut"><div class="pswp__preloader__donut"></div></div></div></div></div><div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap"><div class="pswp__share-tooltip"></div></div><button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button><button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button><div class="pswp__caption"><div class="pswp__caption__center"></div></div></div></div></div>
<script>
    function closeKarachiModal(){ $('#karachiModal').removeClass('open'); }
    function confirmKarachiAndAdd(){ karachiConfirmed = true; closeKarachiModal(); doAddToCart(); }
    $(document).on('keydown', function(e){ if(e.key === 'Escape') closeKarachiModal(); });
    function doAddToCart(){ if ($('.product-form__input.qty').val() == 0) { $.toast({ heading: "error", text: 'Increase Quantity', position: 'top-right', loaderBg: '#ff6849', icon: 'error', hideAfter: 3500, stack: 6 }); return false; } $('.loader').show(); $(".product-form__cart-submit").attr('disabled', 'disabled'); let variationsArr = []; $('.product-form__item').each(function () { var selectedValue = $(this).find('input[type="radio"]:checked').val(); variationsArr.push(Number(selectedValue)); }); $.ajax({ type: "get", url: site_url + "/cart/add_to_cart", data: { type: "add", attr: variationsArr, action: "increament", sku: $('[name="sku"]').val(), quantity: $('[name="quantity"]').val() }, dataType: "json", success: function (response) { $(".product-form__cart-submit").removeAttr('disabled'); $.toast({ heading: "success", text: response.message, position: 'top-right', loaderBg: '#ff6849', icon: 'success', hideAfter: 3500, stack: 6 }); $('.site-header-cart').trigger('click'); $('.product-form__input.qty').val(1); $('.loader').hide(); }, error: function (response) { $(".product-form__cart-submit").removeAttr('disabled'); $.toast({ heading: "error", text: response.responseJSON && response.responseJSON.message ? response.responseJSON.message : (response.message ? response.message : 'Error Found'), position: 'top-right', loaderBg: '#ff6849', icon: 'error', hideAfter: 3500, stack: 6 }); $('.loader').hide(); }, }); }
    function setPrice(price, original){ const $p = $('.r-price'); $p.text(currencySymbol + " " + fmtMoney(price)).removeClass('pop'); void $p[0].offsetWidth; $p.addClass('pop'); if(DISCOUNT > 0 && original && Number(original) > Number(price)){ $('#oldPrice').text(currencySymbol + " " + fmtMoney(original)).show(); $('#offBadge').text(Math.round(DISCOUNT) + '% OFF').show(); $('#saveNote').text('You save ' + currencySymbol + ' ' + fmtMoney(Number(original) - Number(price))).show(); } }
    $(function () {
        $('.variation_change').change(function (e) { let forms = { qty: $('.qty').val(), variations: [] }; $('.product-form__item').each(function () { let el = $(this); let attribute_id = el.attr('data-attribute-id'); var selectedValue = $(this).find('input[type="radio"]:checked').val(); forms.variations.push({ 'attribute': attribute_id, 'value': selectedValue }); }); var groupedBySku = variations.reduce(function (result, obj) { var key = obj.sku; result[key] = result[key] || []; result[key].push(obj); return result; }, {}); var findSku = false; var selectedAtributes = forms.variations.map(obj => Number(obj.value)); for (const key in groupedBySku) { if (groupedBySku.hasOwnProperty(key)) { const item = groupedBySku[key]; let is_found_sku = []; item.forEach(element => { if (selectedAtributes.includes(element.value_id)) { is_found_sku.push(1); } else { is_found_sku.push(0); } }); if (is_found_sku.includes(0) == false) { findSku = item.pop(); } } } if (findSku) { $('.variant-sku').text(findSku.sku); setPrice(findSku.price, findSku.original_price); $('.instock').text('In Stock').removeClass('bg-danger-subtle text-danger').addClass('bg-success-subtle text-success').css('color', ''); $('.product-form__item--quantity').show(); if (parseInt($('.product-form__input.qty').val(), 10) <= 0) { $('.product-form__input.qty').val(1); } $("[name='price']").val(findSku.price); $("[name='sku']").val(findSku.variation_id); $("#addToCartButton").attr('disabled', false); } else { $('.product-form__item--quantity').hide(); $('.product-form__item--quantity .qty').val(0); $('.instock').text('Out Of Stock').removeClass('bg-success-subtle text-success').addClass('bg-danger-subtle text-danger').css('color', ''); $('.variant-sku').text('-'); $('.r-price').text('Out Of Stock'); $('#oldPrice, #offBadge, #saveNote').hide(); $("[name='price']").val(''); $("[name='sku']").val(''); $("#addToCartButton").attr('disabled', true); } highlightMeasure(); });
        $('.variation_change').trigger('change');
        $(".product-form__cart-submit").click(function (e) { e.preventDefault(); if(!karachiConfirmed){ $('#karachiModal').addClass('open'); return false; } doAddToCart(); });
    });
</script>
@endsection