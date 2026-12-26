@auth
    @php
        $headerUser = Auth::user();
        $headerPhoto = $headerUser->photo_url ?? $headerUser->person?->photo_url;
        $headerInitials = $headerUser->initials;
        $headerProfileRoute = ($headerUser->hasRole('devotee') && !$headerUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer'])) 
            ? route('devotee.profile') 
            : route('profile.edit');
    @endphp

    <div class="dropdown header-profile-dropdown-wrapper">
        <button class="header-profile-trigger btn p-1 d-flex align-items-center border-0 bg-transparent rounded-pill" 
                type="button" 
                id="headerProfileDropdownBtn" 
                data-bs-toggle="dropdown" 
                data-bs-auto-close="true"
                aria-expanded="false" 
                title="{{ $headerUser->name }}">
            
            <!-- Circular Avatar -->
            <div class="header-profile-avatar flex-shrink-0">
                @if(!empty($headerPhoto))
                    <img src="{{ $headerPhoto }}" 
                         alt="{{ $headerUser->name }}" 
                         class="header-avatar-img w-100 h-100 object-fit-cover rounded-circle"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">
                    <span class="header-profile-initials d-none w-100 h-100 d-flex align-items-center justify-content-center text-white fw-bold">
                        {{ $headerInitials }}
                    </span>
                @else
                    <span class="header-profile-initials w-100 h-100 d-flex align-items-center justify-content-center text-white fw-bold">
                        {{ $headerInitials }}
                    </span>
                @endif
            </div>

            <!-- Small Dropdown Arrow -->
            <i class="bi bi-chevron-down header-profile-chevron ms-1"></i>
        </button>

        <!-- Dropdown Menu -->
        <ul class="dropdown-menu dropdown-menu-end shadow-sm header-profile-dropdown" aria-labelledby="headerProfileDropdownBtn">
            
            <!-- 1. User Name (Dropdown Header / Profile Identity Section) -->
            <li class="header-profile-identity px-3 py-2 border-bottom mb-1">
                <div class="fw-bold text-dark text-truncate" title="{{ $headerUser->name }}" style="font-size: 0.875rem;">
                    {{ $headerUser->name }}
                </div>
                @if(!empty($headerUser->email))
                    <div class="text-muted small text-truncate" title="{{ $headerUser->email }}" style="font-size: 0.75rem;">
                        {{ $headerUser->email }}
                    </div>
                @endif
                <div class="mt-1">
                    <span class="badge rounded-pill" style="background-color: rgba(var(--brand-primary-rgb), 0.1); color: var(--brand-primary); font-size: 0.68rem; border: 1px solid rgba(var(--brand-primary-rgb), 0.2);">
                        {{ $headerUser->primary_role_title }}
                    </span>
                </div>
            </li>

            <!-- 2. My Profile -->
            <li>
                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ $headerProfileRoute }}">
                    <i class="bi bi-person text-primary"></i>
                    <span>{{ __('nav.my_profile') }}</span>
                </a>
            </li>

            <!-- 3. Settings (if existing route is available) -->
            @if(Route::has('settings') || Route::has('settings.index') || Route::has('admin.settings'))
                <li>
                    <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ Route::has('settings') ? route('settings') : (Route::has('settings.index') ? route('settings.index') : route('admin.settings')) }}">
                        <i class="bi bi-gear text-secondary"></i>
                        <span>{{ __('nav.account_settings') }}</span>
                    </a>
                </li>
            @endif

            <li><hr class="dropdown-divider my-1"></li>

            <!-- 4. Logout (POST with CSRF) -->
            <li>
                <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2 w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>{{ __('nav.logout') }}</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
@endauth
