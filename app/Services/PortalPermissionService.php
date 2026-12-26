<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\SystemAdmin;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PortalPermissionService
{
    public const CACHE_KEY_ACTIVE_MAP = 'permissions.active_map';

    /**
     * Authoritative Parent -> Child permission hierarchy per module.
     *
     * @var array<string, array<int, string>>
     */
    public const PERMISSION_HIERARCHY = [
        // System Governance
        'view_admin_dashboard' => ['manage_users', 'manage_roles', 'view_audit_logs', 'manage_settings'],

        // People & Committees
        'view_people' => ['manage_people', 'manage_committee', 'view_devotee_passwords', 'update_devotee_passwords'],

        // Puja & Events
        'view_events' => ['manage_events', 'manage_event_categories', 'close_events', 'reopen_events', 'adjust_closed_events', 'view_event_audit'],

        // Collections & Receipts
        'view_pledges' => ['manage_pledges'],
        'view_collections' => ['record_collections', 'verify_collections', 'reverse_collections', 'view_sensitive_payment_details', 'view_collection_reports'],
        'view_receipts' => ['print_receipts'],
        'view_committee_contributions' => ['manage_committee_contributions'],

        // Finance & Accounting
        'view_finance_dashboard' => ['view_journals', 'view_financial_reports', 'record_donations', 'verify_transactions', 'post_transactions', 'reverse_transactions', 'manage_opening_balances', 'close_accounting_period'],
        'view_accounts' => ['manage_accounts'],
        'view_income' => ['record_income'],
        'view_expenses' => ['record_expenses', 'approve_expenses', 'manage_expenses'],
        'view_transfers' => ['manage_transfers'],

        // Budget & Procurement
        'view_budgets' => ['manage_budgets', 'approve_budgets'],
        'view_vendors' => ['manage_vendors'],
        'view_purchase_requests' => ['manage_purchase_requests', 'approve_purchase_requests'],
        'view_purchase_orders' => ['manage_purchase_orders', 'approve_purchase_orders'],
        'view_vendor_bills' => ['manage_vendor_bills', 'verify_vendor_bills', 'approve_vendor_bills', 'cancel_vendor_bills'],
        'view_vendor_payments' => ['manage_vendor_payments', 'submit_vendor_payments', 'verify_vendor_payments', 'approve_vendor_payments', 'post_vendor_payments', 'cancel_vendor_payments', 'reverse_vendor_payments'],
        'view_procurement_reports' => ['view_purchase_requisition_reports', 'view_purchase_order_reports', 'view_outstanding_vendor_bill_reports', 'export_procurement_reports'],

        // Public Portal
        'view_public_events' => ['manage_public_events', 'publish_public_events'],
        'view_event_documents' => ['manage_event_documents', 'publish_event_documents', 'delete_event_documents'],
        'view_receiver_accounts' => ['manage_receiver_accounts', 'verify_receiver_accounts'],
        'view_public_payments' => ['verify_public_payments', 'reject_public_payments'],
        'view_complaints' => ['manage_complaints', 'respond_complaints', 'assign_complaints', 'resolve_complaints'],

        // Sevaks & Volunteers
        'view_sevaks_volunteers' => ['create_sevaks_volunteers', 'edit_sevaks_volunteers', 'manage_sevak_volunteer_status', 'manage_service_categories'],
        'view_duty_assignments' => ['create_duty_assignments', 'edit_duty_assignments', 'cancel_duty_assignments', 'manage_duty_attendance', 'complete_duty_assignments'],
        'view_sevak_volunteer_reports' => ['export_sevak_volunteer_reports'],

        // Venues & Operations
        'view_venues' => ['manage_venue_bookings'],
        'view_daily_tasks' => ['manage_daily_ops'],

        // Devotee Portal
        'view_devotee_dashboard' => ['manage_devotee_profile', 'view_devotee_payments', 'submit_public_payment', 'manage_devotee_complaints'],
    ];

    /**
     * Authoritative portal definitions and their mapped role slugs.
     *
     * @var array<string, array{key: string, primary_role: string, roles: array<int, string>, label_en: string, label_bn: string, icon: string}>
     */
    public const PORTALS = [
        'admin' => [
            'key' => 'admin',
            'primary_role' => 'temple_admin',
            'roles' => ['temple_admin', 'super_admin'],
            'label_en' => 'Admin Portal',
            'label_bn' => 'অ্যাডমিন পোর্টাল',
            'icon' => 'bi-shield-lock',
        ],
        'treasurer' => [
            'key' => 'treasurer',
            'primary_role' => 'treasurer',
            'roles' => ['treasurer'],
            'label_en' => 'Treasurer Portal',
            'label_bn' => 'কোষাধ্যক্ষ পোর্টাল',
            'icon' => 'bi-cash-coin',
        ],
        'devotee' => [
            'key' => 'devotee',
            'primary_role' => 'devotee',
            'roles' => ['devotee'],
            'label_en' => 'Devotee Portal',
            'label_bn' => 'ভক্ত পোর্টাল',
            'icon' => 'bi-person-heart',
        ],
        'committee' => [
            'key' => 'committee',
            'primary_role' => 'committee_member',
            'roles' => ['committee_member'],
            'label_en' => 'Committee Portal',
            'label_bn' => 'কমিটি পোর্টাল',
            'icon' => 'bi-award',
        ],
    ];

    /**
     * Get portal configuration metadata by key.
     */
    public function getPortal(string $portalKey): array
    {
        if (! isset(self::PORTALS[$portalKey])) {
            abort(404);
        }

        return self::PORTALS[$portalKey];
    }

    /**
     * Resolve cached map of [permission_slug => is_active].
     *
     * @return array<string, bool>
     */
    public function getActivePermissionMap(): array
    {
        try {
            if (! Schema::hasTable('permissions')) {
                return [];
            }

            if (! app()->runningUnitTests() && app()->bound('request')) {
                $attrs = request()->attributes;
                if ($attrs->has(self::CACHE_KEY_ACTIVE_MAP)) {
                    return $attrs->get(self::CACHE_KEY_ACTIVE_MAP);
                }
            }

            $hasIsActive = Schema::hasColumn('permissions', 'is_active');

            $map = ! $hasIsActive
                ? Permission::query()
                    ->pluck('slug')
                    ->mapWithKeys(fn (string $slug) => [$slug => true])
                    ->all()
                : Permission::query()
                    ->get(['slug', 'is_active'])
                    ->mapWithKeys(fn (Permission $p) => [$p->slug => (bool) $p->is_active])
                    ->all();

            if (! app()->runningUnitTests() && app()->bound('request')) {
                request()->attributes->set(self::CACHE_KEY_ACTIVE_MAP, $map);
            }

            return $map;
        } catch (\Throwable) {
            return [];
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ACTIVE_MAP);

        if (app()->bound('request')) {
            request()->attributes->remove(self::CACHE_KEY_ACTIVE_MAP);
        }
    }

    /**
     * Register a new central permission.
     */
    public function createPermission(array $data, ?SystemAdmin $actor = null): Permission
    {
        $permission = DB::transaction(function () use ($data) {
            $slug = strtolower(trim((string) $data['slug']));
            $nameEn = trim((string) $data['name_en']);
            $nameBn = ! empty($data['name_bn']) ? trim((string) $data['name_bn']) : $nameEn;
            $descEn = isset($data['description_en']) ? trim((string) $data['description_en']) : null;
            $descBn = ! empty($data['description_bn']) ? trim((string) $data['description_bn']) : $descEn;

            $permission = Permission::create([
                'slug' => $slug,
                'module' => strtolower(trim((string) $data['module'])),
                'name_en' => $nameEn,
                'name_bn' => $nameBn,
                'description_en' => $descEn !== '' ? $descEn : null,
                'description_bn' => $descBn !== '' ? $descBn : null,
                'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
            ]);

            AuditLogger::log(
                'system_admin.permission.created',
                "System Admin registered central permission '{$permission->slug}' in module '{$permission->module}'.",
                $permission,
                [
                    'slug' => $permission->slug,
                    'module' => $permission->module,
                    'is_active' => $permission->is_active,
                ]
            );

            return $permission;
        });

        $this->clearCache();

        return $permission;
    }

    /**
     * Toggle active status of a central permission.
     */
    public function togglePermissionStatus(Permission $permission, bool $isActive, ?SystemAdmin $actor = null): Permission
    {
        DB::transaction(function () use ($permission, $isActive) {
            $before = (bool) $permission->is_active;
            $permission->update(['is_active' => $isActive]);

            AuditLogger::log(
                'system_admin.permission.status_updated',
                'System Admin '.($isActive ? 'activated' : 'deactivated')." central permission '{$permission->slug}'.",
                $permission,
                [
                    'slug' => $permission->slug,
                    'before' => $before,
                    'after' => $isActive,
                ]
            );
        });

        $this->clearCache();

        return $permission->refresh();
    }

    /**
     * Retrieve permissions grouped/ordered along with enabled state for a given portal.
     */
    public function getPermissionsForPortal(string $portalKey): Collection
    {
        $portal = $this->getPortal($portalKey);
        $primaryRole = Role::with('permissions')->where('slug', $portal['primary_role'])->first();
        $assignedIds = $primaryRole ? $primaryRole->permissions->pluck('id')->all() : [];

        return Permission::query()
            ->orderBy('module')
            ->orderBy('name_en')
            ->get()
            ->map(function (Permission $perm) use ($assignedIds) {
                $perm->setAttribute('is_assigned_to_portal', in_array($perm->id, $assignedIds, true));

                return $perm;
            });
    }

    /**
     * Independently enable or disable a permission for a specific portal.
     */
    public function setPortalPermission(string $portalKey, Permission $permission, bool $enabled, ?SystemAdmin $actor = null): bool
    {
        $portal = $this->getPortal($portalKey);

        DB::transaction(function () use ($portal, $portalKey, $permission, $enabled) {
            $roles = Role::whereIn('slug', $portal['roles'])->get();

            foreach ($roles as $role) {
                if ($enabled) {
                    $role->permissions()->syncWithoutDetaching([$permission->id]);
                } else {
                    $role->permissions()->detach($permission->id);
                }
                $role->load('permissions');
            }

            AuditLogger::log(
                'system_admin.portal_permission.toggled',
                'System Admin '.($enabled ? 'enabled' : 'disabled')." permission '{$permission->slug}' for {$portalKey} portal.",
                $permission,
                [
                    'portal' => $portalKey,
                    'permission_slug' => $permission->slug,
                    'roles_affected' => $portal['roles'],
                    'enabled' => $enabled,
                ]
            );
        });

        $this->clearCache();

        return $enabled;
    }

    /**
     * Enable or disable multiple permissions atomically for a specific portal.
     *
     * @param  array<int, int>  $permissionIds
     */
    public function setPortalPermissionsBulk(string $portalKey, array $permissionIds, bool $enabled, ?SystemAdmin $actor = null): int
    {
        $portal = $this->getPortal($portalKey);
        $permissions = Permission::whereIn('id', array_values(array_unique($permissionIds)))->get();

        if ($permissions->isEmpty()) {
            return 0;
        }

        $ids = $permissions->pluck('id')->all();

        DB::transaction(function () use ($portal, $portalKey, $permissions, $ids, $enabled) {
            $roles = Role::whereIn('slug', $portal['roles'])->get();

            foreach ($roles as $role) {
                if ($enabled) {
                    $role->permissions()->syncWithoutDetaching($ids);
                } else {
                    $role->permissions()->detach($ids);
                }
                $role->load('permissions');
            }

            AuditLogger::log(
                'system_admin.portal_permission.bulk_toggled',
                'System Admin '.($enabled ? 'enabled' : 'disabled').' '.count($ids)." permissions for {$portalKey} portal.",
                $permissions->first(),
                [
                    'portal' => $portalKey,
                    'permission_slugs' => $permissions->pluck('slug')->all(),
                    'roles_affected' => $portal['roles'],
                    'enabled' => $enabled,
                ]
            );
        });

        $this->clearCache();

        return count($ids);
    }

    /**
     * Arrange a module's permissions into Parent -> Child hierarchical nodes.
     *
     * @return array<int, array{parent: Permission, children: Collection<int, Permission>}>
     */
    public function buildModuleHierarchy(Collection $modulePermissions): array
    {
        $bySlug = $modulePermissions->keyBy('slug');
        $consumed = [];
        $nodes = [];

        foreach (self::PERMISSION_HIERARCHY as $parentSlug => $childSlugs) {
            if (! $bySlug->has($parentSlug)) {
                continue;
            }

            $parent = $bySlug->get($parentSlug);
            $consumed[$parentSlug] = true;

            $children = collect();
            foreach ($childSlugs as $childSlug) {
                if ($bySlug->has($childSlug) && ! isset($consumed[$childSlug])) {
                    $children->push($bySlug->get($childSlug));
                    $consumed[$childSlug] = true;
                }
            }

            $nodes[] = [
                'parent' => $parent,
                'children' => $children,
            ];
        }

        foreach ($modulePermissions as $perm) {
            if (! isset($consumed[$perm->slug])) {
                $nodes[] = [
                    'parent' => $perm,
                    'children' => collect(),
                ];
            }
        }

        return $nodes;
    }

    /**
     * Available modules list for permission creation & grouping.
     *
     * @return array<string, string>
     */
    public function getAvailableModules(): array
    {
        $defaults = [
            'system' => 'System Governance',
            'people' => 'People & Committees',
            'events' => 'Puja & Events',
            'collections' => 'Collections & Receipts',
            'donations' => 'Collections & Pledges',
            'finance' => 'Finance & Accounting',
            'procurement' => 'Budget & Procurement',
            'public_portal' => 'Public Portal',
            'volunteers' => 'Sevaks & Volunteers',
            'devotee' => 'Devotee Portal',
            'committee' => 'Committee Portal',
            'reports' => 'Reports & Analytics',
            'venues' => 'Venues & Halls',
            'operations' => 'Daily Operations',
        ];

        if (Schema::hasTable('permissions')) {
            $existing = Permission::query()->distinct()->pluck('module')->filter()->all();
            foreach ($existing as $mod) {
                if (! isset($defaults[$mod])) {
                    $defaults[$mod] = ucwords(str_replace('_', ' ', $mod));
                }
            }
        }

        return $defaults;
    }
}
