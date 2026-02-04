@extends('admin.layout.master')

@section('content')
<div class="content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-lg-6">
            <h4 class="title">Spotlight List</h4>
        </div>

        <div class="col-lg-6 text-right">
            <a class="btn btn-success" href="{{ route('spotlight.create') }}">Add Spotlight</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="spotlight_table" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Action</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Profile Image</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spotlight_data as $key => $value)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <a href="{{ route('spotlight.edit', $value['id']) }}" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('spotlight.delete', $value['id']) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this spotlight?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        <td>{{ $value['title'] }}</td>
                        <td>{{ $value['content'] }}</td>
                        <td><a href="{{ $value['image_name'] }}" target="_blank" rel="noopener noreferrer">{{ $value['image_name'] }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No Spotlight found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script><script>
    $(document).ready(function () {
        $('#spotlight_table').DataTable({
            searching: true,
            responsive: true,
            pageLength: 10
        });
    });
</script>
@endsection
