<?php

use App\Http\Controllers\Admin\DevoteeCredentialController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CollectionDashboardController;
use App\Http\Controllers\CollectionPaymentController;
use App\Http\Controllers\CollectionReportController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Devotee\DevoteeDashboardController;
use App\Http\Controllers\Devotee\DevoteePaymentController;
use App\Http\Controllers\Devotee\DevoteeProfileController;
use App\Http\Controllers\EventCategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventDashboardController;
use App\Http\Controllers\EventSettlementController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\Finance\ExpenseController;
use App\Http\Controllers\Finance\FinancialAccountController;
use App\Http\Controllers\Finance\FinancialDashboardController;
use App\Http\Controllers\Finance\FinancialReportController;
use App\Http\Controllers\Finance\FundTransferController;
use App\Http\Controllers\Finance\JournalEntryController;
use App\Http\Controllers\Finance\ManualIncomeController;
use App\Http\Controllers\Finance\OpeningBalanceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MonthlyContributionController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\PledgeController;
use App\Http\Controllers\Procurement\BudgetController;
use App\Http\Controllers\Procurement\BudgetReportController;
use App\Http\Controllers\Procurement\ProcurementReportController;
use App\Http\Controllers\Procurement\PurchaseOrderController;
use App\Http\Controllers\Procurement\PurchaseRequestController;
use App\Http\Controllers\Procurement\VendorBillController;
use App\Http\Controllers\Procurement\VendorController;
use App\Http\Controllers\Procurement\VendorPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PaymentSubmissionController;
use App\Http\Controllers\Public\PreviousEventArchiveController;
use App\Http\Controllers\Public\PublicComplaintController;
use App\Http\Controllers\PublicPortal\ComplaintController;
use App\Http\Controllers\PublicPortal\EventDocumentController;
use App\Http\Controllers\PublicPortal\PublicEventController;
use App\Http\Controllers\PublicPortal\PublicPaymentController;
use App\Http\Controllers\PublicPortal\ReceiverAccountController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\SystemAdmin\AuthController as SystemAdminAuthController;
use App\Http\Controllers\SystemAdmin\DashboardController as SystemAdminDashboardController;
use App\Http\Controllers\SystemAdmin\ForgotPasswordController as SystemAdminForgotPasswordController;
use App\Http\Controllers\SystemAdmin\PermissionController as SystemAdminPermissionController;
use App\Http\Controllers\SystemAdmin\PortalFeatureController as SystemAdminPortalFeatureController;
use App\Http\Controllers\SystemAdmin\PortalPermissionController as SystemAdminPortalPermissionController;
use App\Http\Controllers\SystemAdmin\ProfileController as SystemAdminProfileController;
use App\Http\Controllers\SystemAdmin\ResetPasswordController as SystemAdminResetPasswordController;
use App\Http\Controllers\SystemAdmin\SoftwareSettingController as SystemAdminSoftwareSettingController;
use App\Http\Controllers\Volunteers\DutyAssignmentController;
use App\Http\Controllers\Volunteers\DutyAttendanceController;
use App\Http\Controllers\Volunteers\ServiceCategoryController;
use App\Http\Controllers\Volunteers\VolunteerDashboardController;
use App\Http\Controllers\Volunteers\VolunteerProfileController;
use App\Http\Controllers\Volunteers\VolunteerReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [App\Http\Controllers\Public\EventController::class, 'index'])->name('public.events.index');
Route::get('/events/{slug}', [App\Http\Controllers\Public\EventController::class, 'show'])->name('public.events.show');
Route::get('/events/{slug}/search-donors', [App\Http\Controllers\Public\EventController::class, 'searchDonors'])->name('public.events.donors.search');
Route::get('/events/{slug}/donor-details/{code}', [App\Http\Controllers\Public\EventController::class, 'donorDetails'])->name('public.events.donor_details');
Route::post('/events/{slug}/complaint', [App\Http\Controllers\Public\EventController::class, 'storeComplaint'])->name('public.events.complaint.store');

// Increment 4 & 6: Public Payment Submission & Devotee Payment History & Details
Route::get('/events/{slug}/pay', [PaymentSubmissionController::class, 'create'])->name('public.events.pay');
Route::post('/events/{slug}/pay', [PaymentSubmissionController::class, 'store'])->name('public.events.pay.submit');
Route::get('/my-contributions', [PaymentSubmissionController::class, 'history'])->name('public.payments.history');
Route::get('/my-contributions/receipt/{receiptNumber}', [PaymentSubmissionController::class, 'receipt'])->name('public.payments.receipt');
Route::get('/my-contributions/receipt/{receiptNumber}/download', [PaymentSubmissionController::class, 'downloadReceipt'])->name('public.payments.receipt.download');
Route::get('/my-contributions/{paymentCode}', [PaymentSubmissionController::class, 'show'])->name('public.payments.show');
Route::get('/my-contributions/{paymentCode}/proof', [PaymentSubmissionController::class, 'downloadProof'])->name('public.payments.proof');
Route::get('/portal/receiver-accounts/by-method', [PaymentSubmissionController::class, 'getAccountsByMethod'])->name('public.receivers.by_method');

