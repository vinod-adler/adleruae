@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="title">Client Contact List</h3>
        <button id="deleteSelected" class="btn btn-danger">Delete Selected</button><br>
    </div>

    <table id="client_table" class="display table table-bordered table-hover" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th><input type="checkbox" id="select_all"></th>
                <th>ID</th>
                <th>Company Name</th>
                <th>Contact Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Industry</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($client_contacts as $contact)
                <tr>
                    <td><input type="checkbox" class="checkbox" value="{{ $contact->id }}"></td>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->company_name }}</td>
                    <td>{{ $contact->contact_name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->phone }}</td>
                    <td>{{ $contact->industry }}</td>
                    <td>{{ $contact->subject }}</td>
                    <td>{{ $contact->message }}</td>
                    <td>{{ date('d M Y', strtotime($contact->created_at)) }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-danger delete-single" data-id="{{ $contact->id }}" rel="noopener noreferrer">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script><script>
    $(document).ready(function() {
        $('#client_table').DataTable({ searching: true });

        $('#select_all').on('click', function() {
            $('.checkbox').prop('checked', this.checked);
        });

        $('#deleteSelected').on('click', function() {
            var selected_ids = [];
            $('.checkbox:checked').each(function() {
                selected_ids.push($(this).val());
            });

            if (selected_ids.length === 0) {
                alert("Please select at least one record to delete.");
                return;
            }

            if (confirm("Are you sure you want to delete selected records?")) {
                $.ajax({
                    url: "{{ route('delete_multiple_clients') }}",
                    type: "POST",
                    data: {
                        ids: selected_ids,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        alert(response.message);
                        location.reload();
                    }
                });
            }
        });

        $('.delete-single').on('click', function(e) {
            e.preventDefault();
            var id = $(this).data('id');

            if (confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    url: "{{ route('delete_client', '') }}/" + id,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        alert(response.message);
                        location.reload();
                    }
                });
            }
        });
    });
</script>
@endsection
