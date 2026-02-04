@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <link rel="stylesheet" href="{{asset('assets/css/contact-us.css')}}">

    <!--Start Page Header Area-->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/images/banner/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-content">
                        <h1>Contact Us</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                            <li>Contact</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-image">
                    </div>
                </div>
            </div>

            <!-- <div class="page-header-shape">
                <img src="assets/images/shape/shape-8.png" alt="Image">
                <img src="assets/images/shape/shape-9.png" alt="Image">
                <img src="assets/images/shape/shape-10.png" alt="Image">
            </div> -->
        </div>
    </div>
    <!--End Page Header Area-->

    <section class="contact-page">
        <div class="container">
            <div class="row g-4 align-items-stretch">

                <!-- LEFT : Contact Info -->
                <div class="col-lg-5 d-flex">
                    <div class="contact-left h-100 w-100">

                        <span class="contact-pill">Get In Touch</span>

                        <h2 class="contact-heading">
                            Let's Start a <span>Conversation</span>
                        </h2>

                        <p class="contact-subtext">
                            Ready to transform your workforce? Visit us at our Dubai headquarters
                            or reach out—we're here to help your business thrive in the UAE.
                        </p>

                        <!-- Address -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <h6>Dubai Office</h6>
                                <p>
                                    Meydan Grandstand, 6th Floor<br>
                                    Dubai, United Arab Emirates
                                </p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h6>Phone Numbers</h6>
                                <p>
                                    +91 99095 11255<br>
                                    +91 84870 50557
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h6>Email Addresses</h6>
                                <p>
                                    rajlalwani@adlertalent.ae<br>
                                    mihir@adlertalent.com
                                </p>
                            </div>
                        </div>

                        <!-- Social -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <div>
                                <h6>Connect With Us</h6>
                                <div class="contact-social">
                                    <a href="https://www.linkedin.com/company/adlertalent-dubai-uae/"
                                       class="text-decoration-none"><i
                                            class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="https://www.instagram.com/adlertalent/" class="text-decoration-none"><i
                                            class="fa-brands fa-instagram"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT : Contact Form -->
                <div class="col-lg-7 d-flex">
                    <div class="contact-form-box h-100 w-100">

                        <h3>Send Us a Message</h3>
                        <p class="form-subtitle">
                            Fill out the form and our team will get back to you shortly.
                        </p>
                        @if(session('clientmsg'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('clientmsg') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form id="contact_us_form" action="{{ route('contactus.client') }}" method="POST">
                            @csrf

                            <div class="row g-3">

                                <div class="col-12">
                                    <input type="text" name="contact_name" class="form-control"
                                           placeholder="Full Name *">
                                </div>

                                <div class="col-12">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address *">
                                </div>

                                <div class="col-md-4">
                                    <select name="country_code" class="form-control">
                                        <option value="+971">UAE (+971)</option>
                                        <option value="+91">India (+91)</option>
                                        <option value="+1">USA (+1)</option>
                                        <option value="+44">UK (+44)</option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <input type="tel" name="phone" class="form-control" placeholder="Contact Number *">
                                </div>

                                <div class="col-12">
                                    <input type="text" name="company_name" class="form-control"
                                           placeholder="Company Name *">
                                </div>

                                <div class="col-12">
                                    <select name="services" class="form-control">
                                        <option value="">Select Services *</option>
                                        <option value="HR Management Services">HR Management Services</option>
                                        <option value="Permanent Staffing Solutions">Permanent Staffing Solutions
                                        </option>
                                        <option value="Management Consulting">Management Consulting</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject *">
                                </div>

                                <div class="col-12">
                                    <textarea name="message" rows="5" class="form-control"
                                              placeholder="Message *"></textarea>
                                </div>

                                <div class="col-md-8">
                                    <div class="g-recaptcha mt-3"
                                         data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                                </div>

                                <div class="col-md-4 text-end">
                                    <button type="submit" class="btn contact-submit-btn btn-sm mt-3">
                                        Send Message
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Start Map Area -->
    <div class="map-area">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3611.2940130734764!2d55.300623775160275!3d25.159548433225073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f69c36f082541%3A0x16f65b407bb87f9!2sMeydan%20Grandstand!5e0!3m2!1sen!2sin!4v1769601572288!5m2!1sen!2sin"
            width="100%" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <!-- End Map Area -->

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {

            $('#contact_us_form').on('submit', function (e) {
                e.preventDefault();

                let form = $(this);
                let btn = form.find('button[type="submit"]');

                // Clear old validation
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();

                btn.prop('disabled', true).text('Sending...');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),

                    success: function () {

                        let timerInterval;

                        Swal.fire({
                            icon: 'success',
                            title: '<strong>Thank You!</strong>',
                            html: `
                                    <p style="font-size:15px; line-height:1.6;">
                                        Your message has been received successfully.<br><br>
                                        <strong>Our team will contact you within 24 hours</strong> to discuss your
                                        requirements and provide further assistance.
                                        <br><br>

                                    </p>
                                    <p style="margin-top:15px; font-size:13px; color:#666;">
                                        Closing in <b><span id="swal-timer"></span></b> seconds
                                    </p>
                                 `,
                            timer: 5000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            width: 520,
                            padding: '1.5em',
                            backdrop: true,

                            didOpen: () => {
                                const timerSpan = document.getElementById('swal-timer');
                                timerInterval = setInterval(() => {
                                    timerSpan.textContent = Math.ceil(Swal.getTimerLeft() / 3000);
                                }, 100);
                            },

                            willClose: () => {
                                clearInterval(timerInterval);
                            }
                        });

                        form[0].reset();

                        if (typeof grecaptcha !== 'undefined') {
                            grecaptcha.reset();
                        }

                    },

                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (field, message) {
                                let input = form.find('[name="' + field + '"]');

                                input.addClass('is-invalid');
                                input.after('<div class="invalid-feedback">' + message[0] + '</div>');
                            });

                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please correct the highlighted fields.'
                            });

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    },

                    complete: function () {
                        btn.prop('disabled', false).html('Send Message');
                    }
                });
            });

        });
    </script>
@endsection

