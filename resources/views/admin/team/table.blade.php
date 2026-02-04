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
            <h4 class="title">Team Members List </h4>
        </div>

        <div class="col-lg-6 text-right">
            <a class="btn btn-success" href="{{ route('team.create') }}">Add Team Member</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="team_table" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Bio</th>
                    <th>Department</th>
                    <th>Profile Image</th>
                </tr>
            </thead>
            <tbody id="sortable">
                @forelse($teams_data as $key => $member)
                    <tr data-id="{{ $member['id'] }}">
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <a href="{{ route('team.edit', $member['id']) }}" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('team.delete', $member['id']) }}" method="POST" class="inline-form d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this member?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        <td>{{ $member['name'] }}</td>
                        <td>{{ $member['position'] }}</td>
                        <td>{{ $member['bio'] }}</td>
                        <td>{{ $member['department'] }}</td>
                        <td>
                            <a href="{{ $member['featured_image_name'] }}" target="_blank" rel="noopener noreferrer">
                                {{ $member['featured_image_name'] }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No team members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script>
   $(document).ready(function () {
    $('#team_table').DataTable({
        searching: true,
        responsive: true,
        pageLength: 10,
        ordering: false
    });

    $("#sortable").sortable({
        update: function (event, ui) {
            var order = [];
            $('#sortable tr').each(function (index, element) {
                order.push({
                    id: $(element).data('id'),
                    order_index: index + 1
                });
            });

            $.ajax({
                url: '{{ route("team.sort.update") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: order
                },
                success: function (res) {
                    if (res.status) {
                        console.log('Order updated');
                    } else {
                        alert('Failed to update order');
                    }
                }
            });
        }
    });
});
</script>

@endsection
