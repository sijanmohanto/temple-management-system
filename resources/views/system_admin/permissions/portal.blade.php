@extends('layouts.system_admin')

@php
    $portalLabel = app()->getLocale() === 'bn' ? $portalMeta['label_bn'] : $portalMeta['label_en'];
    $totalPermsCount = $permissions->count();
    $enabledPermsCount = $permissions->where('is_assigned_to_portal', true)->count();
@endphp

@section('title', __('system_admin.portal_permissions_title', ['portal' => $portalLabel]))

@section('content')
<div class="container-fluid px-0">
    <!-- Clean Executive Portal Header -->
    <div class="sysadmin-portal-hero mb-4">
        <div class="sysadmin-accent-bar"></div>
        <div class="p-4 d-flex align-items-center gap-3">
            <div class="sysadmin-portal-icon-box">
                <i class="bi {{ $portalMeta['icon'] }} fs-4"></i>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-dark">
                        {{ __('system_admin.portal_permissions_title', ['portal' => $portalLabel]) }}
                    </h3>
                    <span class="badge sysadmin-badge rounded-pill px-3 py-1" id="globalPermRatioBadge">
                        {{ __('system_admin.enabled_ratio_label', ['enabled' => $enabledPermsCount, 'total' => $totalPermsCount]) }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    {{ __('system_admin.portal_permissions_subtitle', ['portal' => $portalLabel]) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Search, Select Filter & Single Expand/Collapse Toggle Toolbar -->
    <div class="sysadmin-toolbar p-3 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text"
                           class="form-control border-start-0"
                           id="portalPermissionSearch"
                           placeholder="{{ __('system_admin.search_permissions_placeholder') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select class="form-select" id="permStatusFilter" aria-label="Filter permissions">
                    <option value="all" selected>{{ __('system_admin.filter_all') }}</option>
                    <option value="enabled">{{ __('system_admin.filter_enabled') }}</option>
                    <option value="disabled">{{ __('system_admin.filter_disabled') }}</option>
                </select>
            </div>

            <div class="col-md-3 d-flex justify-content-md-end">
                <button type="button"
                        class="btn btn-outline-secondary rounded-pill px-4 w-100 w-md-auto"
                        id="toggleAllModulesBtn"
                        data-expanded="1">
                    <i class="bi bi-arrows-collapse me-1"></i>
                    <span class="toggle-label">{{ __('system_admin.collapse_all') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Split 2-Column Area: Left Notes Accordion + Right Paginated Permissions -->
    <div class="row g-4 align-items-start">
        <!-- Left Side: Accordion Notes -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">{{ __('system_admin.governance_notes_title') }}</h6>
                </div>

                <div class="accordion accordion-flush sysadmin-notes-accordion" id="permNotesAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#permNoteOne" aria-expanded="true">
                                <i class="bi bi-diagram-2-fill text-primary me-2"></i>
                                {{ __('system_admin.perm_note_1_title') }}
                            </button>
                        </h2>
                        <div id="permNoteOne" class="accordion-collapse collapse show" data-bs-parent="#permNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.perm_note_1_body') }}
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#permNoteTwo" aria-expanded="false">
                                <i class="bi bi-shield-check text-success me-2"></i>
                                {{ __('system_admin.perm_note_2_title') }}
                            </button>
                        </h2>
                        <div id="permNoteTwo" class="accordion-collapse collapse" data-bs-parent="#permNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.perm_note_2_body') }}
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#permNoteThree" aria-expanded="false">
                                <i class="bi bi-lock-fill text-warning me-2"></i>
                                {{ __('system_admin.perm_note_3_title') }}
                            </button>
                        </h2>
                        <div id="permNoteThree" class="accordion-collapse collapse" data-bs-parent="#permNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.perm_note_3_body') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Hierarchical Permission Cards + Pagination (5 Modules per page) -->
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4" id="portalPermissionsContainer">
                @foreach($moduleTrees as $moduleKey => $nodes)
                    @php
                        $modulePerms = $groupedPermissions->get($moduleKey, collect());
                        $modTotal = $modulePerms->count();
                        $modEnabled = $modulePerms->where('is_assigned_to_portal', true)->count();
                        $modActiveGlobal = $modulePerms->where('is_active', true)->count();
                        $modCollapseId = 'moduleCollapse_' . \Illuminate\Support\Str::slug($moduleKey, '_');
                    @endphp

                    <div class="sysadmin-tree-card perm-module-card" data-module-key="{{ $moduleKey }}" data-matches-filter="1">
                        <!-- Module Header with Master Switch -->
                        <div class="sysadmin-tree-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3 min-width-0">
                                <span class="sysadmin-module-icon">
                                    <i class="bi bi-folder2-open fs-5"></i>
                                </span>
                                <div class="min-width-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <h5 class="fw-bold mb-0 text-dark">
                                            {{ $modules[$moduleKey] ?? ucwords(str_replace('_', ' ', $moduleKey)) }}
                                        </h5>
                                        <span class="badge sysadmin-badge rounded-pill px-2 py-1 module-ratio-badge">
                                            <span class="mod-enabled-count">{{ $modEnabled }}</span> / <span class="mod-total-count">{{ $modTotal }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                <div class="sysadmin-master-toggle-box">
                                    <span class="small fw-semibold text-secondary">{{ __('system_admin.module_master_toggle') }}</span>
                                    <span class="spinner-border spinner-border-sm text-primary d-none module-spinner" role="status"></span>
                                    <div class="form-check form-switch sysadmin-switch mb-0">
                                        <input class="form-check-input module-master-switch"
                                               type="checkbox"
                                               role="switch"
                                               data-url="{{ route('system_admin.portal-permissions.toggle', $portal) }}"
                                               {{ $modEnabled > 0 ? 'checked' : '' }}
                                               {{ $modActiveGlobal === 0 ? 'disabled' : '' }}
                                               aria-label="{{ __('system_admin.module_master_toggle') }} - {{ $modules[$moduleKey] ?? $moduleKey }}">
                                    </div>
                                </div>

                                <button class="btn btn-sm btn-light border rounded-circle d-inline-flex align-items-center justify-content-center module-collapse-btn"
                                        type="button"
                                        style="width: 34px; height: 34px;"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#{{ $modCollapseId }}"
                                        aria-expanded="true"
                                        aria-controls="{{ $modCollapseId }}">
                                    <i class="bi bi-chevron-up"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Module Body: Parent -> Child Permission Trees -->
                        <div class="collapse show module-collapse-body" id="{{ $modCollapseId }}">
                            <div class="divide-y">
                                @foreach($nodes as $node)
                                    @php
                                        $parent = $node['parent'];
                                        $children = $node['children'];
                                        $hasChildren = $children->isNotEmpty();
                                        $parentActive = (bool) $parent->is_assigned_to_portal && (bool) $parent->is_active;
                                    @endphp

                                    <div class="perm-hierarchy-group border-bottom" data-parent-id="{{ $parent->id }}">
                                        <!-- Parent Permission Row -->
                                        <div class="sysadmin-parent-node perm-row {{ !$parentActive ? 'is-parent-off' : '' }}"
                                             data-perm-id="{{ $parent->id }}"
                                             data-role="parent"
                                             data-own-enabled="{{ $parent->is_assigned_to_portal ? '1' : '0' }}"
                                             data-global-active="{{ $parent->is_active ? '1' : '0' }}"
                                             data-search="{{ strtolower($parent->name_en . ' ' . $parent->name_bn . ' ' . $parent->slug . ' ' . $parent->module . ' ' . ($modules[$moduleKey] ?? '')) }}">
                                            <div class="d-flex align-items-center justify-content-between gap-3">
                                                <div class="min-width-0">
                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        @if($hasChildren)
                                                            <span class="badge rounded-pill sysadmin-parent-tag px-2 py-1">
                                                                <i class="bi bi-diagram-2-fill me-1"></i>{{ __('system_admin.parent_permission_badge') }}
                                                            </span>
                                                        @endif
                                                        <span class="fw-bold text-dark">{{ $parent->name }}</span>
                                                        <code class="sysadmin-code-pill">{{ $parent->slug }}</code>
                                                        @if(!$parent->is_active)
                                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small">
                                                                {{ __('system_admin.permission_globally_inactive_badge') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if(!empty($parent->description))
                                                        <div class="small text-muted mt-1">{{ $parent->description }}</div>
                                                    @endif
                                                </div>

                                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                    <span class="spinner-border spinner-border-sm text-primary d-none perm-spinner" role="status"></span>
                                                    <div class="form-check form-switch sysadmin-switch mb-0">
                                                        <input class="form-check-input portal-perm-switch {{ $hasChildren ? 'perm-parent-switch' : '' }}"
                                                               type="checkbox"
                                                               role="switch"
                                                               data-permission-id="{{ $parent->id }}"
                                                               data-url="{{ route('system_admin.portal-permissions.toggle', $portal) }}"
                                                               {{ $parent->is_assigned_to_portal ? 'checked' : '' }}
                                                               {{ !$parent->is_active ? 'disabled' : '' }}
                                                               aria-label="{{ $parent->name }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Child Permissions Branch -->
                                        @if($hasChildren)
                                            <div class="sysadmin-children-branch">
                                                @foreach($children as $child)
                                                    @php
                                                        $blockedByParent = !$parentActive;
                                                        $childVisuallyChecked = !$blockedByParent && $child->is_assigned_to_portal;
                                                    @endphp
                                                    <div class="sysadmin-child-node perm-row {{ $blockedByParent ? 'sysadmin-node-blocked' : '' }}"
                                                         data-perm-id="{{ $child->id }}"
                                                         data-role="child"
                                                         data-own-enabled="{{ $child->is_assigned_to_portal ? '1' : '0' }}"
                                                         data-restore-on-parent-enable="{{ $blockedByParent && $child->is_assigned_to_portal ? '1' : '0' }}"
                                                         data-global-active="{{ $child->is_active ? '1' : '0' }}"
                                                         data-search="{{ strtolower($child->name_en . ' ' . $child->name_bn . ' ' . $child->slug . ' ' . $child->module . ' ' . ($modules[$moduleKey] ?? '')) }}">
                                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                                            <div class="min-width-0">
                                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                    <span class="badge rounded-pill sysadmin-child-tag px-2 py-0">
                                                                        <i class="bi bi-arrow-return-right me-1"></i>{{ __('system_admin.child_permission_badge') }}
                                                                    </span>
                                                                    <span class="fw-semibold text-dark">{{ $child->name }}</span>
                                                                    <code class="sysadmin-code-pill">{{ $child->slug }}</code>

                                                                    @if(!$child->is_active)
                                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small">
                                                                            {{ __('system_admin.permission_globally_inactive_badge') }}
                                                                        </span>
                                                                    @endif

                                                                    @if($blockedByParent)
                                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small parent-blocked-badge">
                                                                            <i class="bi bi-lock-fill me-1"></i>{{ __('system_admin.blocked_by_parent_permission') }}
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                @if(!empty($child->description))
                                                                    <div class="small text-muted mt-1">{{ $child->description }}</div>
                                                                @endif
                                                            </div>

                                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                                <span class="spinner-border spinner-border-sm text-primary d-none perm-spinner" role="status"></span>
                                                                <div class="form-check form-switch sysadmin-switch mb-0">
                                                                    <input class="form-check-input portal-perm-switch perm-child-switch"
                                                                           type="checkbox"
                                                                           role="switch"
                                                                           data-permission-id="{{ $child->id }}"
                                                                           data-url="{{ route('system_admin.portal-permissions.toggle', $portal) }}"
                                                                           {{ $childVisuallyChecked ? 'checked' : '' }}
                                                                           {{ ($blockedByParent || !$child->is_active) ? 'disabled' : '' }}
                                                                           aria-label="{{ $child->name }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty Filter State -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted d-none" id="permEmptyState">
                <i class="bi bi-search fs-2 mb-2 text-primary opacity-50"></i>
                <div class="small fw-semibold">{{ __('common.no_records_found') }}</div>
            </div>

            <!-- Pagination Footer -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4" id="permPaginationBar">
                <div class="small text-muted fw-medium" id="permPaginationInfo"></div>
                <nav aria-label="Module pagination">
                    <ul class="pagination sysadmin-pagination mb-0" id="permPaginationList"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var blockedLabel = @json(__('system_admin.blocked_by_parent_permission'));
        var globalRatioTpl = @json(__('system_admin.enabled_ratio_label'));
        var showingRangeTpl = @json(__('system_admin.showing_items_range'));
        var expandLabel = @json(__('system_admin.expand_all'));
        var collapseLabel = @json(__('system_admin.collapse_all'));

        var itemsPerPage = 2;
        var currentPage = 1;
        var currentFilter = 'all';

        function updateCounters() {
            var globalTotal = 0;
            var globalEnabled = 0;

            $('.perm-module-card').each(function() {
                var $card = $(this);
                var $switches = $card.find('.portal-perm-switch');
                var modTotal = $switches.length;
                var modEnabled = $card.find('.perm-row').filter(function() {
                    return $(this).find('.portal-perm-switch').is(':checked');
                }).length;

                globalTotal += modTotal;
                globalEnabled += modEnabled;

                $card.find('.mod-enabled-count').text(modEnabled);
                $card.find('.mod-total-count').text(modTotal);
                $card.find('.module-master-switch').prop('checked', modEnabled > 0);
            });

            $('#globalPermRatioBadge').text(
                globalRatioTpl.replace(':enabled', globalEnabled).replace(':total', globalTotal)
            );
        }

        function renderPagination(totalMatched) {
            var totalPages = Math.max(1, Math.ceil(totalMatched / itemsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;

            var $matched = $('.perm-module-card[data-matches-filter="1"]');
            $('.perm-module-card').addClass('d-none');

            var startIdx = (currentPage - 1) * itemsPerPage;
            var endIdx = Math.min(startIdx + itemsPerPage, totalMatched);

            $matched.slice(startIdx, endIdx).removeClass('d-none');

            $('#permEmptyState').toggleClass('d-none', totalMatched > 0);
            $('#permPaginationBar').toggleClass('d-none', totalMatched === 0);

            if (totalMatched > 0) {
                $('#permPaginationInfo').text(
                    showingRangeTpl
                        .replace(':from', startIdx + 1)
                        .replace(':to', endIdx)
                        .replace(':total', totalMatched)
                );
            }

            var $ul = $('#permPaginationList').empty();
            if (totalPages <= 1) {
                return;
            }

            $ul.append(
                '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">' +
                '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '">&laquo;</a></li>'
            );

            for (var p = 1; p <= totalPages; p++) {
                $ul.append(
                    '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">' +
                    '<a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>'
                );
            }

            $ul.append(
                '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">' +
                '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '">&raquo;</a></li>'
            );
        }

        function applyFilters(resetPage) {
            if (resetPage) currentPage = 1;

            var q = ($('#portalPermissionSearch').val() || '').toLowerCase().trim();
            var matchedTotal = 0;

            $('.perm-module-card').each(function() {
                var $card = $(this);
                var moduleVisibleGroups = 0;

                $card.find('.perm-hierarchy-group').each(function() {
                    var $group = $(this);
                    var $parentRow = $group.find('.sysadmin-parent-node');
                    var $childRows = $group.find('.sysadmin-child-node');

                    function rowMatches($row) {
                        var hay = ($row.data('search') || '').toString();
                        if (q && hay.indexOf(q) === -1) return false;

                        var isChecked = $row.find('.portal-perm-switch').is(':checked');
                        if (currentFilter === 'enabled') return isChecked;
                        if (currentFilter === 'disabled') return !isChecked;
                        return true;
                    }

                    var parentOk = rowMatches($parentRow);
                    var visibleChildren = 0;

                    $childRows.each(function() {
                        var ok = rowMatches($(this));
                        $(this).toggleClass('d-none', !ok);
                        if (ok) visibleChildren++;
                    });

                    var showGroup = parentOk || visibleChildren > 0;
                    $group.toggleClass('d-none', !showGroup);
                    $parentRow.toggleClass('d-none', !showGroup);
                    $group.find('.sysadmin-children-branch').toggleClass('d-none', visibleChildren === 0);

                    if (showGroup) moduleVisibleGroups++;
                });

                $card.attr('data-matches-filter', moduleVisibleGroups > 0 ? '1' : '0');
                if (moduleVisibleGroups > 0) matchedTotal++;
            });

            renderPagination(matchedTotal);
        }

        $('#portalPermissionSearch').on('input', function() {
            applyFilters(true);
        });

        $('#permStatusFilter').on('change', function() {
            currentFilter = $(this).val();
            applyFilters(true);
        });

        $(document).on('click', '#permPaginationList .page-link', function(e) {
            e.preventDefault();
            var $li = $(this).closest('.page-item');
            if ($li.hasClass('disabled') || $li.hasClass('active')) return;
            currentPage = parseInt($(this).data('page'), 10);
            renderPagination($('.perm-module-card[data-matches-filter="1"]').length);
        });

        // Single Expand / Collapse All toggle button
        $('#toggleAllModulesBtn').on('click', function() {
            var $btn = $(this);
            var isExpanded = parseInt($btn.attr('data-expanded'), 10) === 1;

            if (isExpanded) {
                $('.module-collapse-body').collapse('hide');
                $btn.attr('data-expanded', '0');
                $btn.find('i').removeClass('bi-arrows-collapse').addClass('bi-arrows-expand');
                $btn.find('.toggle-label').text(expandLabel);
            } else {
                $('.module-collapse-body').collapse('show');
                $btn.attr('data-expanded', '1');
                $btn.find('i').removeClass('bi-arrows-expand').addClass('bi-arrows-collapse');
                $btn.find('.toggle-label').text(collapseLabel);
            }
        });

        $('.module-collapse-body').on('shown.bs.collapse hidden.bs.collapse', function() {
            var $btnIcon = $(this).closest('.perm-module-card').find('.module-collapse-btn i');
            if ($(this).hasClass('show')) {
                $btnIcon.removeClass('bi-chevron-down').addClass('bi-chevron-up');
            } else {
                $btnIcon.removeClass('bi-chevron-up').addClass('bi-chevron-down');
            }
        });

        function syncChildrenWithParentState($group, parentEnabled) {
            var $parentRow = $group.find('.sysadmin-parent-node');
            var $children = $group.find('.sysadmin-child-node');

            $parentRow.toggleClass('is-parent-off', !parentEnabled);

            $children.each(function() {
                var $childRow = $(this);
                var $childSwitch = $childRow.find('.perm-child-switch');
                var isGloballyActive = parseInt($childRow.attr('data-global-active'), 10) === 1;

                if (!parentEnabled) {
                    $childRow.addClass('sysadmin-node-blocked');
                    $childSwitch.prop('checked', false).prop('disabled', true);
                    if ($childRow.find('.parent-blocked-badge').length === 0) {
                        $childRow.find('.flex-wrap').first().append(
                            '<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small parent-blocked-badge">' +
                            '<i class="bi bi-lock-fill me-1"></i>' + blockedLabel +
                            '</span>'
                        );
                    }
                } else {
                    $childRow.removeClass('sysadmin-node-blocked');
                    $childRow.find('.parent-blocked-badge').remove();
                    $childSwitch.prop('disabled', !isGloballyActive);
                    var shouldRestore = parseInt($childRow.attr('data-own-enabled'), 10) === 1;
                    $childSwitch.prop('checked', isGloballyActive && shouldRestore);
                }
            });
        }

        // Individual Parent / Child Permission Toggle
        $(document).on('change', '.portal-perm-switch', function() {
            var $switch = $(this);
            if ($switch.data('saving')) return;

            var desiredState = $switch.is(':checked');
            var previousState = !desiredState;
            var permissionId = parseInt($switch.data('permission-id'), 10);
            var url = $switch.data('url');
            var $row = $switch.closest('.perm-row');
            var $group = $switch.closest('.perm-hierarchy-group');
            var $spinner = $switch.closest('.d-flex').find('.perm-spinner');
            var isParentSwitch = $switch.hasClass('perm-parent-switch');

            var payload = {
                _token: $('meta[name="csrf-token"]').attr('content'),
                enabled: desiredState ? 1 : 0
            };

            var restoreIds = [];

            if (isParentSwitch) {
                var $children = $group.find('.sysadmin-child-node');

                if (!desiredState) {
                    var cascadeIds = [permissionId];
                    $children.each(function() {
                        var $c = $(this);
                        var $cs = $c.find('.perm-child-switch');
                        if ($cs.is(':checked')) {
                            $c.attr('data-restore-on-parent-enable', '1');
                            $c.attr('data-own-enabled', '1');
                            cascadeIds.push(parseInt($cs.data('permission-id'), 10));
                        } else {
                            $c.attr('data-restore-on-parent-enable', '0');
                        }
                    });
                    payload.permission_ids = cascadeIds;
                } else {
                    $children.each(function() {
                        var $c = $(this);
                        var isGloballyActive = parseInt($c.attr('data-global-active'), 10) === 1;
                        if (isGloballyActive && parseInt($c.attr('data-restore-on-parent-enable'), 10) === 1) {
                            restoreIds.push(parseInt($c.attr('data-perm-id'), 10));
                            $c.attr('data-own-enabled', '1');
                        }
                    });

                    if (restoreIds.length > 0) {
                        payload.permission_ids = [permissionId].concat(restoreIds);
                    } else {
                        payload.permission_id = permissionId;
                    }
                }
            } else {
                payload.permission_id = permissionId;
            }

            $switch.data('saving', true).prop('disabled', true);
            $spinner.removeClass('d-none');

            $.ajax({
                url: url,
                method: 'POST',
                data: payload,
                success: function(res) {
                    $row.attr('data-own-enabled', desiredState ? '1' : '0');

                    if (isParentSwitch) {
                        syncChildrenWithParentState($group, desiredState);
                    }

                    updateCounters();
                    TempleUI.toast.success(res.message);
                },
                error: function(xhr) {
                    $switch.prop('checked', previousState);
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : @json(__('common.error_occurred'));
                    TempleUI.toast.error(msg);
                },
                complete: function() {
                    $spinner.addClass('d-none');
                    $switch.prop('disabled', false).data('saving', false);
                }
            });
        });

        // Module Master Switch Toggle
        $(document).on('change', '.module-master-switch', function() {
            var $master = $(this);
            if ($master.data('saving')) return;

            var desiredState = $master.is(':checked');
            var previousState = !desiredState;
            var $card = $master.closest('.perm-module-card');
            var $spinner = $master.closest('.sysadmin-master-toggle-box').find('.module-spinner');
            var url = $master.data('url');

            var targetIds = [];
            $card.find('.perm-row').each(function() {
                if (parseInt($(this).attr('data-global-active'), 10) === 1) {
                    targetIds.push(parseInt($(this).attr('data-perm-id'), 10));
                }
            });

            if (targetIds.length === 0) {
                $master.prop('checked', previousState);
                return;
            }

            $master.data('saving', true).prop('disabled', true);
            $spinner.removeClass('d-none');

            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    permission_ids: targetIds,
                    enabled: desiredState ? 1 : 0
                },
                success: function(res) {
                    $card.find('.perm-hierarchy-group').each(function() {
                        var $group = $(this);
                        var $parentRow = $group.find('.sysadmin-parent-node');
                        var $parentSwitch = $parentRow.find('.portal-perm-switch');
                        var parentGlobalActive = parseInt($parentRow.attr('data-global-active'), 10) === 1;

                        if (parentGlobalActive) {
                            $parentRow.attr('data-own-enabled', desiredState ? '1' : '0');
                            $parentSwitch.prop('checked', desiredState);
                        }

                        $group.find('.sysadmin-child-node').each(function() {
                            var $childRow = $(this);
                            if (parseInt($childRow.attr('data-global-active'), 10) === 1) {
                                $childRow.attr('data-own-enabled', desiredState ? '1' : '0');
                                $childRow.attr('data-restore-on-parent-enable', desiredState ? '1' : '0');
                            }
                        });

                        syncChildrenWithParentState($group, parentGlobalActive && desiredState);
                    });

                    updateCounters();
                    TempleUI.toast.success(res.message);
                },
                error: function(xhr) {
                    $master.prop('checked', previousState);
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : @json(__('common.error_occurred'));
                    TempleUI.toast.error(msg);
                },
                complete: function() {
                    $spinner.addClass('d-none');
                    $master.prop('disabled', false).data('saving', false);
                }
            });
        });

        applyFilters(true);
    });
</script>
@endpush
