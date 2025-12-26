<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'AfriSportPro - Building Africa’s Next Generation of Football Legends') | AfriSportPro</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />


    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">


    <!-- Animate.css & Wow.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.1.1/css/all.css"
        integrity="sha384-O8whS3fhG2OnA5Kas0Y9l3cfpmYjapjI0E4theH4iuMD+pLhbf6JI0jIMfYcK3yZ" crossorigin="anonymous">

    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @endif
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif

    @stack("styles")
</head>

<body>
    <!-- Preloader -->
    <div id="preloader"
        style="position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:#fff;display:flex;align-items:center;justify-content:center;">
        <div style="display:flex;flex-direction:column;align-items:center;">
            <img src="{{ asset('preloader.png') }}" alt="Loading..." id="preloader-img"
                style="width:40px;height:40px;animation:ball-bounce 1s linear infinite">
            <div id="preloader-shadow"
                style="width:40px;height:16px;background:rgba(0,0,0,0.12);border-radius:50%;margin-top:-10px;animation:shadow-bounce 1s linear infinite;">
            </div>
        </div>
    </div>
    <style>
        @keyframes ball-bounce {
            0% {
                transform: translateY(0) scaleY(1) scaleX(1);
            }

            5% {
                transform: translateY(0) scaleY(0.92) scaleX(1.08);
            }

            10% {
                transform: translateY(0) scaleY(0.85) scaleX(1.15);
            }

            15% {
                transform: translateY(-8px) scaleY(1.05) scaleX(0.97);
            }

            20% {
                transform: translateY(-16px) scaleY(1.1) scaleX(0.95);
            }

            25% {
                transform: translateY(-22px) scaleY(1) scaleX(1);
            }

            30% {
                transform: translateY(-28px) scaleY(1) scaleX(1);
            }

            35% {
                transform: translateY(-32px) scaleY(0.98) scaleX(1.02);
            }

            40% {
                transform: translateY(-36px) scaleY(0.95) scaleX(1.05);
            }

            45% {
                transform: translateY(-38px) scaleY(1) scaleX(1);
            }

            50% {
                transform: translateY(-40px) scaleY(1) scaleX(1);
            }

            55% {
                transform: translateY(-38px) scaleY(1.02) scaleX(0.98);
            }

            60% {
                transform: translateY(-36px) scaleY(1.05) scaleX(0.95);
            }

            65% {
                transform: translateY(-32px) scaleY(1) scaleX(1);
            }

            70% {
                transform: translateY(-28px) scaleY(1) scaleX(1);
            }

            75% {
                transform: translateY(-22px) scaleY(1.02) scaleX(0.98);
            }

            80% {
                transform: translateY(-16px) scaleY(0.95) scaleX(1.05);
            }

            85% {
                transform: translateY(-8px) scaleY(1.08) scaleX(0.92);
            }

            90% {
                transform: translateY(0) scaleY(1.1) scaleX(0.9);
            }

            95% {
                transform: translateY(0) scaleY(1.05) scaleX(0.95);
            }

            100% {
                transform: translateY(0) scaleY(1) scaleX(1);
            }
        }

        @keyframes shadow-bounce {

            0%,
            100% {
                transform: scaleX(1) scaleY(1);
                opacity: 0.25;
            }

            5% {
                transform: scaleX(1.1) scaleY(0.8);
                opacity: 0.32;
            }

            10% {
                transform: scaleX(1.2) scaleY(0.7);
                opacity: 0.35;
            }

            20%,
            80% {
                transform: scaleX(0.8) scaleY(1.2);
                opacity: 0.15;
            }

            50% {
                transform: scaleX(0.6) scaleY(1.4);
                opacity: 0.10;
            }

            90% {
                transform: scaleX(1.1) scaleY(0.8);
                opacity: 0.3;
            }
        }

        #preloader {
            transition: opacity 0.5s;
        }

        #preloader.hide {
            opacity: 0;
            pointer-events: none;
        }
    </style>
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('hide');
            }, 400);
        });
    </script>
    <header class="bg-dark-green text-white">
        <div class="container-fluid px-2 py-3 d-flex align-items-center justify-content-between">
            <!-- Logo -->
            <div class="d-flex align-items-center  ms-lg-3" style="z-index:2;">
                <img src="{{ asset('logo.png') }}" alt="AfriSportPro Logo" width="90" class="logo-header">
            </div>

            <!-- Hamburger Button (Mobile) -->
            <button class="navbar-toggler d-lg-none border-0 bg-transparent text-white" type="button"
                aria-label="Toggle navigation" data-bs-toggle="collapse" data-bs-target="#mainNavMobile"
                style="font-size:1rem;z-index:2;">
                <span class="navbar-toggler-icon"
                    style="background-image:url('data:image/svg+xml;utf8,<svg viewBox=\'0 0 30 30\' xmlns=\'http://www.w3.org/2000/svg\'><path stroke=\'rgba(255,255,255,1)\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-miterlimit=\'10\' d=\'M4 7h22M4 15h22M4 23h22\'/></svg>');"></span>
            </button>

            <!-- Nav Links (Desktop) -->
            <nav class="d-none d-lg-flex gap-2 align-items-center fw-medium mx-auto position-relative"
                style="z-index:1">
                <a href="{{ route('home') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'home' ? 'fw-bold active' : '' }}">Home</a>
                {{-- <a href="{{ route('teams') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'teams' ? 'fw-bold active' : '' }}">Teams</a> --}}
                <a href="{{ route('leagues') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'leagues' ? 'fw-bold active' : '' }}">League</a>
                <a href="{{ route('fixtures') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'fixtures' ? 'fw-bold active' : '' }}">Fixtures</a>
                {{-- <a href="{{ route('players') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'players' ? 'fw-bold active' : '' }}">Players</a> --}}
                <a href="{{ route('about-us') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'about-us' ? 'fw-bold active' : '' }}">About
                    Us</a>
                <a href="{{ route('contact') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'contact' ? 'fw-bold active' : '' }}">Contact
                    Us</a>
                <a href="{{ route('partners') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'partners' ? 'fw-bold active' : '' }}">Partners</a>
                <a href="{{ route('news') }}"
                    class="text-white text-decoration-none {{ Route::currentRouteName() === 'news' ? 'fw-bold active' : '' }}">Blog</a>

            </nav>

            <!-- Auth Links (Desktop) -->
            <div class="d-none d-lg-flex align-items-center ms-auto" style="z-index:2;">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Sign in to AfriSportPro Premium</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-link text-white text-decoration-none dropdown-toggle" type="button"
                            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user-circle me-1"></i>{{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('subscription.billing') }}">
                                <i class="fa fa-credit-card me-2"></i>Billing
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fa fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form></li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
        <!-- Mobile Nav -->
        <div class="collapse d-lg-none" id="mainNavMobile">
            <nav class="bg-dark-green px-4 pb-4 pt-2 rounded-bottom-4">
                <a href="{{ route('home') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'home' ? 'fw-bold active' : '' }}">Home</a>
                {{-- <a href="{{ route('teams') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'teams' ? 'fw-bold active' : '' }}">Teams</a> --}}
                <a href="{{ route('fixtures') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'fixtures' ? 'fw-bold active' : '' }}">Fixtures</a>
                <a href="{{ route('leagues') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'leagues' ? 'fw-bold active' : '' }}">League</a>
                {{-- <a href="{{ route('players') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'players' ? 'fw-bold active' : '' }}">Players</a> --}}
                <a href="{{ route('about-us') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'about-us' ? 'fw-bold active' : '' }}">About
                    Us</a>
                <a href="{{ route('contact') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'contact' ? 'fw-bold active' : '' }}">Contact
                    Us</a>
                <a href="{{ route('partners') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'partners' ? 'fw-bold active' : '' }}">Partners</a>
                <a href="{{ route('news') }}"
                    class="d-block py-2 text-white text-decoration-none {{ Route::currentRouteName() === 'news' ? 'fw-bold active' : '' }}">News</a>
                <div class="pt-3 border-top border-secondary mt-2">
                <!-- Mobile Auth Links -->
                <div class="pt-3 border-top border-secondary mt-2">
                    @guest
                        <a href="{{ route('login') }}" class="d-block py-2 text-white text-decoration-none">
                            <i class="fa fa-sign-in-alt me-2"></i>Login
                        </a>
                    @else
                        <a href="{{ route('subscription.billing') }}" class="d-block py-2 text-white text-decoration-none">
                            <i class="fa fa-credit-card me-2"></i>Billing
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="d-block py-2 text-white text-decoration-none border-0 bg-transparent w-100 text-start">
                                <i class="fa fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </nav>
        </div>
    </header>
    <style>
        @media (max-width: 991.98px) {
            .logo-header {
                width: 70px !important;
            }

            .navbar-toggler {
                outline: none;
            }

            .navbar-toggler:focus {
                box-shadow: none;
            }
        }
    </style>
    <main>
        @yield('content')

        <!-- JOIN OUR NETWORK SECTION -->
        <section class="bg-dark-green text-white py-5 " data-wow-delay="0.2s">
            <div class="container-fluid py-5">
                <div class="row align-items-center wow animate__animated animate__fadeInLeft" data-wow-delay="0.2s">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h2 class="fw-bold display-5">Start <br><span class="text-white">Your Journey</span>
                        </h2>

                    </div>
                    <div class="col-md-6 wow animate__animated animate__fadeInRight" data-wow-delay="0.3s">
                        <p class="">We connect talented young African footballers with scouts and international
                            clubs,
                            providing a platform for them to showcase their skills and pursue their dreams. Take the
                            next step
                            towards football stardom and unlock a world of opportunities that awaits you.</p>
                        <a href="{{ route('contact') }}" class="btn btn-success mt-3">Contact Us &rarr;</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="text-light py-5 ">
        <div class="container-fluid">
            <div class="row">
                <!-- Logo -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <img src="{{ asset('logo.png') }}" alt="AfriSportPro Logo" class="mb-3 logo-header "
                        style="max-width: 140px;">
                    <div class="text-white">
                        <p class="mb-0">Building Africa’s Next Generation of Football Legends</p>
                    </div>
                </div>

                <!-- Links -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-uppercase fw-bold mb-3">Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="{{ route('teams') }}" class="text-light text-decoration-none">Teams</a></li>
                        <li><a href="{{ route('players') }}" class="text-light text-decoration-none">Players</a></li>
                        <li><a href="{{ route('news') }}" class="text-light text-decoration-none">News</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="text-uppercase fw-bold mb-3">Company</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('about-us') }}" class="text-light text-decoration-none">About Us</a>
                        </li>
                        <li><a href="{{ route('partners') }}" class="text-light text-decoration-none">Partners</a>
                        </li>
                        <li><a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact Us</a>
                        </li>
                    </ul>
                </div>

                <!-- Help & Support -->

                <!-- Social Media -->
                <div class="col-md-3">
                    <h6 class="text-uppercase fw-bold mb-3">Social Media</h6>
                    <ul class="list-unstyled">
                        <li><a href="https://twitter.com/afrisportpro" class="text-light text-decoration-none"
                                target="_blank" rel="noopener">Twitter</a></li>
                        <li><a href="https://linkedin.com/in/afrisportpro" class="text-light text-decoration-none"
                                target="_blank" rel="noopener">LinkedIn</a></li>
                        <li><a href="https://facebook.com/afrisportpro" class="text-light text-decoration-none"
                                target="_blank" rel="noopener">Facebook</a></li>
                        <li><a href="https://instagram.com/afrisportpro" class="text-light text-decoration-none"
                                target="_blank" rel="noopener">Instagram</a></li>
                        <li><a href="https://youtube.com/@afrisportpro" class="text-light text-decoration-none"
                                target="_blank" rel="noopener">Youtube</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="row mt-4 pt-4 border-top border-secondary">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025, AfriSportPro. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('privacy-policy') }}" class="text-light text-decoration-none me-3">Privacy
                        Policy</a>
                    <a href="{{ route('terms-and-conditions') }}" class="text-light text-decoration-none me-3">Terms
                        and Condition</a>
                </div>
            </div>
        </div>


    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script>
        new WOW().init();
    </script>
</body>

</html>
