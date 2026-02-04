@extends('admin.layout.master')

@section('content')
<div class="content">
    <div class="text-right mb-3">
        <a href="{{ route('blog.table') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Blog List</a>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="header">
                        <h3 class="title">Add Blog</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('store.blog') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label><strong>Title <span class="required">*</span></strong> </label>
                                <input type="text" name="title" id="title" class="form-control border-input" placeholder="Blog Title" required onchange="createSlug();">
                            </div>

                            <div class="form-group">
                                <label><strong>Slug <span class="required">*</span></strong> </label>
                                <input type="text" name="slug" id="slug" class="form-control border-input" placeholder="Blog Slug" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Content <span class="required">*</span></strong> </label>
                                <textarea class="form-control border-input" placeholder="Blog Content" name="content" id="content" rows="12" style="min-height: 300px;"></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Category: <span class="required">*</span></strong> </label>
                                <select class="form-control border-input" name="category_id" id="category_id" required>
                                    <option value="">Select Category</option>
                                        @if(isset($blog_category) && sizeof($blog_category) > 0)
                                            @foreach($blog_category as $kc => $vc)
                                                <option value="{{ $vc['id'] }}">{{ $vc['name'] }}</option>
                                            @endforeach
                                        @endif
                                </select>
                            </div>

                            <div class="form-group">
                                <label><strong>Excerpt <span class="required">*</span></strong> <small>(A short summary or excerpt that will appear on the blog listing page)</small></label>
                                <textarea class="form-control border-input" placeholder="Blog Excerpt" name="excerpt" id="excerpt" rows="4" required></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Meta Title: </strong> </label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control border-input" placeholder="Blog Meta Title">
                            </div>

                            <div class="form-group">
                                <label><strong>Meta Description: </strong> </label>
                                <textarea class="form-control border-input" placeholder="Meta Description" name="meta_description" id="meta_description" rows="2"></textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Featured Image: <span class="required">*</span></strong> </label>
                                <input type="file" class="form-control border-input" name="featured_image" id="featured_image" required accept=".png, .jpeg, .jpg, .webp">
                            </div>

                            <div class="form-group">
                                <label><strong>Is Publish? <span class="required">*</span> </strong></label> <br/>
                                <label><input type="radio" name="is_published" id="is_published_y" class="" value="1" required> Yes</label>
                                <label><input type="radio" name="is_published" id="is_published_n" class="" value="0"> No</label>
                            </div>

                            <div class="form-group">
                                <label><strong>Publish Date: </strong></label>
                                <input type="date" name="published_at" id="published_at" class="form-control border-input">
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Add Blog</button>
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
    
    function createSlug() {
            
        var title = $("#title").val();
        if (title) {
            var slug = title.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
        }
        
        $("#slug").val(slug);
    }

</script>

@endsection
