@extends('layouts.app')

@section('title', 'Comming Soon') 

@section('content')
        <!--Start Coming Soon Area-->
        <div class="coming-soon-area">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <!-- <div class="coming-soon-counter">
                            <div class="list">
                                <ul id="timer" class="flex-wrap d-flex justify-content-center">
                                    <li id="days" class="align-items-center flex-column d-flex justify-content-center"></li>
                                    <li id="hours" class="align-items-center flex-column d-flex justify-content-center"></li>
                                    <li id="minutes" class="align-items-center flex-column d-flex justify-content-center"></li>
                                    <li id="seconds" class="align-items-center flex-column d-flex justify-content-center"></li>
                                </ul>
                            </div>
                        </div> -->
                        <div class="coming-soon-content">
                            <div class="top-content">
                            <h1>Comming Soon</h1>

                                <a href="#" rel="noopener noreferrer">
                                    <div class="coming-soon-logo">
                                        <img src="images/adler_logo.png" class="main-logo" alt="logo">
                                    </div>
                                </a>
                                <h1>We're Launching Our New Website</h1>
                            </div>
                            <form class="newsletter-form " data-toggle="validator">
                                <input type="email" class="form-control" placeholder="Your Email Address" name="EMAIL" required autocomplete="off">
                    
                                <button class="default-btn active" type="submit">
                                    Subscribe Now
                                </button>
                                <div id="validator-newsletter" class="form-result"></div>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--End Coming Soon Area-->
@endsection
