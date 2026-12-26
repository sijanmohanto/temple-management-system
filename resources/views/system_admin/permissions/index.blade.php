@extends('layouts.system_admin')

@section('title', __('system_admin.permissions_title'))

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-key-fill text-primary me-2"></i> {{ __('system_admin.permissions_title') }}
                </h3>
                <p class="text-muted small mb-0">{{ __('system_admin.permissions_subtitle') }}</p>
            </div>
            <a href="{{ route('system_admin.permissions.create') }}" class="btn btn-sysadmin rounded-pill px-4">
                <i class="bi bi-plus-circle me-1"></i> {{ __('system_admin.add_permission_btn') }}
            </a>
        </div>
    </div>

    <!-- Central Permissions Table (No serial # column) -->
    <div class="card border-0 shadow-sm rounded-4 sysadmin-table-card">
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 w-100 sysadmin-table" id="centralPermissionsTable">
                    <thead>
                        <tr>
                            <th>{{ __('common.title') }}</th>
                            <th>{{ __('system_admin.permission_key_short') }}</th>
                            <th>{{ __('system_admin.permission_module_short') }}</th>
                            <th>{{ __('common.description') }}</th>
                            <th>{{ __('system_admin.permission_status') }}</th>
                            <th class="text-end">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $permission)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $permission->name }}</td>
                                <td><code class="sysadmin-code-pill text-nowrap">{{ $permission->slug }}</code></td>
                                <td class="text-nowrap">
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 fw-medium">
                                        {{ $modules[$permission->module] ?? ucwords(str_replace('_', ' ', $permission->module)) }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $permission->description ?? '—' }}</td>
                                <td class="text-nowrap">
                                    <span class="badge rounded-pill px-2 py-1 perm-status-badge {{ $permission->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}"
                                          id="permStatusBadge-{{ $permission->id }}">
                                        {{ $permission->is_active ? __('system_admin.active_status') : __('system_admin.inactive_status') }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button"
                                            class="btn btn-sm {{ $permission->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3 toggle-central-perm-btn"
                                            data-id="{{ $permission->id }}"
                                            data-next-state="{{ $permission->is_active ? 0 : 1 }}"
                                            data-url="{{ route('system_admin.permissions.toggle-status', $permission) }}">
                                        <i class="bi {{ $permission->is_active ? 'bi-slash-circle' : 'bi-check-circle' }} me-1"></i>
                                        <span class="btn-label">{{ $permission->is_active ? __('system_admin.deactivate_action') : __('system_admin.activate_action') }}</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        TempleUI.initDataTable('#centralPermissionsTable', {
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[2, 'asc'], [0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [5] }
            ]
        });

        $(document).on('click', '.toggle-central-perm-btn', function() {
            var $btn = $(this);
            if ($btn.data('pending')) return;
            $btn.data('pending', true);

            var permId = $btn.data('id');
            var nextState = parseInt($btn.attr('data-next-state'), 10);
            var url = $btn.data('url');

            TempleUI.button.loading($btn);

            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    is_active: nextState
                },
                success: function(res) {
                    var active = !!res.is_active;
                    var $badge = $('#permStatusBadge-' + permId);

                    if (active) {
                        $badge.removeClass('bg-secondary-subtle text-secondary border-secondary-subtle')
                              .addClass('bg-success-subtle text-success border-success-subtle')
                              .text(@json(__('system_admin.active_status')));
                        $btn.removeClass('btn-outline-success').addClass('btn-outline-danger')
                            .attr('data-next-state', 0)
                            .data('original-html', '<i class="bi bi-slash-circle me-1"></i><span class="btn-label">' + @json(__('system_admin.deactivate_action')) + '</span>');
                    } else {
                        $badge.removeClass('bg-success-subtle text-success border-success-subtle')
                              .addClass('bg-secondary-subtle text-secondary border-secondary-subtle')
                              .text(@json(__('system_admin.inactive_status')));
                        $btn.removeClass('btn-outline-danger').addClass('btn-outline-success')
                            .attr('data-next-state', 1)
                            .data('original-html', '<i class="bi bi-check-circle me-1"></i><span class="btn-label">' + @json(__('system_admin.activate_action')) + '</span>');
                    }

                    TempleUI.toast.success(res.message);
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : @json(__('common.error_occurred'));
                    TempleUI.toast.error(msg);
                },
                complete: function() {
                    TempleUI.button.reset($btn);
                    $btn.data('pending', false);
                }
            });
        });
    });
</script>
@endpush
