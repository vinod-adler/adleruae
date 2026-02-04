@extends('admin.layout.master')
@section('content')
<div class="container pt-3">
       @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message')}}
            </div>
        @endif
                  <h3 class="title">List Users</h3> 
                        <table id="users_table" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=0; ?>
                                @foreach($data as $d)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{$d->name}}</td>
                                        <td>{{$d->email}}</td>
                                        <td>{{$d->password}}</td>
                                        <td>
                                            <a href="{{ route('users.edit', $d->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="{{ route('delete', $d->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>  
                                    </tr>
                                @endforeach
                            </tbody>
                       </table>
         </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>    <script>
        $(document).ready(function() {
            $('#users_table').DataTable({
                searching: true
            });
        });
    </script>
@endsection