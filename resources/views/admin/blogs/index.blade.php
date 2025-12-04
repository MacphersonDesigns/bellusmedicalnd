@extends('admin.layouts.admin')

@section('page-title')
    {{ __('Manage Blogs') }}
@endsection

@section('action-btn')
<div class="float-end">
    <a href="{{ route('blogs.create') }}"
       class="btn btn-sm btn-primary"
       data-bs-toggle="tooltip"
       title="{{ __('Create New Blog') }}">
        <i class="ti ti-plus"></i>
    </a>
</div>
@endsection

@section('content')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body table-border-style">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" id="blogsTable">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Slug') }}</th>
                                <th>{{ __('Meta Title') }}</th>
                                <th>{{ __('Meta Description') }}</th>
                                <th class="text-center" style="width: 120px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr class="font-style">
                                    <td>{{ $blog->title ?? '' }}</td>
                                    <td>{{ $blog->slug ?? '' }}</td>
                                    <td>{{ $blog->meta_title ?? '' }}</td>
                                    <td>{{ $blog->meta_description ?? '' }}</td>
                                    <td class="Action text-center" style="white-space: nowrap;">

                                        <!-- Edit Button -->
                                        <a href="{{ route('blogs.edit', $blog->id) }}"
                                        class="btn btn-sm btn-info"
                                        data-bs-toggle="tooltip"
                                        title="{{ __('Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" id="delete-form-{{ $blog->id }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-sm btn-danger delete-btn"
                                                    data-id="{{ $blog->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="{{ __('Delete') }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- DataTables -->
<script>
    $(document).ready(function() {
        // initialize datatable
        $('#blogsTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "language": {
                "search": "🔍 {{ __('Search') }}:",
                "lengthMenu": "{{ __('Show _MENU_ entries') }}",
                "info": "{{ __('Showing _START_ to _END_ of _TOTAL_ entries') }}",
                "paginate": {
                    "first": "{{ __('First') }}",
                    "last": "{{ __('Last') }}",
                    "next": "➡️",
                    "previous": "⬅️"
                }
            }
        });

        // delete confirmation
        $(document).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            if(confirm("Are you sure you want to delete this blog?")) {
                $('#delete-form-' + id).submit();
            }
        });
    });
</script>
@endpush
