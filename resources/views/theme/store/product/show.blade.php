@extends('theme.layout')
@section('content')
@php $hdrBg = $_s['header_bg_color'] ?? '#d78bc0'; $hdrColor = $_s['header_color'] ?? '#ffffff'; $details = $ad->details ?? []; $allImages = collect([]); if($ad->image) $allImages->push(asset('storage/'.$ad->image)); foreach($ad->gallery ?? [] as $g){ $allImages->push(asset('storage/'.($g->image ?? $g->path ?? ''))); } if($allImages->isEmpty()) $allImages->push(asset('theme/assets/images/no-image.png')); @endphp
<div class="container" style="max-width:1100px;padding:20px 16px 50px">
    <div style="font-size:12px;color:#888;margin-bottom:12px"><a href="{{ url('/store') }}" style="color:#888;text-decoration:none">Store</a> / {{ $ad->category }} / {{ Str::limit($ad->title,40) }}</div>
    <div class="row g-4">
        <div class="col-md-6"><img id="mainImg" src="{{ $allImages[0] }}" style="width:100%;height:480px;object-fit:cover;border-radius:16px;border:1px solid #eee"><div class="d-flex gap-2 mt-2 flex-wrap">@foreach($allImages as $i=>$img)<img src="{{ $img }}" style="width:76px;height:76px;object-fit:cover;border-radius:10px;cursor:pointer;border:2px solid {{ $i==0 ? $hdrBg : '#eee' }}" onclick="document.getElementById('mainImg').src=this.src">@endforeach</div></div>
        <div class="col-md-6">
            <span class="badge" style="background:{{ $hdrBg }};color:{{ $hdrColor }}">{{ $ad->category }}</span>
            <h1 style="font-size:28px;font-weight:800;margin:10px 0">{{ $ad->title }}</h1>
            <div style="color:#888;font-size:13px">📍 {{ $ad->city ?? 'Pakistan' }} • {{ $ad->created_at->diffForHumans() }}</div>
            <div style="font-size:28px;font-weight:800;color:{{ $hdrBg }};margin:14px 0">Rs. {{ number_format($ad->price,0) }}</div>
            @if(!empty($details))<div style="background:#f9fafb;border:1px solid #eee;border-radius:12px;padding:14px">@foreach($details as $k=>$v)<div style="font-size:13.5px"><b>{{ ucwords(str_replace('_',' ',$k)) }}:</b> {{ is_array($v) ? implode(', ', array_values($v)) : $v }}</div>@endforeach</div>@endif
            <div style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap">@if($ad->phone)<a href="tel:{{ $ad->phone }}" style="background:{{ $hdrBg }};color:{{ $hdrColor }};padding:12px 22px;border-radius:999px;font-weight:800;text-decoration:none;font-size:13px">📞 CALL NOW</a>@endif</div>
            <div style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;margin-top:16px"><h4 style="font-size:13px;font-weight:800">DESCRIPTION</h4><p style="white-space:pre-line;font-size:14.5px;line-height:1.7;color:#444;margin:0">{{ $ad->description }}</p></div>
        </div>
    </div>
    @if($related->count())<h3 style="font-size:20px;font-weight:800;margin:32px 0 14px">Related Ads</h3><div class="row g-3">@foreach($related as $r)<div class="col-6 col-md-3"><div style="border:1px solid #eee;border-radius:12px;overflow:hidden"><a href="{{ route('store.show',$r->id) }}"><img src="{{ $r->image ? asset('storage/'.$r->image) : asset('theme/assets/images/no-image.png') }}" style="width:100%;height:170px;object-fit:cover"></a><div style="padding:10px"><div style="font-weight:700;font-size:14px">{{ Str::limit($r->title,40) }}</div><div style="color:{{ $hdrBg }};font-weight:800">Rs. {{ number_format($r->price,0) }}</div></div></div></div>@endforeach</div>@endif
</div>
@endsection
