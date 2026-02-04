@extends('layouts.app')

@section('title', 'Current Openings')

@section('content')
    <link rel="stylesheet" href="{{asset('assets/css/jobs.css')}}">

    <!--Start Page Header Area-->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/images/banner/banner_lateral.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-content">
                        <h1>Current Openings</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                            <li>Current Openings</li>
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

    <section class="jobs-page py-4">
        <div class="container">

            <!-- SEARCH BAR -->
            <form class="bg-white p-3 rounded shadow-sm mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-5 col-md-6">
                        <input type="text" id="key_skill" class="form-control" placeholder="Job Title">
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <input type="text" id="desired_location" class="form-control" placeholder="Location">
                    </div>
                    <div class="col-lg-2 col-md-12 d-grid">
                        <button class="btn btn-purple" onclick="normalView(event)">Search</button>
                    </div>
                </div>
            </form>

            <!-- MAIN CONTENT -->
            <div class="row g-4 align-items-stretch">

                <!-- LEFT : JOB LIST -->
                <div class="col-lg-7">
                    <div class="job-left h-100">

                        <span class="title-pill">Client Job Openings</span>

                        <h2 class="jobs-left-heading">
                            Explore <span>Live Job Openings</span>
                        </h2>

                        <p class="jobs-left-subtext">
                            We are hiring for our client organizations across various industries and roles.
                            Browse active job openings and apply for positions that match your skills and experience.
                        </p>

                        <div class="" id="job-list">
                            <div class="master_job_listing row g-3"></div>
                        </div>

                        <button class="btn btn-outline-purple mt-3" id="load-more">
                            Load More <i class="ri-arrow-right-line"></i>
                        </button>

                    </div>
                </div>

                <!-- RIGHT : APPLY FORM -->
                <div class="col-lg-5">
                    <div class="contact-form-box h-100">
                        <h3>Apply Now</h3>
                        <p class="form-subtitle">
                            Submit your details and we’ll connect you with the right opportunity.
                        </p>

                        <!-- FINAL FORM (AS REQUESTED) -->
                        <form id="external_hiring_form" action="{{ route('candidate.apply') }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Attach Resume</label>
                                <input type="file" name="resume" class="form-control" required>
                            </div>

                            <span>Basic Information</span>
                            <div class="mt-3">

                                <input type="text" name="name" class="form-control"
                                       placeholder="Full Name" required>
                            </div>
                            <div class="mt-3">
                                <input type="text" name="contact_number" class="form-control"
                                       placeholder="Mobile Number" required>
                            </div>

                            <div class="mt-3 mb-3">
                                <input type="email" name="email" class="form-control"
                                       placeholder="Email" required>
                            </div>

                            <span>Education and Professional Information</span>

                            <div class="mt-3">
                                <input type="text" name="last_employer" class="form-control"
                                       placeholder="Last Employer" required>
                            </div>


                            <div class="mt-3">
                                <input type="text" name="education_qualification" class="form-control"
                                       placeholder="Education Qualification" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="last_job_title" class="form-control"
                                       placeholder="Last Job Title" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="functional_roles" class="form-control"
                                       placeholder="Functional Roles" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="current_salary" class="form-control"
                                       placeholder="Current Salary (Per Annum)" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="city" class="form-control"
                                       placeholder="City" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="state" class="form-control"
                                       placeholder="State" required>
                            </div>

                            <div class="mt-4">
                                <div class="g-recaptcha"
                                     data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                            </div>

                            <button type="submit"
                                    class="btn contact-submit-btn w-100 mt-4">
                                Submit Application
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <input type="hidden" id="limit" value="5">
    <input type="hidden" id="offset" value="0">
    <!--End Team Area-->

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            var key_skill = "";
            var desired_location = "";
            var min_experience = "";
            var max_experience = "";
            var min_ctc = "";
            var max_ctc = "";
            var limit = 5;
            var offset = 0;

            displayData(key_skill, desired_location, min_experience, max_experience, min_ctc, max_ctc, limit, offset, true);

            function normalView() {
                key_skill = $("#key_skill").val();
                desired_location = $("#desired_location").val();
                var experience = $("#experience").val();

                min_experience = '';
                max_experience = '';

                if (experience !== '') {
                    if (experience === '20+ Year') {
                        min_experience = 21;
                        max_experience = 21;
                    } else {
                        var exp_array = experience.split('-');
                        min_experience = exp_array[0];
                        max_experience = exp_array[1];
                    }
                }

                min_ctc = $("#min_ctc").val();
                max_ctc = $("#max_ctc").val();
                offset = 0;
                $("#job-list .master_job_listing").html("");
                displayData(key_skill, desired_location, min_experience, max_experience, min_ctc, max_ctc, limit, offset, true);
            }

            function displayData(key_skill, desired_location, min_experience, max_experience, min_ctc, max_ctc, limit, offset, isFirstLoad) {
                $.ajax({
                    url: '/search/jobs',
                    dataType: "json",
                    data: {
                        key_skill: key_skill,
                        desired_location: desired_location,
                        min_experience: min_experience,
                        max_experience: max_experience,
                        min_ctc: min_ctc,
                        max_ctc: max_ctc,
                        limit: limit,
                        offset: offset
                    },
                    success: function (data) {
                        var jobList = $("#job-list .master_job_listing");

                        if (data.jobs_list.length > 0) {
                            if (isFirstLoad) {
                                jobList.html("");
                            }

                            data.jobs_list.forEach((job, i) => {
                                var index = offset + i;
                                var isEven = index % 2 === 0;
                                var bgColor = isEven ? '#c552a0' : 'white';
                                var textColor = isEven ? 'white' : '#c552a0';
                                var borderColor = isEven ? '#c552a0' : 'black'

                                var jobCard = `
                            <div class="col-md-6 d-flex ">
                                <div class="card w-100 job-post-card">
                                    <div class="card-body d-flex flex-column ">

                                        <h6 class="job-title mb-2">${job.posting_title}</h6>

                                        <div class="d-flex align-items-center text-muted mb-1">
                                            <i class="ri-map-pin-line me-2"></i>
                                            <span class="job-location">${job.city || 'Location Not Specified'}</span>
                                        </div>

                                        <div class="mt-auto text-end">
                                            <a href="/current-openings/${job.id}" class="apply-pill btn btn-sm ">View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        `;


                                jobList.append(jobCard);
                            });

                            // "Load More" button ko manage karna
                            if (data.jobs_list.length < limit) {
                                $("#load-more").hide();
                            } else {
                                $("#load-more").show().data("offset", offset + limit);
                            }
                        } else {
                            if (isFirstLoad) {
                                jobList.html('<br/><div class="no-jobs-message">We could not find you any jobs.</div>');
                            }
                            $("#load-more").hide();
                        }
                    }
                });
            }

            $("#load-more").click(function () {
                offset = $(this).data("offset");
                displayData(key_skill, desired_location, min_experience, max_experience, min_ctc, max_ctc, limit, offset, false);
            });
        });

    </script>

    <script>
        $(document).ready(function () {

            $('#external_hiring_form').on('submit', function (e) {
                e.preventDefault();

                let form = $(this);
                let btn = form.find('button[type="submit"]');

                // Clear old validation
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();

                btn.prop('disabled', true).text('Sending...');

                let formData = new FormData(this);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,   // VERY IMPORTANT
                    contentType: false,   // VERY IMPORTANT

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





{{--@extends('layouts.app')--}}

{{--@section('title', 'Current Openings')--}}

{{--@section('content')--}}
{{--    <link rel="stylesheet" href="{{ asset('assets/css/jobs.css') }}">--}}

{{--    <!-- PAGE HEADER -->--}}
{{--    <div class="page-header-area">--}}
{{--        <video autoplay muted loop playsinline>--}}
{{--            <source src="{{ asset('assets/images/banner/banner_lateral.mp4') }}" type="video/mp4">--}}
{{--        </video>--}}

{{--        <div class="container">--}}
{{--            <div class="row align-items-center">--}}
{{--                <div class="col-lg-6">--}}
{{--                    <div class="page-header-content">--}}
{{--                        <h1>Current Openings</h1>--}}
{{--                        <ul>--}}
{{--                            <li><a href="{{ url('/') }}" class="no-underline">Home</a></li>--}}
{{--                            <li>Current Openings</li>--}}
{{--                        </ul>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- SEARCH BAR -->--}}
{{--    <section class="jobs-page py-4">--}}
{{--        <div class="container">--}}

{{--            <form class="bg-white p-3 rounded shadow-sm mb-4">--}}
{{--                <div class="row g-3 align-items-center">--}}

{{--                    <div class="col-lg-5 col-md-6">--}}
{{--                        <input type="text" id="key_skill" class="form-control" placeholder="Job Title">--}}
{{--                    </div>--}}

{{--                    <div class="col-lg-5 col-md-6">--}}
{{--                        <input type="text" id="desired_location" class="form-control" placeholder="Location">--}}
{{--                    </div>--}}

{{--                    <div class="col-lg-2 col-md-12 d-grid">--}}
{{--                        <button class="btn btn-purple" onclick="normalView(event)">Search</button>--}}
{{--                    </div>--}}

{{--                </div>--}}
{{--            </form>--}}

{{--            <!-- MAIN CONTENT -->--}}
{{--            <div class="row g-4">--}}

{{--                <!-- LEFT : JOB LIST -->--}}
{{--                <div class="col-lg-7">--}}
{{--                    <h6 class="form-section-title mb-3">Current Openings</h6>--}}

{{--                    <div class="row" id="job-list">--}}
{{--                        <div class="master_job_listing row"></div>--}}
{{--                    </div>--}}

{{--                    <button class="btn btn-outline-purple mt-3" id="load-more">--}}
{{--                        Load More <i class="ri-arrow-right-line"></i>--}}
{{--                    </button>--}}
{{--                </div>--}}

{{--                <!-- RIGHT : APPLY FORM -->--}}
{{--                <div class="col-lg-5">--}}
{{--                    <div class="contact-form-box jobs-form">--}}

{{--                        <h3>Apply Now</h3>--}}
{{--                        <p class="form-subtitle">Submit your details and we’ll get in touch.</p>--}}

{{--                        <form action="{{ route('candidate.apply') }}" method="POST" enctype="multipart/form-data">--}}
{{--                            @csrf--}}

{{--                            <div class="mb-3">--}}
{{--                                <label class="form-label">Attach Resume</label>--}}
{{--                                <input type="file" name="resume" class="form-control" required>--}}
{{--                            </div>--}}

{{--                            <div class="row g-3">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <input type="text" name="name" class="form-control" placeholder="Full Name"--}}
{{--                                           required>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <input type="text" name="contact_number" class="form-control"--}}
{{--                                           placeholder="Contact No" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="mt-3">--}}
{{--                                <input type="email" name="email" class="form-control" placeholder="Email" required>--}}
{{--                            </div>--}}

{{--                            <div class="row g-3 mt-3">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <input type="text" name="city" class="form-control" placeholder="City" required>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <input type="text" name="state" class="form-control" placeholder="State" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="mt-4">--}}
{{--                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>--}}
{{--                            </div>--}}

{{--                            <button type="submit" class="btn contact-submit-btn w-100 mt-4">--}}
{{--                                Submit Application--}}
{{--                            </button>--}}
{{--                        </form>--}}

{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}

{{--    <input type="hidden" id="limit" value="5">--}}
{{--    <input type="hidden" id="offset" value="0">--}}


{{--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>--}}
{{--    <script>--}}
{{--        let limit = 5;--}}
{{--        let offset = 0;--}}

{{--        function normalView(e) {--}}
{{--            e.preventDefault();--}}
{{--            offset = 0;--}}
{{--            $("#job-list .master_job_listing").html("");--}}
{{--            loadJobs(true);--}}
{{--        }--}}

{{--        function loadJobs(isFirstLoad) {--}}
{{--            $.ajax({--}}
{{--                url: '/search/jobs',--}}
{{--                dataType: 'json',--}}
{{--                data: {--}}
{{--                    key_skill: $('#key_skill').val(),--}}
{{--                    desired_location: $('#desired_location').val(),--}}
{{--                    limit: limit,--}}
{{--                    offset: offset--}}
{{--                },--}}
{{--                success: function (res) {--}}
{{--                    if (res.jobs_list.length) {--}}
{{--                        res.jobs_list.forEach(job => {--}}
{{--                            $('.master_job_listing').append(`--}}
{{--                        <div class="col-md-6 mb-3">--}}
{{--                            <div class="card p-3 shadow-sm">--}}
{{--                                <h6 class="fw-bold">${job.posting_title}</h6>--}}
{{--                                <p class="text-muted mb-2">${job.city ?? 'Location Not Specified'}</p>--}}
{{--                                <a href="/current-openings/${job.id}" class="btn btn-sm btn-outline-purple">--}}
{{--                                    Apply Now--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    `);--}}
{{--                        });--}}
{{--                        offset += limit;--}}
{{--                    } else if (isFirstLoad) {--}}
{{--                        $('.master_job_listing').html('<p>No jobs found.</p>');--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}

{{--        $('#load-more').on('click', () => loadJobs(false));--}}
{{--        $(document).ready(() => loadJobs(true));--}}
{{--    </script>--}}

{{--@endsection--}}


{{--<!--Start Team Area-->--}}
{{--<div class="team-area ptb-100">--}}
{{--    <div class="container">--}}
{{--        <div class="col-lg-12">--}}
{{--            <div class="blog-details-sidebar">--}}
{{--                <div class="sidebar-widget">--}}
{{--                    <div class="search-bar">--}}
{{--                        <form action="#" method="GET">--}}
{{--                            <div class="row g-2">--}}
{{--                                <!-- Job Title -->--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <input type="text" id="job_title" name="job_title" class="form-control"--}}
{{--                                           placeholder="Job Title">--}}
{{--                                </div>--}}

{{--                                <!-- Location -->--}}
{{--                                <div class="col-md-5">--}}
{{--                                    <input type="text" id="location" name="location" class="form-control"--}}
{{--                                           placeholder="Location">--}}
{{--                                </div>--}}

{{--                                <!-- Search Button -->--}}
{{--                                <div class="col-md-1">--}}
{{--                                    <button class="default-btn active search-btn" title="Search"--}}
{{--                                            onclick="normalView(event);">Search--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </form>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        <div class="container py-5">--}}
{{--            <div class="row">--}}
{{--                <!-- LEFT SIDE: Job Cards -->--}}
{{--                <div class="col-md-6">--}}
{{--                    <h6 class="form-section-title">Current Openings</h6>--}}
{{--                    <div class="row" id="job-list">--}}
{{--                        <div class="master_job_listing row" id="content">--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="mt-3 text-start">--}}
{{--                        <button class="default-btn btn" id="load-more" data-offset="5">--}}
{{--                            Load More <i class="ri-arrow-right-line"></i>--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--                <!-- RIGHT SIDE: Apply Form -->--}}
{{--                <div class="col-md-6">--}}
{{--                    @if(session('success'))--}}
{{--                        <div class="alert alert-success">{{ session('success') }}</div>--}}
{{--                    @endif--}}

{{--                    <h6 class="form-section-title">Apply Now</h6>--}}
{{--                    <div class="form-container animate__animated animate__fadeInRight">--}}
{{--                        <form action="{{ route('candidate.apply') }}" method="POST" enctype="multipart/form-data">--}}
{{--                            @csrf--}}
{{--                            <!-- Resume -->--}}
{{--                            <div class="mb-3">--}}
{{--                                <label class="form-label">Attach Resume</label>--}}
{{--                                <input type="file" name="resume" class="form-control" required>--}}
{{--                            </div>--}}

{{--                            <h6 class="mt-3 mb-2">Basic Information</h6>--}}
{{--                            <!-- Name & Contact -->--}}
{{--                            <div class="row g-3">--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="name" class="form-control" placeholder="Name" required>--}}
{{--                                    <label for="name">Full Name</label>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="contact_number" class="form-control"--}}
{{--                                           placeholder="Contact" pattern="\d{10}" maxlength="10" minlength="10"--}}
{{--                                           required>--}}
{{--                                    <label for="contact_number">Contact No.</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Email -->--}}
{{--                            <div class="form-floating mt-3">--}}
{{--                                <input type="email" name="email" class="form-control" placeholder="Email" required>--}}
{{--                                <label for="email">Email ID</label>--}}
{{--                            </div>--}}

{{--                            <!-- Section: Education and Professional Information -->--}}
{{--                            <h6 class="mt-4 mb-2">Education and Professional Information</h6>--}}
{{--                            <div class="row g-3">--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="last_employer" class="form-control"--}}
{{--                                           placeholder="Last Employer">--}}
{{--                                    <label for="last_employer">Last Employer</label>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="education_qualification" class="form-control"--}}
{{--                                           placeholder="Education Qualification">--}}
{{--                                    <label for="education_qualification">Education Qualification</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row g-3 mt-3">--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="last_job_title" class="form-control"--}}
{{--                                           placeholder="Last Job Title">--}}
{{--                                    <label for="last_job_title">Last Job Title</label>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="functional_roles" class="form-control"--}}
{{--                                           placeholder="Functional Roles">--}}
{{--                                    <label for="functional_roles">Functional Roles</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="form-floating mt-3">--}}
{{--                                <input type="text" name="current_salary" class="form-control"--}}
{{--                                       placeholder="Current Salary (Per Annum)">--}}
{{--                                <label for="current_salary">Current Salary (Per Annum)</label>--}}
{{--                            </div>--}}

{{--                            <!-- City & State -->--}}
{{--                            <div class="row g-3 mt-3">--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="city" class="form-control" placeholder="City" required>--}}
{{--                                    <label for="city">City</label>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6 form-floating">--}}
{{--                                    <input type="text" name="state" class="form-control" placeholder="State"--}}
{{--                                           required>--}}
{{--                                    <label for="state">State</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- reCAPTCHA -->--}}
{{--                            <div class="col-xs-12">--}}
{{--                                <div class="g-recaptcha mt-4"--}}
{{--                                     data-sitekey={{ config('services.recaptcha.key') }}></div>--}}
{{--                            </div>--}}

{{--                            <!-- Submit -->--}}
{{--                            <button type="submit" class="default-btn active w-100 adler-submit-btn">Submit</button>--}}
{{--                        </form>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--<input type="hidden" name="limit" id="limit" value="5">--}}
{{--<input type="hidden" name="offset" id="offset" value="0">--}}
