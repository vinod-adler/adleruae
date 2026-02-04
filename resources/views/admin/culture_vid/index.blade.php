@extends('admin.layout.master')
@section('content')
<div class="container pt-3">
    @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message')}}
        </div>
    @endif

    <h3 class="title">Culture Video</h3> 
    <table id="culture_table" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Video</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=0; ?>
            @foreach($data as $d)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>
                        @if($d->attachment)
                            <video width="200" height="150" controls>
                                <source src="{{ asset('storage/' . $d->attachment) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <span>No Video</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('delete_vid', $d->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-danger" title="Delete">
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
        $('#culture_table').DataTable({
            searching: true
        });
    });
</script>
@endsection
