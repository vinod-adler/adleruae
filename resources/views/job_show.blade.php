@extends('layouts.app')

@section('title', 'Current Openings') 

@section('content')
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
<div class="section about-section py-5">
    <div class="container">
        <h4 class="fw-bold">
        {{ $jobs_list['new_posting_title'] }} -
            <a href="{{ $form_url }}/{{ $jobs_list['id'] }}" target="_blank" rel="noopener noreferrer" class="default-btn active apply-btn">
                Apply Now <i class="ri-arrow-right-line"></i></a>
        </h4>
        <br/>
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle" id="career_table">
                        <tbody>
                            <tr>
                                <th class="w-25">Experience :</th>
                                <td>{{ $jobs_list['work_exp_from'] }} - {{ $jobs_list['work_exp_to'] }}</td>
                            </tr>
                            <tr>
                                @if(isset($jobs_list['adler_job_disclosed_checkbox']) && $jobs_list['adler_job_disclosed_checkbox'] == 0)
                                    <th class="salary-column">Salary :</th>
                                    <td>{{ $jobs_list['min_ctc'] }} - {{ $jobs_list['max_ctc'] }}</td>
                                @else
                                    <th class="salary-column">Salary :</th>
                                    <td>Not Disclosed</td>
                                @endif
                            </tr>
                            <tr>
                                <th class="w-25">No. of Positions :</th>
                                <td>{{ $jobs_list['no_of_positions'] }}</td>
                            </tr>
                            <tr>
                                <th class="w-25">Job Description :</th>
                                <td>{!! $jobs_list['job_description'] !!}</td>
                            </tr>
                            <tr>
                                <th class="w-25">Criteria :</th>
                                <td>{!! $jobs_list['desired_candidate'] !!}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
