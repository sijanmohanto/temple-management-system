@extends('layouts.public')

@section('title', __('portal.public.home') . ' — ' . $appBranding->software_name)

@push('styles')
<style>
    /* Mobile-First Fluid Typography & Section Elegance */
    .hero-title-fluid {
        font-size: clamp(1.6rem, 5.4vw, 2.85rem);
        line-height: 1.18;
    }

    .hero-desc-fluid {
        font-size: clamp(0.94rem, 2.6vw, 1.16rem);
    }

    .section-title-fluid {
        font-size: clamp(1.12rem, 4.1vw, 1.65rem);
    }

    @media (max-width: 575.98px) {
        .sacred-hero {
            padding: 2.85rem 1.1rem 1.65rem !important;
            border-radius: 1rem !important;
        }
        .hero-toran-bar,
        .hero-toran-svg {
            height: 30px;
        }
        .hero-mandala-backdrop {
            width: 240px;
            height: 240px;
            right: -50px;
            top: -35px;
            opacity: 0.10;
        }
        .hero-invocation-pill {
            font-size: 0.74rem;
            padding: 0.28rem 0.7rem;
        }
        .sacred-heritage-band {
            padding: 1.5rem 0.9rem !important;
            border-radius: 1rem;
        }
        .sacred-symbol-emblem {
            width: 50px;
            height: 50px;
            padding: 8px;
            margin-bottom: 0.6rem;
        }
        .sacred-symbol-card h3 {
            font-size: 0.86rem;
        }
        .sacred-symbol-card p {
            font-size: 0.74rem;
            line-height: 1.38;
        }
        .alpona-divider {
            margin: 1.65rem 0;
        }
        .section-sacred-icon {
            width: 30px;
            height: 30px;
        }
        .cta-shikhar-watermark {
            width: 195px;
            height: 98px;
        }
    }

    @media (max-width: 767.98px) {
        .hero-actions .btn,
        .sanctum-cta-actions .btn {
            font-size: 0.82rem !important;
            padding: 0.44rem 0.95rem !important;
            border-radius: 999px !important;
            white-space: nowrap;
        }
        .hero-actions .btn-primary-hero {
            font-size: 0.88rem !important;
            padding: 0.52rem 1.25rem !important;
        }
        .sacred-completed-card .btn {
            font-size: 0.78rem !important;
            padding: 0.34rem 0.78rem !important;
        }
    }

    /* Translucent Silk Navbar over Textured Canvas */
    header .public-navbar {
        background: linear-gradient(90deg, rgba(255, 250, 244, 0.94) 0%, rgba(255, 246, 235, 0.96) 50%, rgba(255, 250, 244, 0.94) 100%) !important;
        backdrop-filter: blur(12px);
        box-shadow: 0 10px 28px -10px rgba(var(--brand-primary-rgb), 0.22) !important;
    }

    /* Sacred Hero Sanctuary */
    .sacred-hero {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 85% 22%, rgba(var(--brand-secondary-rgb), 0.30) 0%, transparent 48%),
            radial-gradient(circle at 12% 85%, rgba(var(--brand-secondary-rgb), 0.18) 0%, transparent 42%),
            linear-gradient(135deg, var(--brand-primary-dark) 0%, var(--brand-primary) 58%, #3c090e 100%);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.38);
        box-shadow: 0 24px 55px -12px rgba(var(--brand-primary-rgb), 0.42), 0 12px 26px -8px rgba(var(--brand-secondary-rgb), 0.25) !important;
    }

    .hero-toran-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 38px;
        pointer-events: none;
        z-index: 2;
        opacity: 0.92;
    }

    .hero-toran-svg {
        width: 100%;
        height: 38px;
        display: block;
    }

    .hero-mandala-backdrop {
        position: absolute;
        right: -70px;
        top: -55px;
        width: 440px;
        height: 440px;
        color: #ffffff;
        opacity: 0.08;
        pointer-events: none;
        animation: sacredSpin 64s linear infinite;
    }

    .hero-invocation-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
        background: rgba(var(--brand-secondary-rgb), 0.2);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.55);
        color: #fffbeb;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .sanctuary-showcase-card {
        position: relative;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.13) 0%, rgba(0, 0, 0, 0.28) 100%);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.48);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28), inset 0 0 28px rgba(var(--brand-secondary-rgb), 0.14);
        backdrop-filter: blur(8px);
    }

    .sanctuary-halo {
        position: relative;
        width: 146px;
        height: 146px;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sanctuary-halo-ring {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 2px dashed rgba(var(--brand-secondary-rgb), 0.72);
        animation: sacredSpin 38s linear infinite;
    }

    .sanctuary-diya-flank {
        width: 42px;
        height: 42px;
        animation: diyaFlicker 2.8s ease-in-out infinite alternate;
    }

    /* Symmetrical Alpona Section Divider */
    .alpona-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin: 2.5rem 0;
    }

    .alpona-divider-line {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(var(--brand-secondary-rgb), 0.65), rgba(var(--brand-primary-rgb), 0.35), transparent);
    }

    .alpona-divider-medallion {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: radial-gradient(circle, #fffdf9 0%, rgba(var(--brand-secondary-rgb), 0.16) 100%);
        border: 1.5px solid rgba(var(--brand-secondary-rgb), 0.65);
        box-shadow: 0 8px 20px -4px rgba(var(--brand-primary-rgb), 0.18), 0 0 0 4px rgba(var(--brand-secondary-rgb), 0.10);
        padding: 6px;
    }

    /* Sacred Symbols Showcase Section — Frosted Translucent Glass over Animated Shadows */
    .sacred-heritage-band {
        position: relative;
        background:
            radial-gradient(circle at 12% 15%, rgba(var(--brand-primary-rgb), 0.08) 0%, transparent 48%),
            radial-gradient(circle at 88% 85%, rgba(var(--brand-secondary-rgb), 0.14) 0%, transparent 50%),
            rgba(255, 252, 248, 0.84);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.38);
        border-radius: 1.25rem;
        box-shadow: 0 22px 48px -14px rgba(var(--brand-primary-rgb), 0.18), 0 10px 24px -8px rgba(var(--brand-secondary-rgb), 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
        overflow: hidden;
    }

    .sacred-symbol-card {
        background: rgba(255, 253, 250, 0.90);
        border: 1px solid rgba(var(--brand-primary-rgb), 0.11);
        border-top: 3px solid var(--brand-secondary);
        border-radius: 1rem;
        box-shadow: 0 10px 24px -8px rgba(var(--brand-primary-rgb), 0.13);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        height: 100%;
    }

    .sacred-symbol-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 36px -10px rgba(var(--brand-primary-rgb), 0.24), 0 6px 16px -4px rgba(var(--brand-secondary-rgb), 0.18);
        border-color: rgba(var(--brand-secondary-rgb), 0.72);
    }

    .sacred-symbol-emblem {
        width: 68px;
        height: 68px;
        margin: 0 auto 0.85rem;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(var(--brand-secondary-rgb), 0.16) 0%, rgba(var(--brand-primary-rgb), 0.05) 100%);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 11px;
        transition: transform 0.28s ease;
    }

    .sacred-symbol-card:hover .sacred-symbol-emblem {
        transform: scale(1.08);
    }

    /* Value Pillar Cards & Daily Schedule */
    .temple-pillar-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(150deg, rgba(255, 253, 250, 0.96) 0%, rgba(var(--brand-primary-rgb), 0.06) 100%);
        border: 1px solid rgba(var(--brand-primary-rgb), 0.13);
        border-top: 3px solid var(--brand-primary);
        box-shadow: 0 14px 30px -10px rgba(var(--brand-primary-rgb), 0.16) !important;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .temple-pillar-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 38px -10px rgba(var(--brand-primary-rgb), 0.24) !important;
    }

    .pillar-corner-lotus {
        position: absolute;
        right: -12px;
        bottom: -14px;
        width: 72px;
        height: 72px;
        opacity: 0.09;
        pointer-events: none;
    }

    .aarti-schedule-card {
        background:
            radial-gradient(circle at 95% 15%, rgba(var(--brand-secondary-rgb), 0.20) 0%, transparent 45%),
            linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.12) 0%, rgba(var(--brand-secondary-rgb), 0.16) 55%, rgba(var(--brand-primary-rgb), 0.09) 100%),
            #fffaf3;
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.48);
        border-radius: 1rem;
        box-shadow: 0 18px 36px -12px rgba(var(--brand-primary-rgb), 0.18) !important;
    }

    .aarti-slot {
        background: linear-gradient(145deg, rgba(255, 253, 250, 0.96) 0%, rgba(var(--brand-secondary-rgb), 0.07) 100%);
        border: 1px solid rgba(var(--brand-primary-rgb), 0.12);
        border-left: 3px solid var(--brand-secondary);
        border-radius: 0.75rem;
        box-shadow: 0 8px 18px -6px rgba(var(--brand-primary-rgb), 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .aarti-slot:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -8px rgba(var(--brand-primary-rgb), 0.20);
    }

    /* Elevated Silk Event Cards & Empty States */
    .public-event-card {
        background: linear-gradient(180deg, rgba(255, 253, 250, 0.98) 0%, rgba(var(--brand-secondary-rgb), 0.06) 100%) !important;
        border: 1px solid rgba(var(--brand-primary-rgb), 0.12) !important;
        box-shadow: 0 16px 36px -12px rgba(var(--brand-primary-rgb), 0.18), 0 6px 14px -4px rgba(var(--brand-secondary-rgb), 0.12);
    }

    .public-event-card:hover {
        box-shadow: 0 22px 44px -10px rgba(var(--brand-primary-rgb), 0.25), 0 10px 20px -6px rgba(var(--brand-secondary-rgb), 0.18) !important;
    }

    .sacred-completed-card {
        background: linear-gradient(135deg, rgba(255, 253, 250, 0.96) 0%, rgba(var(--brand-primary-rgb), 0.05) 100%) !important;
        border: 1px solid rgba(var(--brand-primary-rgb), 0.10) !important;
        border-left: 3px solid rgba(var(--brand-primary-rgb), 0.45) !important;
        box-shadow: 0 12px 26px -10px rgba(var(--brand-primary-rgb), 0.15) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .sacred-completed-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -10px rgba(var(--brand-primary-rgb), 0.22) !important;
    }

    .sacred-empty-alert {
        background: linear-gradient(135deg, rgba(255, 252, 247, 0.90) 0%, rgba(var(--brand-secondary-rgb), 0.09) 100%) !important;
        border: 1px dashed rgba(var(--brand-primary-rgb), 0.25) !important;
        box-shadow: 0 10px 24px -10px rgba(var(--brand-primary-rgb), 0.12);
    }

    /* Ornate Fallback Event Banner with Temple Motifs */
    .sacred-event-placeholder {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at center, rgba(var(--brand-secondary-rgb), 0.25) 0%, rgba(var(--brand-primary-rgb), 0.08) 72%),
            linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #fde68a 100%);
    }

    .sacred-event-placeholder.upcoming-tint {
        background:
            radial-gradient(circle at center, rgba(var(--brand-primary-rgb), 0.14) 0%, rgba(var(--brand-secondary-rgb), 0.12) 72%),
            linear-gradient(135deg, #fff8f1 0%, #ffedd5 100%);
    }

    /* Sanctum CTA Card — Frosted Glass over Animated Temple Shadows */
    .sanctum-cta-card {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 50% 0%, rgba(var(--brand-secondary-rgb), 0.18) 0%, transparent 62%),
            radial-gradient(circle at 10% 100%, rgba(var(--brand-primary-rgb), 0.10) 0%, transparent 50%),
            rgba(255, 252, 248, 0.86);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.42);
        border-top: 4px solid var(--brand-secondary) !important;
        box-shadow: 0 24px 55px -12px rgba(var(--brand-primary-rgb), 0.22), 0 10px 24px -8px rgba(var(--brand-secondary-rgb), 0.16) !important;
    }

    .cta-shikhar-watermark {
        position: absolute;
        left: 50%;
        top: 8px;
        transform: translateX(-50%);
        width: 260px;
        height: 140px;
        color: var(--brand-primary);
        opacity: 0.1;
        pointer-events: none;
    }

    .section-sacred-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.65rem;
        background: rgba(var(--brand-secondary-rgb), 0.16);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.45);
        padding: 4px;
    }

    @keyframes sacredSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes diyaFlicker {
        0% { transform: scale(1); filter: drop-shadow(0 0 4px rgba(251, 191, 36, 0.45)); }
        100% { transform: scale(1.06); filter: drop-shadow(0 0 10px rgba(251, 191, 36, 0.85)); }
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-mandala-backdrop,
        .sanctuary-halo-ring,
        .sanctuary-diya-flank {
            animation: none !important;
        }
    }
