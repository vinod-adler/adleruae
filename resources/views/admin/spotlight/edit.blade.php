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
                        <h3 class="title">Edit Spotlight</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('spotlight.update', $spotlight_data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Title: <span class="required">*</span></strong></label>
                                <input type="text" name="title" class="form-control border-input" placeholder="Spotlight Title" value="{{ $spotlight_data->title }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Content:</strong></label>
                                <textarea class="form-control border-input" name="content" id="content" placeholder="Write spotlight content..." rows="5">{{ $spotlight_data->content }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Image:</strong></label>
                                @if($spotlight_data->image)
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                    <br>
                                    <span><a href="{{ getenv('APP_URL') }}{{ $spotlight_data->image_name }}" target="_blank">{{ $spotlight_data->image_name }}</a></span>
                                @else
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                @endif
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update Spotlight</button>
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
