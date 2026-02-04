@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
    @endif

    <h3 class="title">Trophy Images</h3> 
    <table id="trophy_table" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 0; ?>
            @foreach($data as $d)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>
                        @if($d->image)
                            <img src="{{ asset('storage/' . $d->image) }}" width="100" height="100" alt="Trophy Image">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('trophies.delete', $d->id) }}" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>  
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#trophy_table').DataTable({
            searching: true
        });
    });
</script>
@endsection
