@extends('theme.layout')


@section('metatags')
    <title>{{$_s['site_title']}}</title>
    <meta name="description" content="{{$_s['meta_description']}}">
    <meta name="keywords" content="{{$_s['meta_keywords']}}">



@endsection

@section('css')

<style>

</style>

@endsection
@section('content')

<div id="page-content">

        <!-- Home Banner slider -->
          @include('theme.home.slider')
        <!-- End Home Banner slider -->

        <!-- Categories -->
        @include('theme.home.category')
        <!-- End Categories -->
        @include('theme.home.brand')

        <!-- collection -->
            @include('theme.home.collections')

        {{-- End  collection--}}

@php
    $bannerUrl = !empty($_s['home_page_banner']) ? asset($_s['home_page_banner']) : '';
    $heroTextColor = !empty($_s['home_page_text_color']) ? $_s['home_page_text_color'] : '#ffffff';
    $heroBgColor = !empty($_s['home_page_bg_color']) ? $_s['home_page_bg_color'] : '#000000';
@endphp

<div class="section">
    <div class="hero hero--medium hero__overlay bg-size background-parallax"
        style="background-color: {{ $heroBgColor }} !important; @if($bannerUrl) background-image: url('{{ $bannerUrl }}'); @endif background-size: cover; background-position: center center; background-repeat: no-repeat; color: {{ $heroTextColor }} !important;">
        <div class="hero__inner">
            <div class="container">
                <div class="wrap-text text-large center wow fadeIn" style="visibility: visible; animation-name: fadeIn; color: {{ $heroTextColor }} !important;">
                    <p class="mega-small-title" style="color: {{ $heroTextColor }} !important;">{{ $_s['site_title'] ?? '' }}</p>
                    <h2 class="h1 mega-title" style="color: {{ $heroTextColor }} !important;">{{ !empty($_s['home_page_text']) ? $_s['home_page_text'] : 'Best Collection' }}</h2>
                    <p class="mega-subtitle" style="color: {{ $heroTextColor }} !important;">{{ !empty($_s['home_page_details']) ? $_s['home_page_details'] : 'Get Inspired By The Latest And Greatest Trend' }}</p>
                    <a href="{{ URL::to('/shop') }}" class="btn border-btn-1 btn--large" style="color: {{ $heroTextColor }} !important; border-color: {{ $heroTextColor }} !important;">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</div>


        <!-- Popular Products -->
        @include('theme.home.popular_products')

        <!-- End Popular Products -->














    <!-- Store Feature -->
    <div class="d-none store-feature style3 mt-2 mb-2">
        <div class="container">
            <div class="row">
                <div class="col-6 col-sm-6 col-md-3 col-lg-3 mb-3 mb-md-0">
                    <div class="store-info px-3 py-3 text-center">
                        <div class="icons mb-3"><i class="icon an an-truck"></i></div>
                        <div class="store-info-text">
                            <h5 class="text-dark" >Free Worldwide Shipping</h5>
                            <span class="sub-text">Free shipping on all US orders</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-md-3 col-lg-3 mb-3 mb-md-0">
                    <div class="store-info px-3 py-3 text-center">
                        <div class="icons mb-3"><i class="icon an an-money-bill-alt"></i></div>
                        <div class="store-info-text">
                            <h5 class="text-dark">Money Guarantee</h5>
                            <span class="sub-text">30 days money back guarantee</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-md-3 col-lg-3 mb-3 mb-md-0">
                    <div class="store-info px-3 py-3 text-center">
                        <div class="icons mb-3"><i class="icon an an-question-circle"></i></div>
                        <div class="store-info-text">
                            <h5 class="text-dark">Top Notch Support</h5>
                            <span class="sub-text">We support online 24/7 on day</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-6 col-md-3 col-lg-3 mb-3 mb-md-0">
                    <div class="store-info px-3 py-3 text-center">
                        <div class="icons mb-3"><i class="icon an an-lock"></i></div>
                        <div class="store-info-text">
                            <h5>Secure Payments</h5>
                            <span class="sub-text">All payment are Secured, trusted.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Store Feature -->




</div>
@endsection

@section('js')

<script>

    $(document).ready(function () {



    });

    $(document).ready(function(){
        $('.brand-slider').slick({
            infinite: true,
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: true,
            dots: false,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    });

</script>


@endsection
