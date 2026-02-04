@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/blog_css.css') }}">
@endpush

@section('title', 'Blog')

@section('content')
<div class="page-header-area">
<video autoplay muted loop playsinline>
        <source src="assets/images/banner/banner_blog.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="page-header-content">
                    <h1>Blogs</h1>
                    <ul>
                        <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                        <li>Blogs</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="page-header-image">
                </div>  
            </div>
        </div>
    </div>
</div>

<div class="blog-area ptb-80">
    <div class="container">

        @if($blogs->count())
            <div class="section-title text-center">
                <span>Blog</span>
                <h2>Stay Updated with the Latest Blog</h2>
                <p>Explore expert insights, industry updates, and HR best practices to help your business grow.</p>
            </div>
            <div class="row justify-content-center">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-sm-6">
                        <div class="single-blog-card style2">
                            <div class="blog-img">
                                <a href="#" rel="noopener noreferrer">
                                    <img src="{{ asset($blog->featured_image_path) }}" alt="{{ $blog->title }}" class="img-fluid blog-thumbnail">
                                </a>
                            </div>
                            <div class="blog-content">
                                <ul>
                                    <li>
                                        <i class="ri-user-heart-line"></i>
                                        By <a href="#" class="no-underline" rel="noopener noreferrer">Adler Talent Solution</a>
                                    </li>
                                    <li>
                                        <i class="ri-calendar-check-line"></i>
                                        {{ date('M j, Y', strtotime($blog['published_at'])) }}
                                    </li>
                                </ul>
                                <span class="badge bg-primary text-white mb-2">{{ $blog['category_name'] ?? 'Uncategorized' }}</span>
                                <h3>
                                    <a href="{{ route('blogDetails', $blog['slug']) }}" rel="noopener noreferrer" class="no-underline">
                                        {{ $blog['title'] }}
                                    </a>
                                </h3>
                                <a href="{{ route('blogDetails', $blog['slug']) }}" rel="noopener noreferrer" class="default-btn btn for-card">
                                    Explore More <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="section-title text-center">
                <span>Blog</span>
                <h5>Our Blog is Coming Soon!</h5>
                <p>We're working on sharing valuable insights, updates, and tips with you. Stay tuned!</p>
            </div>
        @endif

        @if($blogs->count())
            <div class="d-flex justify-content-center mt-4">
                {{ $blogs->links('vendor.pagination.custom-circle') }}
            </div>
        @endif

    </div>
</div>
@endsection
