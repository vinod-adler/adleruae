@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/home_css.css') }}">
@endpush
@section('content')

    {{--    hero section --}}

    <section class="hero  d-flex align-items-center justify-content-center text-center text-white">
        <!-- Background Image -->
        <img src="{{ asset('assets/images/banner/hero-dubai.jpg') }}" alt="Dubai">

        <div class="container hero-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                <span class="hero-badge d-inline-block mb-3">
                    📍 Now in Dubai, United Arab Emirates
                </span>

                    <h2 class="mb-2 fw-bold">
                        Empowering organizations in Dubai to grow with the right talent and people practices
                    </h2>

                    <h3 class="mb-4 mt-4">
                        <span id="typing-line-1"></span><br>
                        <span id="typing-line-2"></span>
                    </h3>


                    <div class="d-flex mt-5 flex-column flex-sm-row justify-content-center gap-3">
                        <a href="{{ route('contact_us') }}" class="btn btn-outline-light btn-sm px-4 hero-btn">
                            Transform Your Workforce
                        </a>
                        <a href="{{ route('about_us') }}" class="btn btn-outline-light btn-sm px-4 hero-btn">
                            Accelerate Your Career Journey
                        </a>
                    </div>


                    <p class="text-white">
                        Registered HR consulting firm serving UAE employers and senior talent.
                    </p>

                </div>
            </div>
        </div>
    </section>

    <!--End Banner Area-->
    <div class="organization-banner-section mt-5">
        <div class="container">
            <div class="organization-banner-content">
                <span>Your Organization is Brimming with Untapped Talent.</span>
                <h3>We're Here to Empower It.</h3>
                <p>Driven by a strong focus on innovation, we support organizations in aligning <b> Business Strategy,
                        HR governance, and leadership capability </b> into a cohesive people framework. Our expertise
                    spans <b> Permanent Staffing, HR Management, and Management Consulting </b>. Through this integrated
                    and compliance-driven approach, we enable sustainable business outcomes by unlocking the true
                    potential of an organization’s most critical asset—its people. </p>
            </div>
        </div>
    </div>

    <!--Start Blog Area-->
    @if(!empty($spotlights))
        <div class="blog-area ptb-80" id="spotlight">
            <div class="container">
                <div class="section-title">
                    <span>In the Spotlight</span>
                    <p>HR practices and strategies that are trending now are reshaping workplaces, with innovative
                        solutions and approaches gaining widespread attention in the industry.</p>

                </div>
                <br>
                <div class="row justify-content-center">
                    @foreach($spotlights as $key => $spotlight)
                        <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200"
                             data-aos-delay="{{ $key * 200 }}">
                            <div class="single-blog-card style2">
                                <div class="blog-img">
                                    <a href="{{ route('spotlight.show', $spotlight['id']) }}" rel="noopener noreferrer"
                                       class="blog-title" class="no-underline">
                                        <img src="{{ asset($spotlight['image']) }}" alt="Image">
                                    </a>
                                </div>
                                <div class="blog-content">
                                    <ul>
                                        <li>
                                            <i class="ri-user-heart-line"></i>
                                            By <a href="{{ route('spotlight.show', $spotlight['id']) }}"
                                                  rel="noopener noreferrer" class="no-underline">Adler Talent
                                                Solutions</a>
                                        </li>
                                    </ul>
                                    <h3>
                                        <a href="{{ route('spotlight.show', $spotlight['id']) }}"
                                           rel="noopener noreferrer" class="blog-title no-underline">
                                            {{ $spotlight['title'] }}
                                        </a>
                                    </h3>
                                    <a href="{{ route('spotlight.show', $spotlight['id']) }}" target="_blank"
                                       rel="noopener noreferrer" class="default-btn btn for-card">
                                        Explore More <i class="ri-arrow-right-line"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <!--End Blog Area-->

    <!--Start Services Area-->
    <section class="adler-section py-5" id="exceptional-services">
        <div class="container">
            <div class="section-title text-center mb-4">
                <h3>Step Into the Realm of Exceptional Services</h3>
            </div>

            <div class="row justify-content-center g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="adler-service">
                        <div class="service-img">
                            <img src="{{ asset('assets/images/services/hr_recruit.webp') }}" alt="Recruitment">
                        </div>
                        <div class="service-content">
                            <h3>
                                <a href="{{ route('recruitment') }}" class="no-underline">
                                    Strengthen Your Team | Permanent Staffing Solutions
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="adler-service">
                        <div class="service-img">
                            <img src="{{ asset('assets/images/services/hr_excellence.webp') }}" alt="HR Excellence">
                        </div>
                        <div class="service-content">
                            <h3>
                                <a href="{{ route('hr_excellence') }}" class="no-underline">
                                    Redefine Workforce Strategies | HR Management Strategies
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="adler-service">
                        <div class="service-img">
                            <img src="{{ asset('assets/images/services/contact_staffing.webp') }}"
                                 alt="Contract Staffing">
                        </div>
                        <div class="service-content">
                            <h3>
                                <a href="{{ route('contract_staffing') }}" class="no-underline">
                                    Optimize Business Strategies | Management Consulting
                                </a>
                            </h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>




    <!--End Services Area-->

    <!--Strat Team area-->
    @if($teams->isNotEmpty())
        <div class="team-area ptb-80" id="core-team">
            <div class="container">
                <div class="section-title text-center">
                    <span>Meet the Core Team</span>
                    <p>"Leading with purpose, delivering with precision — meet our core leadership."</p>
                </div>
                <br>

                <div class="row">
                    @foreach($teams->take(4) as $team)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex justify-content-center" data-aos="fade-up"
                             data-aos-duration="1200" data-aos-delay="{{ $loop->index * 200 }}">
                            <div class="single-team-card" data-name="{{ $team->name }}"
                                 data-position="{{ $team->position }}" data-bio="{{ $team->bio }}">
                                <div class="team-img">
                                    <img src="{{ asset($team->image) }}" alt="Image">
                                    <div class="social-content">
                                        <ul>
                                            @if($team->linkedin)
                                                <li><a href="{{ $team->linkedin }}" target="_blank"
                                                       rel="noopener noreferrer" class="no-underline"><i
                                                            class="ri-linkedin-line"></i></a></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-content text-center">
                                    <h3>{{ $team->name }}</h3>
                                    <span>{{ $team->position }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-12">
                        <div id="team-detail" class="team-detail-card hidden">
                            <span id="close-detail" class="close-btn">×</span>
                            <div id="detail-content" class="detail-content-wrapper"></div>
                        </div>
                    </div>
                </div>

                <br>
                <div class="text-center">
                    <a href="{{ route('team') }}" rel="noopener noreferrer" class="default-btn btn">Meet Other
                        Adler'ites<i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    @endif
    <!--End Team area-->

    <!--Start Industries-->
    <div class="middle_sec industries_p ptb-80" id="industries-we-serve">
        <div class="container">
            <div class="section-title">
                <span>Multiple industries</span>
                <h3>One commitment to excellence. Discover where we make our mark.</h3>
            </div>
            <div class="hexagon_main">
                <ul class="clearfix">
                    @php
                        $industries = [
                            ['route' => 'industries.engineering', 'image' => 'assets/images/industries/industries1.webp', 'title' => 'Engineering and Construction'],
                            ['route' => 'industries.oil', 'image' => 'assets/images/industries/industries2.webp', 'title' => 'Oil and Gas'],
                            ['route' => 'industries.manufacturing', 'image' => 'assets/images/industries/industries3.webp', 'title' => 'Manufacturing'],
                            ['route' => 'industries.engineering', 'image' => 'assets/images/industries/industries4.webp', 'title' => 'Retail'],
                            ['route' => 'industries.realEstate', 'image' => 'assets/images/industries/industries5.webp', 'title' => 'Real Estate'],
                            ['route' => 'industries.power', 'image' => 'assets/images/industries/industries6.webp', 'title' => 'Power Industry'],
                            ['route' => 'industries.infrastructure', 'image' => 'assets/images/industries/industries7.webp', 'title' => 'Infrastructure'],
                            ['route' => 'industries.travel', 'image' => 'assets/images/industries/global-logistics-transportation-network.jpg', 'title' => 'Travel and Tourism'],
                            ['route' => 'industries.pharmaceutical', 'image' => 'assets/images/industries/man-working-as-pharmacist.jpg', 'title' => 'Pharmaceutical'],
                            ['route' => 'industries.chemicals', 'image' => 'assets/images/industries/industries10.webp', 'title' => 'Chemicals'],
                            ['route' => 'industries.pharmaceutical', 'image' => 'assets/images/industries/industries11.png', 'title' => 'Automobile'],
                            ['route' => 'industries.pharmaceutical', 'image' => 'assets/images/industries/electric-vehicle-charging-night.jpg', 'title' => 'Electric Vehicle'],
                            ['route' => 'industries.infoTech', 'image' => 'assets/images/industries/it.jpg', 'title' => 'IT'],
                            ['route' => 'industries.pharmaceutical', 'image' => 'assets/images/industries/industries14.webp', 'title' => 'Solar'],
                        ];
                    @endphp

                    @foreach($industries as $industry)
                        <li>
                            <div class="hexagon-in1">
                                <div class="hexagon-in2">
                                    <a href="{{ route($industry['route']) }}" title="{{ $industry['title'] }}"
                                       data-caption="{{ $industry['title'] }}" data-fancybox="industries"
                                       class="Gallery hex-link text-decoration-none"
                                       style="background-image:url('{{ asset($industry['image']) }}')">
                                        <span class="hex-title">{{ $industry['title'] }}</span>
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div><br>
    <!--End Industries-->

    <!--Start Blog Area-->
    <div class="blog-area pt-60 pb-70" id="new-blogs">
        <div class="container">
            <div class="section-title">
                <h3>News, Trends, and Insights to Elevate Every Workplace.</h3>
                <p>Stay ahead in the HR landscape with expert insights, industry trends, and best practices delivered
                    straight to you.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                    <div class="single-blog-card style2">
                        <div class="blog-img">
                            <a href="#" rel="noopener noreferrer"><img
                                    src="{{ asset('assets/images/blog/blog-img-4.png') }}" alt="Image"></a>
                        </div>
                        <div class="blog-content">
                            <ul>
                                <li>
                                    <i class="ri-user-heart-line"></i>
                                    By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent
                                        Solutions</a>
                                </li>
                                <!-- <li>
                                    <i class="ri-price-tag-3-line"></i>
                                    <a href="blog-grid.html" class="no-underline">Latest News</a>
                                </li> -->
                            </ul>
                            <h3>
                                <a href="https://www.linkedin.com/pulse/innovative-recruitment-approach-use-technology-qtrif/?trackingId=vDBiw4%2BBxb2VZV3JWyMimg%3D%3D"
                                   target="_blank" rel="noopener noreferrer" class="no-underline">Futuristic Recruitment
                                    Methods To Land Your Ideal Candidate.</a></h3>
                            <a href="https://www.linkedin.com/pulse/innovative-recruitment-approach-use-technology-qtrif/?trackingId=vDBiw4%2BBxb2VZV3JWyMimg%3D%3D"
                               target="_blank" rel="noopener noreferrer" class="default-btn btn for-card">Explore More
                                <i class="ri-arrow-right-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="400">
                    <div class="single-blog-card style2">
                        <div class="blog-img">
                            <a href="#" rel="noopener noreferrer"><img
                                    src="{{ asset('assets/images/blog/blog-img-5.png') }}" alt="Image"></a>
                        </div>
                        <div class="blog-content">
                            <ul>
                                <li>
                                    <i class="ri-user-heart-line"></i>
                                    By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent
                                        Solutions</a>
                                </li>
                                <!-- <li>
                                    <i class="ri-price-tag-3-line"></i>
                                    <a href="blog-grid.html" class="no-underline">Latest News</a>
                                </li> -->
                            </ul>
                            <h3>
                                <a href="https://www.linkedin.com/pulse/recruitment-process-outsourcing-rpo-competitive-fob3f/?trackingId=yNqD09KVjPOISBNjERhAJg%3D%3D"
                                   target="_blank" rel="noopener noreferrer" class="no-underline">The Secret to Faster,
                                    Smarter Hiring is Here!</a></h3>
                            <a href="https://www.linkedin.com/pulse/recruitment-process-outsourcing-rpo-competitive-fob3f/?trackingId=yNqD09KVjPOISBNjERhAJg%3D%3D"
                               target="_blank" rel="noopener noreferrer" class="default-btn btn for-card">Explore More
                                <i class="ri-arrow-right-line"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="600">
                    <div class="single-blog-card style2">
                        <div class="blog-img">
                            <a href="#" rel="noopener noreferrer"><img
                                    src="{{ asset('assets/images/blog/blog-img-6.png') }}" alt="Image"></a>
                        </div>
                        <div class="blog-content">
                            <ul>
                                <li>
                                    <i class="ri-user-heart-line"></i>
                                    By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent
                                        Solutions</a>
                                </li>
                                <!-- <li>
                                    <i class="ri-price-tag-3-line"></i>
                                    <a href="blog-grid.html" class="no-underline">Latest News</a>
                                </li> -->
                            </ul>
                            <h3>
                                <a href="https://www.linkedin.com/pulse/in-house-hr-vs-outsourcing-which-model-p65af/?trackingId=iueYbMjNSMOrQzfM3L6yrg%3D%3D"
                                   target="_blank" rel="noopener noreferrer" class="no-underline">In-House HR or
                                    Outsourced HR – Which Works Better?</a></h3>
                            <a href="https://www.linkedin.com/pulse/in-house-hr-vs-outsourcing-which-model-p65af/?trackingId=iueYbMjNSMOrQzfM3L6yrg%3D%3D"
                               target="_blank" rel="noopener noreferrer" class="default-btn btn for-card">Explore More
                                <i class="ri-arrow-right-line"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Blog Area-->

    <!--Start Newsletter Area-->
    <div class="newsletter-area pb-100" id="news-letter">
        <div class="container">
            <div class="newsletter-overly">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="newslatter-content pl-10">
                            <span>Newsletter</span>
                            <h2>Get Expert Advice & Industry Updates Straight to Your Inbox!</h2>
                            <p>We respect your inbox! You'll receive just one email per month with the latest industry
                                updates, trends, and insights—no spam, just valuable content.</p>
                            <div class="subscribe-form">
                                <form class="newsletter-form" data-toggle="validator">
                                    @csrf
                                    <input type="text" class="form-control" placeholder="Enter your name" name="name"
                                           required autocomplete="off">
                                    <input type="email" class="form-control" placeholder="Enter your email address"
                                           name="email" required autocomplete="off">
                                    <button class="newsletter-btn" type="submit">Subscribe <i
                                            class="ri-arrow-right-line"></i></button>
                                    <div id="validator-newsletter" class="form-result"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Newsletter Area-->

    @push('scripts')

        <script>

            $(document).ready(function () {

                var video = $('#bgVideo').get(0);
                var source = $('#videoSource');
                var videos = ["{{ asset('assets/images/banner/banner_home1.mp4') }}", "{{ asset('assets/images/banner/banner_home.mp4') }}"];
                var current_video = 0;

                function playNextVideo() {
                    current_video = (current_video + 1) % videos.length;
                    source.attr('src', videos[current_video]);
                    video.load();
                    video.play();

                    setTimeout(playNextVideo, 6000);
                }

                setTimeout(playNextVideo, 6000);

                var navbar = $('#navbar-area');
                var logoDefault = $('#logo-default');
                var logoScrolled = $('#logo-scrolled');

                $(window).on('scroll', function () {
                    if ($(this).scrollTop() > 50) {
                        navbar.addClass('scrolled');
                        logoScrolled.removeClass('d-none');
                        logoDefault.addClass('d-none');
                    } else {
                        navbar.removeClass('scrolled');
                        logoScrolled.addClass('d-none');
                        logoDefault.removeClass('d-none');
                    }
                });

                var navbar = $('.navbar-area');

                function toggleNavbarBg() {
                    if ($(window).scrollTop() > 50) {
                        navbar.addClass('scrolled');
                    } else {
                        navbar.removeClass('scrolled');
                    }
                }

                toggleNavbarBg();
                $(window).on('scroll', toggleNavbarBg);

                $(document).on("submit", ".newsletter-form", function (e) {
                    e.preventDefault();

                    var form = $(this);

                    $.ajax({
                        url: "/api/subscribe",
                        method: "POST",
                        data: form.serialize(),
                        success: function (response) {
                            $("#validator-newsletter").html(
                                '<span class="text-success">' + response.message + '</span>'
                            );
                            form[0].reset();
                        },
                        error: function (xhr) {
                            var msg = "Something went wrong!";
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                msg = Object.values(xhr.responseJSON.errors).join("<br>");
                            }
                            $("#validator-newsletter").html(
                                '<span class="text-danger">' + msg + '</span>'
                            );
                        }
                    });
                });
            });


            const lines = [
                "You Focus on Your Business,",
                "We Focus on You."
            ];

            const speed = 90;
            let lineIndex = 0;
            let charIndex = 0;

            function typeLines() {
                const currentLine = lines[lineIndex];
                const el = document.getElementById(`typing-line-${lineIndex + 1}`);

                if (charIndex < currentLine.length) {
                    el.innerHTML += currentLine.charAt(charIndex);
                    charIndex++;
                    setTimeout(typeLines, speed);
                } else {
                    el.classList.remove("typing-cursor");
                    lineIndex++;
                    charIndex = 0;

                    if (lineIndex < lines.length) {
                        const nextEl = document.getElementById(`typing-line-${lineIndex + 1}`);
                        nextEl.classList.add("typing-cursor");
                        setTimeout(typeLines, 400); // pause between lines
                    }
                }
            }

            window.addEventListener("load", () => {
                document.getElementById("typing-line-1").classList.add("typing-cursor");
                typeLines();
            });
        </script>
    @endpush
@endsection
