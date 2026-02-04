@extends('admin.layout.master')

@section('content')
<div class="container pt-3">
    @if(session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="title">Candidate Applications</h3>
    </div>

    <table id="candidates_table" class="display" cellspacing="0" width="100%" style="table-layout: fixed; width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Job Name</th>
                <th>Name</th>
                <th>Mobile</th>
                <th>Last Job Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates_adler as $candidate)
                <tr>
                    <td>{{ $candidate->id }}</td>
                    <td>{{ $candidate->job_name }}</td>
                    <td>{{ $candidate->name }}</td>
                    <td>{{ $candidate->mobile }}</td>
                    <td>{{ $candidate->lastjobtitle }}</td>
                    <td>
                        <a href="{{ route('candidate_adler.show', $candidate->id) }}" rel="noopener noreferrer" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> Show
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>    <script>
        $(document).ready(function() {
            $('#candidates_table').DataTable({
                searching: true
            });
        });
    </script>
@endsection