// Increment 6: Authenticated Donor Complaint Management
Route::get('/my-complaints', [PublicComplaintController::class, 'index'])->name('public.complaints.index');
Route::get('/my-complaints/create', [PublicComplaintController::class, 'create'])->name('public.complaints.create');
Route::post('/my-complaints', [PublicComplaintController::class, 'store'])->name('public.complaints.store');
Route::get('/my-complaints/{reference}', [PublicComplaintController::class, 'show'])->name('public.complaints.show');
Route::get('/my-complaints/{reference}/attachment', [PublicComplaintController::class, 'downloadAttachment'])->name('public.complaints.attachment');

// Increment 7: Public Previous Events & Financial Reports
Route::get('/previous-events', [PreviousEventArchiveController::class, 'index'])->name('public.previous-events.index');
Route::get('/previous-events/{slug}', [PreviousEventArchiveController::class, 'show'])->name('public.previous-events.show');
Route::get('/previous-events/{slug}/documents/{uuid}/preview', [PreviousEventArchiveController::class, 'previewDocument'])->name('public.previous-events.document.preview');
Route::get('/previous-events/{slug}/documents/{uuid}/download', [PreviousEventArchiveController::class, 'downloadDocument'])->name('public.previous-events.document.download');
Route::get('/event-accounts', fn () => redirect()->route('public.previous-events.index'))->name('public.event-accounts.redirect');

