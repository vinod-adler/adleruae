@extends('layouts.app')

@section('meta_title', 'Innovative Think HR Solutions')
@section('meta_description', 'Drive HR transformation with Think HR’s innovative strategies and mentoring.')

@push('meta')
    <meta name="keywords" content="innovative HR, strategic HR thinking">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@section('title', 'ThinkHR, Powered by Adler : ThinkHR, ThinkUs | Services')

@section('content')
    <!-- Start Page Header Area -->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_virtual.mp4" type="video/mp4">
        </video>

        <div class="container">
            <div class="page-header-content">
                <h1>ThinkHR, Powered by Adler : ThinkHR, ThinkUs</h1>
                <h2>Transforming HR Solutions with Expertise and Innovation</h2><br>
                <ul>
                    <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                    <li><a href="{{ route('services') }}" class="no-underline">Services</a></li>
                    <li><a href="{{ route('hr_excellence') }}" class="no-underline">HR Excellence</a></li>
                    <li>ThinkHR</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <!-- Content Section -->
    <div class="container-fluid py-5 px-5">
        <div class="row align-items-center">
            <div class="col-lg-12 text-justify">
                <p>As a subsidiary of Adler Talent Solutions, ThinkHR is dedicated to revolutionizing human resource management by offering comprehensive services tailored to modern organizational needs.</p>
                <div class="planing-list">
                    <ul>
                        <li><strong>Our Core Services:</strong>
                            <ul>
                                <li><strong>HR Services: </strong>We develop HR strategies that align human capital with business objectives, ensuring organizational success.</li>
                                <li><strong>HR Technology:</strong> We leverage cutting-edge technology to streamline HR processes, enhancing efficiency and adaptability in a rapidly evolving digital landscape.</li>
                                <li><strong>HR Mentors:</strong> Our team of seasoned professionals, each with over 20 years of industry experience, provides invaluable insights and guidance to foster growth and development within your organization.</li>
                            </ul>
                        </li>
                        <li><strong>Why Choose ThinkHR?</strong>
                            <ul>
                                <li><strong>Expertise:</strong> Our team comprises highly committed professionals adept at handling dynamic HR requirements across various industry segments.</li>
                                <li><strong>Innovation:</strong> We embrace technology and adopt system-driven approaches to make your HR processes efficient and hassle-free.</li>
                                <li><strong>Integrity:</strong> Operating with unwavering integrity and transparency, we ensure that your business interests are always protected.</li>
                                <li><strong>Customized</strong> Solutions: Our deep understanding of diverse industries enables us to offer tailor-made solutions that align perfectly with your unique business requirements.</li>
                            </ul>
                        </li>
                        <li><strong>Our Impact:</strong>
                            <ul>
                                <li><strong>3,200+ </strong>Employees Managed</li>
                                <li><strong>11+</strong> Domestic Geographies</li>
                                <li><strong>7+</strong> International Geographies</li>
                                <li><strong>30+</strong> HR Services Offered</li>
                                <li><strong>20+</strong> HR Tech Partners</li>
                                <li><strong>10+</strong> HR Mentors</li>
                            </ul>
                        </li>
                        <li><strong>Get in Touch:</strong></li>
                        <li>Partner with ThinkHR to elevate your HR functions and drive your business forward with strategic human resource leadership.</li>
                        <li>By integrating ThinkHR's expertise with Adler Talent Solutions' strategic HR services, we provide unparalleled support to meet your organization's human resource needs.</li>
                    </ul>
                </div>

            </div>
        </div>
    </div><br>
@endsection
