@extends('layouts.app')

@section('meta_title', $blog->meta_title ?? $blog->title)
@section('meta_description', $blog->meta_description ?? Str::limit(strip_tags($blog->description), 150))

@section('title', 'Blog Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/blog_css.css') }}">
@endpush

@section('content')
    <!--Start Page Header Area-->
    <div class="page-header-area">
    <video autoplay muted loop playsinline>
        <source src="{{ asset('assets/images/banner/banner_blog.mp4') }}" type="video/mp4">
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

    <!--End Page Header Area-->
    <div class="blog-details-area pt-100 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-details">
                        <div class="top-img">
                            <img src="{{ asset($blog->featured_image_path) }}" alt="Image">
                        </div>
                        <div class="blog-details-content">
                            <div class="user-and-date">
                                <ul>
                                    <li>
                                        <i class="ri-user-heart-line"></i>
                                        By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent Solution</a>
                                    </li>
                                    <li>
                                        <i class="ri-calendar-check-line"></i>
                                        {{ date('M j, Y', strtotime($blog->published_at)) }}
                                    </li>
                                </ul>
                            </div>
                            <h3>{{ $blog->title }}</h3>
                            <p>{!! $blog->content !!}</p>
                            <div class="quote">
                                <p><i>{!! $blog->excerpt !!}</i></span>
                            </div>
                            @if(count($related_blogs) > 0)
                            <div class="related-post">
                                <h3>Related Post</h3>
                                <div class="row">
                                    @foreach ($related_blogs as $rb)
                                    <div class="col-lg-6 col-sm-6">
                                        <div class="single-blog-card style4">
                                            <div class="blog-img">
                                                <a href="{{ url('blog/details/' . $rb->slug) }}" rel="noopener noreferrer">
                                                    <img src="{{ asset($rb->featured_image_path) }}" alt="{{ $rb->title }}">
                                                </a>
                                            </div>
                                            <div class="blog-content">
                                                <ul>
                                                    <li>
                                                        <i class="ri-user-heart-line"></i>
                                                        By <a href="#" rel="noopener noreferrer" class="no-underline">Adler Talent Solution</a>
                                                    </li>
                                                    <li>
                                                        <i class="ri-calendar-check-line"></i>
                                                        {{ date('M j, Y', strtotime($rb->published_at)) }}
                                                    </li>
                                                </ul>
                                                <h3><a href="{{ url('blog/details/' . $rb->slug) }}" rel="noopener noreferrer" class="no-underline">{{ $rb->title }}</a></h3>
                                                <p>{{ Str::limit(strip_tags($rb->excerpt ?? $rb->content), 100) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="blog-details-sidebar">
                        <div class="sidebar-widget">
                            <h3>Search Here</h3>
                            <div class="search-bar">
                                <form>
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Find out now">
                                        <button class="default-btn active" type="submit">
                                            <i class="ri-file-search-line"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="sidebar-widget">
                            <h3>Category</h3>
                            <div class="Category-list">
                                <ul>
                                    @foreach($blog_category as $bc)
                                        <li>
                                            <a href="{{ route('blog.by.category', Str::slug($bc->name)) }}" rel="noopener noreferrer" class="no-underline">
                                                <i class="ri-arrow-right-s-line"></i> {{ $bc->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="sidebar-widget widget-peru-posts-thumb">
                            <h3>Recent Post</h3>
                            <div class="post-wrap">
                                @foreach($latest_blogs as $lb)
                                    <article class="item">
                                        <a href="{{ url('blog/details/' . $lb->slug) }}" class="thumb" rel="noopener noreferrer">
                                            <span class="fullimage cover" role="img" style="background-image: url('{{ asset($lb->featured_image_path) }}');"></span>
                                        </a>
                                        <div class="info">
                                            <time datetime="{{ date('Y-m-d', strtotime($lb->published_at)) }}">{{ date('F d, Y', strtotime($lb->published_at)) }}
                                            </time>
                                            <h4 class="title usmall">
                                                <a href="{{ url('blog/details/' . $lb->slug) }}" rel="noopener noreferrer" class="no-underline">
                                                    {{ $lb->title }}
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="clear"></div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
