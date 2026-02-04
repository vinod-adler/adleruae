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
                        <h3 class="title">Edit Blog</h3>
                    </div>
                    <div class="content">
                        <form action="{{ route('blog.update', $blog_data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Title: <span class="required">*</span></strong> </label>
                                <input type="text" name="title" id="title" class="form-control border-input" placeholder="Blog Title" value="{{ $blog_data->title }}" required onchange="createSlug();">
                            </div>

                            <div class="form-group">
                                <label><strong>Slug: <span class="required">*</span></strong> </label>
                                <input type="text" name="slug" id="slug" class="form-control border-input" placeholder="Blog Slug" value="{{ $blog_data->slug }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Content: <span class="required">*</span></strong> </label>
                                <textarea class="form-control border-input" placeholder="Blog Content" name="content" id="content" rows="6" required>{{ $blog_data->content }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Category: <span class="required">*</span></strong> </label>
                                <select class="form-control border-input" name="category_id" id="category_id" required>
                                    <option value="">Select Category</option>
                                        @if(isset($blog_category) && sizeof($blog_category) > 0)
                                            @foreach($blog_category as $kc => $vc)
                                                <option value="{{ $vc['id'] }}" <?php echo ($blog_data->category_id == $vc['id']) ? 'selected' : '';?> >{{ $vc['name'] }}</option>
                                            @endforeach
                                        @endif
                                </select>
                            </div>

                            <div class="form-group">
                                <label><strong>Excerpt: <span class="required">*</span></strong> <small>(A short summary or excerpt that will appear on the blog listing page)</small></label>
                                <textarea class="form-control border-input" placeholder="Blog Excerpt" name="excerpt" id="excerpt" rows="4" required> {{ $blog_data->excerpt }}</textarea>
                            </div>

                            <div class="form-group">
                                <label><strong>Meta Title: </strong> </label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control border-input" placeholder="Blog Meta Title" value="{{ $blog_data->meta_title }}">
                            </div>

                            <div class="form-group">
                                <label><strong>Meta Description: </strong> </label>
                                <textarea class="form-control border-input" placeholder="Meta Description" name="meta_description" id="meta_description" rows="2"> {{ $blog_data->meta_description }}</textarea>
                            </div>
                    
                            <div class="form-group">
                                <label><strong>Featured Image: <span class="required">*</span></strong> </label>
                                @if($blog_data->featured_image_path != '')
                                    <input type="file" class="form-control border-input" name="featured_image" id="featured_image" accept=".png, .jpeg, .jpg, .webp">
                                    <span><a href="{{ getenv('APP_URL') }}{{ $blog_data->featured_image_path }}" target="_blank" rel="noopener noreferrer">{{ $blog_data->featured_image_name }}</a></span>
                                @else
                                    <input type="file" class="form-control border-input" name="featured_image" id="featured_image" required accept=".png, .jpeg, .jpg">
                                @endif
                            </div>

                            <div class="form-group">
                                <label><strong>Is Publish? <span class="required">*</span> </strong></label> <br/>
                                <label><input type="radio" name="is_published" id="is_published_y" class="" <?php echo ($blog_data->is_published == '1') ? 'checked' : '';?> value="1" required> Yes</label>
                                <label><input type="radio" name="is_published" id="is_published_n" class="" <?php echo ($blog_data->is_published == '0') ? 'checked' : '';?> value="0"> No</label>
                            </div>

                            <div class="form-group">
                                <label><strong>Publish Date: </strong></label>
                                <input type="date" name="published_at" id="published_at" class="form-control border-input" value="{{ $blog_data->published_at }}">
                            </div>

                            <button type="submit" class="btn btn-success btn-fill btn-update-workfun">Update Blog</button>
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
