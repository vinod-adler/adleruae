@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('achiever.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Achievers List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Add Achiever Member</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('store.achiever') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label><strong>Name :<span class="required">*</span></strong> </label>
                                <input type="text" name="name" id="name" class="form-control border-input" placeholder="Enter Name" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Position :<span class="required">*</span></strong> </label>
                                <input type="text" name="position" id="position" class="form-control border-input" placeholder="Enter Position" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Category :</strong></label>
                                <input type="text" name="category" id="category" class="form-control border-input" placeholder="Enter category" required>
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
                                <label><strong>Select Card:</strong></label><br>
                                <label><input type="checkbox" name="place" value="1" class="single-select"> Card 1</label><br>
                                <label><input type="checkbox" name="place" value="2" class="single-select"> Card 2</label><br>
                                <label><input type="checkbox" name="place" value="3" class="single-select"> Card 3</label>
                            </div>
                            
                            <div class="form-group">
                                <label><strong>Show in Rewards Section?</strong></label>
                                <div>
                                    <label class="mr-3">
                                        <input type="radio" name="show_rewards" value="1" checked> Yes
                                    </label>
                                    <label>
                                        <input type="radio" name="show_rewards" value="0"> No
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Add Achiever Member</button>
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
