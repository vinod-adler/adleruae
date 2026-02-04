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
                        <h3 class="title">Add WorkFun</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('store.work_fun') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label><strong>Title :<span class="required">*</span></strong> </label>
                                <input type="text" name="title" id="title" class="form-control border-input" placeholder="Enter title" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Image:</strong></label>
                                <input type="file" class="form-control border-input" name="image" id="image" accept=".png, .jpeg, .jpg, .webp">  
                            </div>

                            <div class="form-group">
                                <label><strong>Description:</strong></label>
                                <textarea class="form-control border-input" name="description" id="description" placeholder="Description" rows="4"></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Select Card:</strong></label><br>
                                <label><input type="checkbox" name="position" value="1" class="single-select"> Card 1</label><br>
                                <label><input type="checkbox" name="position" value="2" class="single-select"> Card 2</label><br>
                                <label><input type="checkbox" name="position" value="3" class="single-select"> Card 3</label><br>
                                <label><input type="checkbox" name="position" value="4" class="single-select"> Card 4</label><br>
                                <label><input type="checkbox" name="position" value="5" class="single-select"> Card 5</label><br>
                                <label><input type="checkbox" name="position" value="6" class="single-select"> Card 6</label>
                            </div>
                        
                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Add WorkFun</button>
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
