<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('admin_assets') }}/assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>Admin - {{ config('app.name') }}</title>

    <meta name="description" content="" />


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('admin_assets') }}/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('admin_assets') }}/assets/vendor/css/core.css"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('admin_assets') }}/assets/vendor/css/theme-default.css"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin_assets') }}/assets/css/demo.css" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}/favicon-16x16.png">
    <link rel="manifest" href="{{ asset('') }}/site.webmanifest">

    <!-- Vendors CSS -->
    <link rel="stylesheet"
        href="{{ asset('admin_assets') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="{{ asset('admin_assets') }}/assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script src="https://cdn.korzh.com/metroui/v4.5.1/js/metro.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


    <!-- Helpers -->
    <script src="{{ asset('admin_assets') }}/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('admin_assets') }}/assets/js/config.js"></script>

    <style>
        .badge {
            display: inline !important
        }
    </style>
</head>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @if (!isset($hideLayout) || !$hideLayout)
                <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                    <div class="app-brand demo">
                        <a href="{{ route('home') }}" class="app-brand-link">
                            <span class="app-brand-logo demo">
                                <img src="{{ asset('logo.png') }}" alt="" width="100">
                            </span>

                        </a>

                        <a href="javascript:void(0);"
                            class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                            <i class="bx bx-chevron-left bx-sm align-middle"></i>
                        </a>
                    </div>

                    <div class="menu-inner-shadow"></div>

                    <ul class="menu-inner py-1">
                        <!-- Dashboard -->
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.dashboard') active @endif">
                            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                                <div data-i18n="Analytics">Dashboard</div>
                            </a>
                        </li>

                        <!-- Players Section -->
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Players</span>
                        </li>
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.leagues') active @endif">
                            <a href="{{ route('admin.leagues') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-table"></i>
                                <div data-i18n="Teams">Leagues</div>
                            </a>
                        </li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.players') active @endif">
                            <a href="{{ route('admin.players') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div data-i18n="Players">Players</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.teams') active @endif">
                            <a href="{{ route('admin.teams') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-group"></i>
                                <div data-i18n="Teams">Teams</div>
                            </a>
                        </li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.matches') active @endif">
                            <a href="{{ route('admin.matches') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-football"></i>
                                <div data-i18n="Teams">Matches</div>
                            </a>
                        </li>

                        <li class="menu-item @if (in_array(Route::currentRouteName(), ['admin.seasons.index', 'admin.seasons.create', 'admin.seasons.edit'])) active @endif">
                            <a href="{{ route('admin.seasons.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-calendar"></i>
                                <div data-i18n="Seasons">Seasons</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.users.index') active @endif">
                            <a href="{{ route('admin.users.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                                <div data-i18n="Users">Users</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.certificates') active @endif">
                            <a href="{{ route('admin.certificates') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-badge-check"></i>
                                <div data-i18n="Certificates">Certificates</div>
                            </a>
                        </li>


                        <!-- Blog Section -->
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Content</span>
                        </li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.categories') active @endif">
                            <a href="{{ route('admin.categories') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-category"></i>
                                <div data-i18n="Categories">Categories</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Route::currentRouteName() == 'admin.posts.index') active @endif">
                            <a href="{{ route('admin.posts') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-news"></i>
                                <div data-i18n="Posts">Posts</div>
                            </a>
                        </li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.partners.index') active @endif">
                            <a href="{{ route('admin.partners.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-registered"></i>
                                <div data-i18n="Partners">Partners</div>
                            </a>
                        </li>

                        <!-- Monetization Section -->
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Monetization</span>
                        </li>

                        <li class="menu-item @if (in_array(Route::currentRouteName(), ['subscription-plans.index', 'subscription-plans.create', 'subscription-plans.edit'])) active @endif">
                            <a href="{{ route('admin.subscription-plans.index') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-tag"></i>
                                <div data-i18n="Plans">Subscription Plans</div>
                            </a>
                        </li>

                                        <!-- Blog Section -->
                        <li class="menu-header small text-uppercase">
                            <span class="menu-header-text">Super Admin</span>
                        </li>

                        @if(auth()->user()->super_admin)
                            <li class="menu-item @if (Route::currentRouteName() == 'admin.states') active @endif">
                                <a href="{{ route('admin.states') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-map"></i>
                                    <div data-i18n="States">States</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('admin.admins') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-user-plus"></i>
                                    <div>Manage Admins</div>
                                </a>
                            </li>
                        @endif


                        <!-- Misc Section -->
                        <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.settings') active @endif">
                            <a href="{{ route('admin.settings') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-cog"></i>
                                <div data-i18n="Settings">Settings</div>
                            </a>
                        </li>

                        <li class="menu-item @if (Route::currentRouteName() == 'admin.profile') active @endif">
                            <a href="{{ route('admin.profile') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-id-card"></i>
                                <div data-i18n="Profile">Profile</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="menu-link btn btn-link">
                                    <i class="menu-icon tf-icons bx bx-exit"></i>
                                    <div data-i18n="Logout">Logout</div>
                                </button>
                            </form>
                        </li>

                    </ul>
                </aside>
            @endif
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page @if (isset($hideLayout) && $hideLayout) p-0 @endif">
                @if (!isset($hideLayout) || !$hideLayout)
                    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                        id="layout-navbar">
                        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none ">
                            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                                <i class="bx bx-menu bx-sm"></i>
                            </a>
                        </div>

                        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">


                            <ul class="navbar-nav flex-row align-items-center ms-auto">
                                <!-- Place this tag where you want the button to render. -->
                                <!-- User -->
                                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                        data-bs-toggle="dropdown">
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset('user.png') }}"alt
                                                class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar avatar-online">
                                                            <img src="{{ asset('user.png') }}" alt
                                                                class="w-px-40 h-auto rounded-circle" />
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <span
                                                            class="fw-semibold d-block ">{{ auth()->user()->firstname }}</span>
                                                        <small class="text-muted">Admin</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                        </li>


                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                                <span class="d-flex align-items-center align-middle">
                                                    <i class="flex-shrink-0 bx bx-user me-2"></i>
                                                    <span class="flex-grow-1 align-middle">Profile</span>
                                                </span>
                                            </a>
                                        </li>

                                        <div class="dropdown-divider"></div>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.logout') }}">
                                        <i class="bx bx-power-off me-2"></i>
                                        <span class="align-middle">Log Out</span>
                                    </a>
                                </li>
                            </ul>
                            </li>
                            <!--/ User -->
                            </ul>
                        </div>
                    </nav>
                @endif
                <!-- Content wrapper -->
                <div class="content-wrapper">


                    @include('partials.flash')


                    @yield('content')

                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('admin_assets') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('admin_assets') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ asset('admin_assets') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ asset('admin_assets') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="{{ asset('admin_assets') }}/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('admin_assets') }}/assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="{{ asset('admin_assets') }}/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('admin_assets') }}/assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <!-- Content -->

    @stack('scripts')
</body>

</html>
