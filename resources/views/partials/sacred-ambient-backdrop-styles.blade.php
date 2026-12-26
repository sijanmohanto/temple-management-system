@once
<style>
    /* Serene Ivory Temple Canvas with Ambient Animated Sacred Shadows */
    body.bg-light,
    body.devotee-portal-theme {
        background-color: #fbf7f2 !important;
        background-image:
            radial-gradient(ellipse 80% 45% at 15% 10%, rgba(var(--brand-primary-rgb), 0.07) 0%, transparent 62%),
            radial-gradient(ellipse 75% 45% at 85% 22%, rgba(var(--brand-secondary-rgb), 0.11) 0%, transparent 60%),
            radial-gradient(ellipse 80% 50% at 50% 90%, rgba(var(--brand-primary-rgb), 0.06) 0%, transparent 65%),
            linear-gradient(180deg, #fcf8f3 0%, #f9f3eb 55%, #f6ede4 100%) !important;
    }

    @media (min-width: 992px) {
        body.devotee-portal-theme .bg-shadow-sudarshan { left: 220px; }
        body.devotee-portal-theme .bg-shadow-gada { left: 285px; }
        body.devotee-portal-theme .bg-shadow-chakra-mid { left: calc(50% + 135px); }
    }

    footer.public-footer,
    footer.app-footer {
        position: relative;
        z-index: 2;
    }

    /* Animated Sacred Shadow Watermark Layer (Sudarshan Chakra, Gada, Rath er Chaka, Bansuri + Bakul Shower) */
    .sacred-ambient-backdrop {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .bg-shadow-motif {
        position: absolute;
        color: var(--brand-primary);
        filter: drop-shadow(0 0 22px rgba(var(--brand-secondary-rgb), 0.25));
        will-change: transform, opacity;
    }

    .bg-shadow-sudarshan {
        top: 9%;
        left: -55px;
        width: 310px;
        height: 310px;
        opacity: 0.085;
        animation: chakraSpinGlow 26s linear infinite;
    }

    .bg-shadow-bansuri {
        top: 12%;
        right: -18px;
        width: 260px;
        height: 130px;
        color: var(--brand-secondary);
        opacity: 0.11;
        animation: fluteSway 9s ease-in-out infinite alternate;
    }

    .bg-shadow-rath-wheel {
        top: 40%;
        right: -75px;
        width: 370px;
        height: 370px;
        color: var(--brand-primary);
        opacity: 0.08;
        animation: wheelRoll 44s linear infinite reverse;
    }

    .bg-shadow-gada {
        bottom: 12%;
        left: 18px;
        width: 145px;
        height: 270px;
        color: var(--brand-primary);
        opacity: 0.085;
        animation: gadaFloat 7.5s ease-in-out infinite alternate;
    }

    .bg-shadow-rath-lower {
        bottom: -70px;
        right: 12%;
        width: 260px;
        height: 260px;
        color: var(--brand-secondary);
        opacity: 0.10;
        animation: wheelRoll 38s linear infinite;
    }

    .bg-shadow-chakra-mid {
        top: 60%;
        left: 50%;
        width: 420px;
        height: 420px;
        margin-left: -210px;
        color: var(--brand-secondary);
        opacity: 0.055;
        animation: chakraSpinCenter 56s linear infinite;
    }

    @media (max-width: 767.98px) {
        .bg-shadow-sudarshan { width: 200px; height: 200px; left: -50px; }
        .bg-shadow-rath-wheel { width: 220px; height: 220px; right: -65px; }
        .bg-shadow-gada { width: 95px; height: 180px; left: -10px; opacity: 0.065; }
        .bg-shadow-bansuri { width: 170px; height: 85px; right: -25px; }
        .bg-shadow-chakra-mid { width: 260px; height: 260px; margin-left: -130px; }
    }

    /* Falling Bakul (Bokul) Flowers Shower */
    .bokul-blossom {
        position: absolute;
        top: -50px;
        opacity: 0;
        pointer-events: none;
        will-change: transform, opacity;
        filter: drop-shadow(0 3px 6px rgba(var(--brand-primary-rgb), 0.16));
    }

    @media (max-width: 575.98px) {
        .bokul-blossom:nth-of-type(even) {
            display: none !important;
        }
    }

    @keyframes chakraSpinGlow {
        0% { transform: rotate(0deg) scale(1); opacity: 0.075; }
        50% { transform: rotate(180deg) scale(1.06); opacity: 0.115; }
        100% { transform: rotate(360deg) scale(1); opacity: 0.075; }
    }

    @keyframes chakraSpinCenter {
        from { transform: rotate(0deg) scale(1); }
        50% { transform: rotate(180deg) scale(1.04); }
        to { transform: rotate(360deg) scale(1); }
    }

    @keyframes wheelRoll {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes gadaFloat {
        0% { transform: translateY(0px) rotate(-6deg); opacity: 0.075; }
        50% { transform: translateY(-14px) rotate(-2deg); opacity: 0.105; }
        100% { transform: translateY(-4px) rotate(4deg); opacity: 0.085; }
    }

    @keyframes fluteSway {
        0% { transform: translateY(0px) translateX(0px) rotate(-2deg); opacity: 0.095; }
        100% { transform: translateY(-12px) translateX(-10px) rotate(3deg); opacity: 0.135; }
    }

    @keyframes bokulFallRight {
        0% { transform: translate3d(0, -6vh, 0) rotate(0deg) scale(0.92); opacity: 0; }
        10% { opacity: 0.72; }
        38% { transform: translate3d(26px, 34vh, 0) rotate(135deg) scale(1); }
        70% { transform: translate3d(-16px, 68vh, 0) rotate(265deg) scale(0.95); opacity: 0.65; }
        100% { transform: translate3d(18px, 108vh, 0) rotate(390deg) scale(0.88); opacity: 0; }
    }

    @keyframes bokulFallLeft {
        0% { transform: translate3d(0, -6vh, 0) rotate(0deg) scale(0.92); opacity: 0; }
        10% { opacity: 0.68; }
        38% { transform: translate3d(-24px, 34vh, 0) rotate(-140deg) scale(1); }
        70% { transform: translate3d(18px, 68vh, 0) rotate(-270deg) scale(0.95); opacity: 0.62; }
        100% { transform: translate3d(-16px, 108vh, 0) rotate(-400deg) scale(0.88); opacity: 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .bg-shadow-motif,
        .bokul-blossom {
            animation: none !important;
        }
        .bokul-blossom {
            display: none !important;
        }
    }
</style>
@endonce
