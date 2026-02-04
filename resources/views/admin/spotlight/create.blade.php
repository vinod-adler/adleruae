@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('spotlight.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Spotlight List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Add Spotlight</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('store.spotlight') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label><strong>Title <span class="required">*</span></strong> </label>
                                <input type="text" name="title" id="title" class="form-control border-input" placeholder="Enter Title" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Content: <span class="required">*</span></strong></label>
                                <textarea class="form-control border-input" name="content" id="content" placeholder="Write spotlight content..." rows="5"></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Image <span class="required">*</span></strong> </label>
                                <input type="file" class="form-control border-input" name="image" id="image" accept=".png, .jpeg, .jpg, .webp" required>
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Add Spotlight</button>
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
            .create(document.querySelector('#content'))
            .catch(error => {
                console.error(error);
            });
    });
</script>

@endsection
