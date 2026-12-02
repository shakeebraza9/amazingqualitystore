@php
    $topBarBg = !empty($_s['header_bg_color']) ? $_s['header_bg_color'] : '#000000';
    $topBarColor = !empty($_s['header_color']) ? $_s['header_color'] : '#ffffff';
@endphp

<style>
    .top-header {
        background: {{ $topBarBg }} !important;
        color: {{ $topBarColor }} !important;
        width: 100%;
        overflow: hidden;
    }

    .top-header p,
    .top-header a,
    .top-header i {
        color: {{ $topBarColor }} !important;
        margin-bottom: 0;
    }

    .top-header .top-header-inner {
        min-height: 36px;
        padding: 6px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 8px;
    }

    .top-header .phone-no {
        font-size: 12px;
        white-space: nowrap;
    }

    .top-header .top-header_middle-text {
        font-size: 12px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .top-header .social-icons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .top-header .social-icons li {
        display: inline-flex;
        align-items: center;
    }

    @media (max-width: 575.98px) {
        .top-header .top-header-inner {
            min-height: 34px;
            padding: 5px 4px;
            gap: 6px;
        }

        .top-header .phone-no {
            font-size: 11px;
        }

        .top-header .top-header_middle-text {
            font-size: 11px;
            max-width: 130px;
        }

        .top-header .social-icons {
            gap: 8px;
        }

        .top-header .social-icons__link i {
            font-size: 12px;
        }
    }
</style>

<div class="top-header d-block" style="background: {{ $topBarBg }} !important;">
    <div class="container-fluid">
        <div class="top-header-inner">
            <!-- Phone -->
            @if(!empty($_s['phone_number']))
                <div class="d-flex align-items-center">
                    <p class="phone-no" style="color: {{ $topBarColor }} !important;">
                        <i class="icon an an-phone me-1" style="color: {{ $topBarColor }} !important;"></i>
                        <a href="tel:{{ $_s['phone_number'] }}" style="color: {{ $topBarColor }} !important; text-decoration: none;">
                            {{ $_s['phone_number'] }}
                        </a>
                    </p>
                </div>
            @endif

            <!-- Middle Text (Mobile & Desktop) -->
            @if(!empty($_s['topbar_title']))
                <div class="text-center flex-grow-1 px-1">
                    <p class="top-header_middle-text" style="color: {{ $topBarColor }} !important;">
                        {{ $_s['topbar_title'] }}
                    </p>
                </div>
            @endif

            <!-- Social Icons (Mobile & Desktop) -->
            <div class="header-social">
                <ul class="justify-content-end list--inline social-icons">
                    @if(!empty($_s['facebook_link']))
                        <li>
                            <a class="social-icons__link"
                               href="{{ $_s['facebook_link'] }}"
                               target="_blank"
                               data-bs-toggle="tooltip"
                               data-bs-placement="bottom"
                               title="Facebook"
                               style="color: {{ $topBarColor }} !important;">
                                <i class="icon an an-facebook" style="color: {{ $topBarColor }} !important;"></i>
                                <span class="icon__fallback-text">Facebook</span>
                            </a>
                        </li>
                    @endif

                    @if(!empty($_s['twitter_link']))
                        <li>
                            <a class="social-icons__link"
                               href="{{ $_s['twitter_link'] }}"
                               target="_blank"
                               data-bs-toggle="tooltip"
                               data-bs-placement="bottom"
                               title="Twitter"
                               style="color: {{ $topBarColor }} !important;">
                                <i class="icon an an-twitter" style="color: {{ $topBarColor }} !important;"></i>
                                <span class="icon__fallback-text">Twitter</span>
                            </a>
                        </li>
                    @endif

                    @if(!empty($_s['instagram_link']))
                        <li>
                            <a class="social-icons__link"
                               href="{{ $_s['instagram_link'] }}"
                               target="_blank"
                               data-bs-toggle="tooltip"
                               data-bs-placement="bottom"
                               title="Instagram"
                               style="color: {{ $topBarColor }} !important;">
                                <i class="icon an an-instagram" style="color: {{ $topBarColor }} !important;"></i>
                                <span class="icon__fallback-text">Instagram</span>
                            </a>
                        </li>
                    @endif

                    @if(!empty($_s['youtube_link']))
                        <li>
                            <a class="social-icons__link"
                               href="{{ $_s['youtube_link'] }}"
                               target="_blank"
                               data-bs-toggle="tooltip"
                               data-bs-placement="bottom"
                               title="YouTube"
                               style="color: {{ $topBarColor }} !important;">
                                <i class="icon an an-youtube" style="color: {{ $topBarColor }} !important;"></i>
                                <span class="icon__fallback-text">YouTube</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Top Header -->

<style>
    .admin-top-navbar.navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        padding: 0 12px;
        min-height: 60px;
    }

    .admin-top-navbar .navbar-header {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .admin-top-navbar .navbar-collapse {
        display: flex !important;
        flex-basis: auto !important;
        flex-grow: 1;
        align-items: center;
        justify-content: space-between;
    }

    .admin-top-navbar .navbar-nav {
        display: flex;
        flex-direction: row;
        align-items: center;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .admin-top-navbar .profile-pic img {
        width: 34px;
        height: 34px;
        object-fit: cover;
        border-radius: 50%;
    }

    @media (max-width: 767.98px) {
        .admin-top-navbar .navbar-header {
            width: auto !important;
            min-width: 0 !important;
            margin-right: 4px;
        }

        .admin-top-navbar .navbar-brand {
            padding: 6px 4px !important;
            margin-right: 0;
        }

        .admin-top-navbar .navbar-brand img {
            max-height: 26px;
            width: auto;
        }

        .admin-top-navbar .nav-link {
            padding: 8px 8px !important;
        }

        .admin-top-navbar .u-pro .dropdown-menu {
            position: absolute !important;
            right: 0 !important;
            left: auto !important;
        }
    }
</style>

<nav class="navbar top-navbar navbar-expand-md navbar-dark admin-top-navbar">
    <div class="navbar-header">
        <a class="navbar-brand" href="{{ URL::to('/admin/dashboard') }}">
            <b>
                <img src="{{ asset('admin/assets/images/logo-icon.png') }}" class="dark-logo" alt="logo" />
                <img src="{{ asset('admin/assets/images/logo-light-icon.png') }}" class="light-logo" alt="logo" />
            </b>
            <span>
                <img src="{{ asset('admin/assets/images/logo-text.png') }}" alt="homepage" class="dark-logo" />
                <img src="{{ asset('admin/assets/images/logo-light-text.png') }}" alt="homepage" class="light-logo" />
            </span>
        </a>
    </div>

    <div class="navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)" aria-label="Toggle navigation">
                    <i class="ti-menu"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)" aria-label="Toggle sidebar">
                    <i class="icon-menu"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav my-lg-0 ms-auto">
            <li class="nav-item dropdown u-pro">
                <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic d-flex align-items-center"
                   href="javascript:void(0)"
                   data-bs-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">
                    @if(auth()->user()->image && auth()->user()->image->filename)
                        <img src="/public/filemanager/{{ auth()->user()->image->filename }}" alt="user" class="">
                    @else
                        <img src="{{ asset('admin/assets/images/users/1.jpg') }}" alt="user" class="">
                    @endif
                    <span class="d-none d-md-inline ms-2">{{ Auth::user()->name }} &nbsp;<i class="fa fa-angle-down"></i></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end animated flipInY">
                    <a href="{{ route('profile') }}" class="dropdown-item">
                        <i class="ti-user"></i> My Profile
                    </a>
                    <a href="javascript:void(0)" class="right-side-toggle dropdown-item">
                        <i class="ti-settings"></i> Settings
                    </a>
                    <a href="{{ URL::to('/admin/logout') }}" class="dropdown-item">
                        <i class="fa fa-power-off"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>