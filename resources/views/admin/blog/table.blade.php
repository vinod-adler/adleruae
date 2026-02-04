@extends('admin.layout.master')

@section('content')
    @if($message = Session::get('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="alert alert-error">
            <p>{{ $message }}</p>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h4 class="title">Blogs List</h4>
            </div>

            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('blog.create') }}">Add Blog</a>
            </div>
        </div>
    </div>

    <table id="blog_table" class="display table table-bordered table-hover" cellspacing="0" width="500%">
        <thead>
            <tr>
                <th width="90">Sr No</th>
                <th>Action</th>
                <th>Title</th>
                <th>Category</th>
                <th>Is Published</th>
                <th>Publish Date</th>
                <th>Featured Image</th> 
            </tr>
        </thead>
        <tbody>
        @if(isset($blogs_data) && sizeof($blogs_data) > 0)
                <?php $i=0; ?>
                @foreach($blogs_data as $kb => $vb)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>
                            <a href="{{ route('blog.edit', $vb['id']) }}" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <a href="{{ route('blogs.delete', $vb['id']) }}"  rel="noopener noreferrer" class="btn btn-sm btn-danger" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                        <td>{{ $vb['title'] }}</td>
                        <td>{{ $vb['category_name'] }}</td>
                        <td>{{ $vb['is_published'] }}</td> 
                        <td>{{ $vb['published_at'] }}</td> 
                        <td><a href="{{ getenv('APP_URL') }}{{ $vb['featured_image_path'] }}" target="_blank" rel="noopener noreferrer">{{ $vb['featured_image_name'] }}</a></td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script><script>
    $(document).ready(function () {
        $('#blog_table').DataTable({
            searching: true
        });
    });
</script>
@endsection
