@extends('layouts.app')

@section('meta_title', 'Comprehensive Industry Mapping Services')
@section('meta_description', 'Gain valuable insights with industry mapping to enhance your talent strategy and market reach.')

@push('meta')
    <meta name="keywords" content="industry mapping, market intelligence HR">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@section('title', 'Industry Mapping | Services')

@section('content')
<!-- Start Page Header Area -->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_lateral.mp4" type="video/mp4">
        </video>

        <div class="container">
            <div class="page-header-content">
                <h1>Industry Mapping Page</h1>
                <h2>Obtain Strategic Insights Through Our Industry Mapping Services</h2><br>
                <ul>
                    <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                    <li><a href="{{ route('services') }}" class="no-underline">Services</a></li>
                    <li><a href="{{ route('recruitment') }}" class="no-underline">Recruitment</a></li>
                    <li>Industry Mapping</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <!-- Content Section -->
    <div class="container-fluid py-5 px-5">
        <div class="row align-items-center">
            <div class="col-lg-12 text-justify">
                <p>Adler Talent Solutions provides comprehensive industry mapping services that will allow organizations to stay ahead in a competitive talent marketplace. By looking at market dynamics, competitor overview, and the talent ecosystem, compel us to provide you with recommendations for how to make the right hiring choices. </p>
                <p>We follow an industry mapping framework that highlights new talent pools, role standards, and future skills within the sectors of EPC/infrastructure, manufacturing, engineering, shipping/logistics, real estate, IT, and many others. Our approach is data-driven so that whether you are prospecting for hires, succession planning, or role benchmarking, you will be able to do so confidently, knowing that you are building a strong, sustainable workforce that is strategically aligned to the future.</p>
                <p>Work with Adler Talent Solutions to source reliable, customized industry mapping insights that will drive strategic talent sourcing and the development of your organization.</p>
                <div class="text-center mt-4">
                    <h6 sclass="adler-heading">Advantages of Industry Mapping with Adler</h6>
                    <div class="recruitment-cards">
                        <a href="#" class="default-btn active">Quality Candidate</a>
                        <a href="#" class="default-btn active">Hiring Reports</a>
                        <a href="#" class="default-btn active">48-hour TAT</a>
                        <a href="#" class="default-btn active">Departmental Mapping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