</style>
@endpush

@section('content')
@include('partials.sacred-ambient-backdrop')

<div class="py-1 py-md-2 position-relative" style="z-index: 1;">
    <!-- Hero Section with Toran Arch, Om Mandala & Glowing Diyas -->
    <div class="public-hero sacred-hero p-4 p-md-5 pt-5 mb-4 mb-md-5 shadow">
        <div class="hero-toran-bar">
            @include('partials.sacred-motif', ['symbol' => 'toran', 'class' => 'hero-toran-svg'])
        </div>

        <div class="hero-mandala-backdrop">
            @include('partials.sacred-motif', ['symbol' => 'om-mandala', 'class' => 'w-100 h-100'])
        </div>

        <div class="row align-items-center g-4 position-relative" style="z-index: 3;">
            <div class="col-lg-8 text-center text-lg-start">
                <!-- Compact Sacred Emblem Strip on Mobile / Tablet -->
                <div class="d-flex d-lg-none align-items-center justify-content-center gap-2 mb-2">
                    <span class="sanctuary-diya-flank" style="width: 28px; height: 28px;">
                        @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                    </span>
                    <span style="width: 30px; height: 30px;">
                        @include('partials.sacred-motif', ['symbol' => 'kalash', 'class' => 'w-100 h-100'])
                    </span>
                    <span class="sanctuary-diya-flank" style="width: 28px; height: 28px;">
                        @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                    </span>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-2 mb-3">
                    <span class="hero-invocation-pill">
                        <span class="temple-emblem" style="width: 20px; height: 20px; font-size: 0.72rem; background: var(--brand-secondary); color: #ffffff;">ॐ</span>
                        <span>{{ __('portal.public.welcome_badge') }}</span>
                    </span>
                    <span class="small fw-semibold text-warning text-opacity-90 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill bg-black bg-opacity-25 border border-warning border-opacity-25" style="font-size: 0.74rem;">
                        <span>{{ __('portal.public.sacred_invocation') }}</span>
                    </span>
                </div>

                <h1 class="hero-title-fluid fw-bold text-white mb-3">
                    {{ __('portal.public.hero_title') }}
                </h1>
                <p class="hero-desc-fluid text-light text-opacity-90 mb-4 mx-auto mx-lg-0" style="max-width: 680px;">
                    {{ __('portal.public.hero_description') }}
                </p>

                <div class="hero-actions d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-2 gap-md-3">
                    <a href="{{ route('public.events.index') }}" class="btn btn-brand-secondary btn-lg btn-primary-hero fw-bold rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-calendar3 me-1 me-md-2"></i> {{ __('portal.public.view_all_events') }}
                    </a>
                    <a href="#sacredSymbols" class="btn btn-outline-light fw-semibold rounded-pill px-3 px-md-4 py-2">
                        <i class="bi bi-brightness-high me-1"></i> {{ __('portal.public.sacred_heritage_badge') }}
                    </a>
                    <a href="#templePillars" class="btn btn-outline-light fw-semibold rounded-pill px-3 py-2 border-opacity-50">
                        <i class="bi bi-info-circle me-1"></i> {{ __('common.details') }}
                    </a>
                </div>
            </div>

            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="sanctuary-showcase-card p-4 rounded-4">
                    <div class="sanctuary-halo">
                        <div class="sanctuary-halo-ring"></div>
                        @if(!empty($appBranding->logo_url))
                            <div class="rounded-circle bg-white p-2 shadow-sm d-flex align-items-center justify-content-center" style="width: 106px; height: 106px; position: relative; z-index: 2;">
                                <img src="{{ $appBranding->logo_url }}"
                                     alt="{{ $appBranding->software_name }}"
                                     style="width: 88px; height: 88px; object-fit: contain;"
                                     class="rounded-circle">
                            </div>
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                 style="width: 108px; height: 108px; background: rgba(var(--brand-secondary-rgb), 0.24); border: 2px solid var(--brand-secondary); color: #ffffff; position: relative; z-index: 2; padding: 8px;">
                                @include('partials.sacred-motif', ['symbol' => 'om-mandala', 'class' => 'w-100 h-100 text-white'])
                            </div>
                        @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                        <div class="sanctuary-diya-flank">
                            @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                        </div>
                        <div style="width: 44px; height: 44px;">
                            @include('partials.sacred-motif', ['symbol' => 'kalash', 'class' => 'w-100 h-100'])
                        </div>
                        <div class="sanctuary-diya-flank">
                            @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                        </div>
                    </div>

                    <h5 class="text-white fw-bold mb-1">{{ $appBranding->software_name }}</h5>
                    <p class="small text-warning text-opacity-90 mb-0">{{ __('portal.public.sanctum_blessing_label') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sacred Hindu Symbols & Spiritual Heritage Showcase -->
    <section id="sacredSymbols" class="sacred-heritage-band p-4 p-md-5 mb-5 shadow-sm">
        <div class="text-center mx-auto mb-4" style="max-width: 720px;">
            <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold"
                  style="background: rgba(var(--brand-secondary-rgb), 0.18); color: var(--brand-primary); border: 1px solid rgba(var(--brand-secondary-rgb), 0.45);">
                <i class="bi bi-stars me-1"></i> {{ __('portal.public.sacred_heritage_badge') }}
            </span>
            <h2 class="h3 fw-bold text-dark mb-2">{{ __('portal.public.sacred_heritage_title') }}</h2>
            <p class="text-muted small mb-0">{{ __('portal.public.sacred_heritage_subtitle') }}</p>
        </div>

        @php
            $sacredSymbols = [
                ['motif' => 'om-mandala', 'title' => __('portal.public.sacred_symbols.om_title'), 'meaning' => __('portal.public.sacred_symbols.om_meaning')],
                ['motif' => 'padma', 'title' => __('portal.public.sacred_symbols.padma_title'), 'meaning' => __('portal.public.sacred_symbols.padma_meaning')],
                ['motif' => 'kalash', 'title' => __('portal.public.sacred_symbols.kalash_title'), 'meaning' => __('portal.public.sacred_symbols.kalash_meaning')],
                ['motif' => 'swastika', 'title' => __('portal.public.sacred_symbols.swastika_title'), 'meaning' => __('portal.public.sacred_symbols.swastika_meaning')],
                ['motif' => 'shankha', 'title' => __('portal.public.sacred_symbols.shankha_title'), 'meaning' => __('portal.public.sacred_symbols.shankha_meaning')],
                ['motif' => 'diya', 'title' => __('portal.public.sacred_symbols.diya_title'), 'meaning' => __('portal.public.sacred_symbols.diya_meaning')],
                ['motif' => 'trishul', 'title' => __('portal.public.sacred_symbols.trishul_title'), 'meaning' => __('portal.public.sacred_symbols.trishul_meaning')],
                ['motif' => 'chakra', 'title' => __('portal.public.sacred_symbols.chakra_title'), 'meaning' => __('portal.public.sacred_symbols.chakra_meaning')],
            ];
        @endphp

        <div class="row g-2 g-sm-3 g-md-4">
            @foreach($sacredSymbols as $item)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="sacred-symbol-card p-2 p-sm-3 p-md-4 text-center">
                        <div class="sacred-symbol-emblem" style="color: var(--brand-primary);">
                            @include('partials.sacred-motif', ['symbol' => $item['motif'], 'class' => 'w-100 h-100'])
                        </div>
                        <h3 class="h6 fw-bold text-dark mb-1">{{ $item['title'] }}</h3>
                        <p class="small text-muted mb-0 lh-sm">{{ $item['meaning'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Alpona Ornamental Divider -->
    <div class="alpona-divider" aria-hidden="true">
        <div class="alpona-divider-line"></div>
        <div class="alpona-divider-medallion">
            @include('partials.sacred-motif', ['symbol' => 'padma', 'class' => 'w-100 h-100'])
        </div>
        <div class="alpona-divider-line"></div>
    </div>

    <!-- Highlights / Value Pillars & Daily Temple Aarti Schedule -->
    <div class="mb-4 mb-md-5" id="templePillars">
        <div class="row g-3 g-md-4 mb-3 mb-md-4">
            <div class="col-md-4">
                <div class="card temple-pillar-card shadow-sm h-100 rounded-4 p-3 p-md-4">
                    <div class="pillar-corner-lotus">
                        @include('partials.sacred-motif', ['symbol' => 'chakra', 'class' => 'w-100 h-100'])
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2 mb-md-3">
                        <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-shield-check fs-4 fs-md-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0 fs-6 fs-md-5">{{ __('portal.public.transparency_badge') }}</h5>
                    </div>
                    <p class="text-muted small mb-0">{{ __('portal.public.transparency_text') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card temple-pillar-card shadow-sm h-100 rounded-4 p-3 p-md-4" style="border-top-color: var(--brand-secondary);">
                    <div class="pillar-corner-lotus">
                        @include('partials.sacred-motif', ['symbol' => 'padma', 'class' => 'w-100 h-100'])
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2 mb-md-3">
                        <div class="rounded-3 p-2 bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-heart-fill fs-4 fs-md-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0 fs-6 fs-md-5">{{ __('portal.public.devotee_service_badge') }}</h5>
                    </div>
                    <p class="text-muted small mb-0">{{ __('portal.public.devotee_service_text') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card temple-pillar-card shadow-sm h-100 rounded-4 p-3 p-md-4">
                    <div class="pillar-corner-lotus">
                        @include('partials.sacred-motif', ['symbol' => 'shankha', 'class' => 'w-100 h-100'])
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2 mb-md-3">
                        <div class="rounded-3 p-2 bg-info bg-opacity-10 text-info">
                            <i class="bi bi-translate fs-4 fs-md-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0 fs-6 fs-md-5">{{ __('portal.public.bilingual_badge') }}</h5>
                    </div>
                    <p class="text-muted small mb-0">{{ __('portal.public.bilingual_text') }}</p>
                </div>
            </div>
        </div>

        <!-- Daily Temple Puja & Aarti Schedule Band -->
        <div class="aarti-schedule-card p-3 p-md-4 shadow-sm">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="section-sacred-icon">
                        @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                    </span>
                    <h4 class="h5 fw-bold mb-0 text-dark">{{ __('portal.public.daily_schedule') }}</h4>
                </div>
                <span class="small text-muted">
                    <i class="bi bi-bell-fill text-warning me-1"></i> {{ __('portal.public.schedule_notice') }}
                </span>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="aarti-slot p-3 d-flex align-items-center gap-3 h-100">
                        <div style="width: 38px; height: 38px; flex-shrink: 0;">
                            @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">{{ __('portal.public.mangal_aarti') }}</div>
                            <span class="badge rounded-pill mt-1" style="background: rgba(var(--brand-primary-rgb), 0.1); color: var(--brand-primary);">
                                <i class="bi bi-clock me-1"></i>{{ __('portal.public.aarti_morning_time') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="aarti-slot p-3 d-flex align-items-center gap-3 h-100">
                        <div style="width: 38px; height: 38px; flex-shrink: 0;">
                            @include('partials.sacred-motif', ['symbol' => 'kalash', 'class' => 'w-100 h-100'])
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">{{ __('portal.public.bhog_aarti') }}</div>
                            <span class="badge rounded-pill mt-1" style="background: rgba(var(--brand-secondary-rgb), 0.2); color: var(--brand-primary-dark);">
                                <i class="bi bi-clock me-1"></i>{{ __('portal.public.aarti_noon_time') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="aarti-slot p-3 d-flex align-items-center gap-3 h-100">
                        <div style="width: 38px; height: 38px; flex-shrink: 0;">
                            @include('partials.sacred-motif', ['symbol' => 'shankha', 'class' => 'w-100 h-100'])
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">{{ __('portal.public.sandhya_aarti') }}</div>
                            <span class="badge rounded-pill mt-1" style="background: rgba(var(--brand-primary-rgb), 0.1); color: var(--brand-primary);">
                                <i class="bi bi-clock me-1"></i>{{ __('portal.public.aarti_evening_time') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section A: Running / Active Events -->
    <section class="mb-4 mb-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 mb-md-4">
            <h2 class="section-title-fluid fw-bold mb-0 d-flex align-items-center gap-2">
                <span class="section-sacred-icon">
                    @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                </span>
                <span>{{ __('portal.public.running_events') }}</span>
            </h2>
            <a href="{{ route('public.events.index', ['status' => 'active']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                {{ __('portal.public.view_all_events') }} <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($runningEvents->count() > 0)
            <div class="row g-4">
                @foreach($runningEvents as $event)
                    <div class="col-md-6 col-lg-4">
                        <div class="card public-event-card h-100" style="border-top: 3px solid var(--brand-secondary);">
                            @if($event->banner_image)
                                <img src="{{ asset('storage/' . $event->banner_image) }}" class="event-banner-img" alt="{{ $event->name }}">
                            @else
                                <div class="event-banner-img sacred-event-placeholder d-flex flex-column align-items-center justify-content-center p-3">
                                    <div style="width: 78px; height: 78px;">
                                        @include('partials.sacred-motif', ['symbol' => 'kalash', 'class' => 'w-100 h-100'])
                                    </div>
                                    <span class="small fw-semibold mt-1" style="color: var(--brand-primary); opacity: 0.78;">ॐ {{ $appBranding->software_name }}</span>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">
                                        <i class="bi bi-circle-fill small me-1"></i> {{ __('portal.public.active_badge') }}
                                    </span>
                                    @if($event->category)
                                        <span class="badge bg-light text-dark border small">{{ $event->category->localized_name }}</span>
                                    @endif
                                </div>

                                <h5 class="card-title fw-bold mb-2">
                                    <a href="{{ route('public.events.show', $event->slug) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $event->name }}
                                    </a>
                                </h5>

                                @if($event->start_date)
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $event->start_date->format('d M Y') }}
                                        @if($event->end_date && $event->end_date->ne($event->start_date))
                                            — {{ $event->end_date->format('d M Y') }}
                                        @endif
                                    </p>
                                @endif

                                @php
                                    $summary = app()->getLocale() === 'bn' && !empty($event->short_description_bn)
                                        ? $event->short_description_bn
                                        : ($event->short_description_en ?? $event->description);
                                @endphp
                                <p class="card-text text-secondary small flex-grow-1">
                                    {{ Str::limit($summary, 110) }}
                                </p>

                                <div class="pt-3 mt-auto border-top d-flex justify-content-between align-items-center text-primary fw-semibold small">
                                    <span>{{ __('portal.public.view_event_details') }}</span>
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert sacred-empty-alert text-center py-4 rounded-4">
                <i class="bi bi-calendar-x fs-2 text-muted mb-2 d-block"></i>
                <p class="text-muted mb-0">{{ __('portal.public.no_running_events') }}</p>
            </div>
        @endif
    </section>

    <!-- Section B: Upcoming Events -->
    <section class="mb-4 mb-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 mb-md-4">
            <h2 class="section-title-fluid fw-bold mb-0 d-flex align-items-center gap-2">
                <span class="section-sacred-icon">
                    @include('partials.sacred-motif', ['symbol' => 'kalash', 'class' => 'w-100 h-100'])
                </span>
                <span>{{ __('portal.public.upcoming_events') }}</span>
            </h2>
            <a href="{{ route('public.events.index', ['status' => 'upcoming']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                {{ __('portal.public.view_all_events') }} <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($upcomingEvents->count() > 0)
            <div class="row g-4">
                @foreach($upcomingEvents as $event)
                    <div class="col-md-6 col-lg-4">
                        <div class="card public-event-card h-100" style="border-top: 3px solid var(--brand-primary);">
                            @if($event->banner_image)
                                <img src="{{ asset('storage/' . $event->banner_image) }}" class="event-banner-img" alt="{{ $event->name }}">
                            @else
                                <div class="event-banner-img sacred-event-placeholder upcoming-tint d-flex flex-column align-items-center justify-content-center p-3">
                                    <div style="width: 78px; height: 78px;">
                                        @include('partials.sacred-motif', ['symbol' => 'padma', 'class' => 'w-100 h-100'])
                                    </div>
                                    <span class="small fw-semibold mt-1" style="color: var(--brand-primary); opacity: 0.78;">{{ __('portal.public.upcoming_badge') }}</span>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 rounded-pill px-2 py-1">
                                        <i class="bi bi-hourglass-split me-1 text-warning"></i> {{ __('portal.public.upcoming_badge') }}
                                    </span>
                                    @if($event->category)
                                        <span class="badge bg-light text-dark border small">{{ $event->category->localized_name }}</span>
                                    @endif
                                </div>

                                <h5 class="card-title fw-bold mb-2">
                                    <a href="{{ route('public.events.show', $event->slug) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $event->name }}
                                    </a>
                                </h5>

                                @if($event->start_date)
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $event->start_date->format('d M Y') }}
                                    </p>
                                @endif

                                @php
                                    $summary = app()->getLocale() === 'bn' && !empty($event->short_description_bn)
                                        ? $event->short_description_bn
                                        : ($event->short_description_en ?? $event->description);
                                @endphp
                                <p class="card-text text-secondary small flex-grow-1">
                                    {{ Str::limit($summary, 110) }}
                                </p>

                                <div class="pt-3 mt-auto border-top d-flex justify-content-between align-items-center text-primary fw-semibold small">
                                    <span>{{ __('portal.public.view_event_details') }}</span>
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert sacred-empty-alert text-center py-4 rounded-4">
                <i class="bi bi-calendar2-week fs-2 text-muted mb-2 d-block"></i>
                <p class="text-muted mb-0">{{ __('portal.public.no_upcoming_events') }}</p>
            </div>
        @endif
    </section>

    <!-- Alpona Ornamental Divider -->
    <div class="alpona-divider" aria-hidden="true">
        <div class="alpona-divider-line"></div>
        <div class="alpona-divider-medallion">
            @include('partials.sacred-motif', ['symbol' => 'swastika', 'class' => 'w-100 h-100'])
        </div>
        <div class="alpona-divider-line"></div>
    </div>

    <!-- Section C: Past / Completed Events Archive (Compact) -->
    @if($completedEvents->count() > 0)
        <section class="mb-4 mb-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 mb-md-4">
                <h2 class="section-title-fluid fw-bold mb-0 d-flex align-items-center gap-2 text-secondary">
                    <span class="section-sacred-icon">
                        @include('partials.sacred-motif', ['symbol' => 'shankha', 'class' => 'w-100 h-100'])
                    </span>
                    <span>{{ __('portal.public.completed_events') }}</span>
                </h2>
                <a href="{{ route('public.previous-events.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                    {{ __('portal.public.previous_events_reports') }} <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach($completedEvents as $event)
                    <div class="col-md-6">
                        <div class="card sacred-completed-card rounded-3 h-100">
                            <div class="card-body d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between p-3 gap-2 gap-sm-3">
                                <div class="d-flex align-items-center gap-3 overflow-hidden">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width: 44px; height: 44px; background: rgba(var(--brand-secondary-rgb), 0.14); padding: 7px;">
                                        @include('partials.sacred-motif', ['symbol' => 'chakra', 'class' => 'w-100 h-100'])
                                    </div>
                                    <div class="overflow-hidden min-w-0">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border small mb-1">
                                            {{ __('portal.public.closed_badge') }}
                                        </span>
                                        <h6 class="fw-bold mb-0 text-truncate">{{ $event->name }}</h6>
                                        @if($event->start_date)
                                            <small class="text-muted">{{ $event->start_date->format('M Y') }}</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex gap-2 flex-shrink-0 justify-content-end pt-1 pt-sm-0">
                                    <a href="{{ route('public.previous-events.show', $event->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="{{ __('portal.public.view_financial_reports') }}">
                                        <i class="bi bi-journal-text me-1"></i> {{ __('portal.public.view_financial_reports') }}
                                    </a>
                                    <a href="{{ route('public.events.show', $event->slug) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="{{ __('portal.public.view_event_details') }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Section D: Sacred Temple Sanctum Call To Action -->
    <div class="card sanctum-cta-card shadow-sm rounded-4 p-4 p-md-5 mb-4 text-center">
        <div class="cta-shikhar-watermark">
            @include('partials.sacred-motif', ['symbol' => 'temple-shikhar', 'class' => 'w-100 h-100'])
        </div>

        <div class="position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                <div class="sanctuary-diya-flank d-none d-sm-block">
                    @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                </div>

                @if(!empty($appBranding->logo_url))
                    <img src="{{ $appBranding->logo_url }}"
                         alt="{{ $appBranding->software_name }}"
                         class="mx-auto shadow-sm rounded-circle bg-white p-2 border"
                         style="width: 72px; height: 72px; object-fit: contain;">
                @else
                    <div class="temple-emblem mx-auto shadow-sm" style="width: 68px; height: 68px; padding: 8px; background: var(--brand-primary); color: #ffffff;">
                        @include('partials.sacred-motif', ['symbol' => 'om-mandala', 'class' => 'w-100 h-100'])
                    </div>
                @endif

                <div class="sanctuary-diya-flank d-none d-sm-block">
                    @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                </div>
            </div>

            <h3 class="fw-bold mb-1">{{ $appBranding->software_name }}</h3>
            <p class="small fw-semibold mb-2" style="color: var(--brand-primary);">{{ __('portal.public.cta_sacred_blessing') }}</p>
            <p class="text-muted mx-auto mb-4" style="max-width: 560px;">
                {{ __('portal.public.footer_intro') }}
            </p>
            <div class="sanctum-cta-actions d-flex flex-wrap justify-content-center gap-2 gap-sm-3">
                <a href="{{ route('public.events.index') }}" class="btn temple-btn-maroon rounded-pill px-4 fw-semibold">
                    <i class="bi bi-calendar3 me-1"></i> {{ __('portal.public.view_all_events') }}
                </a>
                <a href="{{ route('public.previous-events.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-journal-text me-1"></i> {{ __('portal.public.previous_events_reports') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
