@extends('layouts.app')

@section('title', 'Current Openings') 

@push('styles')
<style> 
#job-description ul {
    padding-left: 20px;
    margin: 0;
}

#job-description li {
    margin-bottom: 6px;
    line-height: 1.6;
    color: #333;
    font-size: 15px;
}


</style>
@endpush


@section('content')
 <!--Start Page Header Area-->
 <div class="page-header-area">
 <video autoplay muted loop playsinline>
        <source src="{{ asset('assets/images/banner/banner_about.mp4') }}" type="video/mp4">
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
    </div>
</div>
<!--End Page Header Area-->
<div class="section about-section py-5">
    <div class="container">
        <h4 class="fw-bold">
        {{ $jobs_list['name'] }} -
        <a href="{{ url('candidate-add/' . $jobs_list['id']) }}" target="_blank" rel="noopener noreferrer" class="default-btn active apply-btn">
            Apply Now <i class="ri-arrow-right-line"></i>
        </a>
        </h4>
        <br/>
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle" id="career_table">
                        <tbody>
                            <tr>
                                <th class="w-25">Experience :</th>
                                <td>{{ $jobs_list['experience'] }}</td>
                            </tr>
                            <tr>
                                <th class="w-25">No. of Positions :</th>
                                <td>{{ $jobs_list['position'] }}</td>
                            </tr>
                          <tr>
    <th class="w-25 align-top">Job Description :</th>
    <td>
        <div id="job-description">{!! $jobs_list['description'] !!}</div>
    </td>
</tr>


                            <tr>
                                <th class="w-25">Criteria :</th>
                                <td>{!! $jobs_list['criteria'] !!}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
