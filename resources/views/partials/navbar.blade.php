<header class="app-navbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" id="sidebarToggleBtn" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="d-none d-md-flex align-items-center text-muted small">
            <i class="bi bi-geo-alt-fill me-1" style="color: var(--brand-primary);"></i>
            <span>{{ $appBranding->software_subtitle }}</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <!-- Language Switcher -->
        <div class="d-flex align-items-center bg-light rounded-pill p-1 border">
            <a href="{{ route('lang.switch', 'en') }}"
               class="lang-badge {{ app()->getLocale() === 'en' ? 'active' : '' }}"
               title="Switch to English">
                EN
            </a>
            <a href="{{ route('lang.switch', 'bn') }}"
               class="lang-badge {{ app()->getLocale() === 'bn' ? 'active' : '' }}"
               title="বাংলায় পরিবর্তন করুন">
                বাং
            </a>
        </div>

        @auth
            @include('partials.header-profile-dropdown')
        @else
            <a href="{{ route('login') }}" class="btn btn-sm temple-btn-maroon">
                <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('nav.login') }}
            </a>
        @endauth
    </div>
</header>
