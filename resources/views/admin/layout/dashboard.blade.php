@extends('admin.layout.master')
@section('content')
<div class="row g-4">
    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 text-center me-3">
                    <i class="fa fa-comment text-success" style="font-size: 40px;"></i>
                </div>
                <div class="flex-grow-1 text-end">
                    <p class="mb-1 text-muted small">Message Inquiries</p>
                    <h5 class="mb-0 fw-bold">{{ $message_inquiries ?? 0 }}</h5>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <hr class="my-2">
                <a href="#" class="text-decoration-none text-secondary small">
                    <i class="fa fa-comment me-1"></i> Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 text-center me-3">
                    <i class="fa fa-users text-info" style="font-size: 40px;"></i>
                </div>
                <div class="flex-grow-1 text-end">
                    <p class="mb-1 text-muted small">Users</p>
                    <h5 class="mb-0 fw-bold">{{ $total_users ?? 0 }}</h5>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <hr class="my-2">
                <a href="{{ route('users.index') }}" class="text-decoration-none text-secondary small">
                    <i class="fa fa-users me-1"></i> Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 text-center me-3">
                    <i class="fa fa-envelope text-primary" style="font-size: 40px;"></i>
                </div>
                <div class="flex-grow-1 text-end">
                    <p class="mb-1 text-muted small">Subscribers</p>
                    <h5 class="mb-0 fw-bold">{{ $subscribers ?? 0 }}</h5>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <hr class="my-2">
                <a href="{{ route('subscriber.table') }}" class="text-decoration-none text-secondary small">
                    <i class="fa fa-envelope me-1"></i> Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 text-center me-3">
                    <i class="fa fa-briefcase text-warning" style="font-size: 40px;"></i>
                </div>
                <div class="flex-grow-1 text-end">
                    <p class="mb-1 text-muted small">Adler Job Enquiries</p>
                    <h5 class="mb-0 fw-bold">{{ $job_enquiries ?? 0 }}</h5>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <hr class="my-2">
                <a href="{{ route('subscriber.table') }}" class="text-decoration-none text-secondary small">
                    <i class="fa fa-briefcase me-1"></i> Details
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}
.card .card-body {
    padding: 1.2rem 1.5rem;
}
.card .card-footer {
    background: transparent;
}
</style>
@endsection
