<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('meta_title', 'Human Resource & Placement Consultancy in Ahmedabad - Adler')</title>

    <!-- SEO Meta Tags -->
    <meta name="title" content="@yield('meta_title', 'Human Resource & Placement Consultancy in Ahmedabad - Adler')"/>
    <meta name="description"
          content="@yield('meta_description', 'Adler Talent is a leading human resource and placement consultancy in Ahmedabad offering expert hiring, staffing, and HR solutions for various industries.')"/>

    <!-- For canonical and keywords -->
    @stack('meta')
    <link rel="canonical" href="https://adlertalent.com/"/>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/candidate_add.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/milestones.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">

    <link rel="shortcut icon" href="{{ asset('images/png_logo.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('images/png_logo.png') }}" type="image/png">

    @stack('styles')

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6ZZZ1D65CW"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', 'G-6ZZZ1D65CW');
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "EmploymentAgency",
            "name": "Adler Talent Solutions Pvt. Ltd.",
            "image": "https://adlertalent.com/images/logo123.png",
            "@id": "https://adlertalent.com/#agency",
            "url": "https://adlertalent.com/",
            "telephone": "+91 9023917973",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Block A, 1303-1304, 13th Floor, Prahladnagar Trade Centre (PNTC), B/H Titanium City Centre, Times of India Road, Prahladnagar",
                "addressLocality": "Ahmedabad",
                "postalCode": "380015",
                "addressCountry": "IN"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 23.0096295,
                "longitude": 72.5202858
            },
            "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                "opens": "09:30",
                "closes": "19:00"
            }
            ],
            "sameAs": [
                "https://www.facebook.com/adlertalentsolutions",
                "https://www.instagram.com/adlertalent/",
                "https://www.linkedin.com/company/adlertalent-dubai-uae/ "
            ]
        }
    </script>

    <style>
        .nav-item.dropdown:hover .dropdown-menu {
            display: block;
            right: 0;
            left: auto;
        }
    </style>
</head>
<body class="{{ request()->routeIs('culture') ? 'culture-page' : '' }}">
@include('partials.header')

<!-- Pre Loader Start -->
<div class="preloader clock text-center">
    <div class="organiaLoader">
        <div class="loaderO">
            <span>A</span>
            <span>D</span>
            <span>L</span>
            <span>E</span>
            <span>R</span>
        </div>
    </div>
</div>
<!-- Pre Loader End -->

<!--Mouce Cursor-->
<div class="mouseCursor cursor-outer"></div>
<div class="mouseCursor cursor-inner"><span>Drag</span></div>

<!--Mouce Cursor-->


<main>
    @yield('content')
</main>

@include('partials.footer')

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.meanmenu.js') }}"></script>
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/aos.js') }}"></script>
<script src="{{ asset('assets/js/chart.js') }}"></script>
<script src="{{ asset('assets/js/mixitup.min.js') }}"></script>
<script src="{{ asset('assets/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/js/appear.min.js') }}"></script>
<script src="{{ asset('assets/js/form-validator.min.js') }}"></script>
<script src="{{ asset('assets/js/contact-form-script.js') }}"></script>
<script src="{{ asset('assets/js/ajaxchimp.min.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="{{ asset('assets/js/lightbox.min.js') }}"></script>
<script src="{{ asset('assets/js/aos.js') }}"></script>

<script>
    AOS.init();
</script>

@stack('scripts')

<script type="text/javascript">

    function googleTranslateElementInit() {

        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'ar,en'
        }, 'google_translate_element');

    }
</script>
<script type="text/javascript"
        src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.lang-btn').forEach(btn => {
            btn.addEventListener('click', function () {

                // Active state
                document.querySelectorAll('.lang-btn')
                    .forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const lang = this.dataset.lang;

                // Google Translate trigger
                const select = document.querySelector('.goog-te-combo');
                if (select) {
                    select.value = lang;
                    select.dispatchEvent(new Event('change'));
                }

                // OPTIONAL (Arabic RTL)
                // document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
            });
        });

    });
</script>


<script>
    $(document).ready(function () {

        $('.single-team-card').click(function () {
            var name = $(this).data('name');
            var bio = $(this).data('bio');

            $('#detail-content').html(`
                    <div class="detail-text">
                        <h3>${name}</h3>
                        <p>${bio}</p>
                    </div>
                `);

            $('#team-detail').slideDown();
            $('html, body').animate({
                scrollTop: $('#team-detail').offset().top - 100
            }, 600);
        });

        $('#close-detail').click(function () {
            $('#team-detail').slideUp();
        });

        $(".single-services-box").css({
            "transition": "transform 0.3s ease"
        });

        $(".single-services-box").hover(
            function () {
                $(this).css("transform", "scale(1.08)");
            },
            function () {
                $(this).css("transform", "scale(1)");
            }
        );

        var max_length = 300;

        $('#message').on('input', function () {
            var length = $(this).val().length;

            $('#charCount').text(length + ' / ' + max_length + ' characters');

            if (length >= max_length) {
                $('#charCount').css('color', 'red');
            } else {
                $('#charCount').css('color', '#6c757d');
            }
        });

        $('#client_form').on('submit', function (e) {
            var country_code = $('#country_code').val();
            var phone = $('#phone').val().trim();

            if (country_code === '+91' && !/^\d{10}$/.test(phone)) {
                alert('Please enter a valid 10-digit Indian mobile number.');
                e.preventDefault();
                return false;
            }

            // reCAPTCHA check
            if (grecaptcha.getResponse() === "") {
                alert('Please verify that you are not a robot.');
                e.preventDefault();
                return false;
            }
        });

        setInterval(showNextSlide, 3000);
        showNextSlide();
    });

    var current_index = 0;
    var slides = document.querySelectorAll('.banner-slide');

    function showNextSlide() {
        slides.forEach((slide, index) => {
            slide.style.display = (index === current_index) ? "block" : "none";
        });
        current_index = (current_index + 1) % slides.length;
    }
</script>

@yield('script')

</body>
</html>
