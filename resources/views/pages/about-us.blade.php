@extends('layouts.main')

@section('title', 'About AfriSportPro | Youth Football Development in Africa')
@section('meta_description',
    'Learn about AfriSportPro’s mission, vision, and impact on youth football development
    across Africa. Meet our team and discover our story.')
@section('meta_keywords', 'about afrisportpro, youth football africa, mission, vision, team, story')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="page-hero.jpg" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">

        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">About Us
                        </h1>
                    </div>

                </div>
            </div>
        </div>
    </section>
    </div>
    </section>

    <!-- STATS COUNTER SECTION -->
    <section class="bg-white py-5 wow animate__animated animate__fadeIn py-4" data-wow-delay="0.2s"
        id="stats-counter-section">
        <div class="container-fluid">
            <div class="row text-center">
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="{{ \App\Models\State::count() }}">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">States</div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="{{ \App\Models\Team::count() }}">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">Teams</div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="1700">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">Young Talents</div>
                </div>

            </div>
        </div>
    </section>
    <script>
        // Stat counter animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            var counted = false;

            function animateCount(el, target, duration = 1200) {
                let start = 0;
                let startTime = null;

                function step(timestamp) {
                    if (!startTime) startTime = timestamp;
                    let progress = Math.min((timestamp - startTime) / duration, 1);
                    let value = Math.floor(progress * (target - start) + start);
                    el.childNodes[0].nodeValue = value;
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.childNodes[0].nodeValue = target;
                    }
                }
                requestAnimationFrame(step);
            }

            function isInViewport(elem) {
                var rect = elem.getBoundingClientRect();
                return (
                    rect.top < window.innerHeight &&
                    rect.bottom > 0
                );
            }

            function triggerCounters() {
                if (counted) return;
                var section = document.getElementById('stats-counter-section');
                if (section && isInViewport(section)) {
                    counted = true;
                    document.querySelectorAll('.stat-count').forEach(function(el) {
                        var target = parseInt(el.getAttribute('data-count'));
                        animateCount(el, target);
                    });
                }
            }
            window.addEventListener('scroll', triggerCounters);
            triggerCounters();
        });
    </script>

    <!-- Mission & Vision Section -->
    <section class="py-5 bg-light">
        <div class="container-fluid">
            <div class="row align-items-center mb-5">
                <div class="col-md-6 mb-4 mb-md-0">
                    @include('templates.heading', ['heading' => 'Our Mission'])
                    <p class="text-muted">
                        At AfriSportPro, our mission is to connect emerging African football talents with verified
                        professional scouts, talent managers, and international clubs across the globe. We provide rising
                        players with exposure and career opportunities while offering industry professionals streamlined
                        access to a curated database of top-tier young African talents
                    </p>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('img/image3.jpg') }}" alt="Mission" class="img-fluid rounded shadow">
                </div>
            </div>

            <div class="row align-items-center flex-md-row-reverse">
                <div class="col-md-6 mb-4 mb-md-0">
                    @include('templates.heading', ['heading' => 'Our Vision'])
                    <p class="text-muted">
                        To become the premier marketplace for verified, top-tier young African football talents—connecting
                        them with professional scouts, talent managers, and international clubs worldwide. We are committed
                        to building the most structured and world-class youth football league across Africa, while expanding
                        opportunities and innovating access to ensure that the next generation of African footballers
                        reaches their full potential on the global stage.
                    </p>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('img/image4.jpg') }}" alt="Vision" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="py-5 bg-white">
        <div class="container-fluid">
            <div class="mb-5">
                @include('templates.heading', ['heading' => 'Our Values'])
            </div>
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex align-items-start gap-3 flex-column">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="width:56px; height:56px;">
                            <i class="fa fa-shield-alt text-success fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Integrity and Trust</h6>
                            <p class="text-muted small mb-0">We uphold the highest moral standards, fostering honest and
                                dependable relationships with our partners, academies, players, and communities. By being
                                transparent, reliable, and fair, we build trust that forms the foundation of our
                                collaborations and initiatives, ensuring the integrity of African sports development.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex align-items-start gap-3 flex-column">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="width:56px; height:56px;">
                            <i class="fa fa-balance-scale text-success fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Accountability and Legal Compliance</h6>
                            <p class="text-muted small mb-0">We take responsibility for our actions, operating within the
                                boundaries of the law and adhering to regulatory frameworks that govern sports in Africa.
                                By being accountable, we demonstrate our commitment to fairness, professionalism, and good
                                governance, setting a standard for sports organizations across the continent.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex align-items-start gap-3 flex-column">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="width:56px; height:56px;">
                            <i class="fa fa-star text-success fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Excellence Through Attention to Detail</h6>
                            <p class="text-muted small mb-0">Precision, dedication, and a strong work ethic guide every
                                decision we make, from developing youth leagues to partnering with football associations.
                                We strive for excellence in every aspect of our operations, ensuring that our services and
                                initiatives are reliable, impactful, and tailored to the needs of African sports
                                stakeholders.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="d-flex align-items-start gap-3 flex-column">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="width:56px; height:56px;">
                            <i class="fa fa-lightbulb text-success fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Innovation and Collaboration</h6>
                            <p class="text-muted small mb-0">We embrace creativity and leverage collective expertise to
                                drive impactful solutions for African sports. Through strategic partnerships with football
                                associations, academies, stakeholders, and industry professionals around the world, we
                                foster a collaborative ecosystem that promotes knowledge sharing, talent development, and
                                sustainable growth. By innovating and working together, we unlock new opportunities for
                                African sports to thrive globally.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- The Team Section -->
    <section class="py-5 bg-white">
        <div class="container-fluid">
            <div class="mb-5">
                @include('templates.heading', ['heading' => 'The Team'])
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/ebuka.jpg') }}" alt="Ugwu Chukwuebuka" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Ugwu Chukwuebuka</div>
                    <div class="text-muted small">Founder &amp; CEO</div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/moses.jpg') }}" alt="Moses Faya" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Moses Faya</div>
                    <div class="text-muted small">Legal Counsel</div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/yusuf.jpg') }}" alt="Austin Yusuf" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Augustine Yusuf</div>
                    <div class="text-muted small">Head Of Digital Platforms</div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/precious.jpg') }}" alt="Ileh Precious Chiamaka"
                        class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Ileh Precious Chiamaka</div>
                    <div class="text-muted small">Media Strategist</div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/david.jpg') }}" alt="David Ugwu" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">David Ugwu</div>
                    <div class="text-muted small">National Schools Tournament Coordinator</div>
                </div>
            </div>
        </div>
    </section>

    <!-- League Advisory Board Section -->
    <section class="py-5 bg-white">
        <div class="container-fluid">
            <div class="mb-5">
                @include('templates.heading', ['heading' => 'League Advisory Board'])
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/ebuka.jpg') }}" alt="Ugwu Chukwuebuka" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Ugwu Chukwuebuka</div>
                    <div class="text-muted small">Chairman</div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/ajilore.jpg') }}" alt="Amb. Oluwafemi Ajilore (OLY)"
                        class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Amb. Oluwafemi Ajilore (OLY)</div>
                    <div class="text-muted small text-center">Member and Technical advisor,<br>League Development
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/jim.jpg') }}" alt="Jim Christo" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Jim Christo</div>
                    <div class="text-muted small text-center">Commercial Advisor</div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/john.jpg') }}" alt="Hon. John Ekpeyong" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Hon. John Ekpeyong</div>
                    <div class="text-muted small text-center">Member and Technical advisor,<br>League Operations
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/chuks.jpg') }}" alt="Chuks Nwanne" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Chuks Nwanne</div>
                    <div class="text-muted small text-center">Member and Technical advisor,<br>Media & Strategic
                        Communications
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/adaeze.jpg') }}" alt="Adaeze Charlyn Udom" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Adaeze Charlyn Udom</div>
                    <div class="text-muted small text-center">Member and advisor,<br>Innovation and Social Impact
                    </div>
                </div>
                      <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/nasiru.jpg') }}" alt="Mr. Nasiru Jibril" class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold">Mr. Nasiru Jibril</div>
                    <div class="text-muted small text-center">Member and Senior Technical Advisor,<br>Football Development & Standards
                     </div>
                </div>
            </div>
        </div>
    </section>

        <!-- Royal Patreon Section -->
    <section class="py-5 bg-white">
        <div class="container-fluid">
            <div class="mb-5">
                @include('templates.heading', ['heading' => 'Royal Patron'])
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-center">
                    <img src="{{ asset('team/hon_ali.jpg') }}" alt="HRH, 'Ali Yusuf Ameadaji, the Achadu Oko-Ata Igala and Prime Minister, Igala Kingdom." class="rounded-4 shadow mb-2"
                        style="width:100%; max-width:280px; aspect-ratio:1/1; object-fit:cover;">
                    <div class="fw-bold text-center">HRH, 'Ali Yusuf Ameadaji, the Achadu Oko-Ata Igala and Prime Minister, Igala Kingdom.</div>
                    <div class="text-muted small">Royal Patron</div>
                </div>
            </div>
        </div>
    </section>
@endsection
