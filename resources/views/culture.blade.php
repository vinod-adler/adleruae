@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/culture_css.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}" />
@endpush

@section('title', 'Career')

@section('content')

    <!-- Banner Section -->
    <div class="banner-style-two-area">
        @if(count($images) > 0)
            <img id="dynamic-image" class="custom-banner" src="{{ asset('storage/' . $images[0]->attachment) }}" class="img-fluid" alt="Slideshow Image">
        @else
        <video class="responsive-banner" autoplay muted loop playsinline>
            <source src="assets/images/banner/banner_lateral.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        @endif
    </div>

    <!-- Organization Intro Section -->
    <div class="organization-banner-section">
        <div class="container">
            <div class="organization-banner-content text-center">
                <h4>Driven by Purpose, United by People</h4>
                <p>At Adler Talent Solutions, our culture is more than just a set of values on a wall — it’s the energy that drives our teams, the mindset behind our partnerships, and the foundation of every decision we make. We believe that people are not just resources — they are the pulse of progress. That belief fuels everything we do, from how we collaborate internally.
                </p>
            </div>
        </div>
    </div>

    <!--Start Testimonials Area-->
    <div class="testimonials-area ptb-80">
        <div class="container">
            <div class="section-title">
                <span>What Defines Us</span>
            </div>

            <div class="row">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="#" class="no-underline">Empathy-First Mindset</a></h3>
                            <p> We listen before we lead. Whether it’s understanding a client’s hiring need or a candidate’s career aspiration, we approach every conversation with care and context.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="#" class="no-underline">Integrity Without Compromise</a></h3>
                            <p>Trust is our currency. We keep it by being honest, transparent, and consistent — with our clients, our candidates, and each other.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="#" class="no-underline">Diversity as a Strength</a></h3>
                            <p>Different perspectives fuel innovation. We embrace diversity not just in hiring practices but in our own team dynamics and thought processes.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="single-testimonials-card">
                        <div class="testimonials-content">
                            <h3><a href="#" class="no-underline">Learning as a Lifestyle</a></h3>
                            <p>Growth doesn’t stop at recruitment success. We invest in continuous learning, staying ahead of trends and transforming insights into action.</p>
                            <div class="icon"><i class="flaticon-left-quotes-sign"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Testimonials Area-->
        
    <!-- Start Achiever area -->
    @if($achiever1->isNotEmpty() || $achiever2->isNotEmpty() || $achiever3->isNotEmpty())
    <div class="blog-area ptb-80">
        <div class="container">
            <div class="section-title">
                <h3>Meet the Achievers</h3>
                <p>Leading with purpose, delivering with precision — meet our core leadership.</p>
            </div>
            <br>
            <div class="row justify-content-center">
                @foreach([1 => $achiever1, 2 => $achiever2, 3 => $achiever3] as $key => $value)
                    <div class="col-lg-4 col-sm-6">
                        <div id="carouselAchiever{{ $key }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                            <div class="carousel-inner">
                                @foreach($value as $key => $ad)
                                <!-- <a href="{{ route('achiever.show', $ad->id) }}" class="text-decoration-none text-dark"> -->
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <div class="single-blog-card">
                                            <div class="blog-img text-center">
                                                <img src="{{ asset($ad->image) }}" alt="Image" class="img-fluid">
                                            </div>
                                            <div class="blog-content text-center">
                                                <div class="d-flex justify-content-center align-items-center gap-2 mb-1">
                                                    <h5 class="mb-0">{{ $ad->name }}</h5>
                                                    @if($ad->linkedin)
                                                        <a href="{{ $ad->linkedin }}" target="_blank" rel="noopener noreferrer" class="social-icon text-primary linkedin-icon">
                                                            <i class="fab fa-linkedin"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <p class="text-muted mb-1 small-position-text">{{ $ad->position }}</p>
                                                <span class="badge px-3 py-1 achiever-badge">{{ $ad->category }}</span>
                                            </div>
                                        </div>
                                    </div>
                                <!-- </a> -->
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    <!-- End Achiever area -->
    
    <!-- Start Rewards area -->
    @if($reward1->isNotEmpty() || $reward2->isNotEmpty() || $reward3->isNotEmpty())
    <div class="blog-area ptb-80">
        <div class="container">
            <div class="section-title">
                <h3>Rewards</h3>
                <p>Recognizing dedication and excellence — here are our top performers.</p>
            </div>
            <br>
            <div class="row justify-content-center">
                @foreach([1 => $reward1, 2 => $reward2, 3 => $reward3] as $key => $value)
                    <div class="col-lg-4 col-sm-6">
                        <div id="carouselReward{{ $key }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                            <div class="carousel-inner">
                                @foreach($value as $key => $rd)
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <div class="single-blog-card">
                                            <div class="blog-img text-center">
                                                <img src="{{ asset($rd->image) }}" alt="Image" class="img-fluid">
                                            </div>
                                            <div class="blog-content text-center">
                                                <div class="d-flex justify-content-center align-items-center gap-2 mb-1">
                                                    <h5 class="mb-0">{{ $rd->name }}</h5>
                                                    @if($rd->linkedin)
                                                        <a href="{{ $rd->linkedin }}" target="_blank" rel="noopener noreferrer" class="social-icon text-primary linkedin-icon">
                                                            <i class="fab fa-linkedin"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <p class="text-muted mb-1 small-position-text">{{ $rd->position }}</p>
                                                <span class="badge px-3 py-1 achiever-badge">{{ $rd->category }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    <!-- End Rewards area -->

  
    <!-- Start Work & Fun area -->
    @if($work_fun1->isNotEmpty() || $work_fun2->isNotEmpty() || $work_fun3->isNotEmpty() || $work_fun4->isNotEmpty() || $work_fun5->isNotEmpty() || $work_fun6->isNotEmpty())
    <div class="blog-area ptb-80">
        <div class="container">
            <div class="section-title">
                <h3>Work & Fun</h3>
                <p>Where productivity meets joy — our most memorable moments.</p>
            </div>
            <br>
            <div class="row justify-content-center">
                @foreach([1 => $work_fun1, 2 => $work_fun2, 3 => $work_fun3, 4 => $work_fun4, 5 => $work_fun5, 6 => $work_fun6] as $key => $group)
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div id="carouselWorkFun{{ $key }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
                            <div class="carousel-inner">
                                @foreach($group as $index => $item)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <div class="work-fun-card">
                                            <div class="blog-img text-center">
                                                <img src="{{ asset($item->image) }}" alt="Image" class="img-fluid open-modal" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="{{ asset($item->image) }}" data-group="{{ $key }}" data-index="{{ $index }}">
                                            </div>
                                            <div class="blog-content text-center mt-3">
                                                <h6 class="fw-bold">{{ $item->title }}</h6>
                                                <p class="text-muted small mb-0">{!! $item->description !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div> 
    </div> 
    @endif
    <!-- End Work & Fun area -->

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark text-white">
                <div class="modal-body text-center position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <img id="modalImage" src="" class="img-fluid rounded">
                
                    <a class="carousel-control-prev" href="#" role="button" id="prevImage">
                        <span class="carousel-control-prev-icon"></span>
                    </a>
                    <a class="carousel-control-next" href="#" role="button" id="nextImage">
                        <span class="carousel-control-next-icon"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    @if(count($reviews) > 0)
    <div class="clients-reviews-area ptb-80">
        <div class="container">
            <div class="section-title text-center">
                <span>Employee Testimonial</span>
                <h2>What People Say About Our Work</h2>
            </div>

            <!-- Swiper -->
            <div class="swiper testimonial-swiper">
                <div class="swiper-wrapper">
                    @foreach($reviews as $review)
                        <div class="swiper-slide">
                            <div class="single-review-box style2 p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h4 class="mb-1">{{ $review->name }}</h4>
                                        <span class="text-muted">{{ $review->designation }}</span>
                                    </div>
                                    @if(!empty($review->google_link))
                                        <a href="{{ $review->google_link }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ asset('assets/images/google_review.png') }}" alt="Google Review" class="google-review-img">
                                        </a>
                                    @endif
                                </div>

                                <div class="ratings mb-2">
                                    @for($i = 0; $i < $review->star_rating; $i++)
                                        <i class="flaticon-star-3"></i>
                                    @endfor
                                </div>

                                <div class="review-description-wrapper">
                                    <div class="review-description collapsed">
                                        {!! $review->description !!}
                                    </div>
                                    <span class="default-btn btn read-more-btn">Read More <i class="ri-arrow-right-line"></i></span>
                                </div>

                                <div class="quote">
                                    <i class="flaticon-left-quotes-sign"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif


    <!-- Join Adler Section -->
    <div class="join-adler-area ptb-80">
        <div class="container text-center">
            <h2 class="mb-3">Want to be a part of Adler?</h2>
            <p class="mb-4">
                We are always looking for talented, passionate people to join our growing team.
            </p>
            <a href="{{ route('current_opening.adler') }}" class="shiny-btn">
                Join Adler
            </a>
        </div>
    </div>

    <!-- Trophies Section -->
    <!-- @if(count($trophies) > 0)
        <div class="related-project pt-60 pb-70">
            <div class="container">
                <div class="section-title text-center">
                    <span>Our Achievements</span>
                    <h2>Recognitions and Trophies</h2>
                    <p>
                        Celebrating milestones and honors that reflect our commitment and excellence across industries.
                    </p>
                </div>

                <div class="services-slider owl-carousel owl-theme">
                    @foreach($trophies as $trophy)
                        <div class="single-services-box text-center" style="border: none;">
                            <div class="industries-image">
                                <img src="{{ asset('storage/' . $trophy->image) }}"
                                     alt="Trophy"
                                     class="img-fluid"
                                     style="height: 200px; object-fit: contain;">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif -->

@push('scripts')
<!-- Swiper JS -->
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>

@if(!empty($images) && count($images) > 0)
        <script>
            $(document).ready(function () {
                var images = @json($images);
                var currentIndex = 0;
                var $img = $('#dynamic-image');

                setInterval(function () {
                    currentIndex = (currentIndex + 1) % images.length;
                    $img.fadeOut(500, function () {
                        $img.attr('src', "{{ asset('storage') }}/" + images[currentIndex].attachment);
                        $img.fadeIn(500);
                    });
                }, 4000);
            });
        </script>
@endif
<script>
     
    $(document).ready(function () {
        
        $(document).on('click', '[data-bs-dismiss="modal"]', function () {
            var modal = bootstrap.Modal.getInstance(document.getElementById('imageModal'));
            if (modal) {
                modal.hide();
            }
        });
        
        var swiper = new Swiper('.testimonial-swiper', {
            slidesPerView: 3,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                1024: {
                    slidesPerView: 3,
                },
                768: {
                    slidesPerView: 2,
                },
                480: {
                    slidesPerView: 1,
                }
            }
        });
        
        $('.read-more-btn').on('click', function (e) {
            e.preventDefault(); 

            var description = $(this).prev('.review-description');
            description.toggleClass('expanded');

            $(this).text(description.hasClass('expanded') ? 'Read less' : 'Read more');
        });

        var currentGroupImages = [];
        var currentIndex = 0;

        $('.open-modal').on('click', function () {
            var group = $(this).data('group');
            currentIndex = parseInt($(this).data('index'));

            currentGroupImages = $(`.open-modal[data-group="${group}"]`).map(function () {
                return $(this).data('image');
            }).get();

            updateModalImage();
        });

        function updateModalImage() {
            $('#modalImage').attr('src', currentGroupImages[currentIndex]);
        }

        $('#prevImage').on('click', function (e) {
            e.preventDefault();
            if (currentGroupImages.length === 0) return;
            currentIndex = (currentIndex - 1 + currentGroupImages.length) % currentGroupImages.length;
            updateModalImage();
        });

        $('#nextImage').on('click', function (e) {
            e.preventDefault();
            if (currentGroupImages.length === 0) return;
            currentIndex = (currentIndex + 1) % currentGroupImages.length;
            updateModalImage();
        });
        var navbar = $('.navbar-area');

        function toggleNavbarBg() {
            if ($(window).scrollTop() > 50) {
                navbar.addClass('scrolled');
            } else {
                navbar.removeClass('scrolled');
            }
        }

        toggleNavbarBg(); 
        $(window).on('scroll', toggleNavbarBg);
    });
</script>
@endpush

@endsection
