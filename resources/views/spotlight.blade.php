@extends('layouts.app')

@section('title', 'Spotlight')

@section('content')
    <!-- Start Page Header Area -->
    <div class="page-header-area">
    <video autoplay muted loop playsinline>
        <source src="{{ asset('assets/images/banner/banner_executive.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-content">
                        <h1>Spotlight</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                            <li>Spotlight</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 text-center">
                   <div class="page-header-image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <div class="container-fluid py-5 px-5"> 
        <div class="row align-items-center">
            <div class="section-title">
                <h2>{{ $spotlight->title }}</h2>
                <p class="text-justify">{!! $spotlight->content !!}</p>
            </div>
        </div>
    </div>
@endsection
