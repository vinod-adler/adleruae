@extends('admin.layout.master')

@section('content')
@if($message = Session::get('success'))
    <div class="alert alert-success">{{ $message }}</div>
@endif

@if($message = Session::get('error'))
    <div class="alert alert-error"><p>{{ $message }}</p></div>
@endif

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="header">
                    <h4 class="title">{{ isset($edit_data) ? 'Edit Blog Category' : 'Add Blog Category' }}</h4>
                </div>
                <div class="content">
                    <form method="POST" action="{{ isset($edit_data) ? route('blog-category.update', $edit_data->id) : route('blog-category.store') }}" class="row g-3">
                        @csrf
                        @if(isset($edit_data))
                            @method('PUT')
                        @endif
                        <div class="col-md-12">
                            <label for="category_name" class="form-label">Name</label>
                            <input type="text" name="name" id="category_name" class="form-control" placeholder="Enter category name" value="{{ isset($edit_data) ? $edit_data->name : '' }}" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-{{ isset($edit_data) ? 'primary' : 'success' }}">
                                {{ isset($edit_data) ? 'Update Category' : 'Add Category' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- List -->
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h4 class="title">Blogs Category List</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <table id="blog_category_table" class="display table table-bordered table-hover" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th width="50">Sr No</th>
                        <th width="50">Action</th>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs_data as $key => $value)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <a href="{{ route('blog-category.edit', $value->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                            </td>
                            <td>{{ $value->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script><script>
    $(document).ready(function () {
        $('#blog_category_table').DataTable({ searching: true });
    });
</script>
@endsection
