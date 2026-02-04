@extends('layouts.app')

@section('title', 'About Us')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/about_css.css') }}">
    <style>@import url('https://fonts.googleapis.com/css2?family=Jost:wght@200;300;400&display=swap');</style>
    <link rel="stylesheet" href="{{ asset('assets/css/blog_css.css') }}">
@endpush

@section('content')
    <!--Start Page Header Area-->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/images/banner/banner_about.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12">
                    <!-- Page Header Content -->
                    <div class="page-header-content">
                        <h1>Discover Us!</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer">Home</a></li>
                            <li>About</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div><br>
    <!-- End Page Header Area -->

    <div class="organization-banner-section">
        <div class="container">
            <div class="organization-banner-content">
                <h4>You Focus on Your Business,</h4>
                <h3>We Focus on You !</h3>
                <p class="text-justify">Adler Talent Solutions is a strategic HR and talent advisory firm supporting
                    organizations across GCC and beyond with <b> people governance, leadership alignment, and compliant
                        HR frameworks </b>. With a strong foundation in HR management and permanent staffing, Adler
                    partners with founders, boards, and leadership teams to build scalable, regulation-aligned people
                    systems that support long-term business growth.</p>
                <p class="text-justify pt-4">Our UAE, KSA and others countries across GCC practice focuses on <b> HR
                        Management services including HR Advisory, HR Outsourcing, Virtual CHRO services, Payroll &
                        Compliance, while Permanent Staffing solutions, including Executive Search, Talent Advisory
                        Solutions and Lateral Hiring </b>. We work closely with organizations navigating growth,
                    transformation, and localization requirements, ensuring HR structures remain compliant, efficient,
                    and aligned with business strategy. </p>
            </div>
        </div>
    </div>

    <!--Start Counter Area-->
    <div class="counter-area">
        <div class="container-fluid">
            <div class="counter-overly bg-fafafa pt-100 pb-70">
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-6">
                        <div class="single-counter-card">
                            <h1>
                                <span class="odometer" data-count="34000">00</span>
                                <span class="target">+</span>
                            </h1>
                            <span>Job Openings Serviced</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-6">
                        <div class="single-counter-card">
                            <h1>
                                <span class="odometer" data-count="1000">00</span>
                                <span class="target">+</span>
                            </h1>
                            <span>Clients</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-6">
                        <div class="single-counter-card">
                            <h1>
                                <span class="odometer" data-count="30">00</span>
                                <span class="target">+</span>
                            </h1>
                            <span>Industries Served</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-6">
                        <div class="single-counter-card">
                            <h1>
                                <span class="odometer" data-count="48">00</span>
                            </h1>
                            <span>Hours average TAT</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Counter Area-->

    <!--Start Testimonials Area-->
    <div class="testimonials-area ptb-0" id="mvc">
        <div class="container">
            <div class="row">
                <!-- Testimonials Left Side -->
                <div class="col-md-6">
                    <!-- Team -->
                    <div class="single-testimonials-card mb-4 large-text purple-bordered-card">
                        <div class="testimonials-content">
                            <h1><a href="{{ route('services') }}" class="no-underline">Vision</a></h1>
                            <p>To be a global HR powerhouse transforming workforces by aligning purpose, talent, and
                                growth.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>

                    <!-- Technology -->
                    <div class="single-testimonials-card large-text purple-bordered-card">
                        <div class="testimonials-content">
                            <h1><a href="{{ route('services') }}" class="no-underline">Mission</a></h1>
                            <p>To design & deliver tech-enabled and scalable people solutions through accurate hiring,
                                structured outsourcing, and robust staffing practices.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Pie Chart Right Side -->
                <div class="col-md-6 d-flex align-self-start justify-content-center mt-md-0 mt-4">
                    <div class="col-md-6 d-flex align-items-center justify-content-center">
                        <div class="content-inner">
                            <canvas id="coreValuesChart" width="400" height="400"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <!--End Testimonials Area-->

        <section class="design-section">
            <h2 class="title">Milestones</h2>
            <div class="timeline">
                <div class="timeline-empty"></div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2013</h3>
                    <h5>Incorporation </h5>
                    <p>Incorporated as <strong> Adler Talent Solutions Pvt. Ltd. </strong></p>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2014</h3>
                    <h5>Client Growth</h5>
                    <p>Successfully acquired <strong> 40 niche clients </strong> across industry verticals & built a
                        team of 5 professional
                        recruiters.</p>
                </div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-empty"></div>

                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class=" timeline-component timeline-content">
                    <h3>2015</h3>
                    <h5>Team Expansion</h5>
                    <p>Facilitated <strong> CXO level hirings </strong> for various corporate. Grew our team to 12
                        members.</p>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2016</h3>
                    <h5>New Business Unit</h5>
                    <p>Incepted <strong> contract staffing </strong> business operations.</p>
                </div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-empty"></div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2017</h3>
                    <h5>Recognition</h5>
                    <p>Recognized & awarded among <strong> India’s Top 10 Non-tech HR Service Providers by Silicon India
                            Magazine. </strong> Strength of recruitment team for permanent hiring and increase of
                        outsourced team in
                        contract staffing.</p>
                </div>

                <div class="timeline-component timeline-content">
                    <h3>2018</h3>
                    <h5>Tech Advancement</h5>
                    <p>Took a step towards tech-driven approach by implementing internal <strong> workflow management
                            software. </strong>
                        Introduced <strong> HR Excellence Solutions </strong> for rapidly-growing corporates.</p>
                </div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-empty"></div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2019</h3>
                    <h5>More Awards</h5>
                    <p>Recognized and awarded as <strong> India’s top 10 innovative HR management companies by The
                            Leader’s Globe
                            magazine. </strong>
                        Strengthening towards HR Excellence service with successful acquisition and implementation of
                        best HR practices in industries like Electric vehicles, steel/forging, solar, E-Waste management
                        and many more.</p>
                </div>

                <div class="timeline-component timeline-content">
                    <h3>2023</h3>
                    <h5>Top HR Consultant</h5>
                    <p>Adler has been selected as <strong> India’s 10 top most trusted HR Consultants By Business
                            Connect
                            Magazine. </strong></p>
                </div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-empty"></div>

                <div class="timeline-empty"></div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>
                <div class="timeline-component timeline-content">
                    <h3>2023</h3>
                    <h5>ThinkHR Launched</h5>
                    <p> Adler celebrates a decade of achievement with the launch of:<br>
                        <a href="https://thinkhr.in/"><img src="logo.svg" alt="Think HR" class="thinkhr-logo"/></a>
                    </p>

                </div>

                <div class="timeline-component timeline-content timeline-content-uae "
                     style="background-image: url('{{ asset('assets/images/banner/Skyline.png') }}');">
                    <h3>2026</h3>
                    <h5>Adler Talent Solutions L.L.C-FZ</h5>
                    <p><strong> Adler Talent Solutions L.L.C-FZ </strong> established its <strong> Dubai </strong>
                        branch, expanding operations in the Middle
                        East.</p>
                </div>
                <div class="timeline-middle">
                    <div class="timeline-circle"></div>
                </div>

            </div>
        </section>
    </div>

    <!-- Certificates Section -->
    <section class="py-5 bg-light" id="certificate">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Certificates</h2>
                <p class="text-muted mb-0">Recognition & achievements over the years</p>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- Certificate 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="certificate-card text-center h-100">
                        <img src="{{asset('assets/images/certificate/Certificete-01.jpg')}}"
                             alt="Certificate 2023"
                             class="img-fluid rounded certificate-img">
                        <p class="certificate-caption mt-3">
                            2023 – Certificate of Appreciation
                        </p>
                    </div>
                </div>

                <!-- Certificate 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="certificate-card text-center h-100">
                        <img src="{{asset('assets/images/certificate/Certificete-02.jpg')}}"
                             alt="Certificate 2019"
                             class="img-fluid rounded certificate-img">
                        <p class="certificate-caption mt-3">
                            2019 – The Leaders Globe
                        </p>
                    </div>
                </div>

                <!-- Certificate 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="certificate-card text-center h-100">
                        <img src="{{asset('assets/images/certificate/Sillicon India.png')}}"
                             alt="Certificate 2017"
                             class="img-fluid rounded certificate-img">
                        <p class="certificate-caption mt-3">
                            2017 – Non-Tech HR Service Providers
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Certificates Section -->


    <!--Start Testimonials Area-->
    <div class="testimonials-area ptb-80" id="why-us">
        <div class="container">
            <div class="section-title">
                <span>Why Adler?</span>
                <p>At Adler Talent Solutions, our 4T Approach – Team, Trust, Technology, and Talent – drives everything
                    we do.</p>
            </div>

            <div class="row">
                <!-- Team -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">

                            <h3><a href="{{ route('services') }}" class="no-underline"><span class="team-highlight">Team:</span><span
                                        class="team-subtext"> Highly-Experienced & Completely Professional</span></a>
                            </h3>
                            <p>"Our highly committed, professional and experienced team of HR consultants have rich
                                experience of dealing with dynamic headhunting and HR Excellence requirements of modern
                                organizations. Having served global corporates across industry segments, our team
                                analyzes your requirements in depth and diligently picks the right resource for your
                                company."</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Technology -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="{{ route('services') }}" class="no-underline"><span class="team-highlight">Technology:</span><span
                                        class="team-subtext"> Personalized Solutions Powered by Advanced Technology</span></a>
                            </h3>
                            <p>"Adler Talent Solutions believes in leveraging modern technologies for achieving
                                high-levels of efficiency across the HR value chain. All our processes are completely
                                digitized, ensuring prompt response, end-to-end support and a delightful engagement
                                experience that exceeds expectations."</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Trust -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="{{ route('services') }}" class="no-underline"><span class="team-highlight">Trust:</span><span
                                        class="team-subtext"> Reliability That Augments Organizational Growth</span></a>
                            </h3>
                            <p>"As an organization we are extremely transparent in all our policies and procedures,
                                helping us build a commendable rapport with all o ur clients. We strive to provide
                                trustworthy HR solutions across multiple industry sectors. Our client-centric approach
                                and consistent communication ensure seamless collaboration and long-term partnerships
                                built on trust and integrity."</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Talent -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="{{ route('services') }}" class="no-underline"><span class="team-highlight">Talent:</span><span
                                        class="team-subtext"> Largest Talent Pool across Industry Segments</span></a>
                            </h3>
                            <p>"Adler is known for catering to HR requirements of global organizations across multiple
                                sectors including manufacturing, engineering, ports, logistics, pharmaceuticals,
                                travels, IT, retail, eCommerce, etc. Over the years, we have built a large talent pool
                                that makes it easy for us to find a valuable resource for your organization."</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Testimonials Area-->

    <!-- MD Message Section -->
    <section class="md-message-section py-5 blog-area-banner" id="md">
        <div class="row align-items-start justify-content-center">
            <div class="col-lg-3 col-md-4 col-12 d-flex flex-column align-items-center mb-4 mb-lg-0">
                <div class="text-center">
                    <a href="https://www.linkedin.com/in/raj-lalwani-b9883719/" target="_blank"
                       rel="noopener noreferrer">
                        <img src="{{ asset('assets/images/md_image3.jpg') }}" alt="Raj Lalwani" title="Raj Lalwani"
                             class="img-fluid profile-img-lg">
                    </a>
                    <div class="mt-4">
                        <h4 class="mb-1">
                            <a href="https://www.linkedin.com/in/raj-lalwani-b9883719/" target="_blank"
                               rel="noopener noreferrer" class="linkedin-link text-dark">
                                    <span class="fa-stack custom-fa-stack">
                                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                                        <i class="fab fa-linkedin fa-stack-1x text-white"></i>
                                    </span>
                                Raj Lalwani
                            </a>
                        </h4>
                        <p class="text-muted"><i class="fa fa-address-card"></i> Founder and Managing Director</br>
                            LL.B, Diploma in Strategic HRM, XLRI Certified</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-12">
                <div class="card shadow-lg border-0 p-4 h-100">
                    <h4 class="mb-3 md-message-title">Message from the Managing Director</h4>
                    <p>For everyone at Adler Talent Solutions, including me, it has been an extremely fulfilling ride to
                        be among India’s Top 10 Non-Tech HR Service Providers. I would like to devote everything we do
                        towards the success of our clients, who are a cornerstone to our success story. When we started
                        the company, we took a pledge- to revolutionize the HR domain by making use of advanced
                        technology.</p>
                    <p>Today, as a boutique HR service provider providing recruitment, HR Excellence and contract
                        staffing services under a single roof, Adler Talent Solutions is setting new paradigms in the HR
                        domain. There is something that I believe with all my heart and that’s what fuel our efforts at
                        nurturing talent for corporates around the globe:</p>
                    <blockquote class="blockquote px-3 py-2 bg-light border-start border-4 border-primary rounded">
                        <p class="mb-0"><i>"There is nothing noble about being superior to some other person, true
                                nobility lies in being superior to your former self."</i></p>
                    </blockquote>
                    <p>As a company, we are taking a step in the right direction by fostering a joyous work environment,
                        nurturing talent through exclusive training solutions and making HR services more interactive,
                        tech-driven and valuable for any company.</p>
                    <p>I would like to thank our clients, professionals, candidates and all the members of our team that
                        has helped in building a next-gen HR organization for futuristic organizations. We are driven by
                        the purpose to make HR function a strategic decision facilitator for any modern organization by
                        leveraging our expertise and client-centric business model. Just like the past, we would like to
                        serve as an effective bridge between companies and candidates, thus satisfying everyone in the
                        entire HR value chain.</p>
                    <p><strong>Thank you.</strong></p>
                    <p><b>Raj Lalwani</b></p>
                    <p class="text-muted">Managing Director, Adler Talent Solutions</p>
                </div>
            </div>
        </div>
    </section>

    <!--Strat Team area-->
    <div class="team-area ptb-80">
        <div class="container">
            <!-- Core Team Section -->
            <div class="section-title mt-5">
                <span>Core Team</span>
            </div>
            <h2 class="text-center mb-5">Leading with purpose, delivering with precision — meet our core
                leadership.</h2>
            <div class="row center-team-core-row core-team-row">
                @foreach($core_team as $t)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-duration="1200"
                         data-aos-delay="{{ $loop->index * 200 }}">
                        <div class="single-team-card" data-name="{{ $t['name'] }}" data-bio="{{ $t['bio'] }}">
                            <div class="team-img">
                                <img src="{{ asset($t['image']) }}" alt="Image">
                                <div class="social-content">
                                    <ul>
                                        @if($t['linkedin'])
                                            <li><a href="{{ $t['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                                                   class="no-underline"><i class="ri-linkedin-line"></i></a></li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="team-content">
                                <h3>{{ $t['name'] }}</h3>
                                <span>{{ $t['position'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Core Team Bio Section -->
            <div class="team-detail-card hidden mt-3"></div>

            <!-- Special Departments Section -->
            <div class="section-title mt-5">
                <span>Meet the Adlerites</span>
            </div>

            <div class="row center-team-row adlerites-team-row">
                @foreach($grouped_teams as $department => $members)
                    @foreach($members as $t)
                        <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200"
                             data-aos-delay="{{ $loop->index * 200 }}">
                            <div class="single-team-card" data-name="{{ $t['name'] }}" data-bio="{{ $t['bio'] }}">
                                <div class="team-img">
                                    <img src="{{ asset($t['image']) }}" alt="Image">
                                </div>
                                <div class="team-content">
                                    <h3>{{ $t['name'] }}</h3>
                                    <span>{{ $t['position'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            <div class="team-detail-card hidden mt-3"></div>
            <br>
            <div class="text-center">
                <a href="{{ route('team') }}" rel="noopener noreferrer" class="default-btn btn">Meet Other Adler'ites<i
                        class="ri-arrow-right-line"></i></a>
            </div>
        </div>
    </div>
    <!--End Team area-->

    <!--Start Blog Area-->
    <div class="blog-area pt-60 pb-70">
        <div class="container">
            <div class="section-title">
                <h3>Empowering Workplaces, One Insight at a Time</h3>
                <p>Stay ahead in the HR landscape with expert insights, industry trends, and best practices delivered
                    straight to you.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                    <div class="single-blog-card style2">
                        <div class="blog-img">
                            <a href="#" rel="noopener noreferrer"><img src="assets/images/blog/blog-img-4.png"
                                                                       alt="Image"></a>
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
                            <a href="#" rel="noopener noreferrer"><img src="assets/images/blog/blog-img-5.png"
                                                                       alt="Image"></a>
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
                            <a href="#" rel="noopener noreferrer"><img src="assets/images/blog/blog-img-6.png"
                                                                       alt="Image"></a>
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

                $('.single-team-card').click(function () {
                    var name = $(this).data('name');
                    var bio = $(this).data('bio');

                    var detail_html = `
                    <div class="detail-text p-4 position-relative">
                        <button class="close-btn position-absolute top-0 end-0 m-2 btn btn-sm btn-danger">×</button>
                        <h3 class="mb-2">${name}</h3>
                        <p>${bio}</p>
                    </div>
                `;

                    $('.team-detail-card').slideUp().addClass('hidden');

                    var detail_container = $(this).closest('.center-team-row').next('.team-detail-card');
                    detail_container.html(detail_html).hide().removeClass('hidden').slideDown();

                    $('html, body').animate({
                        scrollTop: $(this).offset().top - 100
                    }, 400);
                });

                // Close bio detail
                $(document).on('click', '.close-btn', function () {
                    $(this).closest('.team-detail-card').slideUp().addClass('hidden');
                });

                function isInViewport(element) {
                    var element_top = $(element).offset().top;
                    var element_bottom = element_top + $(element).outerHeight();
                    var viewport_top = $(window).scrollTop();
                    var viewport_bottom = viewport_top + $(window).height();
                    return element_bottom > viewport_top + 0.1 * $(element).outerHeight() && element_top < viewport_bottom;
                }

                function checkAnimation() {
                    $('.timeline-content').each(function () {
                        if (isInViewport(this) && !$(this).hasClass('animate')) {
                            $(this).addClass('animate');
                        }
                    });
                }

                checkAnimation();

                $(window).on('scroll resize', function () {
                    checkAnimation();
                });

                var canvas = document.getElementById('coreValuesChart');

                if (canvas) {
                    var ctx = canvas.getContext('2d');

                    var iconMap = {
                        'Integrity': '\uf555',
                        'Constant Innovation': '\uf0eb',
                        'Passion for Excellence': '\uf201',
                        'Functional Competence': '\uf121',
                        'Team Work': '\uf0c0',
                        'Data-Driven Approach': '\uf1fe',
                        'Respect & Humility': '\uf4ff',
                        'Transparency': '\uf3fd',
                        'Joyous Work Atmosphere': '\uf118'
                    };

                    var labels = Object.keys(iconMap);
                    var data = Array(labels.length).fill(1);

                    var colors = [
                        '#c552a0', '#dd94be', '#f5d6dd',
                        '#c552a0', '#dd94be', '#f5d6dd',
                        '#c552a0', '#dd94be', '#f5d6dd'
                    ];

                    new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels,
                            datasets: [{
                                data,
                                backgroundColor: colors,
                                borderColor: '#fff',
                                borderWidth: 2,
                                hoverOffset: 12
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {display: false},
                                tooltip: {enabled: false}
                            },
                        },
                        plugins: [{
                            id: 'customLabelsInside',
                            afterDraw(chart) {
                                var ctx = chart.ctx;
                                var dataset = chart.getDatasetMeta(0);

                                ctx.save();

                                var centerX = chart.width / 2;
                                var centerY = chart.height / 2;

                                ctx.beginPath();
                                ctx.arc(centerX, centerY, 60, 0, 2 * Math.PI);
                                ctx.fillStyle = 'white';
                                ctx.fill();

                                ctx.fillStyle = '#4B0045';
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'middle';
                                // ctx.font = 'bold 14px Cambria';
                                ctx.font = '600 14px "Poppins", Arial, sans-serif'; // medium
                                ctx.fillText('CUSTOMER', centerX, centerY - 10);
                                ctx.fillText('CENTRICITY', centerX, centerY + 10);

                                dataset.data.forEach((arc, i) => {
                                    var {x, y} = arc.tooltipPosition();

                                    var angle = Math.atan2(y - centerY, x - centerX);

                                    var padding = 50;

                                    var paddedX = x + Math.cos(angle) * padding;
                                    var paddedY = y + Math.sin(angle) * padding;

                                    var label = chart.data.labels[i];
                                    var icon = iconMap[label];

                                    ctx.fillStyle = 'rgba(18,18,25,0.65)';
                                    ctx.font = '22px FontAwesome';
                                    ctx.fillText(icon, paddedX, paddedY - 18);

                                    // ctx.font = '13px Cambria';

                                    ctx.font = '600 10px "Poppins", Arial, sans-serif';
                                    ctx.fillStyle = 'rgba(25,25,29,0.85)';

                                    var words = label.split(' ');
                                    if (words.length > 1) {
                                        ctx.fillText(words[0], paddedX, paddedY + 2);
                                        ctx.fillText(words.slice(1).join(' '), paddedX, paddedY + 18);
                                    } else {
                                        ctx.fillText(label, paddedX, paddedY + 10);
                                    }
                                });

                                ctx.restore();
                            }
                        }]
                    });
                }
            });
        </script>
    @endpush

@endsection

