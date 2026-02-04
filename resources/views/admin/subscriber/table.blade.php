@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    <h3 class="title">Subscribers</h3> 

    <button id="bulk-delete-btn" class="btn btn-danger mb-3">Delete Selected</button>

    <table id="subscriber_table" class="table table-striped">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subscribed At</th>
            </tr>
        </thead>
        <tbody>
        @foreach($subscribers as $index => $subscriber)
                <tr id="subscriber-row-{{ $subscriber->id }}">
                    <td><input type="checkbox" class="subscriber-checkbox" value="{{ $subscriber->id }}"></td>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $subscriber->name }}</td>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->created_at->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assetss/js/jquery.dataTables.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#subscriber_table').DataTable({
        searching: true,
        ordering: true,
        pageLength: 10
    });

    $('#select-all').click(function(){
        $('.subscriber-checkbox').prop('checked', this.checked);
    });

    $('#bulk-delete-btn').click(function(){
        let selected = $('.subscriber-checkbox:checked').map(function(){
            return $(this).val();
        }).get();

        if(selected.length == 0){
            alert('Please select at least one subscriber.');
            return;
        }

        if(!confirm('Are you sure you want to delete selected subscribers?')) return;

        $.ajax({
            url: "{{ route('subscriber.bulk.delete') }}",
            type: "POST",
            data: {
                ids: selected,
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
                alert(response.message);
                location.reload();
            },
            error: function(xhr){
                alert('Something went wrong!');
            }
        });
    });
});
</script>
@endsection
