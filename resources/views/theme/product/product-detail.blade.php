@extends('theme.layout')

@php
    $gallery = $product->images ? explode(',', $product->images) : [];
    $themeBg = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#111827';
    $themeText = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';
    $currency = $_s['site_currency'] ?? 'PKR';
@endphp

@section('metatags')
    <title>{{ $product->title }}</title>
    <meta name="description" content="{{ $product->meta_description }}">
    <meta name="keywords" content="{{ $product->meta_keywords }}">
@endsection

@section('css')
<style>
    :root {
        --pdp-primary-bg: {{ $themeBg }};
        --pdp-primary-text: {{ $themeText }};
    }

    .product-info p span {
        padding-left: 0px !important;
    }

    .loader {
        border: 3px solid rgba(255, 255, 255, 0.35);
        border-top: 3px solid var(--pdp-primary-text);
        border-radius: 50%;
        width: 20px;
        height: 20px;
        animation: spin 0.9s linear infinite;
        display: inline-block;
        vertical-align: middle;
        margin-left: 8px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-label {
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #333;
        display: inline-block;
        vertical-align: middle;
    }

    /* Modern Product Detail Styling */
    .pdp-meta-card {
        background: #ffffff;
        border: 1px solid #eceef2;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .product-single__title {
        font-size: 26px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 12px;
    }

    .pdp-price-box {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 12px 16px;
        background: #f8f9fb;
        border-radius: 12px;
        border: 1px solid #eceef2;
        margin-bottom: 16px;
    }

    .pdp-price-box .r-price {
        font-size: 22px;
        font-weight: 800;
        color: var(--pdp-primary-bg);
    }

    .pdp-price-box .old-price {
        font-size: 15px !important;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .pdp-info-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f9fafb;
        border: 1px solid #eceef2;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .pdp-info-bar p {
        margin: 0;
        font-weight: 600;
        color: #374151;
    }

    .pdp-swatch-group {
        background: #ffffff;
        border: 1px solid #eceef2;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 14px;
    }

    .pdp-swatch-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 10px;
    }

    .pdp-swatch-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pdp-swatch-options .swatch-element {
        margin: 0 !important;
    }

    .pdp-swatch-options .swatchLbl {
        border-radius: 999px !important;
        padding: 6px 14px !important;
        min-width: 44px;
        height: auto !important;
        line-height: 1.3 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        border: 1px solid #d1d5db !important;
        background: #f3f4f6 !important;
        color: #374151 !important;
        transition: all 0.2s ease;
    }

    .pdp-swatch-options .swatchInput:checked + .swatchLbl {
        background-color: var(--pdp-primary-bg) !important;
        border-color: var(--pdp-primary-bg) !important;
        color: var(--pdp-primary-text) !important;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.14);
    }

    .pdp-action-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .pdp-action-row .product-form__item--quantity {
        margin: 0 !important;
    }

    .pdp-action-row .qtyField {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #d1d5db;
        background: #ffffff;
    }

    .pdp-action-row .product-form__item--submit {
        flex: 1;
        min-width: 180px;
        margin: 0 !important;
    }

    .pdp-add-btn {
        width: 100%;
        border-radius: 11px !important;
        padding: 12px 24px !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        background-color: var(--pdp-primary-bg) !important;
        border: 1px solid var(--pdp-primary-bg) !important;
        color: var(--pdp-primary-text) !important;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .pdp-add-btn:hover:not(:disabled) {
        opacity: 0.92;
        transform: translateY(-1px);
    }

    .pdp-add-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
<div id="page-content" class="template-product">

  <!-- Breadcrumbs -->
  @include('theme.product.breadcrums')
  <!-- End Bredcrumbs -->

  <div class="container py-3">
    <div id="ProductSection-product-template" class="product-template__container prstyle2">

      <!-- #ProductSection product template -->
      <div class="product-single product-single-1">
        <div class="row g-4 align-items-start">
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="product-details-img product-single__photos bottom">

              <!-- Product Images -->
              <div class="zoompro-wrap product-zoom-right pl-20">
                <div class="zoompro-span">
                  @if(count($gallery) > 0)
                    <img class="blur-up lazyload zoompro"
                         data-zoom-image="{{ asset($gallery[0]) }}"
                         src="{{ asset($gallery[0]) }}"
                         alt="{{ $product->title }}" />
                  @endif
                </div>
                <div class="product-buttons">
                  <a href="#" class="btn prlightbox" data-bs-toggle="tooltip" data-bs-placement="left" title="Zoom Image">
                    <i class="icon an an-expand-arrows-alt" aria-hidden="true"></i>
                  </a>
                </div>
              </div>

              <div class="product-thumb product-thumb-1">
                <div id="gallery" class="product-dec-slider-1 product-tab-left">
                  @foreach ($gallery as $img)
                    <a data-image="{{ asset($img) }}"
                       data-zoom-image="{{ asset($img) }}"
                       class="slick-slide slick-cloned active"
                       data-slick-index="-4"
                       aria-hidden="true"
                       tabindex="-1">
                      <img class="blur-up lazyload" src="{{ asset($img) }}" alt="{{ $product->title }}" />
                    </a>
                  @endforeach
                </div>
              </div>

              <div class="lightboximages">
                @foreach ($gallery as $img)
                  <a href="{{ asset($img) }}" data-size="1462x2048"></a>
                @endforeach
              </div>
              <!-- End Product Images -->

            </div>
          </div>

          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <!-- Product Info -->
            <div class="product-single__meta pdp-meta-card">
              <h1 class="product-single__title">{{ $product->title }}</h1>

              <!-- Product Price -->
              <div class="product-single__price product-single__price-product-template pdp-price-box">
                <span class="product-price__price product-price__price-product-template product-price__sale product-price__sale--single">
                  <span id="ProductPrice-product-template">
                    <span class="money">
                      @if($product->selling_price)
                        <span class="old-price">
                          {{ $currency }} {{ $product->selling_price }}
                        </span>
                      @endif
                      <span class="r-price">{{ $currency }} {{ $product->price }}</span>
                    </span>
                  </span>
                </span>
              </div>
              <!-- End Product Price -->

              <!-- Product Description -->
              <div class="product-single__description rte">
                <p class="mb-3 text-muted">{{ $product->short_des }}</p>
              </div>
              <!-- End Product Description -->

              <!-- Product Intro -->
              <div class="product-info pdp-info-bar">
                <p class="product-stock">Availability:
                  <span class="instock badge rounded-pill bg-success-subtle text-success px-3 py-1">In Stock</span>
                  <span class="outstock hide">Unavailable</span>
                </p>
                <p class="product-sku">SKU:
                  <span class="variant-sku">-</span>
                </p>
              </div>

              <div class="product-description mb-3">
                {!! $product->description !!}
              </div>
              <!-- End Product Intro -->

              <!-- Form -->
              <form method="post"
                    action="{{ URL::to('/cart/add_to_cart') }}"
                    id="product_form_10508262282"
                    accept-charset="UTF-8"
                    class="product-form product-form-product-template product-form-border hidedropdown"
                    enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="product_id" value="{{ Crypt::encryptString($product->id) }}" />
                <input type="hidden" name="sku" />
                <input type="hidden" name="price" />

                @foreach ($attributes as $key => $attribute)
                  @php $rowKey = 0; @endphp
                  <div class="swatch clearfix swatch-1 option2 w-100 pdp-swatch-group"
                       data-option-index="1">
                    <div class="product-form__item"
                         data-attribute-id="{{ $attribute['id'] }}">
                      <label class="pdp-swatch-label">{{ $attribute['title'] }}:</label>
                      <div class="pdp-swatch-options">
                        @foreach ($values as $value)
                          @if($value['attribute_id'] == $attribute['id'])
                            <div data-value="{{ $value['id'] }}"
                                 class="swatch-element {{ $value['title'] }} available">
                              <input class="variation_change swatchInput"
                                     @if($rowKey == 0) checked @endif
                                     id="variation_id-{{ $value['id'] }}"
                                     type="radio"
                                     name="attr[{{ $attribute['id'] }}]"
                                     value="{{ $value['id'] }}" />
                              <label class="swatchLbl medium"
                                     for="variation_id-{{ $value['id'] }}"
                                     data-bs-toggle="tooltip"
                                     data-bs-placement="top"
                                     title="{{ $value['title'] }}">{{ $value['title'] }}</label>
                            </div>
                            @php $rowKey += 1; @endphp
                          @endif
                        @endforeach
                      </div>
                    </div>
                  </div>
                @endforeach

                <!-- Product Action -->
                <div class="product-action clearfix pdp-action-row">
                  <div class="product-form__item--quantity">
                    <div class="wrapQtyBtn">
                      <div class="qtyField">
                        <a class="qtyBtn minus" href="javascript:void(0);">
                          <i class="icon an an-minus" aria-hidden="true"></i>
                        </a>
                        <input type="text"
                               name="quantity"
                               value="1"
                               class="variation_change product-form__input qty" />
                        <a class="qtyBtn plus" href="javascript:void(0);">
                          <i class="icon an an-plus" aria-hidden="true"></i>
                        </a>
                      </div>
                    </div>
                  </div>

                  <div class="product-form__item--submit">
                    <button id="addToCartButton"
                            name="cart-type"
                            type="button"
                            value="cart"
                            class="btn product-form__cart-submit pdp-add-btn">
                      <span class="cart_text">Add to cart</span>
                      <span class="loader" style="display: none;"></span>
                    </button>
                  </div>

                  <div class="payment-button" data-shopify="payment-button"></div>
                </div>
              </form>
              <!-- End Form -->

              <!-- Product Feature -->
              <div class="mt-4">
                @include('theme.product.featuresBox')
              </div>
              <!-- End Product Feature -->

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  @include('theme.product.releated')

</div>
@endsection

@section('js')
<script>
    let arrays = [];
    let json = '<?php echo json_encode($variations); ?>';
    const variations = JSON.parse(json);
    const currencySymbol = @json($currency);

    $(".qtyBtn").on("click", function () {
        var qtyField = $(this).parent(".qtyField");
        var oldValue = $(qtyField).find(".qty").val();
        var newVal = 1;

        if ($(this).is(".plus")) {
            newVal = parseInt(oldValue) + 1;
        } else if (oldValue > 1) {
            newVal = parseInt(oldValue) - 1;
        }
        $(qtyField).find(".qty").val(newVal);
        $(qtyField).find(".qty").trigger('change');
    });
</script>

<!-- Photoswipe Gallery -->
<script src="{{ asset('public/theme/assets/js/vendor/photoswipe.min.js') }}"></script>
<script src="{{ asset('public/theme/assets/js/vendor/photoswipe-ui-default.min.js') }}"></script>
<script>
    $(function () {
        var $pswp = $('.pswp')[0],
            image = [],
            getItems = function () {
                var items = [];
                $('.lightboximages a').each(function () {
                    var $href = $(this).attr('href'),
                        $size = $(this).data('size').split('x'),
                        item = {
                            src: $href,
                            w: $size[0],
                            h: $size[1]
                        };
                    items.push(item);
                });
                return items;
            };
        var items = getItems();

        $.each(items, function (index, value) {
            image[index] = new Image();
            image[index].src = value['src'];
        });

        $('.prlightbox').on('click', function (event) {
            event.preventDefault();

            var $index = $(".active-thumb").parent().attr('data-slick-index');
            $index++;
            $index = $index - 1;

            var options = {
                index: $index,
                bgOpacity: 0.9,
                showHideOpacity: true
            };
            var lightBox = new PhotoSwipe($pswp, PhotoSwipeUI_Default, items, options);
            lightBox.init();
        });
    });
</script>

<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="pswp__bg"></div>
    <div class="pswp__scroll-wrap">
        <div class="pswp__container">
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
        </div>
        <div class="pswp__ui pswp__ui--hidden">
            <div class="pswp__top-bar">
                <div class="pswp__counter"></div>
                <button class="pswp__button pswp__button--close" title="Close (Esc)"></button>
                <button class="pswp__button pswp__button--share" title="Share"></button>
                <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>
                <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
                <div class="pswp__preloader">
                    <div class="pswp__preloader__icn">
                        <div class="pswp__preloader__cut">
                            <div class="pswp__preloader__donut"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                <div class="pswp__share-tooltip"></div>
            </div>
            <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button>
            <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button>
            <div class="pswp__caption">
                <div class="pswp__caption__center"></div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('.variation_change').change(function (e) {
            let forms = {
                qty: $('.qty').val(),
                variations: [],
            };

            $('.product-form__item').each(function () {
                let el = $(this);
                let attribute_id = el.attr('data-attribute-id');
                var selectedValue = $(this).find('input[type="radio"]:checked').val();
                forms.variations.push({
                    'attribute': attribute_id,
                    'value': selectedValue,
                });
            });

            var groupedBySku = variations.reduce(function (result, obj) {
                var key = obj.sku;
                result[key] = result[key] || [];
                result[key].push(obj);
                return result;
            }, {});

            var findSku = false;
            var selectedAtributes = forms.variations.map(obj => Number(obj.value));
            for (const key in groupedBySku) {
                if (groupedBySku.hasOwnProperty(key)) {
                    const item = groupedBySku[key];
                    let is_found_sku = [];
                    item.forEach(element => {
                        if (selectedAtributes.includes(element.value_id)) {
                            is_found_sku.push(1);
                        } else {
                            is_found_sku.push(0);
                        }
                    });
                    if (is_found_sku.includes(0) == false) {
                        findSku = item.pop();
                    }
                }
            }

            if (findSku) {
                $('.variant-sku').text(findSku.sku);
                $('.r-price').text(currencySymbol + " " + findSku.price);
                $('.instock')
                    .text('In Stock')
                    .removeClass('bg-danger-subtle text-danger')
                    .addClass('bg-success-subtle text-success')
                    .css('color', '');
                $('.product-form__item--quantity').show();
                if (parseInt($('.product-form__input.qty').val(), 10) <= 0) {
                    $('.product-form__input.qty').val(1);
                }
                $("[name='price']").val(findSku.price);
                $("[name='sku']").val(findSku.variation_id);
                $("#addToCartButton").attr('disabled', false);
            } else {
                $('.product-form__item--quantity').hide();
                $('.product-form__item--quantity .qty').val(0);
                $('.instock')
                    .text('Out Of Stock')
                    .removeClass('bg-success-subtle text-success')
                    .addClass('bg-danger-subtle text-danger')
                    .css('color', '');
                $('.variant-sku').text('-');
                $('.r-price').text('Out Of Stock');
                $("[name='price']").val('');
                $("[name='sku']").val('');

                $("#addToCartButton").attr('disabled', true);
            }
        });

        $('.variation_change').trigger('change');

        $(".product-form__cart-submit").click(function (e) {
            if ($('.product-form__input.qty').val() == 0) {
                $.toast({
                    heading: "error",
                    text: 'Increase Quantity',
                    position: 'top-right',
                    loaderBg: '#ff6849',
                    icon: 'error',
                    hideAfter: 3500,
                    stack: 6,
                });

                return false;
            }

            $('.loader').show();
            $(".product-form__cart-submit").attr('disabled', 'disabled');

            let variations = [];
            $('.product-form__item').each(function () {
                var selectedValue = $(this).find('input[type="radio"]:checked').val();
                variations.push(Number(selectedValue));
            });

            $.ajax({
                type: "get",
                url: site_url + "/cart/add_to_cart",
                data: {
                    type: "add",
                    attr: variations,
                    action: "increament",
                    sku: $('[name="sku"]').val(),
                    quantity: $('[name="quantity"]').val(),
                },
                dataType: "json",
                success: function (response) {
                    $(".product-form__cart-submit").removeAttr('disabled');
                    $.toast({
                        heading: "success",
                        text: response.message,
                        position: 'top-right',
                        loaderBg: '#ff6849',
                        icon: 'success',
                        hideAfter: 3500,
                        stack: 6,
                    });
                    $('.site-header-cart').trigger('click');
                    $('.product-form__input.qty').val(1);
                    $('.loader').hide();
                },
                error: function (response) {
                    $(".product-form__cart-submit").removeAttr('disabled');
                    $.toast({
                        heading: "error",
                        text: response.responseJSON && response.responseJSON.message ? response.responseJSON.message : (response.message ? response.message : 'Error Found'),
                        position: 'top-right',
                        loaderBg: '#ff6849',
                        icon: 'error',
                        hideAfter: 3500,
                        stack: 6,
                    });
                    $('.loader').hide();
                },
            });
        });
    });
</script>
@endsection