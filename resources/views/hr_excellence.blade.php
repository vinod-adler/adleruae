@extends('layouts.app')

@section('meta_title', 'HR Excellence Center: Advisory & Outsourcing')
@section('meta_description', 'Premium HR Excellence, outsourcing, and payroll solutions designed to optimize your HR function.')

@push('meta')
    <meta name="keywords" content="HR transformation, HR excellence, HR Excellence">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@section('title', 'HR Excellence | Services')

@section('content')
    <!--Start Page Header Area-->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_hr_center.mp4" type="video/mp4">
        </video>

        <div class="container">
            <div class="page-header-content">
                <h1>HR Excellence Center</h1>
                <h2>Enhancing Your Approach to HR with Adler Talent Solutions</h2><br>
                <ul>
                    <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                    <li><a href="{{ route('services') }}" class="no-underline">Services</a></li>
                    <li>HR Excellence Center</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Header Area-->

    <!-- Content Section -->
    <div class="container-fluid py-5 px-5">
        <div class="row align-items-center">
            <div class="col-lg-12 offset-lg-0">
            <div class="text-justify">
                <p>Adler Talent Solutions is your preferred HR Excellence partner with high-value services that impact the way businesses engage with, and manage their human capital. Given our extensive experience of industry specific knowledge and our proven history of execution and results, the HR Excellence Center is designed to help companies achieve operational effectiveness, employee engagement and a strategy for growth.</p>
                <p>Our full service capability includes HR Excellence, HR Outsourcing, Virtual CHRO Services, and Payroll & Compliance Solutions for complete support for all of your HR needs.  We work with organizations to create unique strategies and solutions, in collaboration, in relation to their unique challenges and goals.</p>
                <p>By leveraging sophisticated technology, robust frameworks, and central knowledge areas in numerous sectors (e.g., EPC/infrastructure, manufacturing, engineering, IT, shipping/logistics, etc.), we drive impactful outcomes to bring organizational success.</p>
                <p>Choose Adler Talent Solutions for HR Excellence that drives strong workplaces and performance.</p>
                </div>

                <div class="planing-list">
                    <ul>
                        <li>Our Core Services Overview
                            <ul>
                                <li>HR Excellence - Experienced advisory to align HR strategies to business objectives e.g., policy, succession planning, and organizational growth.</li>
                                <li>HR Outsourcing - Full HR Management, cost-effective, time-efficient, and compliant while you focus on your core business</li>
                                <li>Virtual CHRO Services - Access to senior HR leadership on-demand for strategic direction, leadership coaching, and operational oversight.</li>
                                <li>Payroll & Compliance Services - Streamlined payroll processing and compliance management to ensure accuracy, timeliness, and adherence to statutory regulations.</li>
                                <li>A circle with HR Excellence in middle and lines connecting to other revolving circles with names of HREC Service. All Hyperlinks with Individual pages redirect.</li>
                            </ul>
                        </li>
                        <li>Our Excellence Process
                            <ul>
                                <li>(Highlighting the steps for delivering HR solutions.)</li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="text-center mt-4">
                    <h6 class="adler-heading">Advantages of partnering with Adler</h6>
                    <div class="recruitment-cards">
                        <a href="#" class="default-btn active">Customized HR Solutions</a>
                        <a href="#" class="default-btn active">Compliance Assurance</a>
                        <a href="#" class="default-btn active">Cost Efficiency</a>
                        <a href="#" class="default-btn active">Diverse Industry Experience</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Services Tree Section -->
<div class="services-tree-area-custom ptb-10">
    <div class="container text-center">
        <!-- First Row (Main Service) -->
        <div class="row justify-content-center mb-4 position-relative">
            <div class="col-md-4 d-flex flex-column align-items-center position-relative">
                <a href="{{ route('recruitment') }}" class="no-underline">
                    <div class="service-card-tight p-3 mb-3 bg-white rounded shadow-sm text-center text-dark">
                        <h4 class="mb-0">HR Excellence Service</h4>
                    </div>
                </a>
                <div class="vertical-line short-line"></div>
            </div>
        </div>

        <!-- Sub Services -->
        <div class="container py-4">
            <!-- First Row (3 services) -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="{{ route('hr_outsourcing') }}" class="sub-service-card p-3 rounded shadow-sm text-white d-block text-center">
                        HR Outsourcing Services
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ route('virtual') }}" class="sub-service-card p-3 rounded shadow-sm text-white d-block text-center">
                        Virtual CHRO Model
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ route('payroll') }}" class="sub-service-card p-3 rounded shadow-sm text-white d-block text-center">
                        Payroll & Compliances
                    </a>
                </div>
            </div>

            <!-- Second Row (Centered ThinkHR) -->
            <div class="row justify-content-center">
                <div class="col-md-4 mb-3">
                    <a href="{{ route('thinkhr') }}" class="sub-service-card-thinkhr-1 p-3 rounded shadow-sm text-white d-block text-center">
                        ThinkHR, Powered by Adler
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Start Blog Area-->
@if(!empty($hr_excellence_blogs))
    <div class="blog-area ptb-80" id="blog">
        <div class="container">
            <div class="section-title">
                <span>News, Trends, and Insights to Elevate Every Workplace.</span>
                <p>Stay ahead in the HR landscape with expert insights, industry trends, and best practices delivered straight to you.</p>
            </div>
            <br>
            <div class="row justify-content-center">
                @foreach($hr_excellence_blogs as $key => $blog)
                    <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="{{ $key * 200 }}">
                        <div class="single-blog-card style2">
                            <div class="blog-img">
                                <a href="#" rel="noopener noreferrer" class="blog-title" class="no-underline">
                                    <img src="{{ asset($blog['image']) }}" alt="Image">
                                </a>
                            </div>
                            <div class="blog-content">
                                <ul>
                                    <li>
                                        <i class="ri-user-heart-line"></i>
                                            By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent Solutions</a>
                                    </li>
                                </ul>
                                <h3>
                                    <a href="#" rel="noopener noreferrer" class="blog-title no-underline">
                                        {{ $blog['title'] }}
                                    </a>
                                </h3>
                                <a href="{{ route('blogDetails', $blog['slug']) }}" target="_blank" rel="noopener noreferrer" class="default-btn btn for-card">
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

@endsection
