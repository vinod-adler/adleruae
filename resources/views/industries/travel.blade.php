@extends('layouts.app')

@section('title', 'Travel And Tourism | Industries')

@section('content')
    <style>
        /* Card Hover Effect */
        .industry-card {
            transition: all 0.3s ease;
            border-radius: 14px;
        }

        .industry-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgb(241, 93, 238);
        }

        .industry-card h5 {
            transition: color 0.3s ease;
        }

        .industry-card:hover h5 {
            color: #ec64c8;
        }

    </style>

    <!-- Start Page Header Area -->
    <div class="page-header-area">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/images/banner/banner_lateral.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="page-header-content">
                        <h2>Travel And Tourism</h2>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                            <li>Industries</li>
                            <li>Travel And Tourism</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 text-center">
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Header Area -->

    <!-- Content Section -->
    <section class="py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h3 class="adler-heading">HR Services for the Travel & Tourism Industry</h3>
                <p>The travel and tourism industry thrives on exceptional customer service, operational efficiency, and
                    a skilled workforce. At <strong>Adler</strong>, we specialize in providing comprehensive HR
                    solutions tailored to the unique needs of travel and tourism businesses, ensuring you have the right
                    talent, compliance support, and workforce management strategies in place.</p>
            </div>

            <div class="row g-4 ">
                <h4 class="adler-heading">Our HR Solutions for Travel & Tourism Companies</h4>
                <!-- CARD 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Talent Acquisition & Recruitment</h5>
                            <ul class="small text-muted ps-3">
                                <li>Specialized hiring for hospitality, travel management, and tourism roles</li>
                                <li>Sourcing skilled tour guides, travel agents, customer service professionals, and
                                    hotel staff
                                </li>
                                <li>Executive search for leadership and management positions</li>
                                <li>Contract staffing for seasonal and peak travel periods</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Workforce Planning & Management</h5>
                            <ul class="small text-muted ps-3">
                                <li>Workforce forecasting and strategic planning</li>
                                <li>Shift scheduling and deployment for travel agencies, hotels, and tour operators</li>
                                <li>Employee scheduling for peak and off-peak seasons</li>
                                <li>HR outsourcing solutions to reduce administrative burdens</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CARD 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Compliance & Regulatory Support</h5>
                            <ul class="small text-muted ps-3">
                                <li>Ensuring adherence to tourism industry regulations and labor laws</li>
                                <li>Assistance with visa processing, work permits, and expatriate management</li>
                                <li>Health, safety, and hospitality compliance consulting</li>
                                <li>Payroll management and tax compliance for local and international employees</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CARD 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Training & Development</h5>
                            <ul class="small text-muted ps-3">
                                <li>Customer service and hospitality training programs</li>
                                <li>Technical skill enhancement for travel agents and tour operators</li>
                                <li>Leadership development for supervisors and managers</li>
                                <li>Compliance training to meet tourism industry standards</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CARD 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Employee Relations & Retention</h5>
                            <ul class="small text-muted ps-3">
                                <li>Performance management systems for travel and tourism professionals</li>
                                <li>Employee engagement and well-being programs</li>
                                <li>Diversity and inclusion initiatives for a globally competitive workforce</li>
                                <li>Conflict resolution and grievance handling</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="py-5 ">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4">
                    <img
                        src="https://t4.ftcdn.net/jpg/06/92/22/31/240_F_692223120_kF5vlOJMlKpx7LNk5hdcBAxV5az4LaIB.jpg"
                        class="img-fluid rounded shadow"
                        loading="lazy"
                        alt="Engineering HR Solutions">
                </div>

                <div class="col-lg-6">
                    <h2 class="adler-heading">Why Choose Adler?</h2>
                    <ul class="text-muted mt-3">
                        <li><strong>Industry Expertise:</strong> We understand the dynamics of travel and tourism and
                            provide HR solutions that align with industry demands.
                        </li>
                        <li><strong>Global Talent Network:</strong> Access to a vast pool of skilled professionals
                            across various roles.
                        </li>
                        <li><strong>Compliance-Driven Approach:</strong> We ensure full legal and regulatory compliance
                            to mitigate risks.
                        </li>
                        <li><strong>Customized Solutions:</strong> Our HR strategies are tailored to fit your specific
                            business needs and objectives.
                        </li>

                    </ul>

                </div>
            </div>
        </div>
    </section>

    <!---->
    <section class="py-5 text-center bg-light">
        <div class="container">

            <p><strong>Whether you need end-to-end HR services or support for specific workforce challenges, Adler is
                    your trusted partner in building a high-performing workforce in the travel and tourism
                    industry.</strong></p>

        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">

                <!-- TEXT CONTENT -->
                <div class="col-lg-6 order-2 order-lg-1">
                    <h2 class="adler-heading mb-3">Get in Touch</h2>
                    <p class="text-muted mb-4">
                        Ready to optimize your workforce for efficiency and success? Contact us today to discuss how we
                        can
                        support your HR needs in the travel and tourism
                        industry.
                    </p>

                    <a href="{{ url('/contact-us') }}" class="btn btn-primary px-4">
                        Contact Us Now
                    </a>
                </div>

                <!-- IMAGE -->
                <div class="col-lg-6 order-1 order-lg-2 text-center">
                    <img
                        src="https://t3.ftcdn.net/jpg/15/40/45/82/240_F_1540458240_WIA7rBv6fPZ7erDCumJb35kz12nZc2fE.jpg"
                        class="img-fluid rounded shadow"
                        loading="lazy"
                        alt="travel and tourism  industry">
                </div>

            </div>
        </div>
    </section>

@endsection
