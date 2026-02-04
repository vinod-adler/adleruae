@extends('layouts.app')

@section('title', 'Achiever')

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
                        <h1>Achiever</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>
                            <li>Achiever</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 text-center">
                    <div class="page-header-image">
                        <!-- You can put something here if needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <!-- Only name and bio -->
<div class="clients-reviews-area ptb-100">
    <div class="container text-center">
        <h2 class="mb-3">{{ $achiever->name }}</h2>
        <div class="text-justify">
            {!! $achiever->bio !!}
        </div>
    </div>
</div>

@endsection
