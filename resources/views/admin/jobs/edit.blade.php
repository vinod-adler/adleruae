@extends('admin.layout.master')

@section('content')
    <div class="content">
        <div class="text-right mb-3">
            <a href="{{ route('jobs.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Mandate List</a>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        <div class="header">
                            <h3 class="title">Edit Mandate</h3>
                        </div>
                        <div class="content">
                            <form action="{{ route('jobs.update', $data->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Mandate Name:</label>
                                            <input type="text" class="form-control border-input" name="name" value="{{ old('name', $data->name) }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Experience:</label>
                                            <input type="text" class="form-control border-input" name="experience" value="{{ old('experience', $data->experience) }}">
                                            @error('experience')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Location:</label>
                                            <input type="text" class="form-control border-input" name="location" value="{{ old('location', $data->location) }}">
                                            @error('location')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>No. of Positions:</label>
                                            <input type="number" class="form-control border-input" name="position" value="{{ old('position', $data->position) }}">
                                            @error('position')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Job Description:</label>
                                            <textarea class="form-control border-input" name="description">{{ old('description', $data->description) }}</textarea>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Criteria:</label>
                                            <textarea class="form-control border-input" name="criteria">{{ old('criteria', $data->criteria) }}</textarea>
                                            @error('criteria')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Status:</label>
                                            <select class="form-control border-input" name="status">
                                                <option value="active" {{ old('status', $data->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', $data->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <button type="submit" class="btn btn-info btn-fill btn-wd btn-update-workfun">Update</button>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
<script src="{{ asset('assets/js/ckeditor.js') }}"></script>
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
