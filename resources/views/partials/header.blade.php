<!-- Start Navbar Area -->
<div class="navbar-area">
    <div class="mobile-responsive-nav">
        <div class="container">
            <div class="mobile-responsive-menu">
                <div class="logo">
                    <a href="#">
                        <img src="{{ asset('images/adler_logo.png') }}" class="logo-icon-1" alt="logo">
                        <img src="{{ asset('images/adler_logo.png') }}" class="logo-icon-2" alt="logo">
                        <img src="{{ asset('images/adler_logo.png') }}" class="main-logo" alt="logo">
                        <img src="{{ asset('images/adler_logo.png') }}" class="white-logo" alt="logo">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="desktop-nav">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ route('home') }}">
                    @if (Request::is('/'))
                        <img src="{{ asset('images/logo123.png') }}" id="logo-default" class="main-logo" alt="logo"
                             style="height: 60px; width: 60px;">
                        <img src="{{ asset('images/logo123.png') }}" id="logo-scrolled" class="main-logo d-none"
                             alt="logo">
                        <img src="{{ asset('images/logo123.png') }}" id="logo-dark" class="white-logo" alt="logo">
                    @else
                        <img src="{{ asset('images/logo123.png') }}" class="main-logo" alt="logo">
                        <img src="{{ asset('images/logo123.png') }}" class="white-logo" alt="logo">
                    @endif
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav m-auto">
                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : (request()->routeIs('home') ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">
                                Home
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="{{ route('home') }}#spotlight" class="nav-link ">Spot Light</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('home') }}#exceptional-services" class="nav-link ">Exceptional
                                        Services</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('home') }}#core-team" class="nav-link ">Core Team</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('home') }}#industries-we-serve" class="nav-link ">Industries We
                                        Serve</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('about_us') }}"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : (request()->routeIs('about_us') ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">
                                About Us
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="{{ route('about_us') }}#mvc" class="nav-link ">Mission, Vission, Core
                                        Value</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about_us') }}#certificate" class="nav-link ">Certificates</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about_us') }}#why-us" class="nav-link ">Why Us</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about_us') }}#milestones-section"
                                       class="nav-link ">Milestones</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about_us') }}#milestones-section" class="nav-link ">MD
                                        Message</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : (request()->routeIs('services') ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">
                                Services
                            </a>

                            <ul class="dropdown-menu">

                                {{--                                <li class="nav-item dropdown">--}}
                                {{--                                    <a href="{{ route('hr_management') }}" class="nav-link">HR Management Services</a>--}}

                                {{--                                    <ul class="dropdown-menu">--}}
                                {{--                                        <li class="dropdown-submenu">--}}
                                {{--                                            <a class="dropdown-item dropdown-toggle"--}}
                                {{--                                               href="{{ route('hr_management') }}">HR Management Services</a>--}}
                                {{--                                            <ul class="dropdown-menu">--}}
                                {{--                                                <li><a href="{{ route('hr_outsourcing') }}" class="dropdown-item">HR--}}
                                {{--                                                        Outsourcing Services</a></li>--}}
                                {{--                                                <li><a href="{{ route('virtual') }}" class="dropdown-item">Virtual CHRO--}}
                                {{--                                                        Model</a></li>--}}
                                {{--                                                <li><a href="{{ route('payroll') }}" class="dropdown-item">Payroll and--}}
                                {{--                                                        Compliance</a></li>--}}
                                {{--                                            </ul>--}}
                                {{--                                        </li>--}}

                                {{--                                        <li class="dropdown-submenu">--}}
                                {{--                                            <a class="dropdown-item dropdown-toggle" href="{{ route('thinkhr') }}">Think--}}
                                {{--                                                HR</a>--}}
                                {{--                                            <ul class="dropdown-menu">--}}
                                {{--                                                <li><a href="{{ route('hr_services') }}" class="dropdown-item">HR--}}
                                {{--                                                        Services</a></li>--}}
                                {{--                                                <li><a href="{{ route('hr_mentor') }}" class="dropdown-item">HR--}}
                                {{--                                                        Mentors</a></li>--}}
                                {{--                                                <li><a href="{{ route('hr_tech') }}" class="dropdown-item">HR--}}
                                {{--                                                        Technology</a></li>--}}
                                {{--                                            </ul>--}}
                                {{--                                        </li>--}}
                                {{--                                    </ul>--}}
                                {{--                                </li>--}}

                                <li class="nav-item dropdown">
                                    <a href="#" class="nav-link">HR Management Services</a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="{{route('hr_advisory')}}" class="dropdown-item">HR
                                                Advisory</a>
                                        </li>
                                        <li>
                                            <a href="{{route('hr_outsourcing')}}" class="dropdown-item">HR
                                                Outsourcing </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('virtual') }}" class="dropdown-item">Virtual
                                                CHRO</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('payroll') }}" class="dropdown-item">Payroll &
                                                Compliance </a>
                                        </li>
                                    </ul>
                                </li>


                                <li class="nav-item dropdown">
                                    <a href="#" class="nav-link">Permanent Staffing Solutions </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="{{route('executive_search')}}" class="dropdown-item">Executive
                                                Search</a>
                                        </li>
                                        <li>
                                            <a href="{{route('rpo')}}" class="dropdown-item">Talent Advisory </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('lateral_hiring') }}" class="dropdown-item">Lateral
                                                Hiring</a>
                                        </li>
                                    </ul>
                                </li>


                                <li class="nav-item dropdown">
                                    <a href="{{ route('management_consulting') }}" class="nav-link">Management
                                        Consulting </a>
                                </li>
                            </ul>
                        </li>

                        <!-- <li class="nav-item">
                            <a href="{{ route('comming_soon') }}" class="nav-link">CSR</a>
                        </li> -->

                        <li class="nav-item">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : ((request()->routeIs('current_opening') || request()->routeIs('current_opening.adler')) ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">
                                Career
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="{{ route('current_opening') }}" class="nav-link ">Client Jobs</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('current_opening.adler') }}" class="nav-link ">Join Adler</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('culture') }}" class="nav-link ">Culture at Adler</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('blog') }}"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : (request()->routeIs('blog') ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">
                                Blog
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('contact_us') }}"
                               class="nav-link {{ request()->routeIs('culture') ? 'default-btn-grey btn active mr-20' : (request()->routeIs('contact_us') ? 'active' : '') }}"
                               style="{{ request()->routeIs('culture') ? 'padding:10px 15px;' : '' }}">Contact Us</a>
                        </li>

                    </ul>

                    <div class="others-options style2 ms-auto">
{{--                        <div class="option-item">--}}
{{--                            <div class="header-contact-box">--}}
{{--                                <a href="tel:+919023917973" rel="noopener noreferrer">--}}
{{--                                    <div class="icon">--}}
{{--                                        <i class="flaticon-phone-call-1"></i>--}}
{{--                                    </div>--}}
{{--                                </a>--}}
{{--                                <div class="content">--}}
{{--                                    <p>Call Us Now</p>--}}
{{--                                    <a href="tel:+919023917973" rel="noopener noreferrer" class="no-underline">+91--}}
{{--                                        9023917973</a>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="option-item">
                            <a href="{{ route('current_opening.adler') }}" class="btn btn-light rounded-pill btn">Join Adler</a>
                        </div>

                        <div class="option-item">
                            <div id="google_translate_element" class="d-none"></div>
                            <div class="lang-switch-3d">
                                <button type="button" class="lang-btn active" data-lang="en">
                                    EN
                                </button>
                                <button type="button" class="lang-btn" data-lang="ar">
                                    AR
                                </button>
                            </div>
                        </div>

                        <div class="option-item">
                            <div class="switch-box">
                                <label id="switch" class="switch">
                                    <input type="checkbox" onchange="toggleTheme()" id="slider">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>



                    </div>
                </div>
            </nav>
        </div>
    </div>

    <div class="others-option-for-responsive">
        <div class="container">
            <div class="dot-menu">
                <div class="inner">
                    <div class="others-options style2 ms-auto">
                        <div class="option-item">
                            <div class="header-contact-box">
                                <a href="#" rel="noopener noreferrer">
                                    <div class="icon">
                                        <i class="flaticon-phone-call-1"></i>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="option-item">
                            <div id="google_translate_element" class="d-none"></div>
                            <div class="lang-switch-3d">
                                <button type="button" class="lang-btn active" data-lang="en">
                                    EN
                                </button>
                                <button type="button" class="lang-btn" data-lang="ar">
                                    AR
                                </button>
                            </div>
                        </div>

                        <div class="option-item style2">
                            <div class="switch-box">
                                <label id="switch2" class="switch">
                                    <input type="checkbox" onchange="toggleTheme()" id="slider2">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Navbar Area -->

