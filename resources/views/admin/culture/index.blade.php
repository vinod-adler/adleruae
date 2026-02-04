@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message')}}
        </div>
    @endif

    <h3 class="title">Culture Images</h3> 
    <table id="culture_table" class="table table-striped">
        <thead>
            <tr>
                <th>Sr No</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="sortable_culture">
            @foreach($data as $key => $d)
                <tr data-id="{{ $d->id }}">
                    <td>{{ $key+1 }}</td>
                    <td>
                        @if($d->attachment)
                            <img src="{{ asset('storage/' . $d->attachment) }}" width="100" height="100" alt="Culture Image">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('delete', $d->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>  
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.js') }}"></script>
<script>
$(document).ready(function() {
    $('#culture_table').DataTable({
        searching: true,
        ordering: false,
        paging: false
    });

    $("#sortable_culture").sortable({
        update: function (event, ui) {
            var order = [];
            $('#sortable_culture tr').each(function (index, element) {
                order.push({
                    id: $(element).data('id'),
                    order_index: index + 1
                });
            });

            $.ajax({
                url: '{{ route("culture.sort.update") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: order
                },
                success: function (res) {
                    if (res.status) {
                        console.log('Culture order updated');
                    } else {
                        alert('Failed to update culture order');
                    }
                }
            });
        }
    });
});
</script>
@endsection
