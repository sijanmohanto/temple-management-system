@php
    $sbUser = Auth::user();
    $fService = app(\App\Services\PortalFeatureService::class);
    $sbIsPureDevotee = $sbUser->hasRole('devotee') && !$sbUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer']);
@endphp
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-header">
        <a href="{{ $sbIsPureDevotee ? route('devotee.dashboard') : route('dashboard') }}" class="sidebar-brand">
            @if(!empty($appBranding->logo_url))
                <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="rounded-circle object-fit-cover bg-white p-1 flex-shrink-0" style="width: 36px; height: 36px;">
            @else
                <span class="temple-emblem">ॐ</span>
            @endif
            <div class="min-width-0">
                <div class="lh-1 text-truncate">{{ $appBranding->software_name }}</div>
                <small class="fw-normal d-block text-truncate" style="font-size: 0.72rem; color: var(--brand-secondary);">{{ $appBranding->software_subtitle }}</small>
            </div>
        </a>
    </div>

    <div class="sidebar-menu" id="appSidebarMenu">
        <!-- Main Dashboard -->
        @if((!$sbUser->hasRole('devotee') || $sbUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer'])) && $fService->isUserFeatureEnabled($sbUser, 'admin_dashboard') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('view_admin_dashboard')))
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>{{ __('nav.dashboard') }}</span>
            </a>
        @endif

        <!-- Devotee Self-Service Portal -->
        @if(($sbUser->person || $sbUser->hasRole('devotee')) && $fService->isUserFeatureEnabled($sbUser, 'devotee_portal'))
            <div class="sidebar-heading">{{ __('devotee.portal_title') }}</div>

            <!-- Devotee Dashboard -->
            @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.dashboard') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('view_devotee_dashboard')))
                <a href="{{ route('devotee.dashboard') }}" class="sidebar-link {{ request()->routeIs('devotee.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>{{ __('devotee.my_dashboard') }}</span>
                </a>
            @endif

            <!-- Puja & Events (Menu & Submenu) -->
            @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.events'))
                @php
                    $isDevoteeEventsActive = request()->routeIs('public.events.*') || request()->routeIs('public.previous-events.*');
                    $activeEventForPayment = \App\Models\Event::runningForPayment()->first(['id', 'slug']);
                    $payEventUrl = $activeEventForPayment ? route('public.events.pay', $activeEventForPayment->slug) : route('public.events.index');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isDevoteeEventsActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuDevoteeEvents"
                   role="button"
                   aria-expanded="{{ $isDevoteeEventsActive ? 'true' : 'false' }}"
                   aria-controls="menuDevoteeEvents">
                    <i class="bi bi-calendar-event"></i>
                    <span>{{ __('devotee.events_and_puja') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isDevoteeEventsActive ? 'show' : '' }}" id="menuDevoteeEvents">
                    <div class="sidebar-submenu">
                        <a href="{{ route('public.events.index') }}" class="sidebar-sublink {{ request()->routeIs('public.events.index') || request()->routeIs('public.events.show') ? 'active' : '' }}">
                            <i class="bi bi-calendar4-week"></i>
                            <span>{{ __('devotee.running_events_menu') }}</span>
                        </a>
                        @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.payment_submission') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('submit_public_payment')))
                            <a href="{{ $payEventUrl }}" class="sidebar-sublink {{ request()->routeIs('public.events.pay*') ? 'active' : '' }}">
                                <i class="bi bi-cash-coin"></i>
                                <span>{{ __('devotee.submit_payment_action') }}</span>
                            </a>
                        @endif
                        <a href="{{ route('public.previous-events.index') }}" class="sidebar-sublink {{ request()->routeIs('public.previous-events.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>{{ __('devotee.previous_events_reports') }}</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Contributions & Finances (Menu & Submenu) -->
            @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.payments') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('view_devotee_payments')))
                @php
                    $isDevoteeFinanceActive = request()->routeIs('devotee.payments.*') || (request()->routeIs('public.payments.*') && !request()->routeIs('public.events.pay*'));
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isDevoteeFinanceActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuDevoteeFinance"
                   role="button"
                   aria-expanded="{{ $isDevoteeFinanceActive ? 'true' : 'false' }}"
                   aria-controls="menuDevoteeFinance">
                    <i class="bi bi-wallet2"></i>
                    <span>{{ __('devotee.my_finances') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isDevoteeFinanceActive ? 'show' : '' }}" id="menuDevoteeFinance">
                    <div class="sidebar-submenu">
                        <a href="{{ route('devotee.payments.index') }}" class="sidebar-sublink {{ request()->routeIs('devotee.payments.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>{{ __('devotee.payment_history') }}</span>
                        </a>
                        <a href="{{ route('public.payments.history') }}" class="sidebar-sublink {{ request()->routeIs('public.payments.*') ? 'active' : '' }}">
                            <i class="bi bi-receipt"></i>
                            <span>{{ __('devotee.public_contributions_view') }}</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Complaints & Feedback (Menu & Submenu) -->
            @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.complaints') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('manage_devotee_complaints')))
                @php
                    $isDevoteeComplaintsActive = request()->routeIs('public.complaints.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isDevoteeComplaintsActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuDevoteeComplaints"
                   role="button"
                   aria-expanded="{{ $isDevoteeComplaintsActive ? 'true' : 'false' }}"
                   aria-controls="menuDevoteeComplaints">
                    <i class="bi bi-chat-left-dots"></i>
                    <span>{{ __('devotee.complaints_and_feedback') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isDevoteeComplaintsActive ? 'show' : '' }}" id="menuDevoteeComplaints">
                    <div class="sidebar-submenu">
                        <a href="{{ route('public.complaints.index') }}" class="sidebar-sublink {{ request()->routeIs('public.complaints.index') || request()->routeIs('public.complaints.show') ? 'active' : '' }}">
                            <i class="bi bi-list-check"></i>
                            <span>{{ __('devotee.my_complaints') }}</span>
                        </a>
                        <a href="{{ route('public.complaints.create') }}" class="sidebar-sublink {{ request()->routeIs('public.complaints.create') ? 'active' : '' }}">
                            <i class="bi bi-pencil-square"></i>
                            <span>{{ __('devotee.new_complaint') }}</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Profile Settings -->
            @if($fService->isUserFeatureEnabled($sbUser, 'devotee_portal.profile') && ($sbUser->roles->isEmpty() || $sbUser->hasPermission('manage_devotee_profile')))
                <a href="{{ route('devotee.profile') }}" class="sidebar-link {{ request()->routeIs('devotee.profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>{{ __('devotee.profile_settings') }}</span>
                </a>
            @endif
        @endif

        <!-- Module 1: People & Devotees -->
        @if($sbUser->hasPermission('view_people') && $fService->isUserFeatureEnabled($sbUser, 'people') && ($fService->isUserFeatureEnabled($sbUser, 'people.directory') || $fService->isUserFeatureEnabled($sbUser, 'people.families') || $fService->isUserFeatureEnabled($sbUser, 'people.committees')))
            <div class="sidebar-heading">{{ __('nav.people_management') }}</div>
            @php
                $isPeopleActive = request()->routeIs('people.*') || request()->routeIs('families.*') || request()->routeIs('committees.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isPeopleActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuPeople"
               role="button"
               aria-expanded="{{ $isPeopleActive ? 'true' : 'false' }}"
               aria-controls="menuPeople">
                <i class="bi bi-people"></i>
                <span>{{ __('nav.directory') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isPeopleActive ? 'show' : '' }}" id="menuPeople">
                <div class="sidebar-submenu">
                    @if($fService->isUserFeatureEnabled($sbUser, 'people.directory'))
                        <a href="{{ route('people.index') }}" class="sidebar-sublink {{ request()->routeIs('people.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>{{ __('nav.people_list') }}</span>
                        </a>
                    @endif
                    @if($fService->isUserFeatureEnabled($sbUser, 'people.families'))
                        <a href="{{ route('families.index') }}" class="sidebar-sublink {{ request()->routeIs('families.*') ? 'active' : '' }}">
                            <i class="bi bi-house-heart"></i>
                            <span>{{ __('nav.families') }}</span>
                        </a>
                    @endif
                    @if($fService->isUserFeatureEnabled($sbUser, 'people.committees'))
                        <a href="{{ route('committees.index') }}" class="sidebar-sublink {{ request()->routeIs('committees.*') ? 'active' : '' }}">
                            <i class="bi bi-award"></i>
                            <span>{{ __('nav.committee') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Module 2: Puja & Events -->
        @if($sbUser->hasPermission('view_events') && $fService->isUserFeatureEnabled($sbUser, 'events') && ($fService->isUserFeatureEnabled($sbUser, 'events.dashboard') || $fService->isUserFeatureEnabled($sbUser, 'events.list') || $fService->isUserFeatureEnabled($sbUser, 'events.categories')))
            <div class="sidebar-heading">{{ __('nav.events_puja') }}</div>
            @if($fService->isUserFeatureEnabled($sbUser, 'events.dashboard'))
                <a href="{{ route('events.dashboard') }}" class="sidebar-link {{ request()->routeIs('events.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer"></i>
                    <span>{{ __('events.dashboard') }}</span>
                </a>
            @endif
            @if($fService->isUserFeatureEnabled($sbUser, 'events.list') || $fService->isUserFeatureEnabled($sbUser, 'events.categories'))
                @php
                    $isEventsActive = request()->routeIs('events.index') || request()->routeIs('events.show') || request()->routeIs('events.create') || request()->routeIs('events.edit') || request()->routeIs('events.categories.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isEventsActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuEvents"
                   role="button"
                   aria-expanded="{{ $isEventsActive ? 'true' : 'false' }}"
                   aria-controls="menuEvents">
                    <i class="bi bi-calendar-event"></i>
                    <span>{{ __('nav.events_management') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isEventsActive ? 'show' : '' }}" id="menuEvents">
                    <div class="sidebar-submenu">
                        @if($fService->isUserFeatureEnabled($sbUser, 'events.list'))
                            <a href="{{ route('events.index') }}" class="sidebar-sublink {{ request()->routeIs('events.index') || request()->routeIs('events.show') || request()->routeIs('events.edit') ? 'active' : '' }}">
                                <i class="bi bi-calendar4-week"></i>
                                <span>{{ __('nav.all_events') }}</span>
                            </a>
                            @if($sbUser->hasPermission('manage_events'))
                                <a href="{{ route('events.create') }}" class="sidebar-sublink {{ request()->routeIs('events.create') ? 'active' : '' }}">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>{{ __('nav.create_event') }}</span>
                                </a>
                            @endif
                        @endif
                        @if($fService->isUserFeatureEnabled($sbUser, 'events.categories'))
                            <a href="{{ route('events.categories.index') }}" class="sidebar-sublink {{ request()->routeIs('events.categories.*') ? 'active' : '' }}">
                                <i class="bi bi-tags"></i>
                                <span>{{ __('nav.event_categories') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        @endif

        <!-- Module 3: Collections & Pledges -->
        @if($sbUser->hasAnyPermission(['view_collections', 'view_pledges', 'view_committee_contributions', 'view_receipts', 'view_collection_reports']) && $fService->isUserFeatureEnabled($sbUser, 'collections') && \App\Services\PortalFeatureService::allowsAny(['collections.dashboard', 'collections.payments', 'collections.pledges', 'collections.committee_contributions', 'collections.receipts', 'collections.reports'], $sbUser))
            <div class="sidebar-heading">{{ __('donations.collections_management') }}</div>
            @if($sbUser->hasPermission('view_collections'))
                @if($fService->isUserFeatureEnabled($sbUser, 'collections.dashboard'))
                    <a href="{{ route('collections.dashboard') }}" class="sidebar-link {{ request()->routeIs('collections.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>{{ __('donations.dashboard') }}</span>
                    </a>
                @endif

                @if($fService->isUserFeatureEnabled($sbUser, 'collections.payments'))
                    @php
                        $isPaymentsActive = request()->routeIs('collections.index') || request()->routeIs('collections.show') || request()->routeIs('collections.create');
                    @endphp
                    <a class="sidebar-link sidebar-parent {{ $isPaymentsActive ? 'active-parent' : '' }}"
                       data-bs-toggle="collapse"
                       href="#menuCollections"
                       role="button"
                       aria-expanded="{{ $isPaymentsActive ? 'true' : 'false' }}"
                       aria-controls="menuCollections">
                        <i class="bi bi-cash-coin"></i>
                        <span>{{ __('nav.payments_collections') }}</span>
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </a>
                    <div class="collapse {{ $isPaymentsActive ? 'show' : '' }}" id="menuCollections">
                        <div class="sidebar-submenu">
                            <a href="{{ route('collections.index') }}" class="sidebar-sublink {{ request()->routeIs('collections.index') || request()->routeIs('collections.show') ? 'active' : '' }}">
                                <i class="bi bi-list-check"></i>
                                <span>{{ __('nav.payment_register') }}</span>
                            </a>
                            @if($sbUser->hasPermission('record_collections'))
                                <a href="{{ route('collections.create') }}" class="sidebar-sublink {{ request()->routeIs('collections.create') ? 'active' : '' }}">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>{{ __('nav.record_payment') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            @endif

            @if($sbUser->hasPermission('view_pledges') && $fService->isUserFeatureEnabled($sbUser, 'collections.pledges'))
                @php
                    $isPledgesActive = request()->routeIs('pledges.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isPledgesActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuPledges"
                   role="button"
                   aria-expanded="{{ $isPledgesActive ? 'true' : 'false' }}"
                   aria-controls="menuPledges">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>{{ __('nav.pledges_management') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isPledgesActive ? 'show' : '' }}" id="menuPledges">
                    <div class="sidebar-submenu">
                        <a href="{{ route('pledges.index') }}" class="sidebar-sublink {{ request()->routeIs('pledges.index') || request()->routeIs('pledges.show') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span>{{ __('nav.pledge_register') }}</span>
                        </a>
                        @if($sbUser->hasPermission('manage_pledges'))
                            <a href="{{ route('pledges.create') }}" class="sidebar-sublink {{ request()->routeIs('pledges.create') ? 'active' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span>{{ __('nav.create_pledge') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            @if($sbUser->hasPermission('view_committee_contributions') && $fService->isUserFeatureEnabled($sbUser, 'collections.committee_contributions'))
                <a href="{{ route('contributions.index') }}" class="sidebar-link {{ request()->routeIs('contributions.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span>{{ __('donations.committee_contributions') }}</span>
                </a>
            @endif

            @if($sbUser->hasPermission('view_receipts') && $fService->isUserFeatureEnabled($sbUser, 'collections.receipts'))
                <a href="{{ route('receipts.index') }}" class="sidebar-link {{ request()->routeIs('receipts.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>{{ __('donations.receipts') }}</span>
                </a>
            @endif

            @if($sbUser->hasPermission('view_collection_reports') && $fService->isUserFeatureEnabled($sbUser, 'collections.reports'))
                <a href="{{ route('collections.reports.index') }}" class="sidebar-link {{ request()->routeIs('collections.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>{{ __('donations.reports') }}</span>
                </a>
            @endif
        @endif

        <!-- Module 4: Finance & Accounting -->
        @if($sbUser->hasAnyPermission(['view_finance_dashboard', 'view_accounts', 'view_journals', 'view_expenses', 'view_income', 'view_transfers', 'view_financial_reports', 'manage_opening_balances']) && $fService->isUserFeatureEnabled($sbUser, 'finance') && \App\Services\PortalFeatureService::allowsAny(['finance.dashboard', 'finance.accounts', 'finance.income_expense_reports', 'finance.misc_income', 'finance.expenses', 'finance.transfers', 'finance.journals', 'finance.opening_balances', 'finance.statements'], $sbUser))
            <div class="sidebar-heading">{{ __('finance.finance_and_accounting') }}</div>

            @if($sbUser->hasPermission('view_finance_dashboard') && $fService->isUserFeatureEnabled($sbUser, 'finance.dashboard'))
                <a href="{{ route('finance.dashboard') }}" class="sidebar-link {{ request()->routeIs('finance.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>{{ __('finance.finance_dashboard') }}</span>
                </a>
            @endif

            @if($sbUser->hasPermission('view_accounts') && $fService->isUserFeatureEnabled($sbUser, 'finance.accounts'))
                <a href="{{ route('finance.accounts.index') }}" class="sidebar-link {{ request()->routeIs('finance.accounts.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i>
                    <span>{{ __('finance.chart_of_accounts') }}</span>
                </a>
            @endif

            {{-- Income & Expense Reports + Misc Income --}}
            @if($sbUser->hasAnyPermission(['view_financial_reports', 'view_income']) && ($fService->isUserFeatureEnabled($sbUser, 'finance.income_expense_reports') || $fService->isUserFeatureEnabled($sbUser, 'finance.misc_income')))
                @php
                    $isIncomeReportActive = request()->routeIs('finance.reports.income', 'finance.reports.income.details');
                    $isExpenseReportActive = request()->routeIs('finance.reports.expenses', 'finance.reports.expenses.details');
                    $isIncomeExpenseActive = $isIncomeReportActive || $isExpenseReportActive || request()->routeIs('finance.income.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isIncomeExpenseActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuFinanceIncomeExpense"
                   role="button"
                   aria-expanded="{{ $isIncomeExpenseActive ? 'true' : 'false' }}"
                   aria-controls="menuFinanceIncomeExpense">
                    <i class="bi bi-wallet2"></i>
                    <span>{{ __('nav.income_and_expense') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isIncomeExpenseActive ? 'show' : '' }}" id="menuFinanceIncomeExpense">
                    <div class="sidebar-submenu">
                        @if($sbUser->hasPermission('view_financial_reports') && $fService->isUserFeatureEnabled($sbUser, 'finance.income_expense_reports'))
                            <a href="{{ route('finance.reports.income') }}" class="sidebar-sublink {{ $isIncomeReportActive ? 'active' : '' }}">
                                <i class="bi bi-graph-up-arrow"></i>
                                <span>{{ __('finance.income_report') }}</span>
                            </a>
                            <a href="{{ route('finance.reports.expenses') }}" class="sidebar-sublink {{ $isExpenseReportActive ? 'active' : '' }}">
                                <i class="bi bi-graph-down-arrow"></i>
                                <span>{{ __('finance.expense_report') }}</span>
                            </a>
                        @endif
                        @if($sbUser->hasPermission('view_income') && $fService->isUserFeatureEnabled($sbUser, 'finance.misc_income'))
                            <a href="{{ route('finance.income.index') }}" class="sidebar-sublink {{ request()->routeIs('finance.income.*') ? 'active' : '' }}">
                                <i class="bi bi-cash-coin"></i>
                                <span>{{ __('finance.misc_income') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Expenses: List & Create --}}
            @if($sbUser->hasAnyPermission(['view_expenses', 'record_expenses']) && $fService->isUserFeatureEnabled($sbUser, 'finance.expenses'))
                @php
                    $isExpensesActive = request()->routeIs('finance.expenses.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isExpensesActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuFinanceExpenses"
                   role="button"
                   aria-expanded="{{ $isExpensesActive ? 'true' : 'false' }}"
                   aria-controls="menuFinanceExpenses">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>{{ __('nav.expenses_management') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isExpensesActive ? 'show' : '' }}" id="menuFinanceExpenses">
                    <div class="sidebar-submenu">
                        @if($sbUser->hasPermission('view_expenses'))
                            <a href="{{ route('finance.expenses.index') }}" class="sidebar-sublink {{ request()->routeIs('finance.expenses.index') || request()->routeIs('finance.expenses.show') || request()->routeIs('finance.expenses.edit') ? 'active' : '' }}">
                                <i class="bi bi-list-ul"></i>
                                <span>{{ __('nav.expense_list') }}</span>
                            </a>
                        @endif
                        @if($sbUser->hasPermission('record_expenses'))
                            <a href="{{ route('finance.expenses.create') }}" class="sidebar-sublink {{ request()->routeIs('finance.expenses.create') ? 'active' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span>{{ __('nav.record_expense') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Transfers: List & Create --}}
            @if($sbUser->hasAnyPermission(['view_transfers', 'manage_transfers']) && $fService->isUserFeatureEnabled($sbUser, 'finance.transfers'))
                @php
                    $isTransfersActive = request()->routeIs('finance.transfers.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isTransfersActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuFinanceTransfers"
                   role="button"
                   aria-expanded="{{ $isTransfersActive ? 'true' : 'false' }}"
                   aria-controls="menuFinanceTransfers">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>{{ __('nav.transfers_management') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isTransfersActive ? 'show' : '' }}" id="menuFinanceTransfers">
                    <div class="sidebar-submenu">
                        @if($sbUser->hasPermission('view_transfers'))
                            <a href="{{ route('finance.transfers.index') }}" class="sidebar-sublink {{ request()->routeIs('finance.transfers.index') ? 'active' : '' }}">
                                <i class="bi bi-list-ul"></i>
                                <span>{{ __('nav.transfer_list') }}</span>
                            </a>
                        @endif
                        @if($sbUser->hasPermission('manage_transfers'))
                            <a href="{{ route('finance.transfers.create') }}" class="sidebar-sublink {{ request()->routeIs('finance.transfers.create') ? 'active' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span>{{ __('nav.new_transfer') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Journals & Ledgers --}}
            @if($sbUser->hasAnyPermission(['view_journals', 'manage_opening_balances']) && ($fService->isUserFeatureEnabled($sbUser, 'finance.journals') || $fService->isUserFeatureEnabled($sbUser, 'finance.opening_balances')))
                @php
                    $isJournalsActive = request()->routeIs('finance.journals.*') || request()->routeIs('finance.opening-balances.*');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isJournalsActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuFinanceJournals"
                   role="button"
                   aria-expanded="{{ $isJournalsActive ? 'true' : 'false' }}"
                   aria-controls="menuFinanceJournals">
                    <i class="bi bi-journal-text"></i>
                    <span>{{ __('nav.journals_ledgers') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isJournalsActive ? 'show' : '' }}" id="menuFinanceJournals">
                    <div class="sidebar-submenu">
                        @if($sbUser->hasPermission('view_journals') && $fService->isUserFeatureEnabled($sbUser, 'finance.journals'))
                            <a href="{{ route('finance.journals.index') }}" class="sidebar-sublink {{ request()->routeIs('finance.journals.*') ? 'active' : '' }}">
                                <i class="bi bi-journal-check"></i>
                                <span>{{ __('nav.journal_entries') }}</span>
                            </a>
                        @endif
                        @if($sbUser->hasPermission('manage_opening_balances') && $fService->isUserFeatureEnabled($sbUser, 'finance.opening_balances'))
                            <a href="{{ route('finance.opening-balances.index') }}" class="sidebar-sublink {{ request()->routeIs('finance.opening-balances.*') ? 'active' : '' }}">
                                <i class="bi bi-safe"></i>
                                <span>{{ __('nav.opening_balances') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Financial Statements / Reports --}}
            @if($sbUser->hasPermission('view_financial_reports') && $fService->isUserFeatureEnabled($sbUser, 'finance.statements'))
                @php
                    $isFinancialReportsActive = request()->routeIs('finance.reports.*') && !request()->routeIs('finance.reports.income', 'finance.reports.income.details', 'finance.reports.expenses', 'finance.reports.expenses.details');
                @endphp
                <a class="sidebar-link sidebar-parent {{ $isFinancialReportsActive ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuFinancialReports"
                   role="button"
                   aria-expanded="{{ $isFinancialReportsActive ? 'true' : 'false' }}"
                   aria-controls="menuFinancialReports">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    <span>{{ __('nav.financial_statements') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isFinancialReportsActive ? 'show' : '' }}" id="menuFinancialReports">
                    <div class="sidebar-submenu">
                        <a href="{{ route('finance.reports.trial-balance') }}" class="sidebar-sublink {{ request()->routeIs('finance.reports.trial-balance') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-steps"></i>
                            <span>{{ __('nav.trial_balance') }}</span>
                        </a>
                        <a href="{{ route('finance.reports.general-ledger') }}" class="sidebar-sublink {{ request()->routeIs('finance.reports.general-ledger') ? 'active' : '' }}">
                            <i class="bi bi-book"></i>
                            <span>{{ __('nav.general_ledger') }}</span>
                        </a>
                        <a href="{{ route('finance.reports.cash-book') }}" class="sidebar-sublink {{ request()->routeIs('finance.reports.cash-book') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span>{{ __('nav.cash_book') }}</span>
                        </a>
                        <a href="{{ route('finance.reports.income-expense') }}" class="sidebar-sublink {{ request()->routeIs('finance.reports.income-expense') ? 'active' : '' }}">
                            <i class="bi bi-pie-chart"></i>
                            <span>{{ __('nav.income_expenditure') }}</span>
                        </a>
                    </div>
                </div>
            @endif
        @endif

        <!-- Module 5: Budget & Procurement (Phase 6) -->
        @if($sbUser->hasAnyPermission(['view_budgets', 'manage_budgets', 'view_vendors', 'manage_vendors', 'view_purchase_requests', 'manage_purchase_requests', 'view_purchase_orders', 'manage_purchase_orders', 'view_vendor_bills', 'manage_vendor_bills', 'view_vendor_payments', 'manage_vendor_payments', 'view_procurement_reports']) && $fService->isUserFeatureEnabled($sbUser, 'procurement') && \App\Services\PortalFeatureService::allowsAny(['procurement.budgets', 'procurement.vendors', 'procurement.requests', 'procurement.orders', 'procurement.bills', 'procurement.payments', 'procurement.reports'], $sbUser))
            <div class="sidebar-heading">{{ __('procurement.budget_and_procurement') }}</div>

            {{-- Budgets --}}
            @if($sbUser->hasAnyPermission(['view_budgets', 'manage_budgets']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.budgets'))
            @php
                $isBudgetsActive = request()->routeIs('procurement.budgets.*') || request()->routeIs('procurement.reports.budget-vs-actual');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isBudgetsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementBudgets"
               role="button"
               aria-expanded="{{ $isBudgetsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementBudgets">
                <i class="bi bi-calculator"></i>
                <span>{{ __('procurement.budgets') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isBudgetsActive ? 'show' : '' }}" id="menuProcurementBudgets">
                <div class="sidebar-submenu">
                    <a href="{{ Route::has('procurement.budgets.index') ? route('procurement.budgets.index') : '#budgetsList' }}" class="sidebar-sublink {{ request()->routeIs('procurement.budgets.index') ? 'active' : '' }}">
                        <i class="bi bi-list-columns-reverse"></i>
                        <span>{{ __('procurement.budget_list') }}</span>
                    </a>
                    @if($sbUser->hasPermission('manage_budgets'))
                    <a href="{{ Route::has('procurement.budgets.create') ? route('procurement.budgets.create') : '#budgetsCreate' }}" class="sidebar-sublink {{ request()->routeIs('procurement.budgets.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>{{ __('procurement.create_budget') }}</span>
                    </a>
                    @endif
                    <a href="{{ Route::has('procurement.reports.budget-vs-actual') ? route('procurement.reports.budget-vs-actual') : '#budgetVsActual' }}" class="sidebar-sublink {{ request()->routeIs('procurement.reports.budget-vs-actual') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i>
                        <span>{{ __('procurement.budget_vs_actual') }}</span>
                    </a>
                </div>
            </div>
            @endif

            {{-- Vendors --}}
            @if($sbUser->hasAnyPermission(['view_vendors', 'manage_vendors']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.vendors'))
            @php
                $isVendorsActive = request()->routeIs('procurement.vendors.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isVendorsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementVendors"
               role="button"
               aria-expanded="{{ $isVendorsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementVendors">
                <i class="bi bi-shop"></i>
                <span>{{ __('procurement.vendors') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isVendorsActive ? 'show' : '' }}" id="menuProcurementVendors">
                <div class="sidebar-submenu">
                    <a href="{{ Route::has('procurement.vendors.index') ? route('procurement.vendors.index') : '#vendorsList' }}" class="sidebar-sublink {{ request()->routeIs('procurement.vendors.index') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>{{ __('procurement.vendor_list') }}</span>
                    </a>
                    @if($sbUser->hasPermission('manage_vendors'))
                    <a href="{{ Route::has('procurement.vendors.create') ? route('procurement.vendors.create') : '#vendorsCreate' }}" class="sidebar-sublink {{ request()->routeIs('procurement.vendors.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>{{ __('procurement.add_vendor') }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Purchase Requests --}}
            @if($sbUser->hasAnyPermission(['view_purchase_requests', 'manage_purchase_requests']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.requests'))
            @php
                $isRequestsActive = request()->routeIs('procurement.requests.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isRequestsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementRequests"
               role="button"
               aria-expanded="{{ $isRequestsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementRequests">
                <i class="bi bi-clipboard-check"></i>
                <span>{{ __('procurement.purchase_requests') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isRequestsActive ? 'show' : '' }}" id="menuProcurementRequests">
                <div class="sidebar-submenu">
                    <a href="{{ Route::has('procurement.requests.index') ? route('procurement.requests.index') : '#requestsList' }}" class="sidebar-sublink {{ request()->routeIs('procurement.requests.index') ? 'active' : '' }}">
                        <i class="bi bi-card-checklist"></i>
                        <span>{{ __('procurement.request_list') }}</span>
                    </a>
                    @if($sbUser->hasPermission('manage_purchase_requests'))
                    <a href="{{ Route::has('procurement.requests.create') ? route('procurement.requests.create') : '#requestsCreate' }}" class="sidebar-sublink {{ request()->routeIs('procurement.requests.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>{{ __('procurement.create_request') }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Purchase Orders --}}
            @if($sbUser->hasAnyPermission(['view_purchase_orders', 'manage_purchase_orders']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.orders'))
            @php
                $isOrdersActive = request()->routeIs('procurement.orders.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isOrdersActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementOrders"
               role="button"
               aria-expanded="{{ $isOrdersActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementOrders">
                <i class="bi bi-box-seam"></i>
                <span>{{ __('procurement.purchase_orders') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isOrdersActive ? 'show' : '' }}" id="menuProcurementOrders">
                <div class="sidebar-submenu">
                    <a href="{{ Route::has('procurement.orders.index') ? route('procurement.orders.index') : '#ordersList' }}" class="sidebar-sublink {{ request()->routeIs('procurement.orders.index') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i>
                        <span>{{ __('procurement.order_list') }}</span>
                    </a>
                </div>
            </div>
            @endif

            {{-- Vendor Bills --}}
            @if($sbUser->hasAnyPermission(['view_vendor_bills', 'manage_vendor_bills']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.bills'))
            @php
                $isBillsActive = request()->routeIs('procurement.bills.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isBillsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementBills"
               role="button"
               aria-expanded="{{ $isBillsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementBills">
                <i class="bi bi-receipt"></i>
                <span>{{ __('procurement.vendor_bills') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isBillsActive ? 'show' : '' }}" id="menuProcurementBills">
                <div class="sidebar-submenu">
                    <a href="{{ route('procurement.bills.index') }}" class="sidebar-sublink {{ request()->routeIs('procurement.bills.index') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-ruled"></i>
                        <span>{{ __('procurement.bill_list') }}</span>
                    </a>
                    @if($sbUser->hasPermission('manage_vendor_bills'))
                    <a href="{{ route('procurement.bills.create') }}" class="sidebar-sublink {{ request()->routeIs('procurement.bills.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>{{ __('procurement.create_bill') }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Vendor Payments --}}
            @if($sbUser->hasAnyPermission(['view_vendor_payments', 'manage_vendor_payments']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.payments'))
            @php
                $isPaymentsActive = request()->routeIs('procurement.payments.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isPaymentsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementPayments"
               role="button"
               aria-expanded="{{ $isPaymentsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementPayments">
                <i class="bi bi-cash-stack"></i>
                <span>{{ __('procurement.vendor_payments') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isPaymentsActive ? 'show' : '' }}" id="menuProcurementPayments">
                <div class="sidebar-submenu">
                    <a href="{{ route('procurement.payments.index') }}" class="sidebar-sublink {{ request()->routeIs('procurement.payments.index') ? 'active' : '' }}">
                        <i class="bi bi-list-check"></i>
                        <span>{{ __('procurement.payment_list') }}</span>
                    </a>
                    @if($sbUser->hasPermission('manage_vendor_payments'))
                    <a href="{{ route('procurement.payments.create') }}" class="sidebar-sublink {{ request()->routeIs('procurement.payments.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i>
                        <span>{{ __('procurement.record_payment') }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Procurement Reports --}}
            @if($sbUser->hasAnyPermission(['view_procurement_reports', 'view_purchase_requisition_reports', 'view_purchase_order_reports', 'view_outstanding_vendor_bill_reports']) && $fService->isUserFeatureEnabled($sbUser, 'procurement.reports'))
            @php
                $isProcurementReportsActive = request()->routeIs('procurement.reports.*') && ! request()->routeIs('procurement.reports.budget-vs-actual');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isProcurementReportsActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuProcurementReports"
               role="button"
               aria-expanded="{{ $isProcurementReportsActive ? 'true' : 'false' }}"
               aria-controls="menuProcurementReports">
                <i class="bi bi-bar-chart-line"></i>
                <span>{{ __('procurement.procurement_reports') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isProcurementReportsActive ? 'show' : '' }}" id="menuProcurementReports">
                <div class="sidebar-submenu">
                    @if($sbUser->hasAnyPermission(['view_procurement_reports', 'view_purchase_requisition_reports']))
                    <a href="{{ route('procurement.reports.requests') }}" class="sidebar-sublink {{ request()->routeIs('procurement.reports.requests*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>{{ __('procurement.purchase_request_report') }}</span>
                    </a>
                    @endif
                    @if($sbUser->hasAnyPermission(['view_procurement_reports', 'view_purchase_order_reports']))
                    <a href="{{ route('procurement.reports.orders') }}" class="sidebar-sublink {{ request()->routeIs('procurement.reports.orders*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>{{ __('procurement.purchase_order_report') }}</span>
                    </a>
                    @endif
                    @if($sbUser->hasAnyPermission(['view_procurement_reports', 'view_outstanding_vendor_bill_reports']))
                    <a href="{{ route('procurement.reports.outstanding-bills') }}" class="sidebar-sublink {{ request()->routeIs('procurement.reports.outstanding-bills*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-x"></i>
                        <span>{{ __('procurement.vendor_outstanding_report') }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif
        @endif

        <!-- Public Transparency & Payment Portal (Admin Modules) -->
        @if($sbUser->hasAnyPermission(['view_public_events', 'view_event_documents', 'view_receiver_accounts', 'view_public_payments', 'view_complaints']) && $fService->isUserFeatureEnabled($sbUser, 'public_portal') && \App\Services\PortalFeatureService::allowsAny(['public_portal.events', 'public_portal.documents', 'public_portal.receivers', 'public_portal.payments', 'public_portal.complaints'], $sbUser))
            <div class="sidebar-heading">{{ __('nav.public_portal') }}</div>
            @php
                $isPortalActive = request()->routeIs('portal.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isPortalActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuPublicPortal"
               role="button"
               aria-expanded="{{ $isPortalActive ? 'true' : 'false' }}"
               aria-controls="menuPublicPortal">
                <i class="bi bi-globe"></i>
                <span>{{ __('nav.public_portal') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isPortalActive ? 'show' : '' }}" id="menuPublicPortal">
                <div class="sidebar-submenu">
                    @if($sbUser->hasPermission('view_public_events') && $fService->isUserFeatureEnabled($sbUser, 'public_portal.events'))
                        <a href="{{ route('portal.events.index') }}" class="sidebar-sublink {{ request()->routeIs('portal.events.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>{{ __('nav.portal_events') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_event_documents') && $fService->isUserFeatureEnabled($sbUser, 'public_portal.documents'))
                        <a href="{{ route('portal.documents.index') }}" class="sidebar-sublink {{ request()->routeIs('portal.documents.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>{{ __('nav.portal_documents') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_receiver_accounts') && $fService->isUserFeatureEnabled($sbUser, 'public_portal.receivers'))
                        <a href="{{ route('portal.receivers.index') }}" class="sidebar-sublink {{ request()->routeIs('portal.receivers.*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>{{ __('nav.portal_receivers') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_public_payments') && $fService->isUserFeatureEnabled($sbUser, 'public_portal.payments'))
                        <a href="{{ route('portal.payments.index') }}" class="sidebar-sublink {{ request()->routeIs('portal.payments.*') ? 'active' : '' }}">
                            <i class="bi bi-credit-card-2-front"></i>
                            <span>{{ __('nav.portal_payments') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_complaints') && $fService->isUserFeatureEnabled($sbUser, 'public_portal.complaints'))
                        <a href="{{ route('portal.complaints.index') }}" class="sidebar-sublink {{ request()->routeIs('portal.complaints.*') ? 'active' : '' }}">
                            <i class="bi bi-chat-left-dots"></i>
                            <span>{{ __('nav.portal_complaints') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif


        <!-- Module 7: Operations & Seva — Sevak & Volunteer Management -->
        @if($sbUser->hasAnyPermission(['view_sevaks_volunteers', 'view_duty_assignments', 'manage_duty_attendance', 'manage_service_categories', 'view_sevak_volunteer_reports']) && $fService->isUserFeatureEnabled($sbUser, 'volunteers') && \App\Services\PortalFeatureService::allowsAny(['volunteers.directory', 'volunteers.categories', 'volunteers.duties', 'volunteers.attendance', 'volunteers.reports'], $sbUser))
            <div class="sidebar-heading">{{ __('nav.operations') }}</div>
            @php
                $isVolunteersActive = request()->routeIs('volunteers.*');
            @endphp
            <a class="sidebar-link sidebar-parent {{ $isVolunteersActive ? 'active-parent' : '' }}"
               data-bs-toggle="collapse"
               href="#menuVolunteers"
               role="button"
               aria-expanded="{{ $isVolunteersActive ? 'true' : 'false' }}"
               aria-controls="menuVolunteers">
                <i class="bi bi-person-arms-up"></i>
                <span>{{ __('nav.sevak_volunteer_management') }}</span>
                <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
            </a>
            <div class="collapse {{ $isVolunteersActive ? 'show' : '' }}" id="menuVolunteers">
                <div class="sidebar-submenu">
                    @if($sbUser->hasPermission('view_sevaks_volunteers') && $fService->isUserFeatureEnabled($sbUser, 'volunteers.directory'))
                        <a href="{{ route('volunteers.dashboard') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>{{ __('nav.volunteer_dashboard') }}</span>
                        </a>
                        <a href="{{ route('volunteers.index') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.index') || request()->routeIs('volunteers.show') || request()->routeIs('volunteers.create') || request()->routeIs('volunteers.edit') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>{{ __('nav.volunteer_directory') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('manage_service_categories') && $fService->isUserFeatureEnabled($sbUser, 'volunteers.categories'))
                        <a href="{{ route('volunteers.categories.index') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>{{ __('nav.service_categories_nav') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_duty_assignments') && $fService->isUserFeatureEnabled($sbUser, 'volunteers.duties'))
                        <a href="{{ route('volunteers.duties.index') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.duties.index') || request()->routeIs('volunteers.duties.show') || request()->routeIs('volunteers.duties.create') || request()->routeIs('volunteers.duties.edit') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-check"></i>
                            <span>{{ __('nav.duty_assignments_nav') }}</span>
                        </a>
                        <a href="{{ route('volunteers.duties.schedule') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.duties.schedule') ? 'active' : '' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>{{ __('nav.duty_schedule_nav') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('manage_duty_attendance') && $fService->isUserFeatureEnabled($sbUser, 'volunteers.attendance'))
                        <a href="{{ route('volunteers.attendance.index') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.attendance.*') ? 'active' : '' }}">
                            <i class="bi bi-card-checklist"></i>
                            <span>{{ __('nav.duty_attendance_nav') }}</span>
                        </a>
                    @endif
                    @if($sbUser->hasPermission('view_sevak_volunteer_reports') && $fService->isUserFeatureEnabled($sbUser, 'volunteers.reports'))
                        <a href="{{ route('volunteers.reports.summary') }}" class="sidebar-sublink {{ request()->routeIs('volunteers.reports.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>{{ __('nav.volunteer_reports_nav') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- System Administration (Super Admin only) -->
        @if($sbUser->hasRole('super_admin') && $fService->isUserFeatureEnabled($sbUser, 'audit_logs'))
            <div class="sidebar-heading">{{ __('nav.administration') }}</div>
            <a href="{{ route('admin.audit-logs') }}" class="sidebar-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i>
                <span>{{ __('nav.audit_logs') }}</span>
            </a>
        @endif

        <!-- User Profile -->
        <div class="sidebar-heading">{{ __('nav.my_profile') }}</div>
        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>{{ __('nav.my_profile') }}</span>
        </a>
    </div>

    <!-- Logged-in User Profile Card & Dropdown Footer -->
    @auth
        @php
            $authUser = Auth::user();
            $personProfile = $authUser->person;
            $userPhoto = $authUser->photo_url ?? $personProfile?->photo_url;
            $userInitials = $authUser->initials;
            $profileRoute = ($authUser->hasRole('devotee') && !$authUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer'])) 
                ? route('devotee.profile') 
                : route('profile.edit');
            $passwordRoute = ($authUser->hasRole('devotee') && !$authUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer'])) 
                ? (route('devotee.profile') . '#password') 
                : (route('profile.edit') . '#passwordSection');
        @endphp

        <div class="sidebar-footer">
            <div class="dropup w-100 position-relative">
                <button class="sidebar-profile-card w-100 d-flex align-items-center bg-transparent border-0 text-start"
                        type="button"
                        id="sidebarProfileDropdownBtn"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="true"
                        aria-expanded="false"
                        title="{{ $authUser->name }}">
                    
                    <!-- Avatar -->
                    <div class="sidebar-profile-avatar flex-shrink-0">
                        @if(!empty($userPhoto))
                            <img src="{{ $userPhoto }}" 
                                 alt="{{ $authUser->name }}" 
                                 class="sidebar-avatar-img w-100 h-100 object-fit-cover rounded-circle"
                                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">
                            <span class="sidebar-profile-initials d-none w-100 h-100 d-flex align-items-center justify-content-center text-white fw-bold">
                                {{ $userInitials }}
                            </span>
                        @else
                            <span class="sidebar-profile-initials w-100 h-100 d-flex align-items-center justify-content-center text-white fw-bold">
                                {{ $userInitials }}
                            </span>
                        @endif
                    </div>

                    <!-- User Name & Role (Two Lines) -->
                    <div class="sidebar-profile-info">
                        <div class="sidebar-profile-name" title="{{ $authUser->name }}">
                            {{ $authUser->name }}
                        </div>
                        <div class="sidebar-profile-role" title="{{ $authUser->primary_role_title }}">
                            {{ $authUser->primary_role_title }}
                        </div>
                    </div>

                    <!-- Dropdown Toggle Indicator -->
                    <i class="bi bi-chevron-up sidebar-profile-toggle ms-auto"></i>
                </button>

                <!-- Dropup Menu -->
                <ul class="dropdown-menu sidebar-profile-dropdown dropdown-menu-dark" 
                    aria-labelledby="sidebarProfileDropdownBtn">
                    
                    <!-- Menu Header (User Summary) -->
                    <li class="px-3 py-2 border-bottom border-secondary border-opacity-25 mb-1">
                        <div class="fw-bold text-white text-truncate" style="font-size: 0.875rem;">
                            {{ $authUser->name }}
                        </div>
                        <div class="text-muted small text-truncate" style="font-size: 0.75rem;">
                            {{ $authUser->email }}
                        </div>
                        <div class="mt-1">
                            <span class="badge rounded-pill" style="background-color: rgba(207, 164, 59, 0.2); color: #fef08a; font-size: 0.68rem; border: 1px solid rgba(207, 164, 59, 0.3);">
                                {{ $authUser->primary_role_title }}
                            </span>
                        </div>
                    </li>

                    <!-- 1. My Profile -->
                    <li>
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ $profileRoute }}">
                            <i class="bi bi-person-gear text-primary"></i>
                            <span>{{ __('nav.my_profile') }}</span>
                        </a>
                    </li>

                    <!-- 2. Change Password -->
                    <li>
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ $passwordRoute }}">
                            <i class="bi bi-shield-lock" style="color: var(--brand-secondary);"></i>
                            <span>{{ __('nav.change_password') }}</span>
                        </a>
                    </li>

                    <li><hr class="dropdown-divider border-secondary border-opacity-25 my-1"></li>

                    <!-- 3. Logout (POST with CSRF) -->
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="sidebarFooterLogoutForm" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2 w-100 border-0 bg-transparent text-start">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>{{ __('nav.logout') }}</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    @endauth
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
