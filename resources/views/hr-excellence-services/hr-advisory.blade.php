@extends('layouts.app')

@section('meta_title', 'Trusted HR Excellence Services ')
@section('meta_description', 'Expert HR advice to help your business navigate compliance and employee engagement effectively.')

@push('meta')
    <meta name="keywords" content="HR consulting, HR Excellence India">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@section('title', 'HR Excellence Service | Services')

@section('content')
    <!-- Start Page Header Area -->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_lateral.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="container">
            <div class="page-header-content">
                <h1>HR Advisory Services </h1>
                <h2>Strategic HR Advisory Services for Sustainable Business Growth in the UAE </h2><br>
                <ul>
                    <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                    <li><a href="{{ route('services') }}" class="no-underline">Services</a></li>
                    <li><a href="{{ route('hr_excellence') }}" class="no-underline">HR Excellence</a></li>
                    <li>HR Advisory</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->


    <!-- Content Section -->
    <div class="container service-wrapper">
        <!-- INTRO -->
        <div class="service-block">
            <div class="service-row">
                <div class="services-content">
                    <p>
                        Managing people in the UAE requires more than operational HR support. It demands structured
                        decision-making, regulatory awareness, and people strategies aligned with business goals.
                        Adler’s HR Advisory services help organizations design and strengthen their HR framework to
                        support growth, compliance, and long-term workforce stability.
                    </p>
                    <p>
                        We work closely with leadership teams to provide practical HR guidance that improves
                        organizational effectiveness and enables confident people decisions.
                    </p>
                </div>

                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80"
                        alt="HR team meeting">
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row reverse">
                <div class="services-content">
                    <h4><i class="fa-solid fa-user-tie"></i>
                        Why HR Advisory Matters in the UAE
                    </h4>

                    <p>
                        Organizations operating in the UAE face unique workforce dynamics, including multi-national
                        teams, evolving labour regulations, and rapid business expansion. Without a strong HR
                        foundation, businesses often experience compliance risks, inconsistent people practices, and
                        leadership bandwidth challenges.
                    </p>
                    <p>
                        HR Advisory ensures your people strategy is aligned with UAE labour requirements while
                        supporting productivity, governance, and sustainable growth.
                    </p>
                </div>

                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1531497865144-0464ef8fb9a9?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row">
                <div class="services-content">
                    <h4><i class="fa-solid fa-project-diagram"></i>Our HR Advisory Services </h4>

                </div>
                <!-- 1. -->
                <div class="services-content">
                    <h4>1. HR Strategy & Organization Design </h4>
                    <p>We help businesses design HR strategies aligned with their operational and growth objectives.
                        This includes organization structure design, role clarity, manpower planning, and defining
                        accountability frameworks that support performance and scalability. </p>
                </div>
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1551836022-4c4c79ecde51?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>

                <!-- 2. Candidate Outreach - Confidential  -->
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1542744095-291d1f67b221?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
                <div class="services-content">
                    <h4>2. UAE Labour Law & Compliance Advisory </h4>
                    <p>Our advisory services support organizations in navigating UAE labour regulations. We provide
                        guidance on employment contracts, probation and notice periods, disciplinary processes,
                        terminations, and end-of-service benefits to reduce compliance risk and ensure fair people
                        practices. </p>
                </div>

                <!-- 3. Employee Lifecycle Management -->
                <div class="services-content">
                    <h4>3. HR Policies & Governance Framework</h4>
                    <p>
                        We assist in developing clear and compliant HR policies that govern employee conduct, working
                        hours, leave management, workplace behavior, and internal processes. Well-defined policies help
                        organizations maintain consistency, transparency, and regulatory alignment.
                    </p>
                </div>
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1531497865144-0464ef8fb9a9?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>

                <!-- 4. HR Policy and Consulting Services  -->
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1531497865144-0464ef8fb9a9?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
                <div class="services-content">
                    <h4>4. Performance Management Systems </h4>
                    <p>Adler supports the design and implementation of structured performance management frameworks.
                        This includes goal setting, appraisal systems, manager accountability, and productivity tracking
                        to improve individual and organizational performance. </p>
                </div>
                <!-- 5. Onboarding Support  -->
                <div class="services-content">
                    <h4>5. Compensation & Benefits Advisory </h4>
                    <p>We advise on salary structuring, grading frameworks, incentive plans, and benefits design aligned
                        with market standards and business objectives. Our approach helps organizations balance cost
                        optimization with employee motivation and retention.</p>

                </div>
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>

                <!-- 6. Employee Lifecycle & Experience Design  -->
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1531497865144-0464ef8fb9a9?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
                <div class="services-content">
                    <h4>6. Employee Lifecycle & Experience Design </h4>
                    <p>From onboarding to career progression and exit management, we help businesses design employee
                        lifecycle frameworks that improve engagement, retention, and workforce stability across all
                        levels of the organization.
                    </p>
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row">
                <div class="services-content">
                    <h4><i class="fa-solid fa-check-circle"></i>Benefits of HR Advisory Services </h4>
                    <p>
                        <ui>
                            <li>Improved alignment between people strategy and business goals</li>
                            <li> Reduced compliance and workforce risk</li>
                            <li> Structured and consistent HR practices</li>
                            <li> Better leadership decision-making support</li>
                            <li> Enhanced employee engagement and retention</li>
                            <li> Scalable HR frameworks for growing organizations</li>
                        </ui>
                    </p>

                </div>

                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1551836022-4c4c79ecde51?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row reverse">
                <div class="services-content">
                    <h4><i class="fa-solid fa-users"></i>How HR Advisory Supports Different Businesses </h4>
                    <p class="fw-bold">For Startups and SMEs</p>
                    <ul>
                        <p>HR Advisory helps growing businesses establish strong HR foundations without the need for a
                            full in-house HR leadership team. We support structure creation, policy development, and
                            compliance guidance to enable confident scaling.</p>
                    </ul>
                    <p class="fw-bold">For Established and Growing Organizations</p>
                    <ul>
                        <p>For larger businesses, HR Advisory strengthens governance, optimizes performance frameworks,
                            and supports leadership in managing complex workforce structures and organizational
                            changes</p>
                    </ul>

                    <p>
                        We know how to adapt to both established businesses with prior solutions and emerging companies
                        looking for growth strategies.
                    </p>
                </div>

                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row">
                <div class="services-content">
                    <h4><i class="fa-solid fa-star"></i> Why Choose Adler for HR Advisory </h4>

                    <p>
                        Adler combines practical HR experience with a strong understanding of UAE workforce dynamics.
                        Our advisory approach is business-focused, compliant, and execution-oriented, ensuring
                        recommendations are practical and implementable.
                    </p>
                    <p>

                        We act as a trusted HR partner, supporting leadership teams with ongoing guidance and structured
                        people solutions.
                    </p>

                </div>
                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1542744095-291d1f67b221?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
            </div>
        </div>

        <div class="service-block">
            <div class="service-row reverse">
                <div class="services-content">
                    <h4><i class="fa-solid fa-building"></i>Get Started with Adler’s HR Advisory Services </h4>
                    <p>
                        Whether you are setting up operations, scaling your workforce, or strengthening your HR
                        governance, Adler’s HR Advisory services are designed to support your business at every stage.
                    </p>
                    <p>

                        Contact us today to discuss how we can help you build a structured, compliant, and
                        performance-driven HR framework.
                    </p>

                </div>

                <div class="services-img">
                    <img
                        src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80"
                        alt="">
                </div>
            </div>
        </div>

        <section class="custom-cta-section">
            <div class="cta-container">
                <div class="cta-left">
                    <h2>Empower Your Workforce, Elevate Your Business</h2>
                    <p>Strengthen your workforce with strategic HR management Solutions. Request your personalized
                        consultation.</p>
                </div>

                <div class="cta-right">
                    <a href="{{ route('contact_us') }}" class="cta-btn">Contact Now</a>
                </div>
            </div>
        </section>

        <div class="service-block">
            <div class="service-row reverse">
                <div class="services-content">
                    <h4><i class="fa-solid fa-circle-question"></i>Frequently Asked Questions </h4>
                    <div class="accordion" id="faqAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#q1">
                                    Q1. What is HR Advisory?
                                </button>
                            </h2>
                            <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    HR Advisory provides strategic guidance on HR policies, compliance, and people
                                    management to support business objectives.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#q2">
                                    Q2. Why should businesses in Middle East outsource HR?How is HR Advisory different
                                    from HR Outsourcing?
                                </button>
                            </h2>
                            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    HR Advisory focuses on strategy and framework design, while HR Outsourcing involves
                                    execution and day-to-day HR operations.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#q3">
                                    Q3. Do you provide HR Advisory for companies without an HR team?
                                </button>
                            </h2>
                            <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we support organizations that do not have an in-house HR function or senior HR
                                    leadership.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#q4">
                                    Q4. Is HR Advisory aligned with UAE labour laws?
                                </button>
                            </h2>
                            <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, our advisory services are designed to align with current UAE labour regulations
                                    and best practices.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#q5">
                                    Q5. Can Adler implement the HR frameworks designed under advisory?
                                </button>
                            </h2>
                            <div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, Adler can support both advisory and execution through HR Outsourcing or ongoing
                                    HR support models.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#q6">
                                    Q6. Is HR Advisory suitable for startups?
                                </button>
                            </h2>
                            <div id="q6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Absolutely. HR Advisory helps startups build compliant and scalable HR systems from
                                    the beginning.
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
