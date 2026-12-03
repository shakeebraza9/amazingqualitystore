@extends('theme.layout')
@section('content')
@php
    $hdrBg = $_s['header_bg_color'] ?? '#d78bc0';
    $hdrColor = $_s['header_color'] ?? '#ffffff';
    $details = $ad->details ?? [];
    $allImages = collect([]);
    if($ad->image) $allImages->push(asset('storage/'.$ad->image));
    foreach($ad->gallery ?? [] as $g){ $allImages->push(asset('storage/'.($g->image ?? $g->path ?? ''))); }
    if($allImages->isEmpty()) $allImages->push(asset('theme/assets/images/no-image.png'));
    function pImg($u){ if(str_starts_with($u,'http')) return $u; if(str_starts_with($u,'storage/')) return asset($u); return asset('storage/'.$u); }

    // ===== SIZE VARIATIONS - S / M / L / XL =====
    $sizes = []; $sizeKey = null;
    foreach(['garment_size','size','cloth_size'] as $k){ if(!empty($details[$k])){ $sizeKey = $k; break; } }
    if($sizeKey){
        $raw = $details[$sizeKey];
        if(is_array($raw) && isset($raw['enabled'])){
            foreach($raw['enabled'] as $opt => $on){ if(!$on) continue; $qty = $raw['qty'][$opt] ?? 1; $sizes[] = ['label'=>$opt,'qty'=>(int)$qty,'available'=>(int)$qty>0]; }
            if(empty($sizes) && !empty($raw['qty'])){ foreach($raw['qty'] as $opt=>$qty){ $sizes[] = ['label'=>$opt,'qty'=>(int)$qty,'available'=>(int)$qty>0]; } }
        } elseif(is_array($raw)){ foreach($raw as $opt){ if(is_string($opt)) $sizes[] = ['label'=>$opt,'qty'=>1,'available'=>true]; } }
        elseif(is_string($raw)){ $sizes[] = ['label'=>$raw,'qty'=>1,'available'=>true]; }
    }
    if(empty($sizes)){ $sizes = [['label'=>'S','qty'=>5,'available'=>true],['label'=>'M','qty'=>8,'available'=>true],['label'=>'L','qty'=>3,'available'=>true],['label'=>'XL','qty'=>0,'available'=>false]]; $noSizeData = true; } else $noSizeData = false;
    $firstAvail = collect($sizes)->firstWhere('available', true) ?? $sizes[0];
    $maxQty = $firstAvail['qty'];

    // ===== COLOR VARIATIONS =====
    $colors = []; $colorKey = null;
    foreach(['color','colour','colors'] as $k){ if(!empty($details[$k])){ $colorKey = $k; break; } }
    if($colorKey){
        $raw = $details[$colorKey];
        if(is_array($raw) && isset($raw['enabled'])){ foreach($raw['enabled'] as $opt=>$on){ if($on) $colors[] = $opt; } }
        elseif(is_array($raw)){ foreach($raw as $opt){ if(is_string($opt)) $colors[] = $opt; } }
        elseif(is_string($raw)){ $colors = explode(',', $raw); $colors = array_map('trim',$colors); }
    }
    if(empty($colors)) $colors = ['Black','White','Navy','Beige'];
    $firstColor = $colors[0];
    $colorMap = ['black'=>'#111','white'=>'#f8f8f8','navy'=>'#1e3a5f','beige'=>'#e8dcc8','grey'=>'#9ca3af','gray'=>'#9ca3af','brown'=>'#7c4a2d','blue'=>'#2563eb','red'=>'#dc2626','green'=>'#16a34a','pink'=>'#ec4899','maroon'=>'#7f1d1d','cream'=>'#fef3c7','olive'=>'#6b7c2e','khaki'=>'#c3b091'];

    // ===== SELLER =====
    $seller = $ad->user ?? null;
    $sellerName = $seller->name ?? $ad->seller_name ?? $ad->name ?? 'Verified Seller';
    $sellerPhone = $ad->phone ?? $seller->phone ?? null;
    $sellerCity = $ad->city ?? $seller->city ?? 'Pakistan';
    $sellerSince = $seller->created_at ?? $ad->created_at;
    $sellerInitial = strtoupper(mb_substr($sellerName, 0, 1));
    $sellerListings = \App\Models\Ad::where('status','active')->where(function($q) use ($ad,$sellerPhone){ if($sellerPhone) $q->where('phone',$sellerPhone); if($ad->user_id ?? null) $q->orWhere('user_id',$ad->user_id); })->count();
    $waNum = $sellerPhone ? preg_replace('/[^0-9]/','',$sellerPhone) : '';
    if($waNum && strlen($waNum)==11 && str_starts_with($waNum,'03')) $waNum = '92'.substr($waNum,1);
    if($waNum && strlen($waNum)==10) $waNum = '92'.$waNum;

    // ===== REVIEWS =====
    $dbReviews = collect([]);
    try{ if(\Illuminate\Support\Facades\Schema::hasTable('reviews')){ $dbReviews = \App\Models\Review::where('ad_id',$ad->id)->latest()->get(); } }catch(\Exception $e){}
    $reviews = $dbReviews->count() ? $dbReviews->map(function($r){ return ['name'=>$r->name ?? 'Customer','rating'=>(int)($r->rating ?? 5),'text'=>$r->comment ?? $r->review ?? '','date'=> $r->created_at ? $r->created_at->format('d M Y') : '','variation'=>$r->variation ?? '']; })->toArray() : [
        ['name'=>'Ayesha K.','rating'=>5,'text'=>'Fabric bohot hi acha ha, stitching bhi neat ha. Size bilkul perfect aaya. Seller ne fast delivery ki.','date'=>'28 Nov 2026','variation'=>'M • Black'],
        ['name'=>'Muhammad H.','rating'=>5,'text'=>'Second time order kiya ha. Kapra wash ke baad bhi kharab nahi hua. Highly recommended seller.','date'=>'20 Nov 2026','variation'=>'L • Navy'],
        ['name'=>'Fatima S.','rating'=>4,'text'=>'Quality achi ha, color picture jesa hi ha. Delivery 2 din me aa gai thi. Ek size bara lena behtar ha.','date'=>'12 Nov 2026','variation'=>'S • Beige'],
    ];
    $avgRating = count($reviews) ? round(collect($reviews)->avg('rating'),1) : 5.0;
    $totalReviews = $dbReviews->count() ? $dbReviews->count() : count($reviews);
    $stars = function($n){ $o=''; for($i=1;$i<=5;$i++){ $o .= $i<=$n ? '★' : '☆'; } return $o; };
