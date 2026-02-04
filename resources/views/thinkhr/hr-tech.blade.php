@extends('layouts.app')

@section('meta_title', 'HR Technology Solutions in Ahmedabad | Digital HR Transformation – Adler Talent')

@section('meta_description', 'Transform your HR operations with Adler Talent’s HR technology solutions in Ahmedabad. We offer digital tools for employee lifecycle management, compliance, and data-driven HR efficiency.')

@push('meta')
    <meta name="keywords" content="HR Technology Solutions in Ahmedabad, HR Software Services">
@endpush

@section('title', 'HR Services')

@section('content')
    <!-- Start Page Header Area -->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_payroll.mp4" type="video/mp4">
        </video>

        <div class="container">
            <div class="page-header-content">
                <h1>HR Technology</h1>
                <h2>Leveraging Technology to Increase Efficiency in HR</h2><br>
                <ul>
                    <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                    <li><a href="{{ route('services') }}" class="no-underline">Services</a></li>
                    <li><a href="{{ route('hr_excellence') }}" class="no-underline">HR Excellence</a></li>
                    <li><a href="{{ route('thinkhr') }}" class="no-underline">ThinkHR</a></li>
                    <li>HR technology</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <!-- Content Section -->
    <div class="container-fluid py-5 px-5">
        <div class="row align-items-center">
            <div class="col-lg-12 text-justify">
                <p>Adler Talent Solutions provides HR Technology solutions to help organizations streamline and digitize their core HR processes, resulting in smart, fast, and efficient workforce management. Our technological-enabled services focus on providing you strategies to minimize manual work, improve data accuracy, and provide real-time views into HR operations.</p>
                <p>Adler Talent Solutions MTLY offers a unique blend of domain expertise and innovation to assist organizations in the implementation of technological tools that enhance employee experience, ensure compliance, and provide data for strategic decision-making. We customize all of our employee lifecycle, performance, and payroll automation solutions to fit the goals of your organization.</p>
                <p>Our cloud-based platforms, analytics, and automation allow HR teams to operate in agile, proactive, and impactful ways.</p>
                <p>Consider Adler Talent Solutions as your partner for HR Technology to streamline operations and producing intentional outcomes.</p>
            </div>
        </div>
    </div><br>
@endsection
