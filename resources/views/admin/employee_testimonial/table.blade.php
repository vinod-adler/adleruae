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
            <h4 class="title">Employee Testimonials List</h4>
        </div>

        <div class="col-lg-6 text-right">
            <a class="btn btn-success" href="{{ route('testimonials.create') }}">Add Testimonial</a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="testimonial_table" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Star Rating</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody id="sortable">
                @forelse($testimonials as $key => $testimonial)
                    <tr data-id="{{ $testimonial->id }}">
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <a href="{{ route('testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('testimonials.delete', $testimonial->id) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this testimonial?');">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        <td>{{ $testimonial->name }}</td>
                        <td>{{ $testimonial->designation }}</td>
                        <td>{{ $testimonial->star_rating }}</td>
                        <td>{{ Str::limit(strip_tags($testimonial->description), 100) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No testimonials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#testimonial_table').DataTable({
            searching: true,
            responsive: true,
            pageLength: 10
        });

        $("#sortable").sortable({
        update: function (event, ui) {
            let order = [];
            $('#sortable tr').each(function (index, element) {
                order.push({
                    id: $(element).data('id'),
                    sort_order: index + 1
                });
            });

            $.ajax({
                url: '{{ route("testimonials.sort.update") }}', 
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: order
                },
                success: function (res) {
                    if (res.status) {
                        console.log('Testimonial order updated');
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