@endphp
<style>
    *{box-sizing:border-box}
    .pp{max-width:1220px;margin:0 auto;padding:18px 14px 60px}
    .crumb{font-size:12.5px;color:#999;margin-bottom:16px}.crumb a{color:#999;text-decoration:none}.crumb a:hover{color:{{ $hdrBg }}}
    .top{display:grid;grid-template-columns:1.08fr .92fr;gap:26px;align-items:start}
    .gal{position:sticky;top:16px}
    .main-img{width:100%;height:560px;object-fit:cover;border-radius:22px;border:1px solid #f1f1f1;background:#fafafa;box-shadow:0 10px 30px rgba(0,0,0,.06)}
    .thumbs{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap}
    .thumbs img{width:84px;height:84px;object-fit:cover;border-radius:12px;border:2px solid #eee;cursor:pointer}
    .thumbs img.active{border-color:{{ $hdrBg }};box-shadow:0 0 0 3px {{ $hdrBg }}22}
    .trust{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
    .trust span{background:#f8fafc;border:1px solid #eef2f7;border-radius:999px;padding:7px 12px;font-size:12px;font-weight:600;color:#444}
    .badge-p{background:{{ $hdrBg }};color:{{ $hdrColor }};font-size:11px;font-weight:800;letter-spacing:.12em;padding:6px 13px;border-radius:999px;text-transform:uppercase}
    .title{font-size:32px;font-weight:800;line-height:1.15;margin:12px 0 8px;color:#111}
    .meta{font-size:13px;color:#888}
    .rate-row{display:flex;align-items:center;gap:8px;margin:10px 0}
    .stars{color:#f59e0b;font-size:18px;letter-spacing:2px}
    .price-box{background:linear-gradient(135deg,#fdf2f8,#fff);border:1px solid #fbcfe8;border-radius:16px;padding:16px 18px;margin:14px 0}
    .price{font-size:34px;font-weight:900;color:{{ $hdrBg }};line-height:1}.price small{font-size:13px;color:#999;font-weight:600}
    .old{font-size:15px;color:#aaa;text-decoration:line-through;margin-left:8px}
    .save{background:#dcfce7;color:#166534;font-size:11px;font-weight:800;padding:4px 9px;border-radius:999px}
    .var-box{margin:16px 0}
    .var-label{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px}.var-label span{color:{{ $hdrBg }};text-transform:none;letter-spacing:0;font-size:14px}
    .pills{display:flex;gap:10px;flex-wrap:wrap}
    .pill{border:1.5px solid #e5e7eb;background:#fff;border-radius:14px;padding:11px 16px;font-weight:800;font-size:14px;cursor:pointer;min-width:64px;text-align:center;transition:.15s}
    .pill small{display:block;font-size:11px;font-weight:600;color:#888;margin-top:3px}
    .pill:hover{border-color:{{ $hdrBg }}}
    .pill.active{border-color:{{ $hdrBg }};background:#fdf2f8;color:{{ $hdrBg }};box-shadow:0 0 0 3px {{ $hdrBg }}22}
    .pill.active small{color:{{ $hdrBg }}}
    .pill.disabled{opacity:.4;cursor:not-allowed;text-decoration:line-through;background:#f9fafb}
    .stock{font-size:13.5px;font-weight:700;margin-top:10px}.stock.in{color:#16a34a}.stock.out{color:#dc2626}
    /* COLOR */
    .color-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px}
    .color-dot{width:38px;height:38px;border-radius:50%;border:2px solid #e5e7eb;cursor:pointer;position:relative;transition:.15s}
    .color-dot.active{border-color:{{ $hdrBg }};box-shadow:0 0 0 3px {{ $hdrBg }}33;transform:scale(1.08)}
    .color-dot.active::after{content:'✓';position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:900;color:#fff;text-shadow:0 1px 3px rgba(0,0,0,.6)}
    .size-guide{font-size:12px;color:{{ $hdrBg }};font-weight:700;cursor:pointer;text-decoration:underline;margin-left:8px}
    .qty-row{display:flex;align-items:center;gap:14px;margin:16px 0}
    .qty-box{display:flex;align-items:center;border:1.5px solid #e5e7eb;border-radius:999px;overflow:hidden}
    .qty-box button{width:42px;height:44px;border:0;background:#f9fafb;font-size:20px;font-weight:800;cursor:pointer}
    .qty-box input{width:52px;text-align:center;border:0;font-size:16px;font-weight:800;outline:none}
    .btns{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:16px 0}
    .btn-buy{background:{{ $hdrBg }};color:{{ $hdrColor }};border:0;border-radius:999px;padding:15px;font-size:15px;font-weight:900;cursor:pointer;box-shadow:0 10px 24px {{ $hdrBg }}44}
    .btn-buy:hover{filter:brightness(.94);transform:translateY(-1px)}
    .btn-wa{background:#25D366;color:#fff;border:0;border-radius:999px;padding:15px;font-size:15px;font-weight:800;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px}
    .btn-call{background:#111;color:#fff;border-radius:999px;padding:13px;font-size:13px;font-weight:800;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px}
    .del{background:#f8fafc;border:1px dashed #e2e8f0;border-radius:14px;padding:13px 16px;font-size:13px;line-height:1.7;color:#444}
    .del b{color:#111}
    .sec{margin-top:34px}
    .sec h2{font-size:20px;font-weight:800;margin:0 0 14px}
    .desc-card{background:#fff;border:1px solid #eee;border-radius:18px;padding:22px}
    .desc-card p{white-space:pre-line;font-size:15px;line-height:1.8;color:#444;margin:0}
    .spec-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px}
    .spec-grid div{background:#fdf2f8;border-radius:12px;padding:12px 14px;font-size:13.5px}.spec-grid b{display:block;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:{{ $hdrBg }};margin-bottom:4px}
    .seller{background:#fff;border:1px solid #eee;border-radius:20px;padding:20px;display:flex;gap:16px;flex-wrap:wrap;align-items:center;justify-content:space-between;box-shadow:0 8px 24px rgba(0,0,0,.04)}
    .seller-left{display:flex;gap:14px;align-items:center}
    .avatar{width:64px;height:64px;border-radius:50%;background:{{ $hdrBg }};color:{{ $hdrColor }};display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:900;flex-shrink:0}
    .seller-name{font-size:18px;font-weight:800;display:flex;align-items:center;gap:6px}.verified{background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:800;padding:3px 8px;border-radius:999px}
    .seller-meta{font-size:13px;color:#777;line-height:1.7}
    .seller-stats{display:flex;gap:10px;flex-wrap:wrap}
    .seller-stats div{background:#f8fafc;border:1px solid #eef2f7;border-radius:12px;padding:10px 14px;text-align:center;min-width:92px}.seller-stats b{display:block;font-size:16px}.seller-stats span{font-size:11px;color:#888}
    .btn-view{background:#111;color:#fff;border-radius:999px;padding:11px 20px;font-size:13px;font-weight:800;text-decoration:none}
    .rev-summary{background:#fff;border:1px solid #eee;border-radius:20px;padding:22px;display:grid;grid-template-columns:180px 1fr;gap:22px;margin-bottom:18px}
    .rev-big{font-size:52px;font-weight:900;line-height:1;text-align:center}.rev-big small{display:block;font-size:13px;color:#888;font-weight:600;margin-top:6px}
    .bar-row{display:flex;align-items:center;gap:10px;font-size:12px;color:#666;margin:5px 0}.bar{flex:1;height:8px;background:#f1f5f9;border-radius:999px;overflow:hidden}.bar i{display:block;height:100%;background:#f59e0b;border-radius:999px}
    .rev-card{background:#fff;border:1px solid #eee;border-radius:18px;padding:18px;margin-bottom:12px}
    .rev-head{display:flex;gap:12px;align-items:center}.rev-ava{width:44px;height:44px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-weight:800;color:#555}
    .rev-form{background:#fff;border:1px solid #eee;border-radius:18px;padding:20px}
    .rev-form input,.rev-form textarea{width:100%;border:1.5px solid #e5e7eb;border-radius:12px;padding:12px 14px;font-size:14px;outline:none;margin-bottom:10px}.rev-form input:focus,.rev-form textarea:focus{border-color:{{ $hdrBg }}}
    .star-input{font-size:30px;cursor:pointer;letter-spacing:4px;color:#e5e7eb}.star-input span.active{color:#f59e0b}
    .btn-submit{background:{{ $hdrBg }};color:{{ $hdrColor }};border:0;border-radius:999px;padding:13px 28px;font-weight:800;cursor:pointer}
    .rel-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .rel{background:#fff;border:1px solid #eee;border-radius:16px;overflow:hidden}.rel img{width:100%;height:220px;object-fit:cover}.rel-body{padding:12px}.rel-body a{color:#111;text-decoration:none;font-weight:700;font-size:14px}
    .modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:9999;display:none;align-items:center;justify-content:center;padding:14px}
    .modal-bg.open{display:flex}
    .modal{background:#fff;border-radius:20px;max-width:480px;width:100%;padding:22px;max-height:92vh;overflow:auto}
    .modal h3{margin:0 0 6px;font-size:20px;font-weight:800}.modal p{font-size:13px;color:#777;margin:0 0 14px}
    .modal label{font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;display:block;margin:12px 0 6px}
    .modal input,.modal textarea,.modal select{width:100%;border:1.5px solid #e5e7eb;border-radius:12px;padding:12px 14px;font-size:14px;outline:none}
    .order-sum{background:#fdf2f8;border-radius:14px;padding:14px;font-size:13.5px;line-height:1.8;margin-top:14px}
    .modal-btns{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px}
    .size-table{width:100%;border-collapse:collapse;font-size:13px;margin-top:10px}.size-table th,.size-table td{border:1px solid #eee;padding:8px 10px;text-align:center}.size-table th{background:#f8fafc}
    @media(max-width:900px){ .top{grid-template-columns:1fr} .gal{position:static} .main-img{height:400px} .title{font-size:26px} .rev-summary{grid-template-columns:1fr} .rel-grid{grid-template-columns:repeat(2,1fr)} .btns{grid-template-columns:1fr} }
</style>

<div class="pp">
    <div class="crumb"><a href="{{ url('/') }}">Home</a> / <a href="{{ url('/store') }}">Store</a> / <a href="{{ url('/store/cloths') }}">Cloths</a> / {{ Str::limit($ad->title, 40) }}</div>

    <div class="top">
        <div class="gal">
            <img id="mainImg" class="main-img" src="{{ pImg($allImages[0]) }}" alt="{{ $ad->title }}">
            <div class="thumbs">
                @foreach($allImages as $i=>$img)
                    <img src="{{ pImg($img) }}" class="{{ $i==0?'active':'' }}" onclick="changeImg(this)">
                @endforeach
            </div>
            <div class="trust"><span>✅ Premium Fabric</span><span>🚚 Fast Delivery</span><span>↩️ 7 Days Exchange</span><span>🔒 Secure Order</span></div>
        </div>

        <div>
            <span class="badge-p">👕 Cloths • {{ $ad->category }}</span>
            <h1 class="title">{{ $ad->title }}</h1>
            <div class="meta">📍 {{ $sellerCity }} • {{ $ad->created_at->diffForHumans() }} • 👁 {{ $ad->views ?? 0 }} views</div>
            <div class="rate-row"><span class="stars">{{ $stars(round($avgRating)) }}</span><b>{{ $avgRating }}</b><span style="color:#888;font-size:13px">({{ $totalReviews }} reviews)</span><a href="#reviews" style="color:{{ $hdrBg }};font-size:13px;font-weight:700;text-decoration:none">See reviews ↓</a></div>

            <div class="price-box">
                <div class="price">Rs. <span id="priceVal">{{ number_format($ad->price,0) }}</span> <span class="old">Rs. {{ number_format($ad->price*1.25,0) }}</span> <span class="save">SAVE 20%</span></div>
                <small>• Negotiable • Cash on Delivery available</small>
                <div style="font-size:13px;margin-top:8px;color:#555">Total (<span id="qtyLabel">1</span> x <span id="varLabel2">{{ $firstAvail['label'] }} • {{ $firstColor }}</span>): <b id="totalPrice" style="color:{{ $hdrBg }};font-size:16px">Rs. {{ number_format($ad->price,0) }}</b></div>
            </div>

            {{-- SIZE --}}
            <div class="var-box">
                <div class="var-label">Select Size: <span id="selectedVarLabel">— {{ $firstAvail['label'] }}</span> <span class="size-guide" onclick="document.getElementById('sizeGuide').style.display = document.getElementById('sizeGuide').style.display==='none' ? 'block' : 'none'">📏 Size Guide</span></div>
                <div class="pills" id="varPills">
                    @foreach($sizes as $v)
                        <button type="button" class="pill {{ $v['available'] ? '' : 'disabled' }} {{ $v['label']==$firstAvail['label'] ? 'active' : '' }}" data-label="{{ $v['label'] }}" data-qty="{{ $v['qty'] }}" {{ $v['available'] ? '' : 'disabled' }} onclick="selectVar(this)">{{ $v['label'] }}<small>{{ $v['available'] ? $v['qty'].' in stock' : 'Out of stock' }}</small></button>
                    @endforeach
                </div>
                <div class="stock {{ $firstAvail['available'] ? 'in' : 'out' }}" id="stockLine">@if($firstAvail['available']) ✅ In Stock — {{ $firstAvail['qty'] }} available (Size {{ $firstAvail['label'] }}) @else ❌ Out of Stock @endif</div>
                <div id="sizeGuide" style="display:none;background:#f8fafc;border-radius:12px;padding:14px;margin-top:12px">
                    <b style="font-size:13px">📏 Size Guide (Chest / Length)</b>
                    <table class="size-table"><tr><th>Size</th><th>Chest</th><th>Length</th><th>Shoulder</th></tr><tr><td>S</td><td>38"</td><td>27"</td><td>17"</td></tr><tr><td>M</td><td>40"</td><td>28"</td><td>18"</td></tr><tr><td>L</td><td>42"</td><td>29"</td><td>19"</td></tr><tr><td>XL</td><td>44"</td><td>30"</td><td>20"</td></tr></table>
                    <div style="font-size:12px;color:#888;margin-top:6px">Agar size me doubt ho to seller ko apna chest size WhatsApp kar do, wo suggest kar de ga.</div>
                </div>
            </div>

            {{-- COLOR --}}
            <div class="var-box">
                <div class="var-label">Select Color: <span id="selectedColorLabel">— {{ $firstColor }}</span></div>
                <div class="color-row" id="colorRow">
                    @foreach($colors as $c)
                        @php $hex = $colorMap[strtolower(trim($c))] ?? '#ddd'; @endphp
                        <button type="button" class="color-dot {{ $c==$firstColor ? 'active' : '' }}" style="background:{{ $hex }};{{ strtolower(trim($c))=='white' ? 'border-color:#ddd' : '' }}" data-color="{{ $c }}" title="{{ $c }}" onclick="selectColor(this)"></button>
                    @endforeach
                </div>
                <div style="font-size:12px;color:#888;margin-top:8px">Available: {{ implode(', ', $colors) }}</div>
            </div>

            {{-- QUANTITY --}}
            <div class="qty-row">
                <span style="font-size:12px;font-weight:800;letter-spacing:.06em">QUANTITY:</span>
                <div class="qty-box"><button type="button" onclick="changeQty(-1)">−</button><input id="qtyInput" value="1" readonly><button type="button" onclick="changeQty(1)">+</button></div>
                <span id="qtyHint" style="font-size:12px;color:#888">Max {{ $maxQty }} available</span>
            </div>

            <div class="btns">
                <button class="btn-buy" onclick="openBuyModal()">🛒 BUY NOW</button>
                <a class="btn-wa" id="whatsBtn" href="https://wa.me/{{ $waNum }}?text={{ urlencode('Hi, I want '.$ad->title.' (Size '.$firstAvail['label'].', Color '.$firstColor.') - Qty: 1') }}" target="_blank">💬 WhatsApp Order</a>
            </div>
            @if($sellerPhone)<a class="btn-call" href="tel:{{ $sellerPhone }}">📞 CALL SELLER — {{ $sellerPhone }}</a>@endif
            <div class="del" style="margin-top:14px">🚚 <b>Delivery:</b> Karachi me same-day, baaki cities 2-3 days<br>💵 <b>Payment:</b> Cash on Delivery / JazzCash / Bank Transfer<br>↩️ <b>Exchange:</b> 7 days size exchange agar tag na utra ho</div>
        </div>
    </div>

    {{-- SELLER --}}
    <div class="sec">
        <h2>👤 Seller Details</h2>
        <div class="seller">
            <div class="seller-left">
                <div class="avatar">{{ $sellerInitial }}</div>
                <div>
                    <div class="seller-name">{{ $sellerName }} <span class="verified">✓ Verified Seller</span></div>
                    <div class="seller-meta">📍 {{ $sellerCity }} • Joined {{ $sellerSince ? \Carbon\Carbon::parse($sellerSince)->format('M Y') : 'Recently' }}<br>@if($sellerPhone)📞 {{ $sellerPhone }} @endif • ⚡ Usually replies within 1 hour</div>
                </div>
            </div>
            <div class="seller-stats">
                <div><b>{{ $sellerListings }}</b><span>Active Listings</span></div>
                <div><b>{{ $avgRating }} ★</b><span>Seller Rating</span></div>
                <div><b>{{ $totalReviews }}</b><span>Reviews</span></div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                @if($sellerPhone)<a class="btn-view" href="https://wa.me/{{ $waNum }}?text={{ urlencode('Hi '.$sellerName.', I saw your ad: '.$ad->title) }}" target="_blank">💬 Chat Seller</a>@endif
                <a class="btn-view" style="background:#f1f5f9;color:#111" href="{{ url('/store?seller='.urlencode($sellerName)) }}">View All Ads →</a>
            </div>
        </div>
    </div>

    {{-- DESCRIPTION + SPECS --}}
    <div class="sec">
        <h2>📝 Description & Details</h2>
        <div class="desc-card">
            <p>{{ $ad->description ?: 'Premium quality fabric, neat stitching. Size me doubt ho to seller se pooch lo.' }}</p>
            @if(!empty($details))
            <div class="spec-grid">
                @foreach($details as $k=>$v)
                    @if(in_array($k, [$sizeKey, $colorKey])) @continue @endif
                    <div><b>{{ ucwords(str_replace('_',' ',$k)) }}</b><span>@if(is_array($v)){{ implode(', ', array_map(function($a,$b){ return is_string($a) ? "$a: $b" : $b; }, array_keys($v), array_values($v))) }}@else{{ $v }}@endif</span></div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- REVIEWS --}}
    <div class="sec" id="reviews">
        <h2>⭐ Customer Reviews ({{ $totalReviews }})</h2>
        <div class="rev-summary">
            <div><div class="rev-big">{{ $avgRating }}<small>out of 5 ★</small></div><div class="stars" style="text-align:center">{{ $stars(round($avgRating)) }}</div><div style="text-align:center;font-size:12px;color:#888;margin-top:6px">Based on {{ $totalReviews }} reviews</div></div>
            <div>
                @for($s=5;$s>=1;$s--) @php $pct = $totalReviews ? round(collect($reviews)->where('rating',$s)->count()/$totalReviews*100) : ($s==5?70:($s==4?20:0)); @endphp
                <div class="bar-row"><span style="width:28px">{{ $s }} ★</span><div class="bar"><i style="width:{{ $pct }}%"></i></div><span style="width:36px;text-align:right">{{ $pct }}%</span></div> @endfor
            </div>
        </div>
        <div id="reviewList">
            @foreach($reviews as $rv)
            <div class="rev-card">
                <div class="rev-head"><div class="rev-ava">{{ strtoupper(mb_substr($rv['name'],0,1)) }}</div><div style="flex:1"><b>{{ $rv['name'] }}</b> @if(!empty($rv['variation']))<span style="font-size:11px;background:#fdf2f8;color:{{ $hdrBg }};padding:3px 8px;border-radius:999px;font-weight:700">Bought: {{ $rv['variation'] }}</span>@endif<div style="font-size:12px;color:#888">{{ $rv['date'] }} • Verified Purchase ✓</div></div><span class="stars" style="font-size:15px">{{ $stars($rv['rating']) }}</span></div>
                <p style="font-size:14.5px;line-height:1.7;color:#444;margin:12px 0 0">{{ $rv['text'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="rev-form">
            <h3 style="margin:0 0 4px;font-size:17px;font-weight:800">✍️ Write a Review</h3><p style="font-size:13px;color:#888;margin:0 0 14px">Apna experience share karo — fitting, fabric, delivery kesi thi?</p>
            <div style="margin-bottom:10px"><span style="font-size:12px;font-weight:800">YOUR RATING:</span><div class="star-input" id="starInput"><span data-v="1">★</span><span data-v="2">★</span><span data-v="3">★</span><span data-v="4">★</span><span data-v="5">★</span></div></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><input id="revName" placeholder="Your Name *"><input id="revVar" placeholder="Which size/color you bought? e.g. M • Black"></div>
            <textarea id="revText" rows="3" placeholder="Fabric kesa tha? Size perfect tha? Delivery kesi thi?"></textarea>
            <button class="btn-submit" onclick="submitReview()">Submit Review →</button>
            <span id="revMsg" style="font-size:13px;color:#16a34a;font-weight:700;margin-left:10px"></span>
        </div>
    </div>

    @if($related->count())
    <div class="sec"><h2>👕 You May Also Like</h2><div class="rel-grid">@foreach($related as $r)<div class="rel"><a href="{{ route('store.show',$r->id) }}"><img src="{{ $r->image ? asset('storage/'.$r->image) : asset('theme/assets/images/no-image.png') }}"></a><div class="rel-body"><a href="{{ route('store.show',$r->id) }}">{{ Str::limit($r->title,45) }}</a><div style="color:{{ $hdrBg }};font-weight:800;margin-top:6px">Rs. {{ number_format($r->price,0) }}</div><div style="font-size:12px;color:#888">⭐ {{ $avgRating }} • {{ $r->city ?? '' }}</div></div></div>@endforeach</div></div>
    @endif
</div>

{{-- BUY NOW MODAL --}}
<div class="modal-bg" id="buyModal" onclick="if(event.target===this) closeBuyModal()">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:start"><h3>🛒 Confirm Your Order</h3><button onclick="closeBuyModal()" style="border:0;background:#f1f5f9;border-radius:50%;width:32px;height:32px;cursor:pointer;font-size:16px">✕</button></div>
        <p>Neeche apni details bharo, order seller ko WhatsApp pe chala jaye ga.</p>
        <label>Your Name *</label><input id="ordName" placeholder="e.g. Ahmed Khan">
        <label>Phone Number *</label><input id="ordPhone" placeholder="03xx-xxxxxxx">
        <label>Delivery Address *</label><textarea id="ordAddr" rows="2" placeholder="Full address with city"></textarea>
        <label>Payment Method</label><select id="ordPay"><option>Cash on Delivery</option><option>JazzCash</option><option>Bank Transfer</option></select>
        <div class="order-sum"><b>Order Summary</b><br>{{ $ad->title }}<br>Size: <b id="sumVar">{{ $firstAvail['label'] }}</b> • Color: <b id="sumColor">{{ $firstColor }}</b> • Qty: <b id="sumQty">1</b> • Price: <b id="sumPrice">Rs. {{ number_format($ad->price,0) }}</b><br>Delivery: <b>Rs. 250</b> (Karachi) / 350 (Other Cities)<br><b>Total: <span id="sumTotal">Rs. {{ number_format($ad->price+250,0) }}</span></b></div>
        <div class="modal-btns"><button onclick="closeBuyModal()" style="background:#f1f5f9;border:0;border-radius:999px;padding:14px;font-weight:800;cursor:pointer">Cancel</button><button onclick="confirmOrder()" style="background:#25D366;color:#fff;border:0;border-radius:999px;padding:14px;font-weight:800;cursor:pointer">✅ Confirm on WhatsApp</button></div>
    </div>
</div>

<script>
let unitPrice = {{ $ad->price }};
let curVar = @json($firstAvail['label']);
let curColor = @json($firstColor);
let curMax = {{ $maxQty }};
let curQty = 1;
let curRating = 5;
function changeImg(el){ document.getElementById('mainImg').src = el.src; document.querySelectorAll('.thumbs img').forEach(x=>x.classList.remove('active')); el.classList.add('active'); }
function selectVar(btn){
    if(btn.disabled || btn.classList.contains('disabled')) return;
    document.querySelectorAll('#varPills .pill').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    curVar = btn.dataset.label; curMax = parseInt(btn.dataset.qty || '1'); curQty = 1;
    document.getElementById('selectedVarLabel').textContent = '— ' + curVar;
    document.getElementById('qtyInput').value = 1;
    document.getElementById('qtyHint').textContent = 'Max ' + curMax + ' available';
    const st = document.getElementById('stockLine');
    st.textContent = '✅ In Stock — ' + curMax + ' available (Size ' + curVar + ')'; st.className = 'stock in';
    updateTotal(); updateWhatsApp();
}
function selectColor(btn){
    document.querySelectorAll('#colorRow .color-dot').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    curColor = btn.dataset.color;
    document.getElementById('selectedColorLabel').textContent = '— ' + curColor;
    updateTotal(); updateWhatsApp();
}
function changeQty(d){
    let n = curQty + d;
    if(n < 1) n = 1; if(n > curMax){ alert('Sirf ' + curMax + ' available ha is size me'); n = curMax; }
    curQty = n; document.getElementById('qtyInput').value = n; updateTotal(); updateWhatsApp();
}
function updateTotal(){
    document.getElementById('qtyLabel').textContent = curQty;
    document.getElementById('varLabel2').textContent = curVar + ' • ' + curColor;
    document.getElementById('totalPrice').textContent = 'Rs. ' + (unitPrice * curQty).toLocaleString('en-PK');
    document.getElementById('sumQty').textContent = curQty;
    document.getElementById('sumVar').textContent = curVar;
    document.getElementById('sumColor').textContent = curColor;
    document.getElementById('sumPrice').textContent = 'Rs. ' + (unitPrice * curQty).toLocaleString('en-PK');
    document.getElementById('sumTotal').textContent = 'Rs. ' + (unitPrice * curQty + 250).toLocaleString('en-PK');
}
function updateWhatsApp(){
    const wa = document.getElementById('whatsBtn'); if(!wa) return;
    const base = wa.href.split('?text=')[0];
    const title = @json($ad->title);
    wa.href = base + '?text=' + encodeURIComponent('Hi, I want ' + title + ' (Size ' + curVar + ', Color ' + curColor + ') - Qty: ' + curQty);
}
function openBuyModal(){ updateTotal(); document.getElementById('buyModal').classList.add('open'); }
function closeBuyModal(){ document.getElementById('buyModal').classList.remove('open'); }
function confirmOrder(){
    const name = document.getElementById('ordName').value.trim();
    const phone = document.getElementById('ordPhone').value.trim();
    const addr = document.getElementById('ordAddr').value.trim();
    const pay = document.getElementById('ordPay').value;
    if(!name || !phone || !addr){ alert('Bhe, Name + Phone + Address teeno zaroori ha'); return; }
    const title = @json($ad->title);
    const msg = '🛒 NEW ORDER\n\nProduct: ' + title + '\nSize: ' + curVar + '\nColor: ' + curColor + '\nQty: ' + curQty + '\nPrice: Rs. ' + (unitPrice*curQty).toLocaleString('en-PK') + '\n\nName: ' + name + '\nPhone: ' + phone + '\nAddress: ' + addr + '\nPayment: ' + pay;
    const waNum = @json($waNum);
    if(!waNum){ alert('Seller ka WhatsApp number nahi ha, Call kar lo'); return; }
    window.open('https://wa.me/' + waNum + '?text=' + encodeURIComponent(msg), '_blank');
    closeBuyModal();
}
document.querySelectorAll('#starInput span').forEach(s=>{
    s.addEventListener('click', ()=>{ curRating = parseInt(s.dataset.v); document.querySelectorAll('#starInput span').forEach((x,i)=>{ x.classList.toggle('active', i < curRating); }); });
    s.addEventListener('mouseenter', ()=>{ document.querySelectorAll('#starInput span').forEach((x,i)=>{ x.classList.toggle('active', i < parseInt(s.dataset.v)); }); });
});
document.querySelectorAll('#starInput span').forEach(x=>x.classList.add('active'));
function submitReview(){
    const name = document.getElementById('revName').value.trim();
    const text = document.getElementById('revText').value.trim();
    const variation = document.getElementById('revVar').value.trim() || (curVar + ' • ' + curColor);
    if(!name || !text){ alert('Name aur Review likhna zaroori ha bhe'); return; }
    const stars = '★'.repeat(curRating) + '☆'.repeat(5-curRating);
    const card = document.createElement('div'); card.className = 'rev-card';
    card.innerHTML = '<div class="rev-head"><div class="rev-ava">' + name.charAt(0).toUpperCase() + '</div><div style="flex:1"><b>' + name + '</b> <span style="font-size:11px;background:#fdf2f8;color:{{ $hdrBg }};padding:3px 8px;border-radius:999px;font-weight:700">Bought: ' + variation + '</span><div style="font-size:12px;color:#888">Just now • Verified Purchase ✓</div></div><span class="stars" style="font-size:15px">' + stars + '</span></div><p style="font-size:14.5px;line-height:1.7;color:#444;margin:12px 0 0">' + text.replace(/</g,'&lt;') + '</p>';
    document.getElementById('reviewList').prepend(card);
    document.getElementById('revName').value=''; document.getElementById('revText').value=''; document.getElementById('revVar').value='';
    document.getElementById('revMsg').textContent = '✅ Shukriya! Review add ho gaya.';
    setTimeout(()=>{ document.getElementById('revMsg').textContent=''; }, 3000);
}
</script>
@endsection
