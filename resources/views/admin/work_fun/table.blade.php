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
            <h4 class="title">WorkFun List</h4>
        </div>

        <div class="col-lg-6 text-right">
            <a class="btn btn-success" href="{{ route('work_fun.create') }}">Add WorkFun</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="work_fun_table" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Action</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Position</th>
                    <th>Profile Image</th>
                </tr>
            </thead>
            <tbody>
                @forelse($work_fun_data as $key => $workfun)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <a href="{{ route('work_fun.edit', $workfun['id']) }}" rel="noopener noreferrer" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('work_fun.delete', $workfun['id']) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this workfun?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        <td>{{ $workfun['title'] }}</td>
                        <td>{{ $workfun['description'] }}</td>
                        <td>{{ $workfun['position'] }}</td>
                        <td><a href="{{ $workfun['image_name'] }}" target="_blank" rel="noopener noreferrer">{{ $workfun['image_name'] }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="1" class="text-center"></td>
                        <td colspan="1" class="text-center"></td>
                        <td colspan="1" class="text-center">No work fun members found.</td>
                        <td colspan="1" class="text-center"></td>
                        <td colspan="1" class="text-center"></td>
                        <td colspan="1" class="text-center"></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script><script>
    $(document).ready(function () {
        $('#work_fun_table').DataTable({
            searching: true,
            responsive: true,
            pageLength: 10,
            error: function (e) {
        console.log('DataTable error:', e);
    }
        });
    });
</script>
@endsection
