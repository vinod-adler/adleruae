@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('team.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Team List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Edit Team Member</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('team.update', $team_data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Name: <span class="required">*</span></strong></label>
                                <input type="text" name="name" class="form-control border-input" placeholder="Team Member Name" value="{{ $team_data->name }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Position: <span class="required">*</span></strong></label>
                                <input type="text" name="position" class="form-control border-input" placeholder="Position" value="{{ $team_data->position }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Bio:</strong></label>
                                <textarea name="bio" id="bio" class="form-control border-input" rows="4" placeholder="Short Bio">{{ $team_data->bio }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>LinkedIn:</strong></label>
                                <input type="text" name="linkedin" class="form-control border-input" placeholder="LinkedIn URL" value="{{ $team_data->linkedin }}">
                            </div>

                            <div class="form-group">
                                <label><strong>Department <span class="required">*</span></strong></label>
                                <select name="department" class="form-control border-input" required>
                                    <option value="">Select Department</option>
                                    <option value="0" {{ $team_data->department == '0' ? 'selected' : '' }}>Core Team</option>
                                    <option value="1" {{ $team_data->department == '1' ? 'selected' : '' }}>HR Recruitment</option>
                                    <option value="2" {{ $team_data->department == '2' ? 'selected' : '' }}>HR Excellence</option>
                                    <option value="3" {{ $team_data->department == '3' ? 'selected' : '' }}>Operation</option>
                                    <option value="4" {{ $team_data->department == '4' ? 'selected' : '' }}>Strategy</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><strong>Image:</strong></label>
                                @if($team_data->image)
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                    <br>
                                    <img src="{{ asset($team_data->image) }}" alt="Current Image" class="work-fun-image">
                                @else
                                    <input type="file" name="image" class="form-control border-input" accept=".png, .jpg, .jpeg, .webp">
                                @endif
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update Team Member</button>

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
    });
</script>

@endsection
