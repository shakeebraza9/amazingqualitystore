@php
    $relThemeBg = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#111827';
    $relThemeText = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';
    $relCurrency = $_s['site_currency'] ?? 'PKR';

    $isRelInStock = function ($model) {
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

<style>
    :root {
        --rel-primary-bg: {{ $relThemeBg }};
        --rel-primary-text: {{ $relThemeText }};
    }

    .modern-related-wrapper {
        margin-top: 48px;
        padding-top: 28px;
        border-top: 1px solid #e5e7eb;
    }

    .modern-related-wrapper .productPageSlider .slick-slide {
        padding: 0 10px 16px;
        height: auto;
    }

    .modern-related-wrapper .productPageSlider .slick-track {
        display: flex !important;
        align-items: stretch;
    }

    .modern-related-wrapper .productPageSlider .slick-slide > div,
    .modern-related-wrapper .productPageSlider .slick-slide .item {
        height: 100%;
    }

    .rel-modern-card {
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

    .rel-modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
        border-color: rgba(17, 24, 39, 0.16);
    }

    .rel-card-media {
        position: relative;
        background: #f8f9fb;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }

    .rel-card-media a {
        display: block;
        width: 100%;
        height: 100%;
    }

    .rel-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.35s ease, transform 0.4s ease;
    }

    .rel-card-media img.hover-img {
        position: absolute;
        inset: 0;
        opacity: 0;
    }

    .rel-modern-card:hover .rel-card-media img.hover-img {
        opacity: 1;
        transform: scale(1.04);
    }

    .rel-modern-card:hover .rel-card-media img.primary-img {
        transform: scale(1.03);
    }

    .rel-sale-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background-color: var(--rel-primary-bg);
        color: var(--rel-primary-text);
    }

    .rel-stock-pill {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .rel-stock-pill.in-stock {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .rel-stock-pill.out-of-stock {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .rel-card-body {
        padding: 15px 13px 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 9px;
        flex-grow: 1;
        justify-content: space-between;
    }

    .rel-card-title {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .rel-card-title a {
        color: #1f2937;
        text-decoration: none;
    }

    .rel-card-title a:hover {
        color: var(--rel-primary-bg);
    }

    .rel-swatches-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 22px;
    }

    .rel-color-swatch {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #d1d5db;
        cursor: pointer;
        padding: 0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .rel-color-swatch:hover,
    .rel-color-swatch.active {
        transform: scale(1.15);
        box-shadow: 0 0 0 2px var(--rel-primary-bg);
    }

    .rel-color-swatch.is-out-of-stock {
        opacity: 0.45;
    }

    .rel-var-chip {
        font-size: 11px;
        font-weight: 500;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .rel-var-chip:hover,
    .rel-var-chip.active {
        background-color: var(--rel-primary-bg);
        color: var(--rel-primary-text);
        border-color: var(--rel-primary-bg);
    }

    .rel-var-chip.is-out-of-stock {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fecaca;
        text-decoration: line-through;
        opacity: 0.8;
    }

    .rel-card-price {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .rel-price-current {
        font-size: 14px;
        font-weight: 700;
        color: var(--rel-primary-bg);
    }

    .rel-price-old {
        font-size: 12px;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .rel-view-more-btn {
        display: inline-block;
        width: 100%;
        text-align: center;
        padding: 8px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        background-color: var(--rel-primary-bg);
        color: var(--rel-primary-text);
        border: 1px solid var(--rel-primary-bg);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .rel-view-more-btn:hover {
        opacity: 0.92;
        color: var(--rel-primary-text);
        transform: translateY(-1px);
    }
</style>

<!-- Related Product Slider -->
<div class="related-product grid-products modern-related-wrapper">
    <header class="section-header">
        <h2 class="section-header__title text-center h2">
            <span>You may also like</span>
        </h2>
    </header>

    <div class="productPageSlider">
        @foreach ($releated_products as $rel)
            @php
                $relHasDiscount = !empty($rel->selling_price) && is_numeric($rel->selling_price) && is_numeric($rel->price) && $rel->selling_price > $rel->price;
                $relDiscountPercent = $relHasDiscount ? round((($rel->selling_price - $rel->price) / $rel->selling_price) * 100) : 0;
                $relVars = $rel->variations ?? ($rel->variants ?? collect());
                $relInStock = $isRelInStock($rel);
            @endphp

            <div class="col-12 item">
                <div class="rel-modern-card">
                    <div class="rel-card-media">
                        @if($relHasDiscount && $relDiscountPercent > 0)
                            <span class="rel-sale-badge">-{{ $relDiscountPercent }}%</span>
                        @endif

                        <span class="rel-stock-pill {{ $relInStock ? 'in-stock' : 'out-of-stock' }}">
                            {{ $relInStock ? 'In Stock' : 'Out of Stock' }}
                        </span>

                        <a href="{{ URL::to('/products') }}/{{ $rel->slug }}">
                            <img class="primary-img blur-up lazyload"
                                 data-src="{{ asset($rel->image) }}"
                                 src="{{ asset($rel->image) }}"
                                 alt="{{ $rel->title }}"
                                 title="{{ $rel->title }}" />

                            @if(!empty($rel->hover_image))
                                <img class="hover-img blur-up lazyload"
                                     data-src="{{ asset($rel->hover_image) }}"
                                     src="{{ asset($rel->hover_image) }}"
                                     alt="{{ $rel->title }}"
                                     title="{{ $rel->title }}" />
                            @endif
                        </a>
                    </div>

                    <div class="rel-card-body">
                        <h4 class="rel-card-title">
                            <a href="{{ URL::to('/products') }}/{{ $rel->slug }}">{{ $rel->title }}</a>
                        </h4>

                        @if(count($relVars) > 0)
                            <div class="rel-swatches-wrap">
                                @foreach($relVars->take(4) as $vIndex => $var)
                                    @php
                                        $varLabel = $var->title ?? $var->name ?? $var->size ?? $var->color ?? $var->value ?? 'Option';
                                        $varColor = $var->color_code ?? $var->hex ?? (preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) ($var->color ?? '')) ? $var->color : null);
                                        $varPrice = $var->price ?? $rel->price;
                                        $varOldPrice = $var->selling_price ?? $rel->selling_price;
                                        $varInStock = $isRelInStock($var);
                                    @endphp

                                    @if($varColor)
                                        <button type="button"
                                                class="rel-color-swatch {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
                                                style="background-color: {{ $varColor }};"
                                                title="{{ $varLabel }} ({{ $varInStock ? 'In Stock' : 'Out of Stock' }})"
                                                data-price="{{ $varPrice }}"
                                                data-old-price="{{ $varOldPrice }}"
                                                data-in-stock="{{ $varInStock ? '1' : '0' }}">
                                        </button>
                                    @else
                                        <button type="button"
                                                class="rel-var-chip {{ $vIndex === 0 ? 'active' : '' }} {{ $varInStock ? '' : 'is-out-of-stock' }}"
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

                        <div class="rel-card-price">
                            @if(!empty($rel->selling_price) && $rel->selling_price != $rel->price)
                                <span class="rel-price-old">{{ $relCurrency }} {{ $rel->selling_price }}</span>
                            @endif
                            <span class="rel-price-current">{{ $relCurrency }} {{ $rel->price }}</span>
                        </div>

                        <a href="{{ URL::to('/products') }}/{{ $rel->slug }}" class="rel-view-more-btn">
                            {{ $relInStock ? 'View More' : 'View Details (Out of Stock)' }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
<!-- End Related Product Slider -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    var relCurrency = @json($relCurrency);

    document.querySelectorAll('.rel-modern-card').forEach(function (card) {
        var swatches = card.querySelectorAll('.rel-color-swatch, .rel-var-chip');
        var currentPriceEl = card.querySelector('.rel-price-current');
        var oldPriceEl = card.querySelector('.rel-price-old');
        var stockPill = card.querySelector('.rel-stock-pill');
        var viewMoreBtn = card.querySelector('.rel-view-more-btn');

        swatches.forEach(function (swatch) {
            swatch.addEventListener('click', function () {
                swatches.forEach(function (s) { s.classList.remove('active'); });
                swatch.classList.add('active');

                var newPrice = swatch.getAttribute('data-price');
                var newOldPrice = swatch.getAttribute('data-old-price');
                var inStock = swatch.getAttribute('data-in-stock') === '1';

                if (currentPriceEl && newPrice) {
                    currentPriceEl.textContent = relCurrency + ' ' + newPrice;
                }
                if (oldPriceEl && newOldPrice && parseFloat(newOldPrice) > parseFloat(newPrice)) {
                    oldPriceEl.textContent = relCurrency + ' ' + newOldPrice;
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