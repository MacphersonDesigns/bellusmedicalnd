@extends('admin.layouts.admin')
@section('page-title')
    {{ __('Manage Product & Services') }}
@endsection

@push('script-page')
@endpush
@section('content')
    {{-- <div class="row">
        <div class="col-sm-12">
            <div class="mt-2 {{ isset($_GET['category']) ? 'show' : '' }}" id="multiCollapseExample1">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('productservice.index') }}" method="GET" id="product_service">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="col-xl-3 col-lg-3 col-md-6">
                                    <label for="category" class="form-label">Category</label>
                                    <select name="category" id="choices-multiple" class="form-control select" required>
                                        @foreach ($category as $key => $value)
                                            <option value="{{ $key }}"
                                                {{ request('category') == $key ? 'selected' : '' }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto float-end ms-2 mt-4">
                                    <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
                                        title="Apply">
                                        <i class="ti ti-search"></i>
                                    </button>
                                    <a href="{{ route('productservice.index') }}" class="btn btn-sm btn-danger"
                                        data-bs-toggle="tooltip" title="Reset">
                                        <i class="ti ti-trash-off"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="row">
        <div class="col-xl-12">

            <div class="card">
                 <div class="float-end">
                    <a href="{{ route('productservice.create') }}" data-size="lg" data-url="" data-ajax-popup="true"
                    data-bs-toggle="tooltip" title="{{ __('Create New Product') }}" class="btn btn-sm btn-primary">
                    Create New Product
                        <i class="ti ti-plus"></i>
                    </a>
                </div>
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Service Name') }}</th>
                                    {{-- <th>{{ __('Treatments Name') }}</th>
                                    <th>{{ __('Treatments Base Price') }}</th>
                                    <th>{{ __('Treatments Additional Price') }}</th>
                                    <th>{{ __('Addons Name') }}</th>
                                    <th>{{ __('Addons Price') }}</th> --}}
                                    <th>{{ __('Created at') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productServices as $productService)
                                    <tr class="font-style">
                                        <td>{{ $productService->name }}</td>

                                         <td>
                                            @if ($productService->created_at)
                                                <div>{{ $productService->created_at->format('d-M-Y') }}</div>
                                            @else
                                                Not Found
                                            @endif
                                        </td>

                                        {{-- <td>
                                            @if ($productService->treatments->isNotEmpty())
                                                @foreach ($productService->treatments as $treatment)
                                                    <div>{{ $treatment->base_price }}</div>
                                                @endforeach
                                            @else
                                                No Treatments
                                            @endif
                                        </td>

                                        <td>
                                            @if ($productService->treatments->isNotEmpty())
                                                @foreach ($productService->treatments as $treatment)
                                                    <div>{{ $treatment->additional_price }}</div>
                                                @endforeach
                                            @else
                                                No Treatments
                                            @endif
                                        </td>

                                        <td>
                                            @if ($productService->addons->isNotEmpty())
                                                @foreach ($productService->addons as $addon)
                                                    <div>{{ $addon->name }}</div>
                                                @endforeach
                                            @else
                                                No Addons
                                            @endif
                                        </td>

                                        <td>
                                            @if ($productService->addons->isNotEmpty())
                                                @foreach ($productService->addons as $addon)
                                                    <div>{{ $addon->price }}</div>
                                                @endforeach
                                            @else
                                                No Addons
                                            @endif
                                        </td>

                                        <td>{{ ucwords($productService->type) }}</td> --}}

                                        <td class="Action">

                                            <a href="{{ route('productservice.edit', $productService->id) }}"
                                            data-ajax-popup="true" data-size="lg"
                                            class="btn btn-sm btn-primary ms-2"
                                            data-bs-toggle="tooltip" title="{{ __('Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('productservice.destroy', $productService->id) }}"
                                                method="POST" style="display:inline-block;"
                                                onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger ms-2"
                                                        data-bs-toggle="tooltip" title="{{ __('Delete') }}">
                                                    <i class="fas fa-trash"></i>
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
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true
        });
    });
</script>
@endpush
