@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('achiever.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Achiever List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Edit Achiever Member</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('achiever.update', $achiever_data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Name: <span class="required">*</span></strong></label>
                                <input type="text" name="name" class="form-control border-input" value="{{ $achiever_data->name }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Position: <span class="required">*</span></strong></label>
                                <input type="text" name="position" class="form-control border-input" value="{{ $achiever_data->position }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Category: <span class="required">*</span></strong></label>
                                <input type="text" name="category" class="form-control border-input" value="{{ $achiever_data->category }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Bio:</strong></label>
                                <textarea name="bio" id="bio" class="form-control border-input" rows="4">{{ $achiever_data->bio }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>LinkedIn:</strong></label>
                                <input type="text" name="linkedin" class="form-control border-input" value="{{ $achiever_data->linkedin }}">
                            </div>

                            <div class="form-group">
                                <label><strong>Image:</strong></label>
                                @if($achiever_data->image)
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                    <br>
                                    <img src="{{ asset($achiever_data->image) }}" alt="Current Image" class="work-fun-image">
                                @else
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                @endif
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Select Card:</strong></label><br>
                                <label><input type="checkbox" name="place" value="1" class="single-select" {{ $achiever_data->place == '1' ? 'checked' : '' }}> Card 1</label><br>
                                <label><input type="checkbox" name="place" value="2" class="single-select" {{ $achiever_data->place == '2' ? 'checked' : '' }}> Card 2</label><br>
                                <label><input type="checkbox" name="place" value="3" class="single-select" {{ $achiever_data->place == '3' ? 'checked' : '' }}> Card 3</label>
                            </div>

                            <div class="form-group">
                                <label><strong>Show in Rewards Section?</strong></label>
                                <div>
                                    <label class="mr-3">
                                        <input type="radio" name="show_rewards" value="1" {{ $achiever_data->show_rewards == 1 ? 'checked' : '' }}> Yes
                                    </label>
                                    <label>
                                        <input type="radio" name="show_rewards" value="0" {{ $achiever_data->show_rewards == 0 ? 'checked' : '' }}> No
                                    </label>
                                </div> 
                            </div>
                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update Achiever</button>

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
                .create(document.querySelector('#bio'))
                .catch(error => {
            console.error(error);
        });
        $('.single-select').on('change', function () {
            $('.single-select').not(this).prop('checked', false);
        });
    });
</script>

@endsection
