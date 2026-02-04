@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('testimonials.table') }}" class="btn btn-primary">Go to Testimonial List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Edit Employee Testimonial</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Name: <span class="required">*</span></strong></label>
                                <input type="text" name="name" class="form-control border-input @error('name') is-invalid @enderror" placeholder="Enter Name" value="{{ old('name', $testimonial->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><strong>Designation: <span class="required">*</span></strong></label>
                                <input type="text" name="designation" class="form-control border-input @error('designation') is-invalid @enderror" placeholder="Enter Designation" value="{{ old('designation', $testimonial->designation) }}" required>
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><strong>Google Link: <span class="required">*</span></strong></label>
                                <input type="url" name="google_link" class="form-control border-input @error('google_link') is-invalid @enderror" placeholder="Enter Google Link (URL)" value="{{ old('google_link', $testimonial->google_link) }}" required>
                                @error('google_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><strong>Star Rating (1 to 5): <span class="required">*</span></strong></label>
                                <input type="number" name="star_rating" class="form-control border-input @error('star_rating') is-invalid @enderror" min="1" max="5" value="{{ old('star_rating', $testimonial->star_rating) }}" required>
                                @error('star_rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label><strong>Description: <span class="required">*</span></strong></label>
                                <textarea name="description" id="description" class="form-control border-input @error('description') is-invalid @enderror" rows="4">{{ old('description', $testimonial->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update Testimonial</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection
