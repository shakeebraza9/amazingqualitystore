<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Post an Ad</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{background:#f4f4f5;color:#111827;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
    .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:14px 0;position:sticky;top:0;z-index:20}
    .topbar a{text-decoration:none}
    .page-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:28px;box-shadow:0 2px 14px rgba(0,0,0,.03)}
    .section-head{display:flex;gap:12px;align-items:flex-start;margin-bottom:20px}
    .step-num{width:32px;height:32px;flex:0 0 32px;border-radius:50%;background:#111827;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
    .section-title{font-size:15px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin:0}
    .section-subtitle{font-size:13px;color:#6b7280;margin:2px 0 0}
    .form-label{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#374151}
    .form-control,.form-select{border-radius:8px;border:1px solid #d1d5db;padding:11px 12px;font-size:14px}
    .form-control:focus,.form-select:focus{border-color:#111827;box-shadow:0 0 0 3px rgba(17,24,39,.08)}
    .form-control.is-missing,.form-select.is-missing{border-color:#ef4444 !important}
    .form-control[readonly]{background:#f3f4f6}
    .spec-box{background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:20px;margin-top:8px}
    .spec-box-title{font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:14px}
    .qty-option-grid{display:flex;flex-direction:column;gap:10px}
    .qty-option-card{background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:10px 12px}
    .qty-option-card.is-selected{border-color:#111827;background:#f3f4f6}
    .qty-option-head{display:flex;align-items:center;flex-wrap:wrap;gap:10px}
    .qty-option-head label{display:inline-flex;align-items:center;gap:7px;margin:0;font-size:13px;font-weight:600;cursor:pointer;min-width:130px}
    .qty-option-head .item-qty-input{width:82px;padding:5px 7px;font-size:12px;border:1px solid #111827;border-radius:6px}
    .qty-option-head .item-price-input{width:105px;padding:5px 7px;font-size:12px;border:1px solid #111827;border-radius:6px}
    .mini-hint{font-size:11px;color:#9ca3af}
    .nested-box{margin-top:10px;margin-left:26px;padding:12px;background:#fff;border:1px dashed #d1d5db;border-radius:8px}
    .nested-title{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#6b7280;margin-bottom:10px}
    .nested-title span{color:#111827}
    .color-row{display:flex;align-items:center;flex-wrap:wrap;gap:8px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:7px 10px;margin-bottom:6px}
    .color-row.is-selected{border-color:#111827;background:#f3f4f6}
    .color-row label{display:inline-flex;align-items:center;gap:7px;margin:0;font-size:12.5px;font-weight:600;cursor:pointer;min-width:125px}
    .color-dot{width:16px;height:16px;border-radius:50%;border:1px solid #d1d5db;display:inline-block;flex-shrink:0}
    .color-row .item-qty-input{width:72px;padding:5px 7px;font-size:12px;border:1px solid #111827;border-radius:6px}
    .color-row .item-price-input{width:95px;padding:5px 7px;font-size:12px;border:1px solid #111827;border-radius:6px}
    .summary-box{background:#111827;color:#fff;border-radius:8px;padding:12px 16px;font-size:12.5px;line-height:1.8}
    .dropzone{border:2px dashed #d1d5db;border-radius:12px;background:#f9fafb;padding:22px;text-align:center;cursor:pointer;transition:.2s}
    .dropzone:hover,.dropzone.drag-over{border-color:#111827;background:#f3f4f6}
    .dropzone .dz-title{font-weight:700;font-size:14px}
    .dropzone .dz-sub{font-size:12px;color:#6b7280}
    .dropzone.has-file{border-style:solid;border-color:#111827}
    .cover-preview{width:100%;max-width:220px;height:220px;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;background:#fff;margin:0 auto;position:relative;display:none}
    .cover-preview img{width:100%;height:100%;object-fit:cover}
    .cover-preview .c-badge{position:absolute;top:8px;left:8px;background:#111827;color:#fff;font-size:10px;font-weight:700;padding:3px 9px;border-radius:999px}
    .cover-preview .c-remove{position:absolute;top:8px;right:8px;width:24px;height:24px;border:0;border-radius:50%;background:#ef4444;color:#fff;font-size:14px;line-height:1}
    .gallery-grid{display:flex;flex-wrap:wrap;gap:12px;margin-top:14px}
    .gallery-item{width:112px;height:112px;border-radius:10px;overflow:hidden;position:relative;border:1px solid #e5e7eb;background:#fff;cursor:grab;flex:0 0 112px}
    .gallery-item.dragging{opacity:.4}
    .gallery-item img{width:100%;height:100%;object-fit:cover;display:block}
    .gallery-item .g-remove{position:absolute;top:5px;right:5px;width:22px;height:22px;border:0;border-radius:50%;background:#ef4444;color:#fff;font-size:13px;line-height:1;display:flex;align-items:center;justify-content:center}
    .gallery-item .g-drag{position:absolute;bottom:5px;right:5px;background:rgba(0,0,0,.6);color:#fff;font-size:10px;padding:2px 6px;border-radius:999px}
    .progress-wrap{height:6px;background:#e5e7eb;border-radius:999px;overflow:hidden}
    .progress-bar-fill{height:100%;background:#111827;width:0%;transition:.3s}
    .btn-editorial{background:#111827;color:#fff;border:1px solid #111827;border-radius:999px;padding:13px 30px;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
    .btn-editorial:disabled{background:#d1d5db !important;border-color:#d1d5db !important;color:#6b7280 !important;cursor:not-allowed}
    .btn-editorial:not(:disabled):hover{background:#000}
    .hint{font-size:12px;color:#6b7280}
    .missing-note{font-size:12px;color:#ef4444;display:none}
    .missing-note.show{display:block}
    .ajax-toast{position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;display:none}
    .btn-editorial .spinner{width:14px;height:14px;border:2px solid #fff;border-top-color:transparent;border-radius:50%;display:inline-block;animation:spin .7s linear infinite;vertical-align:-2px;margin-right:6px}
    @keyframes spin{to{transform:rotate(360deg)}}
    .upload-progress{display:none;margin-top:10px}
</style>
</head>
<body>
@php
    use Illuminate\Support\Str;

    // Rang ke dots ke liye (key hamesha lowercase)
    $colorMap = [
        'black'=>'#111','white'=>'#f8f8f8','navy'=>'#1e3a5f','navy blue'=>'#1e3a5f','beige'=>'#e8dcc8',
        'grey'=>'#9ca3af','gray'=>'#9ca3af','brown'=>'#7c4a2d','blue'=>'#2563eb','red'=>'#dc2626',
        'green'=>'#16a34a','pink'=>'#ec4899','maroon'=>'#7f1d1d','cream'=>'#fef3c7','olive'=>'#6b7c2e','khaki'=>'#c3b091',
    ];

    // "Your Posted Ads" table me details ko sahi dikhane ke liye
    $fmtDetail = function ($val) use (&$fmtDetail) {
        if (!is_array($val)) return e($val);
        if (isset($val['enabled']) || isset($val['variants'])) {
            $parts = [];
            foreach (($val['enabled'] ?? []) as $opt => $on) {
                $colors = $val['variants'][$opt]['colors'] ?? [];
                if (!empty($colors)) {
                    $cs = [];
                    foreach ($colors as $cn => $cd) {
                        $cs[] = e($cn) . ' (Qty: ' . e($cd['qty'] ?? 0) . ', Rs. ' . e($cd['price'] ?? 0) . ')';
                    }
                    $parts[] = '<b>' . e($opt) . ':</b> ' . implode(', ', $cs);
                } else {
                    $parts[] = '<b>' . e($opt) . ':</b> Qty ' . e($val['qty'][$opt] ?? 0) . ', Rs. ' . e($val['price'][$opt] ?? 0);
                }
            }
            return implode(' | ', $parts);
        }
        return e(implode(', ', array_map(fn($v) => is_array($v) ? json_encode($v) : $v, $val)));
    };
@endphp

<div class="ajax-toast alert alert-success py-2 px-3 small shadow" id="ajaxToast"></div>
<div class="topbar"><div class="container d-flex justify-content-between align-items-center"><a href="{{ url('/') }}" class="text-dark fw-bold small text-uppercase" style="letter-spacing:.12em">← Back to Store</a><div class="d-flex align-items-center gap-3 small"><a href="{{ url('/profile') }}" class="text-muted">Profile</a><a href="{{ url('/your-orders') }}" class="text-muted">Your Orders</a><a href="{{ url('/customers-orders') }}" class="text-muted">Customers Orders</a></div></div></div>

<div class="container py-4" style="max-width:980px">
    <div class="page-card mb-3 py-3">
        <div class="d-flex justify-content-between small fw-semibold mb-2"><span>Ad Completion</span><span id="progressText">0% complete</span></div>
        <div class="progress-wrap"><div class="progress-bar-fill" id="progressFill"></div></div>
        <div class="missing-note mt-2" id="missingNote">Please fill all required fields + cover image + at least 1 gallery photo to publish.</div>
    </div>
    <div class="alert alert-success py-2 px-3 small rounded-3 mb-3 d-none" id="ajaxSuccessBox"></div>
    <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3 d-none" id="ajaxErrorBox"><ul class="mb-0 ps-3" id="ajaxErrorList"></ul></div>

    <form method="POST" action="{{ route('user.post_ad.store') }}" enctype="multipart/form-data" id="postAdForm">
        @csrf

        {{-- ============ STEP 1 ============ --}}
        <div class="page-card mb-3">
            <div class="section-head"><div class="step-num">1</div><div><h1 class="section-title">Post an Ad</h1><p class="section-subtitle">Basic details — category fields will open automatically</p></div></div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Category *</label>
                    <select id="category" name="category" class="form-select" required onchange="onCategoryChange()">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)<option value="{{ $cat->name }}" {{ old('category')==$cat->name?'selected':'' }}>{{ $cat->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-8"><label class="form-label">Ad Title *</label><input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" placeholder="e.g. Premium Kurti - Cotton" maxlength="70" required><div class="hint mt-1"><span id="titleCount">{{ strlen(old('title','')) }}</span>/70 characters</div></div>
                <div class="col-12"><label class="form-label">Description *</label><textarea id="description" name="description" rows="3" class="form-control" placeholder="Condition, reason for selling, delivery, etc..." required>{{ old('description') }}</textarea></div>
            </div>
        </div>

        {{-- ============ STEP 2 : SPECIFICATIONS ============ --}}
        <div class="page-card mb-3" id="specSection" style="display:none">
            <div class="section-head"><div class="step-num">2</div><div><h2 class="section-title">Specifications</h2><p class="section-subtitle">Auto fields based on category</p></div></div>

            @foreach($categories as $cat)
                @php
                    $fieldsForCat = $categoryFields->get($cat->name, collect());
                    $slug         = Str::slug($cat->name);
                    $subTypes     = $fieldsForCat->whereNotNull('sub_type')->pluck('sub_type')->unique()->values();

                    // Color options ka source (Cloths ke liye) -> har size ke andar dikhenge
                    $colorField   = $fieldsForCat->first(fn($f) => in_array($f->field_name, ['colors','color','colour']) && $f->field_type === 'checkbox');
                    $colorOptions = $colorField ? ($colorField->options ?? []) : [];
                    $nestedColors = ($cat->name === 'Cloths') && !empty($colorOptions);

                    $commonFields = $fieldsForCat->whereNull('sub_type');
                    if ($nestedColors) {
                        // Alag se colors checkbox nahi dikhana, wo size ke andar aayega
                        $commonFields = $commonFields->reject(fn($f) => $f->field_name === $colorField->field_name);
                    }
                @endphp

                @if($fieldsForCat->isNotEmpty())
                <div class="col-12 category-dynamic-group d-none" id="cat-group-{{ $slug }}">
                    <div class="spec-box">
                        <div class="spec-box-title">{{ $cat->name }} Specifications</div>

                        @if($commonFields->isNotEmpty())
                        <div class="row g-3 {{ $subTypes->isNotEmpty() ? 'mb-3' : '' }}">
                            @foreach($commonFields as $field)
                                @php
                                    $oldVal     = old("details.{$field->field_name}");
                                    $isQtyField = in_array($field->field_type, ['checkbox_qty', 'checkbox_qty_price']);
                                    $withColors = $isQtyField && $nestedColors;
                                    $colClass   = $isQtyField ? 'col-12' : 'col-md-3';
                                @endphp
                                <div class="{{ $colClass }}">
                                    <label class="form-label">{{ $field->field_label }} @if($field->is_required)*@endif</label>

                                    {{-- SELECT --}}
                                    @if($field->field_type === 'select')
                                        <select name="details[{{ $field->field_name }}]" class="form-select" {{ $field->is_required ? 'required' : '' }}>
                                            <option value="">-- Select --</option>
                                            @foreach(($field->options ?? []) as $opt)<option value="{{ $opt }}" {{ $oldVal == $opt ? 'selected' : '' }}>{{ $opt }}</option>@endforeach
                                        </select>

                                    {{-- NUMBER --}}
                                    @elseif($field->field_type === 'number')
                                        <input type="number" name="details[{{ $field->field_name }}]" value="{{ $oldVal }}" class="form-control" placeholder="{{ $field->placeholder }}" {{ $field->is_required ? 'required' : '' }}>

                                    {{-- SIZE / VOLUME  ->  QTY + PRICE  (+ COLORS for Cloths) --}}
                                    @elseif($isQtyField)
                                        @php
                                            $oldEnabled  = old("details.{$field->field_name}.enabled", []);
                                            $oldQty      = old("details.{$field->field_name}.qty", []);
                                            $oldPrice    = old("details.{$field->field_name}.price", []);
                                            $oldVariants = old("details.{$field->field_name}.variants", []);
                                        @endphp
                                        <div class="qty-option-grid">
                                            @foreach(($field->options ?? []) as $opt)
                                                @php
                                                    $isChecked = !empty($oldEnabled[$opt]);
                                                    $optKey    = md5($field->field_name.'_'.$opt);
                                                @endphp
                                                <div class="qty-option-card {{ $isChecked ? 'is-selected' : '' }}">
                                                    <div class="qty-option-head">
                                                        <label>
                                                            <input type="checkbox" class="qty-toggle-checkbox"
                                                                   data-qty-target="qty-{{ $optKey }}" data-price-target="price-{{ $optKey }}" data-nested-target="nested-{{ $optKey }}"
                                                                   name="details[{{ $field->field_name }}][enabled][{{ $opt }}]" value="1" {{ $isChecked ? 'checked' : '' }} onchange="toggleQtyInput(this)">
                                                            <span>{{ $opt }}</span>
                                                        </label>

                                                        @if($withColors)
                                                            <span class="mini-hint">↓ is size ke colors select karo, har color ki Qty + Price bharo</span>
                                                        @else
                                                            <input type="number" min="0" id="qty-{{ $optKey }}" name="details[{{ $field->field_name }}][qty][{{ $opt }}]" value="{{ $oldQty[$opt] ?? '' }}" class="item-qty-input {{ $isChecked ? '' : 'd-none' }}" placeholder="Qty" {{ $isChecked ? '' : 'disabled' }}>
                                                            <input type="number" step="0.01" min="0" id="price-{{ $optKey }}" name="details[{{ $field->field_name }}][price][{{ $opt }}]" value="{{ $oldPrice[$opt] ?? '' }}" class="item-price-input {{ $isChecked ? '' : 'd-none' }}" placeholder="Price Rs." {{ $isChecked ? '' : 'disabled' }}>
                                                        @endif
                                                    </div>

                                                    {{-- Is size ke COLORS (har color ki apni qty + price) --}}
                                                    @if($withColors)
                                                    <div class="nested-box {{ $isChecked ? '' : 'd-none' }}" id="nested-{{ $optKey }}">
                                                        <div class="nested-title">🎨 <span>{{ $opt }}</span> — colors, Qty + Price</div>
                                                        @foreach($colorOptions as $color)
                                                            @php
                                                                $oc           = $oldVariants[$opt]['colors'][$color] ?? null;
                                                                $colorChecked = is_array($oc) && !empty($oc['enabled']);
                                                                $cQty         = $colorChecked ? ($oc['qty'] ?? '') : '';
                                                                $cPrice       = $colorChecked ? ($oc['price'] ?? '') : '';
                                                                $cKey         = md5($field->field_name.'_'.$opt.'_'.$color);
                                                                $hex          = $colorMap[strtolower(trim($color))] ?? '#ddd';
                                                                $cBase        = "details[{$field->field_name}][variants][{$opt}][colors][{$color}]";
                                                            @endphp
                                                            <div class="color-row {{ $colorChecked ? 'is-selected' : '' }}">
                                                                <label>
                                                                    <input type="checkbox" class="color-toggle-checkbox"
                                                                           data-qty-target="cqty-{{ $cKey }}" data-price-target="cprice-{{ $cKey }}"
                                                                           name="{{ $cBase }}[enabled]" value="1" {{ $colorChecked ? 'checked' : '' }} onchange="toggleColorInputs(this)">
                                                                    <span class="color-dot" style="background:{{ $hex }}"></span><span>{{ $color }}</span>
                                                                </label>
                                                                <input type="number" min="0" id="cqty-{{ $cKey }}" name="{{ $cBase }}[qty]" value="{{ $cQty }}" class="item-qty-input {{ $colorChecked ? '' : 'd-none' }}" placeholder="Qty" {{ $colorChecked ? '' : 'disabled' }}>
                                                                <input type="number" step="0.01" min="0" id="cprice-{{ $cKey }}" name="{{ $cBase }}[price]" value="{{ $cPrice }}" class="item-price-input {{ $colorChecked ? '' : 'd-none' }}" placeholder="Price Rs." {{ $colorChecked ? '' : 'disabled' }}>
                                                            </div>
                                                        @endforeach
                                                        <div class="mini-hint">Example: S tick → Black tick → Qty 5, Price 1500 + White tick → Qty 3, Price 1600</div>
                                                    </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                        @if($withColors)
                                            <div class="mini-hint mt-2">Har tick kiye hue Size me kam se kam 1 Color + uski Qty + Price zaroori ha. Aap jitne chahein sizes tick kar sakte hain, har size ke colors alag honge.</div>
                                        @else
                                            <div class="mini-hint mt-2">Jo options tick karoge unki apni Qty + Price bharni ha.</div>
                                        @endif

                                    {{-- CHECKBOX (multi select) --}}
                                    @elseif($field->field_type === 'checkbox')
                                        @php $checkedArr = is_array($oldVal) ? $oldVal : []; @endphp
                                        <div class="d-flex flex-wrap gap-2 pt-1">
                                            @foreach(($field->options ?? []) as $opt)
                                                <label class="small d-inline-flex align-items-center gap-1"><input type="checkbox" name="details[{{ $field->field_name }}][]" value="{{ $opt }}" {{ in_array($opt, $checkedArr) ? 'checked' : '' }}> {{ $opt }}</label>
                                            @endforeach
                                        </div>

                                    {{-- TEXT --}}
                                    @else
                                        <input type="text" name="details[{{ $field->field_name }}]" value="{{ $oldVal }}" class="form-control" placeholder="{{ $field->placeholder }}" {{ $field->is_required ? 'required' : '' }}>
                                    @endif
                                </div>
                            @endforeach

                            @if($subTypes->isNotEmpty())
                                <div class="col-md-4"><label class="form-label">Property Sub-Type *</label>
                                    <select class="form-select subtype-selector" name="details[property_type]" data-parent-slug="{{ $slug }}" onchange="onSubTypeChange('{{ $slug }}')">
                                        @foreach($subTypes as $sub)<option value="{{ $sub }}" {{ old('details.property_type') == $sub ? 'selected' : '' }}>{{ $sub }}</option>@endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                        @endif

                        {{-- SUB-TYPE PANELS (Real Estate) --}}
                        @if($subTypes->isNotEmpty())
                            @foreach($subTypes as $index => $sub)
                                @php $subFields = $fieldsForCat->where('sub_type', $sub); $subSlug = Str::slug($sub); @endphp
                                <div class="subtype-panel-{{ $slug }} row g-3 {{ $index > 0 ? 'd-none' : '' }}" id="subpanel-{{ $slug }}-{{ $subSlug }}">
                                    @foreach($subFields as $field)
                                        @php $oldVal = old("details.{$field->field_name}"); @endphp
                                        <div class="col-md-3"><label class="form-label">{{ $field->field_label }} @if($field->is_required)*@endif</label>
                                            @if($field->field_type === 'select')
                                                <select name="details[{{ $field->field_name }}]" class="form-select"><option value="">-- Select --</option>@foreach(($field->options ?? []) as $opt)<option value="{{ $opt }}" {{ $oldVal == $opt ? 'selected' : '' }}>{{ $opt }}</option>@endforeach</select>
                                            @elseif($field->field_type === 'number')
                                                <input type="number" name="details[{{ $field->field_name }}]" value="{{ $oldVal }}" class="form-control" placeholder="{{ $field->placeholder }}">
                                            @elseif($field->field_type === 'checkbox')
                                                @php $checkedArr = is_array($oldVal) ? $oldVal : []; @endphp
                                                <div class="d-flex flex-wrap gap-2 pt-1">@foreach(($field->options ?? []) as $opt)<label class="small d-inline-flex align-items-center gap-1"><input type="checkbox" name="details[{{ $field->field_name }}][]" value="{{ $opt }}" {{ in_array($opt, $checkedArr) ? 'checked' : '' }}> {{ $opt }}</label>@endforeach</div>
                                            @else
                                                <input type="text" name="details[{{ $field->field_name }}]" value="{{ $oldVal }}" class="form-control" placeholder="{{ $field->placeholder }}">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                @endif
            @endforeach

            <div class="col-12 d-none mt-3" id="summaryWrap"><div class="summary-box" id="summaryBox"></div></div>
        </div>

        {{-- ============ STEP 3 ============ --}}
        <div class="page-card mb-3">
            <div class="section-head"><div class="step-num">3</div><div><h2 class="section-title">Price & Contact</h2><p class="section-subtitle">Buyer will contact you on this number</p></div></div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Price / Demand *</label><input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" class="form-control" placeholder="0.00" required><div class="hint mt-1" id="basePriceHint"></div></div>
                <div class="col-md-4"><label class="form-label">Contact Phone *</label><input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+92 300 1234567" required></div>
                <div class="col-md-4"><label class="form-label">City *</label><input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control" placeholder="e.g. Karachi, Lahore" required></div>
            </div>
        </div>

        {{-- ============ STEP 4 ============ --}}
        <div class="page-card mb-3">
            <div class="section-head"><div class="step-num">4</div><div><h2 class="section-title">Product Image *</h2><p class="section-subtitle">This single image will show on profile, product card & listing. JPG, PNG, WEBP — Max 2MB</p></div></div>
            <input type="file" id="coverInput" name="image" accept="image/*" hidden>
            <div class="row g-3 align-items-center">
                <div class="col-md-7"><div class="dropzone" id="coverDropzone"><div style="font-size:28px">🖼</div><div class="dz-title">Drag & drop cover photo here or click to upload</div><div class="dz-sub">Single image only — this is your main product photo</div><div class="mt-2"><span class="badge bg-dark">+ Upload Cover Photo</span></div></div><div class="hint mt-2" id="coverHint">No cover photo selected yet — 1 cover photo is required.</div><div class="alert alert-warning py-2 px-3 small mt-2 d-none" id="coverError"></div></div>
                <div class="col-md-5 text-center"><div class="cover-preview" id="coverPreview"><span class="c-badge">COVER / PROFILE IMAGE</span><button type="button" class="c-remove" onclick="removeCover()">×</button><img id="coverPreviewImg" src="" alt="Cover preview"></div></div>
            </div>
        </div>

        {{-- ============ STEP 5 ============ --}}
        <div class="page-card mb-3">
            <div class="section-head"><div class="step-num">5</div><div><h2 class="section-title">Gallery *</h2><p class="section-subtitle">More photos for product detail page. Drag to reorder — Max 8 photos, each max 2MB</p></div></div>
            <input type="file" id="galleryInput" name="images[]" accept="image/*" multiple hidden>
            <div class="dropzone" id="galleryDropzone"><div style="font-size:28px">📸</div><div class="dz-title">Drag & drop gallery photos here or click to add</div><div class="dz-sub">JPG, PNG, WEBP • Max 8 • Drag to change order</div><div class="mt-2"><span class="badge bg-dark">+ Add Gallery Photos</span></div></div>
            <div class="gallery-grid" id="galleryGrid"></div>
            <div class="hint mt-2" id="galleryHint">No gallery photos yet — at least 1 gallery photo is required.</div>
            <div class="alert alert-warning py-2 px-3 small mt-2 d-none" id="galleryError"></div>
        </div>

        <div class="page-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div><div class="fw-bold small">Ready to publish?</div><div class="hint">All * fields + cover image + 1 gallery photo must be filled, then button will enable.</div><div class="upload-progress" id="uploadProgress"><div class="progress-wrap mt-2"><div class="progress-bar-fill" id="uploadFill" style="width:0%"></div></div><small class="hint" id="uploadText">Uploading... 0%</small></div></div>
            <button type="submit" class="btn-editorial" id="publishBtn" disabled><span id="publishBtnText">Publish Ad →</span></button>
        </div>
    </form>

    {{-- ============ MY ADS ============ --}}
    <div class="page-card mt-3">
        <div class="d-flex justify-content-between align-items-center"><div><h2 class="section-title">Your Posted Ads (<span id="myAdsCount">{{ $myAds->count() }}</span>)</h2><p class="section-subtitle">Manage the ads you have listed</p></div><span class="badge bg-dark" id="myAdsLiveBadge" style="display:none">● LIVE - New ad added</span></div>
        <div id="myAdsEmpty" @if(!$myAds->isEmpty()) style="display:none" @endif><p class="text-muted small mb-0">No ads posted yet.</p></div>
        <div class="table-responsive" id="myAdsTableWrap" @if($myAds->isEmpty()) style="display:none" @endif>
            <table class="table align-middle small mb-0">
                <thead class="table-light"><tr><th>Cover</th><th>Title & Specifications</th><th>Category</th><th>Price</th><th>Gallery</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody id="myAdsBody">
                @foreach($myAds as $ad)
                <tr id="ad-row-{{ $ad->id }}">
                    <td>@if($ad->image)<img src="{{ asset('storage/'.$ad->image) }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px">@else<span class="text-muted">N/A</span>@endif</td>
                    <td>
                        <div class="fw-semibold">{{ $ad->title }}</div>
                        <div class="text-muted" style="font-size:11px">
                            @if($ad->city)<span class="me-2"><strong>City:</strong> {{ $ad->city }}</span>@endif
                            @if(!empty($ad->details))
                                @foreach($ad->details as $key => $val)
                                    <div><strong>{{ ucwords(str_replace('_',' ',$key)) }}:</strong> {!! $fmtDetail($val) !!}</div>
                                @endforeach
                            @endif
                        </div>
                    </td>
                    <td>{{ $ad->category ?? '-' }}</td>
                    <td class="fw-semibold">{{ number_format($ad->price,2) }}</td>
                    <td><span class="badge bg-secondary">{{ $ad->gallery->count() }} photos</span></td>
                    <td><span class="badge bg-dark text-uppercase" style="font-size:10px">{{ $ad->status }}</span></td>
                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 ajax-delete-btn" data-id="{{ $ad->id }}" data-url="{{ route('user.post_ad.delete',$ad) }}" style="font-size:11px">Delete</button></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let galleryFiles=[]; let coverFile=null; let dragIdx=null;
const form=document.getElementById('postAdForm');
const coverDz=document.getElementById('coverDropzone'), coverInput=document.getElementById('coverInput'),
      galDz=document.getElementById('galleryDropzone'), galInput=document.getElementById('galleryInput'),
      grid=document.getElementById('galleryGrid');
const csrf=document.querySelector('meta[name="csrf-token"]').content;
const VARIANT_CATS=['Cloths','Perfumes'];   // in categories me price variants se auto aati ha

function slugify(s){return (s||'').toString().toLowerCase().trim().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'')}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}

/* ---------- group enable / disable ---------- */
function setGroupDisabled(c,d){
    c.querySelectorAll('input,select,textarea').forEach(el=>{
        if(el.classList.contains('item-qty-input') || el.classList.contains('item-price-input')){
            const colorRow=el.closest('.color-row');
            if(colorRow){
                const colorCb=colorRow.querySelector('.color-toggle-checkbox');
                const sizeCb=colorRow.closest('.qty-option-card')?.querySelector('.qty-toggle-checkbox');
                const ok=!d && colorCb && colorCb.checked && sizeCb && sizeCb.checked;
                el.disabled=!ok; el.classList.toggle('d-none',!ok); return;
            }
            const card=el.closest('.qty-option-card');
            const cb=card ? card.querySelector('.qty-toggle-checkbox') : null;
            const ok=!d && cb && cb.checked;
            el.disabled=!ok; el.classList.toggle('d-none',!ok);
        } else el.disabled=d;
    });
}

/* ---------- SIZE / VOLUME tick ---------- */
function toggleQtyInput(cb){
    const q=document.getElementById(cb.dataset.qtyTarget);
    const p=document.getElementById(cb.dataset.priceTarget);
    const nested=document.getElementById(cb.dataset.nestedTarget);
    const card=cb.closest('.qty-option-card');
    const hidden=cb.closest('.category-dynamic-group')?.classList.contains('d-none');
    const active=cb.checked && !hidden;
    if(q){ q.disabled=!active; q.classList.toggle('d-none',!active); if(active && !q.value) q.value=1; }
    if(p){ p.disabled=!active; p.classList.toggle('d-none',!active); }
    if(nested){
        nested.classList.toggle('d-none',!active);
        if(!active){ nested.querySelectorAll('.color-toggle-checkbox').forEach(cc=>{ cc.checked=false; toggleColorInputs(cc); }); }
    }
    card?.classList.toggle('is-selected',active);
    updateSummary(); validateForm();
}

/* ---------- COLOR tick (size ke andar) ---------- */
function toggleColorInputs(cb){
    const row=cb.closest('.color-row');
    row?.classList.toggle('is-selected',cb.checked);
    const q=document.getElementById(cb.dataset.qtyTarget);
    const p=document.getElementById(cb.dataset.priceTarget);
    if(q){ q.disabled=!cb.checked; q.classList.toggle('d-none',!cb.checked); if(cb.checked && !q.value) q.value=1; }
    if(p){ p.disabled=!cb.checked; p.classList.toggle('d-none',!cb.checked); if(!cb.checked) p.value=''; }
    if(!cb.checked && q) q.value='';
    updateSummary(); validateForm();
}

/* ---------- CATEGORY change ---------- */
function onCategoryChange(){
    const catVal=document.getElementById('category').value;
    const slug=slugify(catVal);
    document.querySelectorAll('.category-dynamic-group').forEach(g=>{g.classList.add('d-none'); setGroupDisabled(g,true)});
    document.getElementById('specSection').style.display=slug?'block':'none';

    const priceInput=document.getElementById('price');
    const hint=document.getElementById('basePriceHint');
    const isVar=VARIANT_CATS.includes(catVal);
    if(priceInput.dataset.auto==='1' && !isVar){ priceInput.value=''; }
    priceInput.dataset.auto=isVar?'1':'0';
    priceInput.required=!isVar;
    priceInput.readOnly=isVar;
    hint.textContent=isVar ? 'Ye price automatically sab se kam variant price se set hogi (starting price).' : '';

    if(!slug){ updateSummary(); validateForm(); return; }
    const ag=document.getElementById('cat-group-'+slug); if(!ag){ updateSummary(); validateForm(); return; }
    ag.classList.remove('d-none'); setGroupDisabled(ag,false);
    ag.querySelectorAll('.qty-toggle-checkbox:checked').forEach(cb=>toggleQtyInput(cb));
    ag.querySelectorAll('.color-toggle-checkbox:checked').forEach(cb=>toggleColorInputs(cb));
    const ss=ag.querySelector('.subtype-selector'); if(ss) onSubTypeChange(slug);
    updateSummary(); validateForm();
}
function onSubTypeChange(slug){
    const ag=document.getElementById('cat-group-'+slug); if(!ag) return;
    const ss=ag.querySelector('.subtype-selector'); const sub=ss?slugify(ss.value):'';
    ag.querySelectorAll('.subtype-panel-'+slug).forEach(p=>{p.classList.add('d-none'); setGroupDisabled(p,true)});
    if(sub){const ap=document.getElementById('subpanel-'+slug+'-'+sub); if(ap){ap.classList.remove('d-none'); setGroupDisabled(ap,false)}}
    validateForm();
}

/* ---------- SUMMARY + auto price ---------- */
function updateSummary(){
    const cat=document.getElementById('category').value;
    const wrap=document.getElementById('summaryWrap'), box=document.getElementById('summaryBox');
    const priceInput=document.getElementById('price');
    if(!VARIANT_CATS.includes(cat)){ wrap.classList.add('d-none'); return; }
    const group=document.getElementById('cat-group-'+slugify(cat));
    if(!group){ wrap.classList.add('d-none'); return; }

    const lines=[]; const prices=[];
    group.querySelectorAll('.qty-option-card').forEach(card=>{
        const sizeCb=card.querySelector('.qty-toggle-checkbox'); if(!sizeCb || !sizeCb.checked) return;
        const name=sizeCb.closest('label').querySelector('span').textContent.trim();
        const rows=card.querySelectorAll('.color-row');
        if(rows.length){
            const colors=[]; let totalQty=0;
            rows.forEach(row=>{
                const cCb=row.querySelector('.color-toggle-checkbox'); if(!cCb || !cCb.checked) return;
                const cName=row.querySelectorAll('label span')[1].textContent.trim();
                const cQty=row.querySelector('.item-qty-input')?.value || '?';
                const cPrice=row.querySelector('.item-price-input')?.value || '?';
                totalQty+=parseInt(cQty)||0;
                const pf=parseFloat(cPrice); if(!isNaN(pf)) prices.push(pf);
                colors.push(esc(cName)+' (Qty: '+esc(cQty)+', Rs. '+esc(cPrice)+')');
            });
            lines.push('<b>'+esc(name)+':</b> Total Qty: '+totalQty+' | '+(colors.length?colors.join(', '):'⚠ koi color select nahi'));
        } else {
            const q=card.querySelector('.item-qty-input')?.value || '?';
            const p=card.querySelector('.item-price-input')?.value || '?';
            const pf=parseFloat(p); if(!isNaN(pf)) prices.push(pf);
            lines.push('<b>'+esc(name)+':</b> Qty: '+esc(q)+' | Rs. '+esc(p));
        }
    });

    priceInput.value = prices.length ? Math.min(...prices) : '';
    if(!lines.length){ wrap.classList.add('d-none'); return; }
    wrap.classList.remove('d-none');
    box.innerHTML=(cat==='Cloths'?'👕':'🧴')+' <b>Ye save hoga:</b><br>'+lines.join('<br>');
}

/* ---------- COVER ---------- */
coverDz.addEventListener('click',()=>coverInput.click());
coverDz.addEventListener('dragover',e=>{e.preventDefault();coverDz.classList.add('drag-over')});
coverDz.addEventListener('dragleave',()=>coverDz.classList.remove('drag-over'));
coverDz.addEventListener('drop',e=>{e.preventDefault();coverDz.classList.remove('drag-over');setCover(e.dataTransfer.files[0])});
coverInput.addEventListener('change',e=>{setCover(e.target.files[0]);coverInput.value=''});
function showCoverError(m){const el=document.getElementById('coverError');el.classList.toggle('d-none',!m);el.textContent=m||''}
function setCover(file){showCoverError('');if(!file)return;if(!file.type.startsWith('image/')){showCoverError('Please select an image file.');return}if(file.size>2*1024*1024){showCoverError('Cover image must be max 2MB.');return}coverFile=file;const dt=new DataTransfer();dt.items.add(file);coverInput.files=dt.files;document.getElementById('coverPreviewImg').src=URL.createObjectURL(file);document.getElementById('coverPreview').style.display='block';coverDz.classList.add('has-file');document.getElementById('coverHint').textContent='Cover photo selected — this will show on profile & product card.';validateForm()}
function removeCover(){coverFile=null;coverInput.value='';document.getElementById('coverPreview').style.display='none';coverDz.classList.remove('has-file');document.getElementById('coverHint').textContent='No cover photo selected yet — 1 cover photo is required.';validateForm()}

/* ---------- GALLERY ---------- */
galDz.addEventListener('click',()=>galInput.click());
galDz.addEventListener('dragover',e=>{e.preventDefault();galDz.classList.add('drag-over')});
galDz.addEventListener('dragleave',()=>galDz.classList.remove('drag-over'));
galDz.addEventListener('drop',e=>{e.preventDefault();galDz.classList.remove('drag-over');addFiles([...e.dataTransfer.files])});
galInput.addEventListener('change',e=>{addFiles([...e.target.files]);galInput.value=''});
function showGalleryError(m){const el=document.getElementById('galleryError');el.classList.toggle('d-none',!m);el.textContent=m||''}
function addFiles(files){showGalleryError('');for(const f of files){if(!f.type.startsWith('image/'))continue;if(f.size>2*1024*1024){showGalleryError(f.name+' is over 2MB, skipped.');continue}if(galleryFiles.length>=8){showGalleryError('Max 8 gallery photos allowed.');break}galleryFiles.push(f)}renderGallery();syncGalleryInput();validateForm()}
function renderGallery(){grid.innerHTML='';galleryFiles.forEach((f,i)=>{const d=document.createElement('div');d.className='gallery-item';d.draggable=true;d.dataset.idx=i;d.innerHTML=`<button type="button" class="g-remove" onclick="removePhoto(${i})">×</button><img src="${URL.createObjectURL(f)}"><span class="g-drag">⇕ Drag</span>`;d.addEventListener('dragstart',()=>{dragIdx=i;d.classList.add('dragging')});d.addEventListener('dragend',()=>{dragIdx=null;d.classList.remove('dragging')});d.addEventListener('dragover',e=>e.preventDefault());d.addEventListener('drop',e=>{e.preventDefault();if(dragIdx===null||dragIdx===i)return;const [m]=galleryFiles.splice(dragIdx,1);galleryFiles.splice(i,0,m);renderGallery();syncGalleryInput();validateForm()});grid.appendChild(d)});document.getElementById('galleryHint').textContent=galleryFiles.length?`${galleryFiles.length}/8 gallery photos — drag to reorder.`:'No gallery photos yet — at least 1 gallery photo is required.'}
function removePhoto(i){galleryFiles.splice(i,1);renderGallery();syncGalleryInput();validateForm()}
function syncGalleryInput(){const dt=new DataTransfer();galleryFiles.forEach(f=>dt.items.add(f));galInput.files=dt.files}

/* ---------- VALIDATION ---------- */
function isVisible(el){return el.offsetParent!==null && !el.closest('.d-none')}
function validateForm(){
    let total=0,filled=0;
    document.querySelectorAll('#postAdForm [required]').forEach(el=>{if(!isVisible(el)||el.disabled)return;total++;let ok=el.type==='checkbox'?el.checked:el.value.toString().trim()!=='';if(ok)el.classList.remove('is-missing');else el.classList.add('is-missing');if(ok)filled++});
    total+=2; if(coverFile)filled++; if(galleryFiles.length>0)filled++;
    const pct=total?Math.round(filled/total*100):0;
    document.getElementById('progressFill').style.width=pct+'%';
    document.getElementById('progressText').textContent=pct+'% complete';
    const allOk=(filled===total);
    document.getElementById('publishBtn').disabled=!allOk;
    document.getElementById('missingNote').classList.toggle('show',!allOk);
    return allOk;
}
document.addEventListener('input',e=>{if(e.target.id==='title')document.getElementById('titleCount').textContent=e.target.value.length; if(e.target.classList.contains('item-qty-input')||e.target.classList.contains('item-price-input')) updateSummary(); validateForm()});
document.addEventListener('change',validateForm);

/* ---------- TOAST / ERRORS ---------- */
function showToast(msg, isError=false){const t=document.getElementById('ajaxToast'); t.textContent=msg; t.className='ajax-toast alert py-2 px-3 small shadow '+(isError?'alert-danger':'alert-success'); t.style.display='block'; setTimeout(()=>t.style.display='none', 4000);}
function showAjaxErrors(errors){const box=document.getElementById('ajaxErrorBox'), list=document.getElementById('ajaxErrorList'); list.innerHTML=''; Object.values(errors).flat().forEach(m=>{const li=document.createElement('li'); li.textContent=m; list.appendChild(li)}); box.classList.remove('d-none'); box.scrollIntoView({behavior:'smooth'});}
function hideAjaxErrors(){ document.getElementById('ajaxErrorBox').classList.add('d-none'); }

/* ---------- SUBMIT ---------- */
function checkVariants(){
    // Cloths / Perfumes: kam se kam 1 size/volume + uski qty + price (+ cloths me colors)
    const cat=document.getElementById('category').value;
    if(!VARIANT_CATS.includes(cat)) return '';
    const group=document.getElementById('cat-group-'+slugify(cat));
    if(!group) return '';
    let bad=''; let any=false;
    group.querySelectorAll('.qty-option-card').forEach(card=>{
        const scb=card.querySelector('.qty-toggle-checkbox'); if(!scb || !scb.checked) return;
        any=true;
        const name=scb.closest('label').querySelector('span').textContent.trim();
        const hasNested=card.querySelector('.color-row');
        if(hasNested){
            const checked=card.querySelectorAll('.color-toggle-checkbox:checked');
            if(!checked.length){ bad=bad||(name+' select kiya ha lekin koi Color select nahi kiya.'); return; }
            checked.forEach(cc=>{
                const row=cc.closest('.color-row');
                const q=row.querySelector('.item-qty-input')?.value;
                const p=row.querySelector('.item-price-input')?.value;
                if(!q || !p) bad=bad||(name+' me kisi Color ki Qty ya Price missing ha.');
            });
        } else {
            const q=card.querySelector('.item-qty-input')?.value;
            const p=card.querySelector('.item-price-input')?.value;
            if(!q || !p) bad=bad||(name+' ki Qty ya Price missing ha.');
        }
    });
    if(!any) return (cat==='Cloths'?'Kam se kam 1 Size':'Kam se kam 1 Volume')+' select karo.';
    return bad;
}
form.addEventListener('submit', function(e){
    e.preventDefault();
    const bad=checkVariants();
    if(bad){ alert(bad); return; }
    if(!validateForm()){ alert('Please fill all required fields + cover image + 1 gallery photo first.'); document.getElementById('missingNote').scrollIntoView({behavior:'smooth'}); return; }
    hideAjaxErrors();
    const fd = new FormData(form);
    fd.delete('images[]'); galleryFiles.forEach(f => fd.append('images[]', f));
    if(coverFile) { fd.delete('image'); fd.append('image', coverFile); }
    const btn=document.getElementById('publishBtn'); const btnText=document.getElementById('publishBtnText');
    btn.disabled=true; btnText.innerHTML='<span class="spinner"></span> Publishing...';
    document.getElementById('uploadProgress').style.display='block';
    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.upload.onprogress = function(ev){ if(ev.lengthComputable){ const p=Math.round(ev.loaded/ev.total*100); document.getElementById('uploadFill').style.width=p+'%'; document.getElementById('uploadText').textContent='Uploading... '+p+'%'; } };
    xhr.onload = function(){
        btn.disabled=false; btnText.textContent='Publish Ad →'; document.getElementById('uploadProgress').style.display='none';
        let res={}; try{ res=JSON.parse(xhr.responseText); }catch(err){ res={}; }
        if(xhr.status===200 && res.success){
            showToast(res.message || 'Ad published successfully!');
            document.getElementById('ajaxSuccessBox').textContent=res.message || 'Ad published successfully!';
            document.getElementById('ajaxSuccessBox').classList.remove('d-none');
            prependNewAd(res.ad); resetAdForm();
        } else if(xhr.status===422 && res.errors){ showAjaxErrors(res.errors); showToast('Please fix the errors below.', true); }
        else { showAjaxErrors({general:[res.message || 'Something went wrong. Please try again.']}); showToast('Failed to publish ad.', true); }
        validateForm();
    };
    xhr.onerror = function(){ btn.disabled=false; btnText.textContent='Publish Ad →'; document.getElementById('uploadProgress').style.display='none'; showToast('Network error. Please try again.', true); };
    xhr.send(fd);
});

/* ---------- details ko readable text me badalna ---------- */
function fmtDetail(v){
    if(v===null||v===undefined) return '';
    if(typeof v!=='object') return esc(v);
    if(Array.isArray(v)) return v.map(x=>typeof x==='object'?esc(JSON.stringify(x)):esc(x)).join(', ');
    if(v.enabled || v.variants){
        const parts=[];
        Object.keys(v.enabled||{}).forEach(opt=>{
            const colors=(v.variants&&v.variants[opt])?v.variants[opt].colors:null;
            if(colors && Object.keys(colors).length){
                parts.push('<b>'+esc(opt)+':</b> '+Object.entries(colors).map(([cn,cd])=>esc(cn)+' (Qty: '+esc(cd.qty??0)+', Rs. '+esc(cd.price??0)+')').join(', '));
            } else {
                parts.push('<b>'+esc(opt)+':</b> Qty '+esc((v.qty||{})[opt]??0)+', Rs. '+esc((v.price||{})[opt]??0));
            }
        });
        return parts.join(' | ');
    }
    return esc(Object.entries(v).map(([a,b])=>a+': '+(typeof b==='object'?JSON.stringify(b):b)).join(', '));
}

function prependNewAd(ad){
    if(!ad) return;
    const body=document.getElementById('myAdsBody'); const wrap=document.getElementById('myAdsTableWrap');
    document.getElementById('myAdsEmpty').style.display='none'; wrap.style.display='block';
    const countEl=document.getElementById('myAdsCount'); countEl.textContent=parseInt(countEl.textContent||'0')+1;
    const badge=document.getElementById('myAdsLiveBadge'); badge.style.display='inline-block'; setTimeout(()=>badge.style.display='none', 5000);
    const cover = ad.image ? '/storage/'+ad.image : '';
    const details = ad.details || {}; let specHtml='';
    for(const k in details){
        specHtml+=`<div><strong>${esc(k.replaceAll('_',' '))}:</strong> ${fmtDetail(details[k])}</div>`;
    }
    const galleryCount = ad.gallery ? ad.gallery.length : 0;
    const tr=document.createElement('tr'); tr.id='ad-row-'+ad.id; tr.style.background='#f0fdf4';
    tr.innerHTML=`<td>${cover?`<img src="${esc(cover)}" style="width:48px;height:48px;object-fit:cover;border-radius:8px">`:'N/A'}</td><td><div class="fw-semibold">${esc(ad.title)}</div><div class="text-muted" style="font-size:11px"><span class="me-2"><strong>City:</strong> ${esc(ad.city||'')}</span>${specHtml}</div></td><td>${esc(ad.category||'-')}</td><td class="fw-semibold">${Number(ad.price).toFixed(2)}</td><td><span class="badge bg-secondary">${galleryCount} photos</span></td><td><span class="badge bg-dark text-uppercase" style="font-size:10px">${esc(ad.status)}</span></td><td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 ajax-delete-btn" data-id="${ad.id}" data-url="/user/post-ad/${ad.id}" style="font-size:11px">Delete</button></td>`;
    body.prepend(tr); tr.scrollIntoView({behavior:'smooth', block:'center'}); setTimeout(()=>tr.style.background='', 3000);
}

function resetAdForm(){
    form.reset(); galleryFiles=[]; coverFile=null; renderGallery(); syncGalleryInput(); removeCover();
    document.getElementById('titleCount').textContent='0'; document.getElementById('specSection').style.display='none';
    document.querySelectorAll('.category-dynamic-group').forEach(g=>{g.classList.add('d-none'); setGroupDisabled(g,true)});
    document.querySelectorAll('.qty-option-card,.color-row').forEach(el=>el.classList.remove('is-selected'));
    document.querySelectorAll('.nested-box').forEach(el=>el.classList.add('d-none'));
    document.getElementById('summaryWrap').classList.add('d-none');
    const pi=document.getElementById('price'); pi.readOnly=false; pi.required=true; pi.dataset.auto='0'; document.getElementById('basePriceHint').textContent='';
    validateForm(); window.scrollTo({top:0, behavior:'smooth'});
}

/* ---------- DELETE ---------- */
document.addEventListener('click', function(e){
    const btn=e.target.closest('.ajax-delete-btn'); if(!btn) return;
    if(!confirm('Delete this ad?')) return;
    const row=document.getElementById('ad-row-'+btn.dataset.id);
    fetch(btn.dataset.url, { method:'DELETE', headers:{'X-CSRF-TOKEN':csrf,'X-Requested-With':'XMLHttpRequest','Accept':'application/json'} }).then(r=>r.json()).then(res=>{
        if(res.success){ row?.remove(); const countEl=document.getElementById('myAdsCount'); countEl.textContent=Math.max(0, parseInt(countEl.textContent||'1')-1); if(document.getElementById('myAdsBody').children.length===0){ document.getElementById('myAdsTableWrap').style.display='none'; document.getElementById('myAdsEmpty').style.display='block'; } showToast(res.message || 'Ad deleted.'); }
        else showToast('Delete failed.', true);
    }).catch(()=>showToast('Delete failed.', true));
});

document.addEventListener('DOMContentLoaded',()=>{onCategoryChange();validateForm()});
</script>
</body>
</html>