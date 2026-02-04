@extends('admin.layout.master')

@section('content')

@if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="title mb-0">Adler Job List</h3> 
    <a href="{{ route('jobs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Adler Job
    </a>
</div>

<div class="table-scroll">
    <table id="jobs_table" class="table table-striped table-bordered" cellspacing="0" style="width:100%;">
        <thead>
            <tr>
                <th style="width:30px;">ID</th>
                <th style="width:170px;">Mandate Name</th>
                <th style="width:80px;">Experience</th>
                <th style="width:100px;">Location</th>
                <th style="width:60px;">No. of Positions</th>
                <th style="width:100px;">Job Description</th>
                <th style="width:200px;">Criteria</th>
                <th style="width:50px;">Status</th>
                <th style="width:50px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 0; @endphp
            @foreach($data as $d)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $d->name }}</td>
                    <td>{{ $d->experience }}</td>
                    <td>{{ $d->location }}</td>
                    <td>{{ $d->position }}</td>
                    <td class="text-truncate" style="max-width:160px;">
                        <a href="#" class="view-description" data-description="{{ $d->description }}">
                            View
                        </a>
                    </td>
                    <td class="text-truncate" style="max-width:160px;">{{ $d->criteria }}</td>
                    <td>
                        <span class="badge {{ $d->status == 'Active' ? 'badge-success-pastel' : 'badge-danger-pastel' }}">
                            {{ $d->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('jobs.edit', $d->id) }}" class="btn btn-sm btn-info" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <a href="{{ route('delete1', $d->id) }}" class="btn btn-sm btn-danger" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Job Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg mt-5"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="descriptionModalLabel">Job Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="modalDescription"></p>
      </div>
    </div>
  </div>
</div>

@endsection

@section('js')
<script>
$(document).ready(function() {
    $('#jobs_table').DataTable({
        searching: true,
        paging: true,
        lengthChange: false,
        responsive: true
    });

    var descriptionModal = new bootstrap.Modal(document.getElementById('descriptionModal'));

    $('.view-description').on('click', function(e) {
        e.preventDefault();
        var description = $(this).data('description');
        $('#modalDescription').text(description);
        descriptionModal.show();
    });
});
</script>
@endsection
