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
            <h4 class="title">Achiever List</h4>
        </div>

        <div class="col-lg-6 text-right">
            <a class="btn btn-success" href="{{ route('achiever.create') }}">Add Achiever</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="achiever_table" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Position</th>
                    <th>Bio</th>
                    <th>Profile Image</th>
                </tr>
            </thead>
            <tbody id="sortable">
                @forelse($achiever_data as $key => $achiever)
                    <tr data-id="{{ $achiever['id'] }}">
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <a href="{{ route('achiever.edit', $achiever['id']) }}" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('achiever.delete', $achiever['id']) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this achiever?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        <td>{{ $achiever['name'] }}</td>
                        <td>{{ $achiever['category'] }}</td>
                        <td>{{ $achiever['position'] }}</td>
                        <td>{{ $achiever['bio'] }}</td>
                        <td><a href="{{ $achiever['featured_image_name'] }}" target="_blank" rel="noopener noreferrer">{{ $achiever['featured_image_name'] }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No achiever members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('#achiever_table').DataTable({
        searching: true,
        responsive: true,
        pageLength: 10,
        ordering: false 
    });

    $("#sortable").sortable({
        update: function (event, ui) {
            let order = [];
            $('#sortable tr').each(function (index, element) {
                order.push({
                    id: $(element).data('id'),
                    sort_order: index + 1
                });
            });

            $.ajax({
                url: '{{ route("achiever.sort.update") }}', 
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: order
                },
                success: function (res) {
                    if (res.status) {
                        console.log("Order updated");
                    } else {
                        alert("Failed to update order");
                    }
                }
            });
        }
    });
});
</script>

@endsection
