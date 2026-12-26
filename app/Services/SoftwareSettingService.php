<?php

namespace App\Services;

use App\Models\SoftwareSetting;
use App\Models\SystemAdmin;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SoftwareSettingService
{
    public const CACHE_KEY = 'software_settings.current';

    /**
     * Retrieve the current cached software branding settings with safe fallbacks.
     *
     * @return object{
     *   software_name: string,
     *   software_subtitle: string,
     *   has_custom_name: bool,
     *   has_custom_subtitle: bool,
     *   primary_color: string,
     *   primary_color_dark: string,
     *   secondary_color: string,
     *   logo_path: ?string,
     *   logo_url: ?string,
     *   favicon_path: ?string,
     *   favicon_url: ?string,
     * }
     */
    public function current(): object
    {
        $record = $this->getCachedRecord();

        $customName = $record?->software_name ? trim((string) $record->software_name) : '';
        $customSubtitle = $record?->software_subtitle ? trim((string) $record->software_subtitle) : '';

        $primaryColor = $this->normalizeHexColor($record?->primary_color, SoftwareSetting::DEFAULT_PRIMARY_COLOR);
        $secondaryColor = $this->normalizeHexColor($record?->secondary_color, SoftwareSetting::DEFAULT_SECONDARY_COLOR);

        return (object) [
            'software_name' => $customName !== '' ? $customName : __('common.app_name'),
            'software_subtitle' => $customSubtitle !== '' ? $customSubtitle : __('common.app_subtitle'),
            'has_custom_name' => $customName !== '',
            'has_custom_subtitle' => $customSubtitle !== '',
            'raw_software_name' => $customName,
            'raw_software_subtitle' => $customSubtitle,
            'primary_color' => $primaryColor,
            'primary_color_dark' => $this->darkenHexColor($primaryColor, 26),
            'secondary_color' => $secondaryColor,
            'logo_path' => $record?->logo_path,
            'logo_url' => ! empty($record?->logo_path) ? asset('storage/'.$record->logo_path) : null,
            'favicon_path' => $record?->favicon_path,
            'favicon_url' => ! empty($record?->favicon_path) ? asset('storage/'.$record->favicon_path) : null,
        ];
    }

    /**
     * Retrieve raw SoftwareSetting model or null.
     */
    public function getModel(): ?SoftwareSetting
    {
        return $this->getCachedRecord();
    }

    /**
     * Update central software branding settings safely in a transaction.
     * Old assets are only deleted after database persistence succeeds.
     */
    public function update(
        array $validated,
        ?UploadedFile $logoFile = null,
        ?UploadedFile $faviconFile = null,
        bool $removeLogo = false,
        bool $removeFavicon = false,
        ?SystemAdmin $actor = null
    ): SoftwareSetting {
        $existing = SoftwareSetting::where('singleton_key', SoftwareSetting::SINGLETON_KEY)->first();
        $oldLogoPath = $existing?->logo_path;
        $oldFaviconPath = $existing?->favicon_path;

        $newLogoPath = null;
        $newFaviconPath = null;

        if ($logoFile && $logoFile->isValid()) {
            $newLogoPath = $logoFile->store('branding/logos', 'public');
        }

        if ($faviconFile && $faviconFile->isValid()) {
            $newFaviconPath = $faviconFile->store('branding/favicons', 'public');
        }

        try {
            $setting = DB::transaction(function () use (
                $existing,
                $validated,
                $newLogoPath,
                $newFaviconPath,
                $removeLogo,
                $removeFavicon,
                $actor
            ) {
                $record = $existing ?? new SoftwareSetting([
                    'singleton_key' => SoftwareSetting::SINGLETON_KEY,
                ]);

                $before = [
                    'software_name' => $record->software_name,
                    'software_subtitle' => $record->software_subtitle,
                    'primary_color' => $record->primary_color,
                    'secondary_color' => $record->secondary_color,
                    'logo_path' => $record->logo_path,
                    'favicon_path' => $record->favicon_path,
                ];

                $record->software_name = isset($validated['software_name']) ? trim((string) $validated['software_name']) : null;
                $record->software_subtitle = isset($validated['software_subtitle']) ? trim((string) $validated['software_subtitle']) : null;
                $record->primary_color = $this->normalizeHexColor($validated['primary_color'] ?? null, SoftwareSetting::DEFAULT_PRIMARY_COLOR);
                $record->secondary_color = $this->normalizeHexColor($validated['secondary_color'] ?? null, SoftwareSetting::DEFAULT_SECONDARY_COLOR);

                if ($newLogoPath !== null) {
                    $record->logo_path = $newLogoPath;
                } elseif ($removeLogo) {
                    $record->logo_path = null;
                }

                if ($newFaviconPath !== null) {
                    $record->favicon_path = $newFaviconPath;
                } elseif ($removeFavicon) {
                    $record->favicon_path = null;
                }

                $record->updated_by_system_admin_id = $actor?->id;
                $record->save();

                AuditLogger::log(
                    'system_admin.software_settings.updated',
                    'System Admin updated global software branding settings.',
                    $record,
                    [
                        'before' => $before,
                        'after' => [
                            'software_name' => $record->software_name,
                            'software_subtitle' => $record->software_subtitle,
                            'primary_color' => $record->primary_color,
                            'secondary_color' => $record->secondary_color,
                            'logo_changed' => $newLogoPath !== null || $removeLogo,
                            'favicon_changed' => $newFaviconPath !== null || $removeFavicon,
                        ],
                    ]
                );

                return $record;
            });
        } catch (\Throwable $e) {
            if ($newLogoPath && Storage::disk('public')->exists($newLogoPath)) {
                Storage::disk('public')->delete($newLogoPath);
            }
            if ($newFaviconPath && Storage::disk('public')->exists($newFaviconPath)) {
                Storage::disk('public')->delete($newFaviconPath);
            }

            throw $e;
        }

        // Remove obsolete files strictly after transaction commit
        if (($newLogoPath !== null || $removeLogo) && $oldLogoPath && $oldLogoPath !== $setting->logo_path) {
            if (Storage::disk('public')->exists($oldLogoPath)) {
                Storage::disk('public')->delete($oldLogoPath);
            }
        }

        if (($newFaviconPath !== null || $removeFavicon) && $oldFaviconPath && $oldFaviconPath !== $setting->favicon_path) {
            if (Storage::disk('public')->exists($oldFaviconPath)) {
                Storage::disk('public')->delete($oldFaviconPath);
            }
        }

        $this->clearCache();

        return $setting;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);

        if (app()->bound('request')) {
            request()->attributes->remove(self::CACHE_KEY);
        }
    }

    protected function getCachedRecord(): ?SoftwareSetting
    {
        try {
            if (! Schema::hasTable('software_settings')) {
                return null;
            }

            if (! app()->runningUnitTests() && app()->bound('request')) {
                $attrs = request()->attributes;
                if ($attrs->has(self::CACHE_KEY)) {
                    return $attrs->get(self::CACHE_KEY);
                }

                $record = SoftwareSetting::where('singleton_key', SoftwareSetting::SINGLETON_KEY)->first();
                $attrs->set(self::CACHE_KEY, $record);

                return $record;
            }

            return SoftwareSetting::where('singleton_key', SoftwareSetting::SINGLETON_KEY)->first();
        } catch (\Throwable) {
            return null;
        }
    }

    protected function normalizeHexColor(?string $color, string $default): string
    {
        $color = trim((string) $color);
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1) {
            return strtolower($color);
        }

        return $default;
    }

    protected function darkenHexColor(string $hex, int $percent): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) !== 6) {
            return SoftwareSetting::DEFAULT_PRIMARY_COLOR;
        }

        $factor = max(0, min(100, 100 - $percent)) / 100;
        $r = (int) round(hexdec(substr($hex, 0, 2)) * $factor);
        $g = (int) round(hexdec(substr($hex, 2, 2)) * $factor);
        $b = (int) round(hexdec(substr($hex, 4, 2)) * $factor);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
