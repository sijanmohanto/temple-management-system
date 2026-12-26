@extends('layouts.system_admin')

@php
    $portalLabel = app()->getLocale() === 'bn' ? $portalMeta['label_bn'] : $portalMeta['label_en'];
    $totalFeaturesCount = $features->count();
    $enabledFeaturesCount = $features->where('is_effectively_enabled', true)->count();
@endphp

@section('title', __('system_admin.portal_control_title', ['portal' => $portalLabel]))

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
                        {{ __('system_admin.portal_control_title', ['portal' => $portalLabel]) }}
                    </h3>
                    <span class="badge sysadmin-badge rounded-pill px-3 py-1" id="globalFeatureRatioBadge">
                        {{ __('system_admin.enabled_ratio_label', ['enabled' => $enabledFeaturesCount, 'total' => $totalFeaturesCount]) }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    {{ __('system_admin.portal_control_subtitle', ['portal' => $portalLabel]) }}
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
                           id="portalFeatureSearch"
                           placeholder="{{ __('system_admin.search_features_placeholder') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select class="form-select" id="featureStatusFilter" aria-label="Filter features">
                    <option value="all" selected>{{ __('system_admin.filter_all') }}</option>
                    <option value="enabled">{{ __('system_admin.filter_enabled') }}</option>
                    <option value="disabled">{{ __('system_admin.filter_disabled') }}</option>
                </select>
            </div>

            <div class="col-md-3 d-flex justify-content-md-end">
                <button type="button"
                        class="btn btn-outline-secondary rounded-pill px-4 w-100 w-md-auto"
                        id="toggleAllFeaturesBtn"
                        data-expanded="1">
                    <i class="bi bi-arrows-collapse me-1"></i>
                    <span class="toggle-label">{{ __('system_admin.collapse_all') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Split 2-Column Area: Left Notes Accordion + Right Paginated Menus & Submenus -->
    <div class="row g-4 align-items-start">
        <!-- Left Side: Accordion Notes -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">{{ __('system_admin.governance_notes_title') }}</h6>
                </div>

                <div class="accordion accordion-flush sysadmin-notes-accordion" id="featureNotesAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#featNoteOne" aria-expanded="true">
                                <i class="bi bi-diagram-3-fill text-primary me-2"></i>
                                {{ __('system_admin.feat_note_1_title') }}
                            </button>
                        </h2>
                        <div id="featNoteOne" class="accordion-collapse collapse show" data-bs-parent="#featureNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.feat_note_1_body') }}
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#featNoteTwo" aria-expanded="false">
                                <i class="bi bi-arrow-repeat text-success me-2"></i>
                                {{ __('system_admin.feat_note_2_title') }}
                            </button>
                        </h2>
                        <div id="featNoteTwo" class="accordion-collapse collapse" data-bs-parent="#featureNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.feat_note_2_body') }}
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#featNoteThree" aria-expanded="false">
                                <i class="bi bi-shield-lock-fill text-warning me-2"></i>
                                {{ __('system_admin.feat_note_3_title') }}
                            </button>
                        </h2>
                        <div id="featNoteThree" class="accordion-collapse collapse" data-bs-parent="#featureNotesAccordion">
                            <div class="accordion-body">
                                {{ __('system_admin.feat_note_3_body') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Parent Menus & Child Submenu Tree Cards + Pagination (5 per page) -->
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4" id="portalFeaturesContainer">
                @foreach($parentFeatures as $parent)
                    @php
                        $children = $childrenByParent->get($parent->feature_key, collect());
                        $hasChildren = $children->isNotEmpty();
                        $parentEnabled = (bool) $parent->is_enabled_for_portal;
                        $enabledChildrenCount = $parentEnabled ? $children->where('is_enabled_for_portal', true)->count() : 0;
                        $collapseId = 'featureGroup_' . $parent->id;
                    @endphp

                    <div class="sysadmin-tree-card feature-group-card" data-parent-key="{{ $parent->feature_key }}" data-matches-filter="1">
                        <!-- Parent Menu Header Row -->
                        <div class="sysadmin-tree-card-header sysadmin-parent-node border-0 feature-node {{ !$parentEnabled ? 'is-parent-off' : '' }}"
                             data-role="parent"
                             data-own-enabled="{{ $parentEnabled ? '1' : '0' }}"
                             data-search="{{ strtolower($parent->name_en . ' ' . $parent->name_bn . ' ' . $parent->feature_key) }}">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="d-flex align-items-start gap-3 min-width-0">
                                    <span class="sysadmin-module-icon mt-1">
                                        <i class="bi bi-diagram-3-fill fs-5"></i>
                                    </span>
                                    <div class="min-width-0">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="badge rounded-pill sysadmin-parent-tag px-2 py-1">
                                                {{ __('system_admin.parent_menu_badge') }}
                                            </span>
                                            <h5 class="fw-bold mb-0 text-dark">{{ $parent->name }}</h5>
                                            <code class="sysadmin-code-pill">{{ $parent->feature_key }}</code>
                                            @if($hasChildren)
                                                <span class="badge sysadmin-badge rounded-pill px-2 py-1 parent-children-ratio">
                                                    <span class="child-enabled-count">{{ $enabledChildrenCount }}</span> / <span class="child-total-count">{{ $children->count() }}</span>
                                                </span>
                                            @endif
                                        </div>
                                        @if(!empty($parent->description))
                                            <div class="small text-muted mt-1">{{ $parent->description }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                    <div class="sysadmin-master-toggle-box">
                                        <span class="spinner-border spinner-border-sm text-primary d-none feature-spinner" role="status"></span>
                                        <div class="form-check form-switch sysadmin-switch mb-0">
                                            <input class="form-check-input portal-feature-switch parent-feature-switch"
                                                   type="checkbox"
                                                   role="switch"
                                                   data-feature-id="{{ $parent->id }}"
                                                   data-feature-key="{{ $parent->feature_key }}"
                                                   data-url="{{ route('system_admin.portals.toggle', $portal) }}"
                                                   {{ $parentEnabled ? 'checked' : '' }}
                                                   aria-label="{{ $parent->name }}">
                                        </div>
                                    </div>

                                    @if($hasChildren)
                                        <button class="btn btn-sm btn-light border rounded-circle d-inline-flex align-items-center justify-content-center feature-collapse-btn"
                                                type="button"
                                                style="width: 34px; height: 34px;"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="true"
                                                aria-controls="{{ $collapseId }}">
                                            <i class="bi bi-chevron-up"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Nested Submenus & Functional Features Tree -->
                        @if($hasChildren)
                            <div class="collapse show feature-collapse-body" id="{{ $collapseId }}">
                                <div class="sysadmin-children-branch mt-3">
                                    @foreach($children as $child)
                                        @php
                                            $blockedByParent = !$parentEnabled;
                                            $childVisuallyChecked = !$blockedByParent && (bool) $child->is_enabled_for_portal;
                                        @endphp
                                        <div class="sysadmin-child-node feature-node feature-child-row {{ $blockedByParent ? 'sysadmin-node-blocked' : '' }}"
                                             data-role="child"
                                             data-own-enabled="{{ $child->is_enabled_for_portal ? '1' : '0' }}"
                                             data-search="{{ strtolower($child->name_en . ' ' . $child->name_bn . ' ' . $child->feature_key) }}">
                                            <div class="d-flex align-items-center justify-content-between gap-3">
                                                <div class="min-width-0">
                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        <span class="badge rounded-pill sysadmin-child-tag px-2 py-0">
                                                            <i class="bi bi-arrow-return-right me-1"></i>{{ __('system_admin.submenu_feature_badge') }}
                                                        </span>
                                                        <span class="fw-semibold text-dark">{{ $child->name }}</span>
                                                        <code class="sysadmin-code-pill">{{ $child->feature_key }}</code>

                                                        @if($blockedByParent)
                                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small parent-blocked-badge">
                                                                <i class="bi bi-lock-fill me-1"></i>{{ __('system_admin.blocked_by_parent_badge') }}
                                                            </span>
                                                        @endif
                                                    </div>

                                                    @if(!empty($child->description))
                                                        <div class="small text-muted mt-1">{{ $child->description }}</div>
                                                    @endif
                                                </div>

                                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                    <span class="spinner-border spinner-border-sm text-primary d-none feature-spinner" role="status"></span>
                                                    <div class="form-check form-switch sysadmin-switch mb-0">
                                                        <input class="form-check-input portal-feature-switch child-feature-switch"
                                                               type="checkbox"
                                                               role="switch"
                                                               data-feature-id="{{ $child->id }}"
                                                               data-feature-key="{{ $child->feature_key }}"
                                                               data-url="{{ route('system_admin.portals.toggle', $portal) }}"
                                                               {{ $childVisuallyChecked ? 'checked' : '' }}
                                                               {{ $blockedByParent ? 'disabled' : '' }}
                                                               aria-label="{{ $child->name }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Empty Filter State -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted d-none" id="featureEmptyState">
                <i class="bi bi-search fs-2 mb-2 text-primary opacity-50"></i>
                <div class="small fw-semibold">{{ __('common.no_records_found') }}</div>
            </div>

            <!-- Pagination Footer -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4" id="featurePaginationBar">
                <div class="small text-muted fw-medium" id="featurePaginationInfo"></div>
                <nav aria-label="Feature pagination">
                    <ul class="pagination sysadmin-pagination mb-0" id="featurePaginationList"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var blockedLabel = @json(__('system_admin.blocked_by_parent_badge'));
        var globalRatioTpl = @json(__('system_admin.enabled_ratio_label'));
        var showingRangeTpl = @json(__('system_admin.showing_items_range'));
        var expandLabel = @json(__('system_admin.expand_all'));
        var collapseLabel = @json(__('system_admin.collapse_all'));

        var itemsPerPage = 3;
        var currentPage = 1;
        var currentFilter = 'all';

        function updateFeatureCounters() {
            var total = 0;
            var enabled = 0;

            $('.feature-group-card').each(function() {
                var $card = $(this);
                var $parentSwitch = $card.find('.parent-feature-switch');
                var parentChecked = $parentSwitch.is(':checked');

                total += 1;
                if (parentChecked) enabled += 1;

                var $childRows = $card.find('.feature-child-row');
                var childEnabled = 0;

                $childRows.each(function() {
                    total += 1;
                    if ($(this).find('.child-feature-switch').is(':checked')) {
                        enabled += 1;
                        childEnabled += 1;
                    }
                });

                $card.find('.child-enabled-count').text(childEnabled);
            });

            $('#globalFeatureRatioBadge').text(
                globalRatioTpl.replace(':enabled', enabled).replace(':total', total)
            );
        }

        function renderFeaturePagination(totalMatched) {
            var totalPages = Math.max(1, Math.ceil(totalMatched / itemsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;

            var $matched = $('.feature-group-card[data-matches-filter="1"]');
            $('.feature-group-card').addClass('d-none');

            var startIdx = (currentPage - 1) * itemsPerPage;
            var endIdx = Math.min(startIdx + itemsPerPage, totalMatched);

            $matched.slice(startIdx, endIdx).removeClass('d-none');

            $('#featureEmptyState').toggleClass('d-none', totalMatched > 0);
            $('#featurePaginationBar').toggleClass('d-none', totalMatched === 0);

            if (totalMatched > 0) {
                $('#featurePaginationInfo').text(
                    showingRangeTpl
                        .replace(':from', startIdx + 1)
                        .replace(':to', endIdx)
                        .replace(':total', totalMatched)
                );
            }

            var $ul = $('#featurePaginationList').empty();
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

        function applyFeatureFilters(resetPage) {
            if (resetPage) currentPage = 1;

            var q = ($('#portalFeatureSearch').val() || '').toLowerCase().trim();
            var matchedTotal = 0;

            $('.feature-group-card').each(function() {
                var $card = $(this);
                var $parentNode = $card.find('.sysadmin-parent-node');
                var $childNodes = $card.find('.feature-child-row');

                function nodeMatches($node) {
                    var hay = ($node.data('search') || '').toString();
                    if (q && hay.indexOf(q) === -1) return false;

                    var isChecked = $node.find('.portal-feature-switch').is(':checked');
                    if (currentFilter === 'enabled') return isChecked;
                    if (currentFilter === 'disabled') return !isChecked;
                    return true;
                }

                var parentOk = nodeMatches($parentNode);
                var visibleChildren = 0;

                $childNodes.each(function() {
                    var ok = nodeMatches($(this));
                    $(this).toggleClass('d-none', !ok);
                    if (ok) visibleChildren++;
                });

                var showCard = parentOk || visibleChildren > 0;
                $card.attr('data-matches-filter', showCard ? '1' : '0');
                $card.find('.feature-collapse-body').toggleClass('d-none', visibleChildren === 0);

                if (showCard) matchedTotal++;
            });

            renderFeaturePagination(matchedTotal);
        }

        $('#portalFeatureSearch').on('input', function() {
            applyFeatureFilters(true);
        });

        $('#featureStatusFilter').on('change', function() {
            currentFilter = $(this).val();
            applyFeatureFilters(true);
        });

        $(document).on('click', '#featurePaginationList .page-link', function(e) {
            e.preventDefault();
            var $li = $(this).closest('.page-item');
            if ($li.hasClass('disabled') || $li.hasClass('active')) return;
            currentPage = parseInt($(this).data('page'), 10);
            renderFeaturePagination($('.feature-group-card[data-matches-filter="1"]').length);
        });

        // Single Expand / Collapse All toggle button
        $('#toggleAllFeaturesBtn').on('click', function() {
            var $btn = $(this);
            var isExpanded = parseInt($btn.attr('data-expanded'), 10) === 1;

            if (isExpanded) {
                $('.feature-collapse-body').collapse('hide');
                $btn.attr('data-expanded', '0');
                $btn.find('i').removeClass('bi-arrows-collapse').addClass('bi-arrows-expand');
                $btn.find('.toggle-label').text(expandLabel);
            } else {
                $('.feature-collapse-body').collapse('show');
                $btn.attr('data-expanded', '1');
                $btn.find('i').removeClass('bi-arrows-expand').addClass('bi-arrows-collapse');
                $btn.find('.toggle-label').text(collapseLabel);
            }
        });

        $('.feature-collapse-body').on('shown.bs.collapse hidden.bs.collapse', function() {
            var $btnIcon = $(this).closest('.feature-group-card').find('.feature-collapse-btn i');
            if ($(this).hasClass('show')) {
                $btnIcon.removeClass('bi-chevron-down').addClass('bi-chevron-up');
            } else {
                $btnIcon.removeClass('bi-chevron-up').addClass('bi-chevron-down');
            }
        });

        $(document).on('change', '.portal-feature-switch', function() {
            var $switch = $(this);
            if ($switch.data('saving')) return;

            var desiredState = $switch.is(':checked');
            var previousState = !desiredState;
            var featureId = $switch.data('feature-id');
            var url = $switch.data('url');
            var $spinner = $switch.closest('.d-flex').find('.feature-spinner');
            var isParent = $switch.hasClass('parent-feature-switch');
            var $groupCard = $switch.closest('.feature-group-card');
            var $node = $switch.closest('.feature-node');

            $switch.data('saving', true).prop('disabled', true);
            $spinner.removeClass('d-none');

            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    feature_id: featureId,
                    enabled: desiredState ? 1 : 0
                },
                success: function(res) {
                    $node.attr('data-own-enabled', desiredState ? '1' : '0');

                    if (isParent) {
                        $node.toggleClass('is-parent-off', !desiredState);
                        var $children = $groupCard.find('.feature-child-row');

                        $children.each(function() {
                            var $childRow = $(this);
                            var $childSwitch = $childRow.find('.child-feature-switch');

                            if (!desiredState) {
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
                                $childSwitch.prop('disabled', false);
                                var ownEnabled = parseInt($childRow.attr('data-own-enabled'), 10) === 1;
                                $childSwitch.prop('checked', ownEnabled);
                            }
                        });
                    }

                    updateFeatureCounters();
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

        applyFeatureFilters(true);
    });
</script>
@endpush
