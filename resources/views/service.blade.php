@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="page-header-area">
    <video autoplay muted loop playsinline>
        <source src="{{ asset('assets/images/banner/banner_service.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="page-header-content">
                    <h1>What We Do?</h1>
                    <ul>
                        <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                        <li>What We Do</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="page-header-image"></div>
            </div>
        </div>
    </div>
</div>

<div class="services-tree-area ptb-80">
    <div class="container text-center">
        <div class="adler-box mb-5 position-relative d-inline-block">
            <div class="adler-title-box">Adler</div><br>
            <div class="vertical-line short-line"></div>
        </div>

        <div class="row justify-content-center mb-5 position-relative">
            <div class="col-md-4 d-flex flex-column align-items-center position-relative">
                <a href="{{ route('recruitment') }}" class="no-underline">
                    <div class="main-service-card same-size-box p-4 mb-4 bg-white shadow-sm text-center text-dark">
                        <h4>Recruitment Services</h4>
                    </div>
                </a>
                <div class="vertical-line short-line"></div>
            </div>

            <div class="col-md-4 d-flex flex-column align-items-center position-relative">
                <a href="{{ route('hr_excellence') }}" class="no-underline">
                    <div class="main-service-card-hrec same-size-box p-4 mb-4 bg-white shadow-sm text-center text-dark">
                        <h4>HR Excellence Center</h4>
                    </div>
                </a>
                <div class="vertical-line short-line"></div>
            </div>

            <div class="col-md-4 d-flex flex-column align-items-center position-relative">
                <a href="{{ route('contract_staffing') }}" class="no-underline">
                    <div class="main-service-card same-size-box p-4 mb-4 bg-white shadow-sm text-center text-dark">
                        <h4>Staffing Solutions</h4>
                    </div>
                </a>
                <div class="vertical-line short-line"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 d-flex flex-column align-items-center">
                <a href="{{ route('lateral_hiring') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Lateral Hiring</a>
                <a href="{{ route('rpo') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">RPO</a>
                <a href="{{ route('executive_search') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Executive Search</a>
                <a href="{{ route('project_based_hiring') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Project Based Hiring</a>
                <a href="{{ route('head_hunting') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Head Hunting</a>
                <a href="{{ route('industry_mapping') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Industry Mapping</a>
            </div>

            <div class="col-md-4">
                <div class="row">
                    <div class="col-6 d-flex flex-column align-items-center">
                        <a href="{{ route('hr_management') }}" class="sub-service-card-hr p-3 mb-2 shadow-sm text-black w-100">HR Management Services</a>
                        <div class="vertical-line-thinkhr short-line"></div>
                        <a href="{{ route('hr_outsourcing') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">HR Outsourcing Services</a>
                        <a href="{{ route('virtual') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">Virtual CHRO Model</a>
                        <a href="{{ route('payroll') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">Payroll and Compliance</a>
                    </div>

                    <div class="col-6 d-flex flex-column align-items-center">
                        <a href="{{ route('thinkhr') }}" class="sub-service-card-thinkhr p-3 mb-2 shadow-sm text-white w-100">Think HR</a>
                        <div class="vertical-line-thinkhr short-line"></div>
                        <a href="{{ route('hr_services') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">HR Services</a>
                        <a href="{{ route('hr_mentor') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">HR Mentors</a>
                        <a href="{{ route('hr_tech') }}" class="sub-service-card-page-hrec p-3 mb-2 rounded shadow-sm w-100">HR Technology</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex flex-column align-items-center">
                <a href="{{ route('industrial') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Industrial Staffing Solutions</a>
                <a href="{{ route('gig') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">GIG Staffing Solutions</a>
                <a href="{{ route('corporate') }}" class="sub-service-card-page p-3 mb-2 rounded shadow-sm">Corporate Staffing Solutions</a>
            </div>
        </div>
    </div>
</div>

@endsection
