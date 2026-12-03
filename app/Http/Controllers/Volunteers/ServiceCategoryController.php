<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteers\StoreServiceCategoryRequest;
use App\Http\Requests\Volunteers\UpdateServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceCategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:manage_service_categories'),
        ];
    }

    /**
     * Display service categories list.
     */
    public function index(Request $request): View
    {
        $categories = ServiceCategory::query()
            ->withCount(['volunteerProfiles', 'dutyAssignments'])
            ->ordered()
            ->get();

        return view('volunteers.categories.index', compact('categories'));
    }

    /**
     * Store a newly created service category.
     */
    public function store(StoreServiceCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name_en']);
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $category = ServiceCategory::create($data);

        AuditLogger::log(
            'create_service_category',
            "Created service category {$category->name_en} ({$category->slug})",
            $category
        );

        return redirect()->route('volunteers.categories.index')
            ->with('success', __('volunteers.category_created_successfully'));
    }

    /**
     * Update the specified service category.
     */
    public function update(UpdateServiceCategoryRequest $request, ServiceCategory $category): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name_en']);
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['updated_by'] = auth()->id();

        $category->update($data);

        AuditLogger::log(
            'update_service_category',
            "Updated service category {$category->name_en} ({$category->slug})",
            $category
        );

        return redirect()->route('volunteers.categories.index')
            ->with('success', __('volunteers.category_updated_successfully'));
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(ServiceCategory $category): RedirectResponse
    {
        $category->update([
            'is_active' => ! $category->is_active,
            'updated_by' => auth()->id(),
        ]);

        AuditLogger::log(
            'toggle_service_category_status',
            "Toggled service category {$category->name_en} status to ".($category->is_active ? 'active' : 'inactive'),
            $category
        );

        return redirect()->route('volunteers.categories.index')
            ->with('success', __('volunteers.status_updated_successfully'));
    }
}
