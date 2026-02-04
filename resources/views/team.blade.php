@extends('layouts.app')

@section('title', 'Adlerites')

@section('content')
<div class="page-header-area">
    <video autoplay muted loop playsinline>
        <source src="assets/images/banner/banner_contact.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="page-header-content">
                    <h1>Meet the Leaders Behind Exceptional Talent Solutions</h1>
                    <ul>
                        <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                        <li>Adlerites</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="page-header-image"></div>
            </div>
        </div>
    </div>
</div>

<section class="team-grid-section py-5">
    <div class="container">
        <div class="section-title1">
            <h4>Adler Talent brings together a team of seasoned HR professionals, industry specialists, and leadership experts committed to delivering strategic recruitment and workforce solutions. Every team member contributes deep expertise, innovative thinking, and a shared focus on helping organizations build stronger, future-ready teams.</h4>
        </div><br>

        <div class="team-wrapper">
            @php
                $all_members = $core_team;
                foreach($grouped_teams as $members){
                    $all_members = array_merge($all_members, $members);
                }

                $row_patterns = [8, 9, 8];
                $index = 0;
            @endphp

            @foreach($row_patterns as $pattern)
                <div class="custom-row mb-4 row-{{ $pattern }}">
                    @for($i = 0; $i < $pattern && $index < count($all_members); $i++, $index++)
                        @php $member = $all_members[$index]; @endphp
                        <div class="team-card">
                            <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}">
                            <div class="overlay">
                                <h3>{{ $member['name'] }}</h3>
                                <p>{{ $member['position'] }}</p>
                            </div>
                        </div>
                    @endfor
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
