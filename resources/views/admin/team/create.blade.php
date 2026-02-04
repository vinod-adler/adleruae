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
                        <h3 class="title">Add Team Member</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('store.team') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label><strong>Name <span class="required">*</span></strong> </label>
                                <input type="text" name="name" id="name" class="form-control border-input" placeholder="Enter Name" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Position <span class="required">*</span></strong> </label>
                                <input type="text" name="position" id="position" class="form-control border-input" placeholder="Enter Position" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Profile Image:</strong></label>
                                <input type="file" class="form-control border-input" name="image" id="image" accept=".png, .jpeg, .jpg, .webp">
                            </div>
                            
                            <div class="form-group">
                                <label><strong>LinkedIn URL:</strong></label>
                                <input type="url" name="linkedin" id="linkedin" class="form-control border-input" placeholder="Enter LinkedIn Profile URL">
                            </div>

                            <div class="form-group">
                                <label><strong>Bio:</strong></label>
                                <textarea class="form-control border-input" name="bio" id="bio" placeholder="Write about the member..." rows="4"></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Department <span class="required">*</span></strong></label>
                                <select name="department" class="form-control border-input" required>
                                    <option value="">Select Department</option>
                                    <option value="0">Core Team</option>
                                    <option value="1">HR Recruitment</option>
                                    <option value="2">HR Excellence</option>
                                    <option value="3">Operation</option>
                                    <option value="4">Strategy</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Add Team Member</button>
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
