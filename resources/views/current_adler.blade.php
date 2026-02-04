@extends('layouts.app')

@section('title', 'Current Adler')

@section('content')
    <link rel="stylesheet" href="{{asset('assets/css/jobs.css')}}">

    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/images/banner/banner_lateral.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-content">
                        <h1>Current Opening In Adler</h1>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                            <li>Current Opening</li>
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



    <section class="jobs-page py-4">
        <div class="container">

            <!-- MAIN CONTENT -->
            <div class="row g-4 align-items-stretch">

                <!-- LEFT : JOB LIST -->
                <div class="col-lg-7">
                    <div class="job-left h-100">

                        <span class="title-pill">Join the Adler Team</span>

                        <h2 class="jobs-left-heading">
                            Build Your <span>Career with Adler</span>
                        </h2>

                        <p class="jobs-left-subtext">
                            Discover exciting career opportunities at Adler.
                            We’re looking for passionate individuals who want to grow,
                            innovate, and make an impact with our team.
                        </p>

                        <div class="" id="job-list">
                            <div class="master_job_listing row g-3">

                                @if ($active_jobs->isEmpty())
                                    <div class="col-12 text-center">
                                        <p class="adler-heading-bold">No current openings available</p>
                                    </div>
                                @else

                                    @foreach ($active_jobs as $job)
                                        <div class="col-md-6 d-flex ">
                                            <div class="card w-100 job-post-card">
                                                <div class="card-body d-flex flex-column ">

                                                    <h6 class="job-title mb-2">{{ $job->name }}</h6>

                                                    <div
                                                        class="d-flex justify-content-between align-items-center mt-auto">

                                                        <!-- LEFT : Experience + Location -->
                                                        <div>
                                                            <div class="d-flex align-items-center text-muted mb-1">
                                                                <i class="ri-briefcase-line me-2"></i>
                                                                <span
                                                                    class="job-location">Exp: {{ $job->experience }}</span>
                                                            </div>

                                                            <div class="d-flex align-items-center text-muted">
                                                                <i class="ri-map-pin-line me-2"></i>
                                                                <span class="job-location"> {{ $job->location }}</span>
                                                            </div>
                                                        </div>

                                                        <!-- RIGHT : View Button -->
                                                        <a href="{{ url('current-jobs/' . $job->id) }}"
                                                           class="apply-pill btn btn-sm">
                                                            View
                                                        </a>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $active_jobs->links('pagination::bootstrap-4') }}
                                    </div>



                                    {{--                                    @if ($active_jobs->count() > 10)--}}
                                    {{--                                        <div class="col-12 text-center mt-4">--}}
                                    {{--                                            <a href="{{ url('current-jobs') }}"--}}
                                    {{--                                               class="btn apply-pill btn-sm">--}}
                                    {{--                                                View More Jobs--}}
                                    {{--                                            </a>--}}
                                    {{--                                        </div>--}}
                                    {{--                                    @endif--}}

                                @endif

                            </div>
                        </div>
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
                        <form action="{{ route('job.apply') }}" method="POST" enctype="multipart/form-data">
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

                            <div class="mt-3">
                                <input type="text" name="city" class="form-control"
                                       placeholder="City" required>
                            </div>

                            <div class="mt-3">
                                <input type="text" name="state" class="form-control"
                                       placeholder="State" required>
                            </div>

                            <span>Mode of Work</span>

                            <div class="mt-3">
                                <select name="mode_of_work" class="form-select" required>
                                    <option value="" disabled selected>Select</option>
                                    <option value="WFH">Work From Home</option>
                                    <option value="WFO">Work From Office</option>
                                    <option value="hybrid">Hybrid</option>
                                </select>
                            </div>


                            <div class="mt-3">
                                <input type="text" name="role" class="form-control" placeholder="Role" required>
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

@endsection