// Language switcher (available to guests and authenticated users)
Route::get('/lang/{locale}', [LanguageController::class, 'switchLocale'])->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    /*
    |--------------------------------------------------------------------------
    | Phase 2: People, Family & Committee Management Routes
    |--------------------------------------------------------------------------
    */
    // People Management
    Route::get('/people/search', [PersonController::class, 'search'])->name('people.search');
    Route::get('/people', [PersonController::class, 'index'])->name('people.index');
    Route::get('/people/create', [PersonController::class, 'create'])->name('people.create');
    Route::post('/people', [PersonController::class, 'store'])->name('people.store');
    Route::post('/people/check-duplicates', [PersonController::class, 'checkDuplicates'])->name('people.check-duplicates');
    Route::get('/people/{person}', [PersonController::class, 'show'])->name('people.show');
    Route::get('/people/{person}/edit', [PersonController::class, 'edit'])->name('people.edit');
    Route::put('/people/{person}', [PersonController::class, 'update'])->name('people.update');
    Route::post('/people/{person}/toggle-status', [PersonController::class, 'toggleStatus'])->name('people.toggle-status');

    // Increment 8: Devotee Credentials & Password Management (Admin)
    Route::prefix('admin/people/{person}/credentials')->name('people.credentials.')->group(function () {
        Route::post('/reveal', [DevoteeCredentialController::class, 'reveal'])->name('reveal');
        Route::post('/reset', [DevoteeCredentialController::class, 'reset'])->name('reset');
        Route::post('/provision', [DevoteeCredentialController::class, 'provision'])->name('provision');
    });

    /*
    |--------------------------------------------------------------------------
    | Increment 8: Devotee Self-Service Portal Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('devotee.linked')->prefix('devotee')->name('devotee.')->group(function () {
        Route::get('/dashboard', [DevoteeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/payments', [DevoteePaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{paymentCode}/details', [DevoteePaymentController::class, 'details'])->name('payments.details');
        Route::get('/profile', [DevoteeProfileController::class, 'edit'])->name('profile');
        Route::post('/profile/otp', [DevoteeProfileController::class, 'requestOtp'])->name('profile.otp');
        Route::put('/profile', [DevoteeProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [DevoteeProfileController::class, 'updatePassword'])->name('password.update');
    });

    // Family Management
    Route::get('/families/search', [FamilyController::class, 'search'])->name('families.search');
    Route::get('/families', [FamilyController::class, 'index'])->name('families.index');
    Route::get('/families/create', [FamilyController::class, 'create'])->name('families.create');
    Route::post('/families', [FamilyController::class, 'store'])->name('families.store');
    Route::get('/families/{family}', [FamilyController::class, 'show'])->name('families.show');
    Route::get('/families/{family}/edit', [FamilyController::class, 'edit'])->name('families.edit');
    Route::put('/families/{family}', [FamilyController::class, 'update'])->name('families.update');
    Route::delete('/families/{family}', [FamilyController::class, 'destroy'])->name('families.destroy');
    Route::post('/families/{family}/members', [FamilyController::class, 'addMember'])->name('families.members.add');
    Route::delete('/families/{family}/members/{person}', [FamilyController::class, 'removeMember'])->name('families.members.remove');

    // Committee Management
    Route::get('/committees', [CommitteeController::class, 'index'])->name('committees.index');
    Route::get('/committees/create', [CommitteeController::class, 'create'])->name('committees.create');
    Route::post('/committees', [CommitteeController::class, 'store'])->name('committees.store');
    Route::get('/committees/{committee}', [CommitteeController::class, 'show'])->name('committees.show');
    Route::get('/committees/{committee}/edit', [CommitteeController::class, 'edit'])->name('committees.edit');
    Route::put('/committees/{committee}', [CommitteeController::class, 'update'])->name('committees.update');
    Route::post('/committees/{committee}/members', [CommitteeController::class, 'addMember'])->name('committees.members.add');
    Route::put('/committees/{committee}/members/{membership}', [CommitteeController::class, 'updateMember'])->name('committees.members.update');
    Route::post('/committees/{committee}/members/{membership}/end', [CommitteeController::class, 'endMembership'])->name('committees.members.end');

    // Event & Puja Management (Admin)
    Route::prefix('admin/events')->group(function () {
        Route::get('/dashboard', [EventDashboardController::class, 'index'])->name('events.dashboard');
        Route::get('/', [EventController::class, 'index'])->name('events.index');
        Route::get('/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/', [EventController::class, 'store'])->name('events.store');
        Route::get('/{event}', [EventController::class, 'show'])->name('events.show');
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::post('/{event}/transition', [EventController::class, 'transition'])->name('events.transition');
        Route::post('/{event}/close', [EventController::class, 'close'])->name('events.close');
        Route::post('/{event}/reopen', [EventController::class, 'reopen'])->name('events.reopen');
        Route::post('/{event}/adjust', [EventController::class, 'adjust'])->name('events.adjust');
        Route::post('/{event}/settle-funds', [EventSettlementController::class, 'settle'])->name('events.settle-funds');
    });

    // Event Categories
    Route::get('/events-categories', [EventCategoryController::class, 'index'])->name('events.categories.index');
    Route::post('/events-categories', [EventCategoryController::class, 'store'])->name('events.categories.store');
    Route::put('/events-categories/{category}', [EventCategoryController::class, 'update'])->name('events.categories.update');
    Route::delete('/events-categories/{category}', [EventCategoryController::class, 'destroy'])->name('events.categories.destroy');
    Route::post('/events-categories/{category}/toggle-status', [EventCategoryController::class, 'toggleStatus'])->name('events.categories.toggle-status');

    // Phase 4: Donations, Pledges & Collections
    Route::get('/collections/dashboard', [CollectionDashboardController::class, 'index'])->name('collections.dashboard');

    // Pledges
    Route::get('/pledges', [PledgeController::class, 'index'])->name('pledges.index');
    Route::get('/pledges/create', [PledgeController::class, 'create'])->name('pledges.create');
    Route::post('/pledges', [PledgeController::class, 'store'])->name('pledges.store');
    Route::get('/pledges/{pledge}', [PledgeController::class, 'show'])->name('pledges.show');
    Route::get('/pledges/{pledge}/edit', [PledgeController::class, 'edit'])->name('pledges.edit');
    Route::put('/pledges/{pledge}', [PledgeController::class, 'update'])->name('pledges.update');
    Route::delete('/pledges/{pledge}', [PledgeController::class, 'destroy'])->name('pledges.destroy');

    // Collection Payments
    Route::get('/collections', [CollectionPaymentController::class, 'index'])->name('collections.index');
    Route::get('/collections/create', [CollectionPaymentController::class, 'create'])->name('collections.create');
    Route::post('/collections', [CollectionPaymentController::class, 'store'])->name('collections.store');
    Route::get('/collections/payer-obligations', [CollectionPaymentController::class, 'payerObligations'])->name('collections.payer-obligations');
    Route::get('/collections/{payment}', [CollectionPaymentController::class, 'show'])->name('collections.show');
    Route::post('/collections/{payment}/verify', [CollectionPaymentController::class, 'verify'])->name('collections.verify');
    Route::post('/collections/{payment}/reject', [CollectionPaymentController::class, 'reject'])->name('collections.reject');
    Route::post('/collections/{payment}/reverse', [CollectionPaymentController::class, 'reverse'])->name('collections.reverse');

    // Monthly Committee Contributions
    Route::get('/committee-contributions', [MonthlyContributionController::class, 'index'])->name('contributions.index');
    Route::post('/committee-contributions', [MonthlyContributionController::class, 'store'])->name('contributions.store');
    Route::post('/committee-contributions/bulk-generate', [MonthlyContributionController::class, 'bulkGenerate'])->name('contributions.bulk-generate');
    Route::post('/committee-contributions/{contribution}/waive', [MonthlyContributionController::class, 'waive'])->name('contributions.waive');

    // Receipts
    Route::get('/receipts', [ReceiptController::class, 'index'])->name('receipts.index');
    Route::get('/receipts/{receipt}', [ReceiptController::class, 'show'])->name('receipts.show');
    Route::get('/receipts/{receipt}/print', [ReceiptController::class, 'print'])->name('receipts.print');
    Route::get('/receipts/{receipt}/download', [ReceiptController::class, 'download'])->name('receipts.download');

    // Collection Reports
    Route::get('/collections-reports', [CollectionReportController::class, 'index'])->name('collections.reports.index');
    Route::get('/collections-reports/event-summary', [CollectionReportController::class, 'eventSummary'])->name('collections.reports.event-summary');
    Route::get('/collections-reports/outstanding-pledges', [CollectionReportController::class, 'outstandingPledges'])->name('collections.reports.outstanding-pledges');
    Route::get('/collections-reports/committee-contributions', [CollectionReportController::class, 'committeeContributions'])->name('collections.reports.committee-contributions');

    // Phase 5: Finance & Accounting Management
    Route::prefix('finance')->name('finance.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [FinancialDashboardController::class, 'index'])->name('dashboard');

        // Chart of Accounts
        Route::get('/accounts', [FinancialAccountController::class, 'index'])->name('accounts.index');
        Route::post('/accounts', [FinancialAccountController::class, 'store'])->name('accounts.store');
        Route::get('/accounts/{account}', [FinancialAccountController::class, 'show'])->name('accounts.show');
        Route::put('/accounts/{account}', [FinancialAccountController::class, 'update'])->name('accounts.update');

        // Double-entry Journals
        Route::get('/journals', [JournalEntryController::class, 'index'])->name('journals.index');
        Route::get('/journals/{journal}', [JournalEntryController::class, 'show'])->name('journals.show');
        Route::post('/journals/{journal}/reverse', [JournalEntryController::class, 'reverse'])->name('journals.reverse');

        // Expenses
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::post('/expenses/{expense}/approve', [ExpenseController::class, 'approve'])->name('expenses.approve');
        Route::post('/expenses/{expense}/reject', [ExpenseController::class, 'reject'])->name('expenses.reject');
        Route::post('/expenses/{expense}/reverse', [ExpenseController::class, 'reverse'])->name('expenses.reverse');

        // Fund Transfers
        Route::get('/transfers', [FundTransferController::class, 'index'])->name('transfers.index');
        Route::get('/transfers/create', [FundTransferController::class, 'create'])->name('transfers.create');
        Route::post('/transfers', [FundTransferController::class, 'store'])->name('transfers.store');
        Route::post('/transfers/{transfer}/reverse', [FundTransferController::class, 'reverse'])->name('transfers.reverse');

        // Miscellaneous Income
        Route::get('/income', [ManualIncomeController::class, 'index'])->name('income.index');
        Route::get('/income/create', [ManualIncomeController::class, 'create'])->name('income.create');
        Route::post('/income', [ManualIncomeController::class, 'store'])->name('income.store');

        // Opening Balances
        Route::get('/opening-balances', [OpeningBalanceController::class, 'index'])->name('opening-balances.index');
        Route::post('/opening-balances', [OpeningBalanceController::class, 'store'])->name('opening-balances.store');

        // Financial Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            // Clear Income & Expense Reports (Revised)
            Route::get('/income', [FinancialReportController::class, 'incomeReport'])->name('income');
            Route::get('/income/details/{type}/{id}', [FinancialReportController::class, 'incomeDetails'])->name('income.details');
            Route::get('/expenses', [FinancialReportController::class, 'expenseReport'])->name('expenses');
            Route::get('/expenses/details/{id}', [FinancialReportController::class, 'expenseDetails'])->name('expenses.details');
            Route::get('/people-search', [FinancialReportController::class, 'searchPeople'])->name('people-search');

            Route::get('/trial-balance', [FinancialReportController::class, 'trialBalance'])->name('trial-balance');
            Route::get('/general-ledger', [FinancialReportController::class, 'generalLedger'])->name('general-ledger');
            Route::get('/income-expense', [FinancialReportController::class, 'incomeExpense'])->name('income-expense');
            Route::get('/cash-book', [FinancialReportController::class, 'cashBook'])->name('cash-book');
            Route::get('/account-statements', [FinancialReportController::class, 'accountStatement'])->name('account-statement');
            Route::get('/account-balances', [FinancialReportController::class, 'accountBalances'])->name('account-balances');
            Route::get('/event-summary', [FinancialReportController::class, 'eventSummary'])->name('event-summary');
        });
    });

    // Phase 6: Budget & Procurement Management
    Route::prefix('procurement')->name('procurement.')->group(function () {
        // Budgets
        Route::prefix('budgets')->name('budgets.')->group(function () {
            Route::get('/', [BudgetController::class, 'index'])->name('index');
            Route::get('/create', [BudgetController::class, 'create'])->name('create');
            Route::post('/', [BudgetController::class, 'store'])->name('store');
            Route::get('/{budget}', [BudgetController::class, 'show'])->name('show');
            Route::get('/{budget}/edit', [BudgetController::class, 'edit'])->name('edit');
            Route::put('/{budget}', [BudgetController::class, 'update'])->name('update');
            Route::post('/{budget}/submit', [BudgetController::class, 'submit'])->name('submit');
            Route::post('/{budget}/approve', [BudgetController::class, 'approve'])->name('approve');
            Route::post('/{budget}/reject', [BudgetController::class, 'reject'])->name('reject');
            Route::post('/{budget}/cancel', [BudgetController::class, 'cancel'])->name('cancel');
        });

        // Vendors
        Route::prefix('vendors')->name('vendors.')->group(function () {
            Route::get('/search', [VendorController::class, 'search'])->name('search');
            Route::get('/', [VendorController::class, 'index'])->name('index');
            Route::get('/create', [VendorController::class, 'create'])->name('create');
            Route::post('/', [VendorController::class, 'store'])->name('store');
            Route::get('/{vendor}', [VendorController::class, 'show'])->name('show');
            Route::get('/{vendor}/edit', [VendorController::class, 'edit'])->name('edit');
            Route::put('/{vendor}', [VendorController::class, 'update'])->name('update');
            Route::post('/{vendor}/toggle-status', [VendorController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{vendor}', [VendorController::class, 'destroy'])->name('destroy');
        });

        // Purchase Requests
        Route::prefix('requests')->name('requests.')->group(function () {
            Route::get('/', [PurchaseRequestController::class, 'index'])->name('index');
            Route::get('/create', [PurchaseRequestController::class, 'create'])->name('create');
            Route::post('/', [PurchaseRequestController::class, 'store'])->name('store');
            Route::get('/{purchaseRequest}', [PurchaseRequestController::class, 'show'])->name('show');
            Route::get('/{purchaseRequest}/edit', [PurchaseRequestController::class, 'edit'])->name('edit');
            Route::put('/{purchaseRequest}', [PurchaseRequestController::class, 'update'])->name('update');
            Route::post('/{purchaseRequest}/submit', [PurchaseRequestController::class, 'submit'])->name('submit');
            Route::post('/{purchaseRequest}/approve', [PurchaseRequestController::class, 'approve'])->name('approve');
            Route::post('/{purchaseRequest}/reject', [PurchaseRequestController::class, 'reject'])->name('reject');
            Route::post('/{purchaseRequest}/cancel', [PurchaseRequestController::class, 'cancel'])->name('cancel');
        });

        // Purchase Orders
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
            Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
            Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
            Route::get('/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
            Route::get('/{purchaseOrder}/edit', [PurchaseOrderController::class, 'edit'])->name('edit');
            Route::put('/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('update');
            Route::post('/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])->name('approve');
            Route::post('/{purchaseOrder}/send', [PurchaseOrderController::class, 'sendOrder'])->name('send');
            Route::post('/{purchaseOrder}/complete', [PurchaseOrderController::class, 'complete'])->name('complete');
            Route::post('/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('cancel');
            Route::get('/{purchaseOrder}/print', [PurchaseOrderController::class, 'printOrder'])->name('print');
        });

        // Vendor Bills
        Route::prefix('bills')->name('bills.')->group(function () {
            Route::get('/po-items/{purchaseOrder}', [VendorBillController::class, 'getBillablePoItems'])->name('po-items');
            Route::get('/', [VendorBillController::class, 'index'])->name('index');
            Route::get('/create', [VendorBillController::class, 'create'])->name('create');
            Route::post('/', [VendorBillController::class, 'store'])->name('store');
            Route::get('/{vendorBill}', [VendorBillController::class, 'show'])->name('show');
            Route::get('/{vendorBill}/edit', [VendorBillController::class, 'edit'])->name('edit');
            Route::put('/{vendorBill}', [VendorBillController::class, 'update'])->name('update');
            Route::post('/{vendorBill}/submit', [VendorBillController::class, 'submit'])->name('submit');
            Route::post('/{vendorBill}/verify', [VendorBillController::class, 'verify'])->name('verify');
            Route::post('/{vendorBill}/approve', [VendorBillController::class, 'approve'])->name('approve');
            Route::post('/{vendorBill}/reject', [VendorBillController::class, 'reject'])->name('reject');
            Route::post('/{vendorBill}/cancel', [VendorBillController::class, 'cancel'])->name('cancel');
            Route::get('/{vendorBill}/print', [VendorBillController::class, 'printBill'])->name('print');
        });

        // Vendor Payments
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/payable-bills/{vendor}', [VendorPaymentController::class, 'getPayableBills'])->name('payable-bills');
            Route::get('/', [VendorPaymentController::class, 'index'])->name('index');
            Route::get('/create', [VendorPaymentController::class, 'create'])->name('create');
            Route::post('/', [VendorPaymentController::class, 'store'])->name('store');
            Route::get('/{vendorPayment}', [VendorPaymentController::class, 'show'])->name('show');
            Route::get('/{vendorPayment}/edit', [VendorPaymentController::class, 'edit'])->name('edit');
            Route::put('/{vendorPayment}', [VendorPaymentController::class, 'update'])->name('update');
            Route::post('/{vendorPayment}/submit', [VendorPaymentController::class, 'submit'])->name('submit');
            Route::post('/{vendorPayment}/verify', [VendorPaymentController::class, 'verify'])->name('verify');
            Route::post('/{vendorPayment}/approve', [VendorPaymentController::class, 'approve'])->name('approve');
            Route::post('/{vendorPayment}/post', [VendorPaymentController::class, 'post'])->name('post');
            Route::post('/{vendorPayment}/approve-and-post', [VendorPaymentController::class, 'approveAndPost'])->name('approve-and-post');
            Route::post('/{vendorPayment}/reject', [VendorPaymentController::class, 'reject'])->name('reject');
            Route::post('/{vendorPayment}/cancel', [VendorPaymentController::class, 'cancel'])->name('cancel');
            Route::post('/{vendorPayment}/reverse', [VendorPaymentController::class, 'reverse'])->name('reverse');
            Route::get('/{vendorPayment}/print', [VendorPaymentController::class, 'printPayment'])->name('print');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/budget-vs-actual', [BudgetReportController::class, 'budgetVsActual'])->name('budget-vs-actual');

            // Purchase Requisitions Report
            Route::get('/requests', [ProcurementReportController::class, 'purchaseRequests'])->name('requests');
            Route::get('/requests/export', [ProcurementReportController::class, 'exportPurchaseRequests'])->name('requests.export');
            Route::get('/requests/print', [ProcurementReportController::class, 'printPurchaseRequests'])->name('requests.print');
            Route::get('/requests/{purchaseRequest}/details', [ProcurementReportController::class, 'purchaseRequestDetails'])->name('requests.details');

            // Purchase Orders Report
            Route::get('/orders', [ProcurementReportController::class, 'purchaseOrders'])->name('orders');
            Route::get('/orders/export', [ProcurementReportController::class, 'exportPurchaseOrders'])->name('orders.export');
            Route::get('/orders/print', [ProcurementReportController::class, 'printPurchaseOrders'])->name('orders.print');
            Route::get('/orders/{purchaseOrder}/details', [ProcurementReportController::class, 'purchaseOrderDetails'])->name('orders.details');

            // Outstanding Vendor Bills Report
            Route::get('/outstanding-bills', [ProcurementReportController::class, 'outstandingBills'])->name('outstanding-bills');
            Route::get('/outstanding-bills/export', [ProcurementReportController::class, 'exportOutstandingBills'])->name('outstanding-bills.export');
            Route::get('/outstanding-bills/print', [ProcurementReportController::class, 'printOutstandingBills'])->name('outstanding-bills.print');
            Route::get('/outstanding-bills/{vendorBill}/details', [ProcurementReportController::class, 'outstandingBillDetails'])->name('outstanding-bills.details');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Public Transparency & Payment Portal (Admin Modules)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/portal')->as('portal.')->group(function () {
        // Public Events Management
        Route::prefix('events')->name('events.')->group(function () {
            Route::get('/', [PublicEventController::class, 'index'])->name('index');
            Route::get('/{event}', [PublicEventController::class, 'show'])->name('show');
            Route::get('/{event}/edit', [PublicEventController::class, 'edit'])->name('edit');
            Route::put('/{event}', [PublicEventController::class, 'update'])->name('update');
            Route::post('/{event}/publish', [PublicEventController::class, 'publish'])->name('publish');
            Route::post('/{event}/unpublish', [PublicEventController::class, 'unpublish'])->name('unpublish');
        });

        // Event Reports & Documents Management
        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', [EventDocumentController::class, 'index'])->name('index');
            Route::get('/create', [EventDocumentController::class, 'create'])->name('create');
            Route::post('/', [EventDocumentController::class, 'store'])->name('store');
            Route::get('/{document}', [EventDocumentController::class, 'show'])->name('show');
            Route::get('/{document}/edit', [EventDocumentController::class, 'edit'])->name('edit');
            Route::put('/{document}', [EventDocumentController::class, 'update'])->name('update');
            Route::delete('/{document}', [EventDocumentController::class, 'destroy'])->name('destroy');
            Route::get('/{document}/download', [EventDocumentController::class, 'download'])->name('download');
            Route::post('/{document}/publish', [EventDocumentController::class, 'publish'])->name('publish');
            Route::post('/{document}/unpublish', [EventDocumentController::class, 'unpublish'])->name('unpublish');
        });

        // Receiver Accounts Management
        Route::prefix('receivers')->name('receivers.')->group(function () {
            Route::get('/', [ReceiverAccountController::class, 'index'])->name('index');
            Route::get('/create', [ReceiverAccountController::class, 'create'])->name('create');
            Route::post('/', [ReceiverAccountController::class, 'store'])->name('store');
            Route::get('/{receiver}', [ReceiverAccountController::class, 'show'])->name('show');
            Route::get('/{receiver}/edit', [ReceiverAccountController::class, 'edit'])->name('edit');
            Route::put('/{receiver}', [ReceiverAccountController::class, 'update'])->name('update');
            Route::delete('/{receiver}', [ReceiverAccountController::class, 'destroy'])->name('destroy');
            Route::post('/{receiver}/toggle-active', [ReceiverAccountController::class, 'toggleActive'])->name('toggle-active');
            Route::post('/{receiver}/verify', [ReceiverAccountController::class, 'verify'])->name('verify');
            Route::post('/{receiver}/unverify', [ReceiverAccountController::class, 'unverify'])->name('unverify');
        });

        // Public Payment Submissions Management
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [PublicPaymentController::class, 'index'])->name('index');
            Route::get('/search-persons', [PublicPaymentController::class, 'searchPersons'])->name('search-persons');
            Route::get('/{payment}', [PublicPaymentController::class, 'show'])->name('show');
            Route::get('/{payment}/proof', [PublicPaymentController::class, 'downloadProof'])->name('proof');
            Route::post('/{payment}/verify', [PublicPaymentController::class, 'verify'])->name('verify');
            Route::post('/{payment}/reject', [PublicPaymentController::class, 'reject'])->name('reject');
            Route::post('/{payment}/reverse', [PublicPaymentController::class, 'reverse'])->name('reverse');
            Route::post('/{payment}/link-devotee', [PublicPaymentController::class, 'linkDevotee'])->name('link-devotee');
        });

        // Complaints & Inquiries Management
        Route::prefix('complaints')->name('complaints.')->group(function () {
            Route::get('/', [ComplaintController::class, 'index'])->name('index');
            Route::get('/{complaint}', [ComplaintController::class, 'show'])->name('show');
            Route::get('/{complaint}/attachment', [ComplaintController::class, 'downloadAttachment'])->name('attachment');
            Route::post('/{complaint}/assign', [ComplaintController::class, 'assign'])->name('assign');
            Route::post('/{complaint}/under-review', [ComplaintController::class, 'markUnderReview'])->name('under-review');
            Route::post('/{complaint}/respond', [ComplaintController::class, 'respond'])->name('respond');
            Route::post('/{complaint}/reply', [ComplaintController::class, 'respond'])->name('reply');
            Route::post('/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('resolve');
            Route::post('/{complaint}/reject', [ComplaintController::class, 'rejectComplaint'])->name('reject');
            Route::post('/{complaint}/close', [ComplaintController::class, 'close'])->name('close');
            Route::post('/{complaint}/update-priority', [ComplaintController::class, 'updatePriority'])->name('update-priority');
            Route::post('/{complaint}/add-note', [ComplaintController::class, 'addInternalNote'])->name('add-note');
            Route::post('/{complaint}/link-person', [ComplaintController::class, 'linkPerson'])->name('link-person');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Phase 7: Sevak & Volunteer Management Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('volunteers')->name('volunteers.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [VolunteerDashboardController::class, 'index'])->name('dashboard');

        // Service Categories & Skills
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [ServiceCategoryController::class, 'index'])->name('index');
            Route::post('/', [ServiceCategoryController::class, 'store'])->name('store');
            Route::put('/{category}', [ServiceCategoryController::class, 'update'])->name('update');
            Route::post('/{category}/toggle-status', [ServiceCategoryController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Duty Assignments & Scheduling
        Route::prefix('duties')->name('duties.')->group(function () {
            Route::get('/', [DutyAssignmentController::class, 'index'])->name('index');
            Route::get('/schedule', [DutyAssignmentController::class, 'schedule'])->name('schedule');
            Route::get('/create', [DutyAssignmentController::class, 'create'])->name('create');
            Route::post('/', [DutyAssignmentController::class, 'store'])->name('store');
            Route::post('/check-conflict', [DutyAssignmentController::class, 'checkConflict'])->name('check-conflict');
            Route::get('/{duty}', [DutyAssignmentController::class, 'show'])->name('show');
            Route::get('/{duty}/edit', [DutyAssignmentController::class, 'edit'])->name('edit');
            Route::put('/{duty}', [DutyAssignmentController::class, 'update'])->name('update');
            Route::post('/{duty}/cancel', [DutyAssignmentController::class, 'cancel'])->name('cancel');
            Route::post('/{duty}/complete', [DutyAssignmentController::class, 'complete'])->name('complete');
        });

        // Duty Attendance
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [DutyAttendanceController::class, 'index'])->name('index');
            Route::get('/{duty}/sheet', [DutyAttendanceController::class, 'sheet'])->name('sheet');
            Route::post('/{duty}', [DutyAttendanceController::class, 'store'])->name('store');
            Route::post('/{duty}/quick', [DutyAttendanceController::class, 'quickRecord'])->name('quick');
        });

        // Reports & Statistics
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/summary', [VolunteerReportController::class, 'summary'])->name('summary');
            Route::get('/events', [VolunteerReportController::class, 'eventDuties'])->name('events');
            Route::get('/attendance', [VolunteerReportController::class, 'attendance'])->name('attendance');
            Route::get('/history', [VolunteerReportController::class, 'personHistory'])->name('history');
            Route::get('/export', [VolunteerReportController::class, 'export'])->name('export');
        });

        // Sevak & Volunteer Directory
        Route::get('/active-search', [VolunteerProfileController::class, 'searchActive'])->name('active.search');
        Route::get('/', [VolunteerProfileController::class, 'index'])->name('index');
        Route::get('/create', [VolunteerProfileController::class, 'create'])->name('create');
        Route::post('/', [VolunteerProfileController::class, 'store'])->name('store');
        Route::get('/{volunteer}', [VolunteerProfileController::class, 'show'])->name('show');
        Route::get('/{volunteer}/edit', [VolunteerProfileController::class, 'edit'])->name('edit');
        Route::put('/{volunteer}', [VolunteerProfileController::class, 'update'])->name('update');
        Route::post('/{volunteer}/status', [VolunteerProfileController::class, 'updateStatus'])->name('status.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Phase 1 Role-Protected Verification Endpoints
    | (Foundation routes demonstrating server-enforced role authorization)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit-logs');
    });

    Route::middleware('role:super_admin,treasurer')->group(function () {
        Route::get('/finance/overview', function () {
            return view('modules.finance_preview');
        })->name('finance.overview');
    });
});

/*
|--------------------------------------------------------------------------
| System Admin Portal Authentication Routes (/2090 — Strictly No Registration)
|--------------------------------------------------------------------------
*/
Route::middleware('system_admin.guest')->prefix('2090')->name('system_admin.')->group(function () {
    Route::get('/', [SystemAdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [SystemAdminAuthController::class, 'login'])->name('login.submit');

    Route::get('/forgot-password', [SystemAdminForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [SystemAdminForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [SystemAdminResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [SystemAdminResetPasswordController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated System Admin Portal Routes (Isolated Guard)
|--------------------------------------------------------------------------
*/
Route::middleware('system_admin.auth')->prefix('system-admin')->name('system_admin.')->group(function () {
    Route::post('/logout', [SystemAdminAuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [SystemAdminDashboardController::class, 'index'])->name('dashboard');

    // Software Branding & General Settings
    Route::get('/settings', [SystemAdminSoftwareSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SystemAdminSoftwareSettingController::class, 'update'])->name('settings.update');

    // Central Permission Management
    Route::get('/permissions', [SystemAdminPermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [SystemAdminPermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions', [SystemAdminPermissionController::class, 'store'])->name('permissions.store');
    Route::post('/permissions/{permission}/toggle-status', [SystemAdminPermissionController::class, 'toggleStatus'])->name('permissions.toggle-status');

    // Portal-Wise Permission Management
    Route::get('/portal-permissions/{portal}', [SystemAdminPortalPermissionController::class, 'index'])
        ->whereIn('portal', ['admin', 'treasurer', 'devotee', 'committee'])
        ->name('portal-permissions.index');
    Route::post('/portal-permissions/{portal}/toggle', [SystemAdminPortalPermissionController::class, 'toggle'])
        ->whereIn('portal', ['admin', 'treasurer', 'devotee', 'committee'])
        ->name('portal-permissions.toggle');

    // Portal & Feature Control
    Route::get('/portals/{portal}', [SystemAdminPortalFeatureController::class, 'index'])
        ->whereIn('portal', ['admin', 'treasurer', 'devotee', 'committee'])
        ->name('portals.index');
    Route::post('/portals/{portal}/toggle', [SystemAdminPortalFeatureController::class, 'toggle'])
        ->whereIn('portal', ['admin', 'treasurer', 'devotee', 'committee'])
        ->name('portals.toggle');

    // System Admin Account Profile & Password
    Route::get('/profile', [SystemAdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [SystemAdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [SystemAdminProfileController::class, 'updatePassword'])->name('profile.password.update');
});
