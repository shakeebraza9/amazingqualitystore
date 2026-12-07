{{-- ===== MEASUREMENT - GENERIC - SEPARATE FILE - NEW UI ===== --}}
@php
    $mData = [];
    if(!empty($product->measure_data)){
        $mData = is_array($product->measure_data) ? $product->measure_data : (json_decode($product->measure_data, true) ?: []);
    }
    $measureImgPath = '';
    if(!empty($product->measure_image)){
        // Agar Filemanager ID ha to path nikal lo, warna direct URL
        $fm = \App\Models\Filemanager::find($product->measure_image);
        $measureImgPath = $fm ? $fm->path : $product->measure_image;
    }
@endphp

<style>
    .measure-card { border-radius: 16px; overflow: hidden; border: 1px solid #e5e7eb; }
    .measure-card .card-header { background: linear-gradient(90deg, #0ea5e9, #0284c7); padding: 16px 20px; }
    .measure-card .card-header h4 { font-size: 16px; font-weight: 800; }
    .measure-card .card-header small { color: #e0f2fe; font-size: 12px; }
    .measure-enable-box { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .measure-enable-box b { font-size: 14px; color: #0c4a6e; }
    .measure-enable-box span { font-size: 12px; color: #64748b; display: block; }
    .measure-type-pills { display: flex; gap: 8px; flex-wrap: wrap; }
    .measure-type-pills label { cursor: pointer; margin: 0; }
    .measure-type-pills input { display: none; }
    .measure-type-pills span { display: inline-block; padding: 8px 16px; border-radius: 999px; background: #f1f5f9; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; color: #475569; transition: .2s; }
    .measure-type-pills input:checked + span { background: #0284c7; border-color: #0284c7; color: #fff; box-shadow: 0 6px 14px rgba(2,132,199,.3); }
    .measure-img-preview { width: 100%; height: 140px; border-radius: 12px; background: #f8fafc; border: 2px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 10px; }
    .measure-img-preview img { width: 100%; height: 100%; object-fit: cover; }
    .measure-img-preview .empty { text-align: center; color: #94a3b8; font-size: 12px; }
    .measure-img-preview .empty .big { font-size: 28px; display: block; }
    .measure-table th { background: #f8fafc !important; font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
    .measure-table td { vertical-align: middle; }
    .measure-table input { border-radius: 8px; }
    .measure-tip { background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 10px 12px; font-size: 12px; color: #92400e; margin-top: 10px; }
</style>

<section class="card measure-card mt-3" id="measureSection">
    <header class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 text-white">📏 Measurement / Size Guide</h4>
                <small>Ye section frontend product page pe alag se dikhega</small>
            </div>
            <span class="badge bg-white text-primary" style="font-size:12px;padding:7px 12px;border-radius:999px">Generic • Shoes / Cloth / Perfume</span>
        </div>
    </header>
    <div class="card-body">
        {{-- TOP ROW - ENABLE + TYPE --}}
        <div class="row g-3">
            <div class="col-md-5">
                <div class="measure-enable-box">
                    <div>
                        <b>📐 Show Measurement?</b>
                        <span>ON karoge to hi product page pe dikhega</span>
                    </div>
                    <input type="checkbox" name="measure_enabled" id="measure_enabled" value="1" {{ !empty($product->measure_enabled) ? 'checked' : '' }} class="js-switch" data-color="#0284c7" />
                </div>
            </div>
            <div class="col-md-7">
                <label class="form-label" style="font-weight:700;font-size:13px">Kis cheez ka Measure ha?</label>
                <div class="measure-type-pills">
                    <label><input type="radio" name="measure_type" value="shoes" {{ ($product->measure_type ?? 'shoes') == 'shoes' ? 'checked' : '' }}><span>👟 Shoes</span></label>
                    <label><input type="radio" name="measure_type" value="cloth" {{ ($product->measure_type ?? '') == 'cloth' ? 'checked' : '' }}><span>👕 Cloth</span></label>
                    <label><input type="radio" name="measure_type" value="perfume" {{ ($product->measure_type ?? '') == 'perfume' ? 'checked' : '' }}><span>🌸 Perfume</span></label>
                    <label><input type="radio" name="measure_type" value="general" {{ ($product->measure_type ?? '') == 'general' ? 'checked' : '' }}><span>📦 General</span></label>
                </div>
                {{-- Hidden select for old JS compatibility --}}
                <select name="measure_type" id="measure_type" class="form-control d-none">
                    <option value="shoes">Shoes</option>
                </select>
            </div>
        </div>

        <hr>

        {{-- TITLE + UNIT + MIN MAX --}}
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" style="font-weight:700">Measure Title</label>
                <input type="text" name="measure_title" id="measure_title" class="form-control" value="{{ $product->measure_title ?? '' }}" placeholder="e.g. Shoe Size & Measurement Guide" />
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:700">Unit</label>
                <input type="text" name="measure_unit" id="measure_unit" class="form-control" value="{{ $product->measure_unit ?? 'CM' }}" placeholder="CM" />
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:700">Min</label>
                <input type="number" step="0.1" name="measure_min" id="measure_min" class="form-control" value="{{ $product->measure_min ?? '' }}" placeholder="22.5" />
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:700">Max</label>
                <input type="number" step="0.1" name="measure_max" id="measure_max" class="form-control" value="{{ $product->measure_max ?? '' }}" placeholder="29.5" />
            </div>
            <div class="col-md-12">
                <label class="form-label" style="font-weight:700">How to Measure Text</label>
                <textarea name="measure_text" id="measure_text" class="form-control" rows="2" placeholder="Place your foot on a paper, mark heel & longest toe...">{{ $product->measure_text ?? '' }}</textarea>
            </div>
        </div>

        <hr>

        {{-- IMAGE - JAISA THUMBNAIL / HOVER IMAGE HA - FILE MANAGER SE --}}
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" style="font-weight:700">🖼️ Measurement Image</label>
                <div class="form-group file_manager_parent">
                    <select placeholder="Select an option" class="file_manager form-control" name="measure_image" id="measure_image">
                        @if(!empty($product->measure_image))
                            <option id="{{ $product->measure_image }}" value="{{ $product->measure_image }}" selected>{{ $product->measure_image }}</option>
                        @else
                            <option value=""></option>
                        @endif
                    </select>
                </div>
                <small style="color:#888;font-size:12px">Thumbnail / Hover Image ki tarah yahan se hi select hoga</small>
            </div>
            <div class="col-md-6">
                <label class="form-label" style="font-weight:700">Preview</label>
                <div class="measure-img-preview" id="measureImgPreview">
                    @if($measureImgPath)
                        <img src="{{ asset($measureImgPath) }}" alt="Measure" />
                    @else
                        <div class="empty"><span class="big">📏</span>No image selected<br>Select from File Manager</div>
                    @endif
                </div>
            </div>
        </div>

        <hr>

        {{-- CHART TABLE --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <label class="form-label mb-0" style="font-weight:800;font-size:14px">📋 Measurement Chart</label>
                <p style="font-size:12px;color:#888;margin:0">Shoes: UK / EU / US / CM &nbsp;•&nbsp; Cloth: Size / Chest / Length</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm" id="addMeasureRow" style="border-radius:999px;padding:7px 16px">+ Add Row</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered measure-table" id="measureTable">
                <thead><tr><th style="width:22%">Col 1 <small>UK / Size</small></th><th style="width:22%">Col 2 <small>EU / Chest</small></th><th style="width:22%">Col 3 <small>US / Length</small></th><th style="width:22%">Col 4 <small>CM / Value</small></th><th style="width:12%">Action</th></tr></thead>
                <tbody id="measureTableBody">
                    @forelse($mData as $i => $row)
                    <tr>
                        <td><input type="text" name="measure_data[{{ $i }}][uk]" class="form-control" value="{{ $row['uk'] ?? '' }}" placeholder="e.g. 7"></td>
                        <td><input type="text" name="measure_data[{{ $i }}][eu]" class="form-control" value="{{ $row['eu'] ?? '' }}" placeholder="e.g. 40"></td>
                        <td><input type="text" name="measure_data[{{ $i }}][us]" class="form-control" value="{{ $row['us'] ?? '' }}" placeholder="e.g. 8"></td>
                        <td><input type="text" name="measure_data[{{ $i }}][cm]" class="form-control" value="{{ $row['cm'] ?? '' }}" placeholder="e.g. 25.5"></td>
                        <td><button type="button" class="btn btn-outline-danger btn-sm removeMeasureRow" style="border-radius:999px">✕ Remove</button></td>
                    </tr>
                    @empty
                    <tr>
                        <td><input type="text" name="measure_data[0][uk]" class="form-control" placeholder="4"></td>
                        <td><input type="text" name="measure_data[0][eu]" class="form-control" placeholder="37"></td>
                        <td><input type="text" name="measure_data[0][us]" class="form-control" placeholder="5"></td>
                        <td><input type="text" name="measure_data[0][cm]" class="form-control" placeholder="22.5"></td>
                        <td><button type="button" class="btn btn-outline-danger btn-sm removeMeasureRow" style="border-radius:999px">✕ Remove</button></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="measure-tip">💡 <b>Tip:</b> Pehle Type select karo, phir chart bharo. Shoes ka chart default UK/EU/US/CM ha, Cloth ke liye wahi boxes me Size/Chest/Length likh do.</div>
    </div>
</section>

<script>
let measureIdx = {{ !empty($mData) ? count($mData) : 1 }};
document.getElementById('addMeasureRow')?.addEventListener('click', function(){
    let tbody = document.getElementById('measureTableBody');
    let tr = document.createElement('tr');
    tr.innerHTML = '<td><input type="text" name="measure_data['+measureIdx+'][uk]" class="form-control" placeholder="e.g. 7"></td><td><input type="text" name="measure_data['+measureIdx+'][eu]" class="form-control" placeholder="e.g. 40"></td><td><input type="text" name="measure_data['+measureIdx+'][us]" class="form-control" placeholder="e.g. 8"></td><td><input type="text" name="measure_data['+measureIdx+'][cm]" class="form-control" placeholder="e.g. 25.5"></td><td><button type="button" class="btn btn-outline-danger btn-sm removeMeasureRow" style="border-radius:999px">✕ Remove</button></td>';
    tbody.appendChild(tr);
    measureIdx++;
});
document.addEventListener('click', function(e){
    if(e.target.classList.contains('removeMeasureRow') || e.target.closest('.removeMeasureRow')) (e.target.closest('tr')).remove();
});
// Type pills -> hidden select sync (taake purana JS bhi chale)
document.querySelectorAll('input[name="measure_type"][type="radio"]').forEach(r=>{
    r.addEventListener('change', function(){ document.getElementById('measure_type').value = this.value; });
});
// Image preview - jab file_manager se select ho
$(document).on('change', '#measure_image', function(){
    let val = $(this).val();
    if(val){
        // Agar val ID ha to preview ke liye usi ko try karo, warna text hi dikhega
        $('#measureImgPreview').html('<img src="'+val+'" onerror="this.parentElement.innerHTML=\'<div class=\'empty\'><span class=\'big\'>✅</span>Image Selected<br><small>'+val+'</small></div>\'">');
    }
});
// Filemanager select2 ko dobara init karo (thumbnail wali tarah)
if(window.jQuery && $.fn.select2){ $('#measure_image').select2({ width: '100%' }); }
</script>