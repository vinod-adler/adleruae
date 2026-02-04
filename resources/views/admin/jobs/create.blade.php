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
                            <h3 class="title">Add Mandate</h3>
                        </div>
                        <div class="content">
                            <form action="{{ route('store1') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Mandate Name -->
                                        <div class="form-group">
                                            <label>Mandate Name:</label>
                                            <input type="text" class="form-control border-input" placeholder="New mandate name" name="name" value="{{ old('name') }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Experience -->
                                        <div class="form-group">
                                            <label>Experience:</label>
                                            <input type="text" class="form-control border-input" placeholder="Experience" name="experience" value="{{ old('experience') }}">
                                            @error('experience')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Location -->
                                        <div class="form-group">
                                            <label>Location:</label>
                                            <input type="text" class="form-control border-input" placeholder="Location" name="location" value="{{ old('location') }}">
                                            @error('location')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- No. of Positions -->
                                        <div class="form-group">
                                            <label>No. of Positions:</label>
                                            <input type="text" class="form-control border-input" placeholder="No. of Positions" name="position" value="{{ old('position') }}">
                                            @error('position')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Job Description -->
                                        <div class="form-group">
                                            <label>Job Description:</label>
                                            <textarea class="form-control border-input" placeholder="Job Description" name="description" id="description">{{ old('description') }}</textarea>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Criteria -->
                                        <div class="form-group">
                                            <label>Criteria :</label>
                                            <textarea class="form-control border-input" placeholder="Job Criteria" name="criteria">{{ old('criteria') }}</textarea>
                                            @error('criteria')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Status -->
                                        <div class="form-group">
                                            <label>Status:</label>
                                            <select class="form-control border-input" name="status">
                                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="text-right">
                                <button type="submit" class="btn btn-info btn-fill btn-wd btn-update-workfun">Add Mandate</button>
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
