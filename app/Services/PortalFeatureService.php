<?php

namespace App\Services;

use App\Models\PortalFeature;
use App\Models\PortalFeatureSetting;
use App\Models\SystemAdmin;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PortalFeatureService
{
    public const CACHE_KEY = 'portal_features.registry_and_settings';

    /**
     * Static Blade/view helper to evaluate whether the current (or given) user can access a feature.
     */
    public static function allows(string $featureKey, ?User $user = null): bool
    {
        $resolvedUser = $user ?? Auth::guard('web')->user();

        return app(self::class)->isUserFeatureEnabled($resolvedUser, $featureKey);
    }

    /**
     * Static Blade/view helper to evaluate whether any child in a feature group is enabled for the user.
     *
     * @param  array<int, string>  $featureKeys
     */
    public static function allowsAny(array $featureKeys, ?User $user = null): bool
    {
        $resolvedUser = $user ?? Auth::guard('web')->user();
        $service = app(self::class);

        foreach ($featureKeys as $key) {
            if ($service->isUserFeatureEnabled($resolvedUser, $key)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check whether a feature (and its parent hierarchy) is enabled for a specific portal.
     */
    public function isFeatureEnabledForPortal(string $portalKey, string $featureKey, array $visited = []): bool
    {
        if (in_array($featureKey, $visited, true)) {
            return true;
        }
        $visited[] = $featureKey;

        $registry = $this->getRegistryData();
        $feature = $registry['features'][$featureKey] ?? null;

        if (! $feature) {
            return true;
        }

        if (! $feature['is_active']) {
            return false;
        }

        $settings = $registry['settings'][$portalKey] ?? [];
        $isEnabled = array_key_exists($feature['id'], $settings)
            ? (bool) $settings[$feature['id']]
            : (bool) $feature['default_enabled'];

        if (! $isEnabled) {
            return false;
        }

        if (! empty($feature['parent_key'])) {
            return $this->isFeatureEnabledForPortal($portalKey, $feature['parent_key'], $visited);
        }

        return true;
    }

    /**
     * Check whether a feature is enabled for the authenticated user based on their portal role(s).
     */
    public function isUserFeatureEnabled(?User $user, string $featureKey): bool
    {
        if (! $user) {
            return true;
        }

        $portalKeys = $user->getPortalKeys();
        if (empty($portalKeys)) {
            return true;
        }

        foreach ($portalKeys as $portalKey) {
            if ($this->isFeatureEnabledForPortal($portalKey, $featureKey)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Enforce route-level feature control using registered route_patterns.
     */
    public function isRouteAllowedForUser(?User $user, ?string $routeName): bool
    {
        if (! $user || empty($routeName)) {
            return true;
        }

        $registry = $this->getRegistryData();
        $matchedKeys = [];

        foreach ($registry['features'] as $featureKey => $feature) {
            foreach ($feature['route_patterns'] ?? [] as $pattern) {
                if (Str::is($pattern, $routeName)) {
                    $matchedKeys[] = $featureKey;
                    break;
                }
            }
        }

        if (empty($matchedKeys)) {
            return true;
        }

        foreach ($matchedKeys as $featureKey) {
            if (! $this->isUserFeatureEnabled($user, $featureKey)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Retrieve hierarchical feature list with portal-specific enabled status for UI.
     */
    public function getFeaturesForPortal(string $portalKey): Collection
    {
        app(PortalPermissionService::class)->getPortal($portalKey);
        $this->ensureRegistrySeededIfEmpty();

        $features = PortalFeature::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $overrides = PortalFeatureSetting::query()
            ->where('portal_key', $portalKey)
            ->pluck('is_enabled', 'portal_feature_id')
            ->all();

        $features->each(function (PortalFeature $feature) use ($overrides, $portalKey): void {
            $directEnabled = array_key_exists($feature->id, $overrides)
                ? (bool) $overrides[$feature->id]
                : (bool) $feature->default_enabled;

            $feature->setAttribute('is_enabled_for_portal', $directEnabled);
            $feature->setAttribute('is_effectively_enabled', $this->isFeatureEnabledForPortal($portalKey, $feature->feature_key));
        });

        return $features;
    }

    /**
     * Enable or disable a feature for a specific portal.
     */
    public function setPortalFeature(string $portalKey, PortalFeature $feature, bool $enabled, ?SystemAdmin $actor = null): PortalFeatureSetting
    {
        app(PortalPermissionService::class)->getPortal($portalKey);

        $setting = DB::transaction(function () use ($portalKey, $feature, $enabled, $actor) {
            $existing = PortalFeatureSetting::where('portal_key', $portalKey)
                ->where('portal_feature_id', $feature->id)
                ->first();

            $before = $existing ? (bool) $existing->is_enabled : (bool) $feature->default_enabled;

            $record = PortalFeatureSetting::updateOrCreate(
                [
                    'portal_key' => $portalKey,
                    'portal_feature_id' => $feature->id,
                ],
                [
                    'is_enabled' => $enabled,
                    'updated_by_system_admin_id' => $actor?->id,
                ]
            );

            AuditLogger::log(
                'system_admin.portal_feature.toggled',
                'System Admin '.($enabled ? 'enabled' : 'disabled')." feature '{$feature->feature_key}' for {$portalKey} portal.",
                $feature,
                [
                    'portal' => $portalKey,
                    'feature_key' => $feature->feature_key,
                    'before' => $before,
                    'after' => $enabled,
                ]
            );

            return $record;
        });

        $this->clearCache();

        return $setting;
    }

    /**
     * Return summary count of active/enabled features across portals.
     */
    public function countTotalRegisteredFeatures(): int
    {
        if (! Schema::hasTable('portal_features')) {
            return 0;
        }

        return PortalFeature::where('is_active', true)->count();
    }

    /**
     * Sync the central feature registry idempotently into portal_features.
     */
    public function syncRegistry(): void
    {
        if (! Schema::hasTable('portal_features')) {
            return;
        }

        foreach ($this->defaultFeaturesDefinition() as $index => $def) {
            PortalFeature::updateOrCreate(
                ['feature_key' => $def['feature_key']],
                [
                    'parent_key' => $def['parent_key'] ?? null,
                    'name_en' => $def['name_en'],
                    'name_bn' => $def['name_bn'],
                    'description_en' => $def['description_en'] ?? null,
                    'description_bn' => $def['description_bn'] ?? null,
                    'route_patterns' => $def['route_patterns'] ?? [],
                    'default_enabled' => $def['default_enabled'] ?? true,
                    'is_active' => $def['is_active'] ?? true,
                    'sort_order' => ($index + 1) * 10,
                ]
            );
        }

        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);

        if (app()->bound('request')) {
            request()->attributes->remove(self::CACHE_KEY);
        }
    }

    protected function ensureRegistrySeededIfEmpty(): void
    {
        if (Schema::hasTable('portal_features') && PortalFeature::count() === 0) {
            $this->syncRegistry();
        }
    }

    /**
     * @return array{features: array<string, array<string, mixed>>, settings: array<string, array<int, bool>>}
     */
    protected function getRegistryData(): array
    {
        try {
            if (! Schema::hasTable('portal_features') || ! Schema::hasTable('portal_feature_settings')) {
                return ['features' => [], 'settings' => []];
            }

            if (! app()->runningUnitTests() && app()->bound('request')) {
                $attrs = request()->attributes;
                if ($attrs->has(self::CACHE_KEY)) {
                    return $attrs->get(self::CACHE_KEY);
                }
            }

            $features = [];
            foreach (PortalFeature::query()->orderBy('sort_order')->get() as $f) {
                $features[$f->feature_key] = [
                    'id' => (int) $f->id,
                    'feature_key' => $f->feature_key,
                    'parent_key' => $f->parent_key,
                    'route_patterns' => $f->route_patterns ?? [],
                    'default_enabled' => (bool) $f->default_enabled,
                    'is_active' => (bool) $f->is_active,
                ];
            }

            $settings = [];
            foreach (PortalFeatureSetting::query()->get(['portal_key', 'portal_feature_id', 'is_enabled']) as $s) {
                $settings[$s->portal_key][(int) $s->portal_feature_id] = (bool) $s->is_enabled;
            }

            $data = [
                'features' => $features,
                'settings' => $settings,
            ];

            if (! app()->runningUnitTests() && app()->bound('request')) {
                request()->attributes->set(self::CACHE_KEY, $data);
            }

            return $data;
        } catch (\Throwable) {
            return ['features' => [], 'settings' => []];
        }
    }

    /**
     * Authoritative feature & menu tree mapped to actual sidebar items and routes.
     *
     * @return array<int, array<string, mixed>>
     */
    public function defaultFeaturesDefinition(): array
    {
        return [
            // Main Dashboard
            [
                'feature_key' => 'admin_dashboard',
                'name_en' => 'Portal Dashboard',
                'name_bn' => 'মূল ড্যাশবোর্ড',
                'description_en' => 'Main executive overview dashboard for Admin, Treasurer, and Committee portals.',
                'description_bn' => 'অ্যাডমিন, কোষাধ্যক্ষ ও কমিটি পোর্টালের প্রধান ড্যাশবোর্ড।',
                'route_patterns' => ['dashboard'],
            ],

            // Devotee Self-Service Portal
            [
                'feature_key' => 'devotee_portal',
                'name_en' => 'Devotee Self-Service Portal',
                'name_bn' => 'ভক্ত সেলফ-সার্ভিস পোর্টাল',
                'description_en' => 'Top-level availability of devotee self-service features and menus.',
                'description_bn' => 'ভক্তদের স্ব-সেবা পোর্টালের সামগ্রিক কার্যক্রম।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'devotee_portal.dashboard',
                'parent_key' => 'devotee_portal',
                'name_en' => 'Devotee Dashboard',
                'name_bn' => 'আমার ড্যাশবোর্ড (ভক্ত)',
                'description_en' => 'Personal financial summary and running event pledge cards.',
                'description_bn' => 'ভক্তের ব্যক্তিগত অনুদান ও চলমান পূজা ড্যাশবোর্ড।',
                'route_patterns' => ['devotee.dashboard'],
            ],
            [
                'feature_key' => 'devotee_portal.events',
                'parent_key' => 'devotee_portal',
                'name_en' => 'Puja & Events Menu (Devotee)',
                'name_bn' => 'পূজা ও অনুষ্ঠান মেনু (ভক্ত)',
                'description_en' => 'Sidebar menu for running events, event archives, and payment links.',
                'description_bn' => 'চলমান ও পূর্ববর্তী পূজা ও অনুষ্ঠান মেনু।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'devotee_portal.payment_submission',
                'parent_key' => 'devotee_portal',
                'name_en' => 'Online Payment Submission',
                'name_bn' => 'অনলাইন পেমেন্ট দাখিল',
                'description_en' => 'Ability for logged-in devotees to submit event payments online.',
                'description_bn' => 'ভক্তদের অনলাইনে পূজার অনুদান ও চাঁদা পরিশোধের সুবিধা।',
                'route_patterns' => ['public.events.pay', 'public.events.pay.submit'],
            ],
            [
                'feature_key' => 'devotee_portal.payments',
                'parent_key' => 'devotee_portal',
                'name_en' => 'My Payments & Contributions',
                'name_bn' => 'আমার অনুদান ও পেমেন্ট ইতিহাস',
                'description_en' => 'View payment history, receipts, and downloadable contribution proofs.',
                'description_bn' => 'ভক্তদের পেমেন্ট তালিকা ও রসিদ দর্শন।',
                'route_patterns' => ['devotee.payments.*', 'public.payments.*'],
            ],
            [
                'feature_key' => 'devotee_portal.complaints',
                'parent_key' => 'devotee_portal',
                'name_en' => 'My Complaints & Feedback',
                'name_bn' => 'আমার অভিযোগ ও মতামত',
                'description_en' => 'Submit, track, and view responses for devotee complaints.',
                'description_bn' => 'অভিযোগ ও মতামত দাখিল ও পর্যবেক্ষণ।',
                'route_patterns' => ['public.complaints.*'],
            ],
            [
                'feature_key' => 'devotee_portal.profile',
                'parent_key' => 'devotee_portal',
                'name_en' => 'Devotee Profile Settings',
                'name_bn' => 'ভক্ত প্রোফাইল সেটিংস',
                'description_en' => 'Self-service profile updates and OTP-protected password changes.',
                'description_bn' => 'ভক্তের ব্যক্তিগত তথ্য ও পাসওয়ার্ড পরিবর্তন।',
                'route_patterns' => ['devotee.profile', 'devotee.profile.otp', 'devotee.profile.update', 'devotee.password.update'],
            ],

            // People & Devotees
            [
                'feature_key' => 'people',
                'name_en' => 'People, Families & Committee',
                'name_bn' => 'সদস্য, পরিবার ও কমিটি',
                'description_en' => 'Central devotee registry, family units, and executive committee governance.',
                'description_bn' => 'ভক্ত তালিকা, পারিবারিক ইউনিট ও কার্যনির্বাহী কমিটি।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'people.directory',
                'parent_key' => 'people',
                'name_en' => 'Devotee Directory & Credentials',
                'name_bn' => 'ভক্ত তালিকা ও লগইন তথ্য',
                'description_en' => 'Manage people records, classifications, duplicate checks, and devotee credentials.',
                'description_bn' => 'ভক্ত তালিকা পরিচালনা ও লগইন ক্রেডেনশিয়াল।',
                'route_patterns' => ['people.*'],
            ],
            [
                'feature_key' => 'people.families',
                'parent_key' => 'people',
                'name_en' => 'Family Units',
                'name_bn' => 'পারিবারিক ইউনিট',
                'description_en' => 'Manage temple family units and household memberships.',
                'description_bn' => 'মন্দিরের পারিবারিক ইউনিট ও সদস্য ব্যবস্থাপনা।',
                'route_patterns' => ['families.*'],
            ],
            [
                'feature_key' => 'people.committees',
                'parent_key' => 'people',
                'name_en' => 'Executive Committee',
                'name_bn' => 'কার্যনির্বাহী কমিটি',
                'description_en' => 'Manage executive committee terms, designations, and active memberships.',
                'description_bn' => 'কার্যনির্বাহী কমিটির মেয়াদ ও সদস্য ব্যবস্থাপনা।',
                'route_patterns' => ['committees.*'],
            ],

            // Puja & Events
            [
                'feature_key' => 'events',
                'name_en' => 'Puja & Events Management',
                'name_bn' => 'পূজা ও ধর্মীয় উৎসব পরিচালনা',
                'description_en' => 'Puja editions, event dashboard, lifecycle closing, and event categories.',
                'description_bn' => 'পূজার আসর, ড্যাশবোর্ড এবং উৎসবের ধরন পরিচালনা।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'events.dashboard',
                'parent_key' => 'events',
                'name_en' => 'Events Dashboard',
                'name_bn' => 'অনুষ্ঠান ড্যাশবোর্ড',
                'description_en' => 'Overview dashboard for temple events and upcoming pujas.',
                'description_bn' => 'পূজা ও অনুষ্ঠানের পরিসংখ্যান ড্যাশবোর্ড।',
                'route_patterns' => ['events.dashboard'],
            ],
            [
                'feature_key' => 'events.list',
                'parent_key' => 'events',
                'name_en' => 'All Events & Lifecycle Control',
                'name_bn' => 'সকল উৎসব ও কার্যক্রম',
                'description_en' => 'Create, edit, close, reopen, and settle funds for temple events.',
                'description_bn' => 'নতুন অনুষ্ঠান তৈরি, সম্পাদনা ও সমাপ্তি কার্যক্রম।',
                'route_patterns' => ['events.index', 'events.create', 'events.store', 'events.show', 'events.edit', 'events.update', 'events.destroy', 'events.transition', 'events.close', 'events.reopen', 'events.adjust', 'events.settle-funds'],
            ],
            [
                'feature_key' => 'events.categories',
                'parent_key' => 'events',
                'name_en' => 'Event Categories',
                'name_bn' => 'উৎসবের ধরন',
                'description_en' => 'Configure puja and festival categories.',
                'description_bn' => 'পূজা ও অনুষ্ঠানের শ্রেণিবিন্যাস পরিচালনা।',
                'route_patterns' => ['events.categories.*'],
            ],

            // Collections & Pledges
            [
                'feature_key' => 'collections',
                'name_en' => 'Collections, Pledges & Receipts',
                'name_bn' => 'অনুদান, মানত ও রসিদ ব্যবস্থাপনা',
                'description_en' => 'Donation collections, pledges, monthly committee dues, and receipt book.',
                'description_bn' => 'অনুদান আদায়, মানত রেজিস্টার, মাসিক চাঁদা এবং রসিদ বহি।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'collections.dashboard',
                'parent_key' => 'collections',
                'name_en' => 'Collections Dashboard',
                'name_bn' => 'সংগ্রহ ড্যাশবোর্ড',
                'description_en' => 'Summary metrics for donations and pending verifications.',
                'description_bn' => 'অনুদান আদায় ও যাচাইয়ের সারসংক্ষেপ।',
                'route_patterns' => ['collections.dashboard'],
            ],
            [
                'feature_key' => 'collections.payments',
                'parent_key' => 'collections',
                'name_en' => 'Payments & Collections Register',
                'name_bn' => 'আদায় ও পেমেন্ট রেজিস্টার',
                'description_en' => 'Record, verify, reject, and reverse collection payments.',
                'description_bn' => 'পেমেন্ট গ্রহণ, যাচাই, বাতিল ও রিভার্সাল কার্যক্রম।',
                'route_patterns' => ['collections.index', 'collections.create', 'collections.store', 'collections.show', 'collections.payer-obligations', 'collections.verify', 'collections.reject', 'collections.reverse'],
            ],
            [
                'feature_key' => 'collections.pledges',
                'parent_key' => 'collections',
                'name_en' => 'Pledges & Commitments',
                'name_bn' => 'মানত ও অঙ্গীকার',
                'description_en' => 'Create and track event pledges and manat commitments.',
                'description_bn' => 'ভক্তদের মানত ও অঙ্গীকার পরিচালনা।',
                'route_patterns' => ['pledges.*'],
            ],
            [
                'feature_key' => 'collections.committee_contributions',
                'parent_key' => 'collections',
                'name_en' => 'Monthly Committee Contributions',
                'name_bn' => 'মাসিক কমিটি চাঁদা',
                'description_en' => 'Generate and manage monthly committee member dues.',
                'description_bn' => 'কার্যনির্বাহী সদস্যদের মাসিক চাঁদা তৈরি ও মওকুফ।',
                'route_patterns' => ['contributions.*'],
            ],
            [
                'feature_key' => 'collections.receipts',
                'parent_key' => 'collections',
                'name_en' => 'Receipt Book',
                'name_bn' => 'রসিদ বহি',
                'description_en' => 'View, print, and download official money receipts.',
                'description_bn' => 'সরকারি ও দাপ্তরিক রসিদ দর্শন ও প্রিন্ট।',
                'route_patterns' => ['receipts.*'],
            ],
            [
                'feature_key' => 'collections.reports',
                'parent_key' => 'collections',
                'name_en' => 'Collection Reports',
                'name_bn' => 'আদায় প্রতিবেদন',
                'description_en' => 'Event summary, outstanding pledges, and committee contribution ledgers.',
                'description_bn' => 'অনুষ্ঠানভিত্তিক আদায়, বকেয়া মানত ও চাঁদার প্রতিবেদন।',
                'route_patterns' => ['collections.reports.*'],
            ],

            // Finance & Accounting
            [
                'feature_key' => 'finance',
                'name_en' => 'Finance & Accounting Ledger',
                'name_bn' => 'অর্থ ও হিসাবরক্ষণ',
                'description_en' => 'Double-entry ledger, expenses, fund transfers, and financial statements.',
                'description_bn' => 'কেন্দ্রীয় খতিয়ান, ব্যয়, তহবিল স্থানান্তর ও আর্থিক বিবরণী।',
                'route_patterns' => ['finance.overview'],
            ],
            [
                'feature_key' => 'finance.dashboard',
                'parent_key' => 'finance',
                'name_en' => 'Finance Dashboard',
                'name_bn' => 'আর্থিক ড্যাশবোর্ড',
                'description_en' => 'Real-time liquid balances and cash flow metrics.',
                'description_bn' => 'নগদ ও ব্যাংক স্থিতি এবং নগদ প্রবাহ ড্যাশবোর্ড।',
                'route_patterns' => ['finance.dashboard'],
            ],
            [
                'feature_key' => 'finance.accounts',
                'parent_key' => 'finance',
                'name_en' => 'Chart of Accounts',
                'name_bn' => 'হিসাব তালিকা',
                'description_en' => 'Manage financial accounts across assets, liabilities, income, and expenses.',
                'description_bn' => 'সম্পদ, দায়, আয় ও ব্যয়ের হিসাব খাত।',
                'route_patterns' => ['finance.accounts.*'],
            ],
            [
                'feature_key' => 'finance.income_expense_reports',
                'parent_key' => 'finance',
                'name_en' => 'Income & Expense Breakdown Reports',
                'name_bn' => 'আয় ও ব্যয় প্রতিবেদন',
                'description_en' => 'Detailed operational income and expense item reports.',
                'description_bn' => 'বিস্তারিত আয় ও ব্যয় বিশ্লেষণী প্রতিবেদন।',
                'route_patterns' => ['finance.reports.income', 'finance.reports.income.details', 'finance.reports.expenses', 'finance.reports.expenses.details', 'finance.reports.people-search'],
            ],
            [
                'feature_key' => 'finance.misc_income',
                'parent_key' => 'finance',
                'name_en' => 'Miscellaneous Income',
                'name_bn' => 'বিবিধ আয়',
                'description_en' => 'Record non-devotee miscellaneous temple income.',
                'description_bn' => 'বিবিধ মন্দির আয় লিপিবদ্ধকরণ।',
                'route_patterns' => ['finance.income.*'],
            ],
            [
                'feature_key' => 'finance.expenses',
                'parent_key' => 'finance',
                'name_en' => 'Expenses & Vouchers',
                'name_bn' => 'ব্যয় ও ভাউচার',
                'description_en' => 'Submit, approve, reject, and reverse temple expenses.',
                'description_bn' => 'ব্যয় দাখিল, অনুমোদন ও ভাউচার ব্যবস্থাপনা।',
                'route_patterns' => ['finance.expenses.*'],
            ],
            [
                'feature_key' => 'finance.transfers',
                'parent_key' => 'finance',
                'name_en' => 'Fund Transfers',
                'name_bn' => 'তহবিল স্থানান্তর',
                'description_en' => 'Transfer balances between cash, bank, and MFS accounts.',
                'description_bn' => 'নগদ, ব্যাংক ও মোবাইল হিসাবে অর্থ স্থানান্তর।',
                'route_patterns' => ['finance.transfers.*'],
            ],
            [
                'feature_key' => 'finance.journals',
                'parent_key' => 'finance',
                'name_en' => 'Journal Entries',
                'name_bn' => 'জার্নাল এন্ট্রি',
                'description_en' => 'Inspect and reverse double-entry journal vouchers.',
                'description_bn' => 'দ্বৈত-দাখিলা জার্নাল ভাউচার দর্শন ও সমন্বয়।',
                'route_patterns' => ['finance.journals.*'],
            ],
            [
                'feature_key' => 'finance.opening_balances',
                'parent_key' => 'finance',
                'name_en' => 'Opening Balances',
                'name_bn' => 'প্রারম্ভিক জের',
                'description_en' => 'Configure initial account balances against Opening Balance Equity.',
                'description_bn' => 'হিসাবের প্রারম্ভিক জের নির্ধারণ।',
                'route_patterns' => ['finance.opening-balances.*'],
            ],
            [
                'feature_key' => 'finance.statements',
                'parent_key' => 'finance',
                'name_en' => 'Financial Statements',
                'name_bn' => 'আর্থিক বিবরণীসমূহ',
                'description_en' => 'Trial Balance, General Ledger, Cash Book, and Income & Expenditure.',
                'description_bn' => 'রেওয়ামিল, সাধারণ খতিয়ান, নগদান বহি এবং আয়-ব্যয় বিবরণী।',
                'route_patterns' => ['finance.reports.trial-balance', 'finance.reports.general-ledger', 'finance.reports.cash-book', 'finance.reports.income-expense', 'finance.reports.account-statement', 'finance.reports.account-balances', 'finance.reports.event-summary'],
            ],

            // Budget & Procurement
            [
                'feature_key' => 'procurement',
                'name_en' => 'Budget & Procurement',
                'name_bn' => 'বাজেট ও ক্রয় ব্যবস্থাপনা',
                'description_en' => 'Budgets, vendor registry, purchase requisitions, POs, bills, and payments.',
                'description_bn' => 'বাজেট, সরবরাহকারী, ক্রয় চাহিদা, বিল ও পেমেন্ট ব্যবস্থাপনা।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'procurement.budgets',
                'parent_key' => 'procurement',
                'name_en' => 'Budgets & Budget vs Actual',
                'name_bn' => 'বাজেট ও বাস্তবায়ন',
                'description_en' => 'Propose, approve, and analyze temple/event budgets.',
                'description_bn' => 'মন্দির ও উৎসব বাজেট প্রণয়ন ও পর্যালোচনা।',
                'route_patterns' => ['procurement.budgets.*', 'procurement.reports.budget-vs-actual'],
            ],
            [
                'feature_key' => 'procurement.vendors',
                'parent_key' => 'procurement',
                'name_en' => 'Vendors Directory',
                'name_bn' => 'সরবরাহকারী তালিকা',
                'description_en' => 'Manage temple vendors and suppliers.',
                'description_bn' => 'সরবরাহকারী ও ভেন্ডর নিবন্ধন ও পরিচালনা।',
                'route_patterns' => ['procurement.vendors.*'],
            ],
            [
                'feature_key' => 'procurement.requests',
                'parent_key' => 'procurement',
                'name_en' => 'Purchase Requests',
                'name_bn' => 'ক্রয় চাহিদাপত্র',
                'description_en' => 'Create, submit, and approve purchase requisitions.',
                'description_bn' => 'ক্রয় চাহিদা তৈরি, দাখিল ও অনুমোদন।',
                'route_patterns' => ['procurement.requests.*'],
            ],
            [
                'feature_key' => 'procurement.orders',
                'parent_key' => 'procurement',
                'name_en' => 'Purchase Orders',
                'name_bn' => 'ক্রয় আদেশ (PO)',
                'description_en' => 'Issue, approve, and complete vendor purchase orders.',
                'description_bn' => 'ক্রয় আদেশ তৈরি, প্রেরণ ও সমাপ্তকরণ।',
                'route_patterns' => ['procurement.orders.*'],
            ],
            [
                'feature_key' => 'procurement.bills',
                'parent_key' => 'procurement',
                'name_en' => 'Vendor Bills',
                'name_bn' => 'সরবরাহকারী বিল',
                'description_en' => 'Record, verify, and approve vendor bills.',
                'description_bn' => 'ভেন্ডর বিল এন্ট্রি, যাচাই ও অনুমোদন।',
                'route_patterns' => ['procurement.bills.*'],
            ],
            [
                'feature_key' => 'procurement.payments',
                'parent_key' => 'procurement',
                'name_en' => 'Vendor Payments',
                'name_bn' => 'সরবরাহকারী পেমেন্ট',
                'description_en' => 'Execute, approve, and post vendor bill payments.',
                'description_bn' => 'ভেন্ডর বিল পরিশোধ ও পোস্টিং।',
                'route_patterns' => ['procurement.payments.*'],
            ],
            [
                'feature_key' => 'procurement.reports',
                'parent_key' => 'procurement',
                'name_en' => 'Procurement Reports',
                'name_bn' => 'ক্রয় সংক্রান্ত প্রতিবেদন',
                'description_en' => 'Purchase requisition, purchase order, and outstanding bills reports.',
                'description_bn' => 'ক্রয় চাহিদা, আদেশ ও বকেয়া বিল প্রতিবেদন।',
                'route_patterns' => ['procurement.reports.requests*', 'procurement.reports.orders*', 'procurement.reports.outstanding-bills*'],
            ],

            // Public Portal Admin Management
            [
                'feature_key' => 'public_portal',
                'name_en' => 'Public Portal Administration',
                'name_bn' => 'পাবলিক পোর্টাল পরিচালনা',
                'description_en' => 'Manage public events, reports/documents, receiver accounts, payments, and complaints.',
                'description_bn' => 'পাবলিক উৎসব, নথিপত্র, পেমেন্ট মাধ্যম, অনলাইন পেমেন্ট ও অভিযোগ পরিচালনা।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'public_portal.events',
                'parent_key' => 'public_portal',
                'name_en' => 'Public Events Publishing',
                'name_bn' => 'পাবলিক উৎসব প্রকাশনা',
                'description_en' => 'Configure and publish events to the public transparency portal.',
                'description_bn' => 'পাবলিক পোর্টালে উৎসব প্রকাশ ও নিয়ন্ত্রণ।',
                'route_patterns' => ['portal.events.*'],
            ],
            [
                'feature_key' => 'public_portal.documents',
                'parent_key' => 'public_portal',
                'name_en' => 'Event Documents & Audits',
                'name_bn' => 'উৎসবের আর্থিক নথিপত্র',
                'description_en' => 'Upload and publish financial reports and event documents.',
                'description_bn' => 'আর্থিক প্রতিবেদন ও অডিট ডকুমেন্ট আপলোড।',
                'route_patterns' => ['portal.documents.*'],
            ],
            [
                'feature_key' => 'public_portal.receivers',
                'parent_key' => 'public_portal',
                'name_en' => 'Payment Receiver Accounts',
                'name_bn' => 'পেমেন্ট গ্রহণকারী হিসাব',
                'description_en' => 'Manage bank and MFS receiver accounts displayed to devotees.',
                'description_bn' => 'ভক্তদের জন্য ব্যাংক ও মোবাইল ব্যাংকিং অ্যাকাউন্ট নির্ধারণ।',
                'route_patterns' => ['portal.receivers.*'],
            ],
            [
                'feature_key' => 'public_portal.payments',
                'parent_key' => 'public_portal',
                'name_en' => 'Public Payment Submissions Review',
                'name_bn' => 'পাবলিক পেমেন্ট পর্যালোচনা',
                'description_en' => 'Verify, reject, link, or reverse devotee online payments.',
                'description_bn' => 'ভক্তদের দাখিলকৃত অনলাইন পেমেন্ট যাচাই ও অনুমোদন।',
                'route_patterns' => ['portal.payments.*'],
            ],
            [
                'feature_key' => 'public_portal.complaints',
                'parent_key' => 'public_portal',
                'name_en' => 'Donor Complaints Desk',
                'name_bn' => 'অভিযোগ ও অনুসন্ধান ডেস্ক',
                'description_en' => 'Review, assign, respond to, and resolve donor complaints.',
                'description_bn' => 'ভক্তদের অভিযোগ পর্যালোচনা, উত্তর প্রদান ও নিষ্পত্তি।',
                'route_patterns' => ['portal.complaints.*'],
            ],

            // Sevak & Volunteer Management
            [
                'feature_key' => 'volunteers',
                'name_en' => 'Sevak & Volunteer Management',
                'name_bn' => 'সেবক ও স্বেচ্ছাসেবক ব্যবস্থাপনা',
                'description_en' => 'Sevak directory, service categories, duty rosters, attendance, and reports.',
                'description_bn' => 'সেবক তালিকা, সেবা বিভাগ, দায়িত্ব বণ্টন, উপস্থিতি ও প্রতিবেদন।',
                'route_patterns' => [],
            ],
            [
                'feature_key' => 'volunteers.directory',
                'parent_key' => 'volunteers',
                'name_en' => 'Sevak Dashboard & Directory',
                'name_bn' => 'সেবক ড্যাশবোর্ড ও তালিকা',
                'description_en' => 'Volunteer overview dashboard and Sevak/Volunteer registration directory.',
                'description_bn' => 'সেবক ড্যাশবোর্ড ও নিবন্ধন তালিকা।',
                'route_patterns' => ['volunteers.dashboard', 'volunteers.index', 'volunteers.create', 'volunteers.store', 'volunteers.show', 'volunteers.edit', 'volunteers.update', 'volunteers.status.update', 'volunteers.active.search'],
            ],
            [
                'feature_key' => 'volunteers.categories',
                'parent_key' => 'volunteers',
                'name_en' => 'Service Categories & Skills',
                'name_bn' => 'সেবা বিভাগ ও দক্ষতা',
                'description_en' => 'Configure volunteer service wings and skill tags.',
                'description_bn' => 'সেবার ধরন ও দক্ষতার ক্যাটাগরি পরিচালনা।',
                'route_patterns' => ['volunteers.categories.*'],
            ],
            [
                'feature_key' => 'volunteers.duties',
                'parent_key' => 'volunteers',
                'name_en' => 'Duty Assignments & Schedule Roster',
                'name_bn' => 'দায়িত্ব বণ্টন ও সময়সূচি',
                'description_en' => 'Assign duties, manage shift schedules, and detect overlaps.',
                'description_bn' => 'অনুষ্ঠানভিত্তিক সেবা দায়িত্ব বণ্টন ও রোস্টার।',
                'route_patterns' => ['volunteers.duties.*'],
            ],
            [
                'feature_key' => 'volunteers.attendance',
                'parent_key' => 'volunteers',
                'name_en' => 'Duty Attendance',
                'name_bn' => 'দায়িত্বের উপস্থিতি',
                'description_en' => 'Track attendance and check-in/out records for duty assignments.',
                'description_bn' => 'সেবা দায়িত্বে উপস্থিতি ও সময় লিপিবদ্ধকরণ।',
                'route_patterns' => ['volunteers.attendance.*'],
            ],
            [
                'feature_key' => 'volunteers.reports',
                'parent_key' => 'volunteers',
                'name_en' => 'Seva Reports & Exports',
                'name_bn' => 'সেবা প্রতিবেদন ও এক্সপোর্ট',
                'description_en' => 'Summary, event duties, attendance analytics, and CSV exports.',
                'description_bn' => 'সেবা পরিসংখ্যান, ইতিহাস ও সিএসভি এক্সপোর্ট।',
                'route_patterns' => ['volunteers.reports.*'],
            ],

            // Audit Logs (Admin Portal Governance)
            [
                'feature_key' => 'audit_logs',
                'name_en' => 'Portal Audit Logs Viewer',
                'name_bn' => 'অডিট লগ ও নিরীক্ষা দর্শন',
                'description_en' => 'Access system audit logs viewer within the Admin Portal.',
                'description_bn' => 'অ্যাডমিন পোর্টাল থেকে নিরাপত্তা ও অডিট লগ পর্যালোচনা।',
                'route_patterns' => ['admin.audit-logs'],
            ],
        ];
    }
}
