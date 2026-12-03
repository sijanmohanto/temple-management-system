@extends('layouts.app')

@section('title', __('volunteers.service_categories'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.service_categories') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.service_categories') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                <i class="bi bi-plus-circle me-1"></i> {{ __('volunteers.new_category') }}
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Categories Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('volunteers.category_name_en') }}</th>
                            <th>{{ __('volunteers.category_name_bn') }}</th>
                            <th>{{ __('volunteers.category_slug') }}</th>
                            <th>{{ __('volunteers.total_volunteers') }}</th>
                            <th>{{ __('volunteers.duties') }}</th>
                            <th>{{ __('common.status') }}</th>
                            <th class="text-end">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="fw-bold text-dark">{{ $category->name_en }}</td>
                                <td>{{ $category->name_bn }}</td>
                                <td><code class="small text-muted">{{ $category->slug }}</code></td>
                                <td>
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $category->volunteer_profiles_count }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">
                                        {{ $category->duty_assignments_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">{{ __('volunteers.status_active') }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('volunteers.status_inactive') }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary edit-cat-btn"
                                            data-id="{{ $category->id }}"
                                            data-name-en="{{ $category->name_en }}"
                                            data-name-bn="{{ $category->name_bn }}"
                                            data-slug="{{ $category->slug }}"
                                            data-desc-en="{{ $category->description_en }}"
                                            data-desc-bn="{{ $category->description_bn }}"
                                            data-order="{{ $category->display_order }}"
                                            data-active="{{ $category->is_active ? 1 : 0 }}"
                                            title="{{ __('common.edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('volunteers.categories.toggle-status', $category->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-{{ $category->is_active ? 'warning' : 'success' }}" title="{{ $category->is_active ? __('volunteers.status_inactive') : __('volunteers.status_active') }}">
                                                <i class="bi bi-power"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    {{ __('common.no_records_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('volunteers.categories.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">{{ __('volunteers.new_category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cat_name_en" class="form-label fw-bold">{{ __('volunteers.category_name_en') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" id="cat_name_en" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="cat_name_bn" class="form-label fw-bold">{{ __('volunteers.category_name_bn') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_bn" id="cat_name_bn" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="cat_slug" class="form-label fw-bold">{{ __('volunteers.category_slug') }}</label>
                        <input type="text" name="slug" id="cat_slug" class="form-control" placeholder="auto-generated-if-empty">
                    </div>
                    <div class="mb-3">
                        <label for="cat_desc_en" class="form-label fw-bold">{{ __('common.description_en') }}</label>
                        <textarea name="description_en" id="cat_desc_en" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="cat_desc_bn" class="form-label fw-bold">{{ __('common.description_bn') }}</label>
                        <textarea name="description_bn" id="cat_desc_bn" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="cat_order" class="form-label fw-bold">{{ __('volunteers.display_order') }}</label>
                            <input type="number" name="display_order" id="cat_order" class="form-control" value="0">
                        </div>
                        <div class="col-6 mb-3 d-flex align-items-center pt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cat_active" checked>
                                <label class="form-check-label fw-semibold" for="cat_active">
                                    {{ __('volunteers.is_active') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="edit_cat_form" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">{{ __('volunteers.edit_category') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_cat_name_en" class="form-label fw-bold">{{ __('volunteers.category_name_en') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" id="edit_cat_name_en" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cat_name_bn" class="form-label fw-bold">{{ __('volunteers.category_name_bn') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name_bn" id="edit_cat_name_bn" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cat_slug" class="form-label fw-bold">{{ __('volunteers.category_slug') }}</label>
                        <input type="text" name="slug" id="edit_cat_slug" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="edit_cat_desc_en" class="form-label fw-bold">{{ __('common.description_en') }}</label>
                        <textarea name="description_en" id="edit_cat_desc_en" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cat_desc_bn" class="form-label fw-bold">{{ __('common.description_bn') }}</label>
                        <textarea name="description_bn" id="edit_cat_desc_bn" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="edit_cat_order" class="form-label fw-bold">{{ __('volunteers.display_order') }}</label>
                            <input type="number" name="display_order" id="edit_cat_order" class="form-control">
                        </div>
                        <div class="col-6 mb-3 d-flex align-items-center pt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_cat_active">
                                <label class="form-check-label fw-semibold" for="edit_cat_active">
                                    {{ __('volunteers.is_active') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('common.save_changes') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.edit-cat-btn').on('click', function() {
            var id = $(this).data('id');
            var nameEn = $(this).data('name-en');
            var nameBn = $(this).data('name-bn');
            var slug = $(this).data('slug');
            var descEn = $(this).data('desc-en');
            var descBn = $(this).data('desc-bn');
            var order = $(this).data('order');
            var active = $(this).data('active');

            var updateUrl = "{{ route('volunteers.categories.update', ':id') }}".replace(':id', id);
            $('#edit_cat_form').attr('action', updateUrl);

            $('#edit_cat_name_en').val(nameEn);
            $('#edit_cat_name_bn').val(nameBn);
            $('#edit_cat_slug').val(slug);
            $('#edit_cat_desc_en').val(descEn);
            $('#edit_cat_desc_bn').val(descBn);
            $('#edit_cat_order').val(order);
            $('#edit_cat_active').prop('checked', active == 1);

            $('#editCategoryModal').modal('show');
        });
    });
</script>
@endpush
