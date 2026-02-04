@extends('layouts.app')

@section('title', 'Engineering | Industries')  <style>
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

@section('content')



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
                        <h2>Engineering</h2>
                        <ul>
                            <li><a href="{{ url('/') }}" rel="noopener noreferrer" class="no-underline">Home</a></li>
                            <li>Industries</li>
                            <li>Engineering</li>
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
                <h3 class="adler-heading">HR Services for the Engineering Industry</h3>
                <p>The engineering industry drives innovation and development across various sectors, requiring a highly
                    skilled and adaptable workforce. At <strong>Adler</strong>, we specialize in providing comprehensive
                    HR solutions tailored to the unique needs of engineering firms, ensuring that you have the right
                    talent, compliance support, and workforce management strategies in place.</p>

            </div>

            <div class="row g-4 ">
                <h4 class="adler-heading">Our HR Solutions for Engineering Companies</h4>
                <!-- CARD 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card industry-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">Talent Acquisition & Recruitment</h5>
                            <ul class="small text-muted ps-3">
                                <li>Specialized hiring for civil, mechanical, electrical, and software engineering
                                    roles
                                </li>
                                <li>Sourcing skilled engineers, designers, project managers, and technicians</li>
                                <li>Executive search for leadership and management positions</li>
                                <li>Contract staffing for project-based and temporary requirements</li>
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
                                <li>Ensuring adherence to industry regulations and labor laws</li>
                                <li>Assistance with visa processing, work permits, and expatriate management</li>
                                <li>Health, safety, and environmental (HSE) compliance consulting</li>
                                <li>Payroll management and tax compliance for local and international employees</li>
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
                                <li>Ensuring adherence to industry regulations and labor laws</li>
                                <li>Assistance with visa processing, work permits, and expatriate management</li>
                                <li>Health, safety, and environmental (HSE) compliance consulting</li>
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
                                <li>Technical skill enhancement for various engineering disciplines</li>
                                <li>Leadership development for supervisors and managers</li>
                                <li>Compliance training for industry regulations and safety standards</li>
                                <li>Innovation and emerging technology workshops for engineers</li>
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
                                <li>Performance management systems for engineering professionals</li>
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
                        src="https://t4.ftcdn.net/jpg/17/80/27/75/240_F_1780277567_BAid9Y5BYJzHtnhQEQhmndiLpWNpUD3b.jpg"
                        class="img-fluid rounded shadow"
                        loading="lazy"
                        alt="Engineering HR Solutions">
                </div>

                <div class="col-lg-6">
                    <h2 class="adler-heading">Why Choose Adler?</h2>
                    <ul class="text-muted mt-3">
                        <li><strong>Industry Expertise:</strong> We understand the complexities of engineering
                            operations
                            and provide HR solutions that align with industry demands.
                        </li>
                        <li><strong>Global Talent Network:</strong> Access to a vast pool of skilled professionals
                            across
                            various disciplines.
                        </li>
                        <li><strong>Compliance-Driven Approach:</strong> We ensure full legal and regulatory compliance
                            to
                            mitigate risks.
                        </li>
                        <li><strong>Customized Solutions:</strong> Our HR strategies are tailored to fit your specific
                            project needs and business objectives.
                        </li>
                    </ul>

                </div>

            </div>
        </div>
    </section>

    <!---->
    <section class="py-5 text-center bg-light">
        <div class="container">
            <p><strong>Whether you need end-to-end HR services or support for specific workforce challenges,
                    Adler</strong> is your trusted partner in building a resilient and high-performing workforce in
                the engineering industry.</p>
        </div>
    </section>

@endsection
