@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('work_fun.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to WorkFun List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Edit WorkFun</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('work_fun.update', $work_fun_data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Title: <span class="required">*</span></strong></label>
                                <input type="text" name="title" class="form-control border-input" value="{{ $work_fun_data->title }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Description: </strong></label>
                                <textarea name="description" id="description" class="form-control border-input" rows="4">{{ $work_fun_data->description }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Image:</strong></label>
                                @if($work_fun_data->image)
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                    <br>
                                    <img src="{{ asset($work_fun_data->image) }}" alt="Current Image" class="work-fun-image">
                                @else
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                @endif
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Select Card:</strong></label><br>
                                <label><input type="checkbox" name="position" value="1" class="single-select" {{ $work_fun_data->position == '1' ? 'checked' : '' }}> Card 1</label><br>
                                <label><input type="checkbox" name="position" value="2" class="single-select" {{ $work_fun_data->position == '2' ? 'checked' : '' }}> Card 2</label><br>
                                <label><input type="checkbox" name="position" value="3" class="single-select" {{ $work_fun_data->position == '3' ? 'checked' : '' }}> Card 3</label><br>
                                <label><input type="checkbox" name="position" value="4" class="single-select" {{ $work_fun_data->position == '4' ? 'checked' : '' }}> Card 4</label><br>
                                <label><input type="checkbox" name="position" value="5" class="single-select" {{ $work_fun_data->position == '5' ? 'checked' : '' }}> Card 5</label><br>
                                <label><input type="checkbox" name="position" value="6" class="single-select" {{ $work_fun_data->position == '6' ? 'checked' : '' }}> Card 6</label>
                            </div>
                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update WorkFun</button>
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

        $('.single-select').on('change', function () {
            $('.single-select').not(this).prop('checked', false);
        });
    });
</script>

@endsection
