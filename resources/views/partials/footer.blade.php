<footer class="app-footer">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div>
            &copy; {{ date('Y') }} <strong>{{ $appBranding->software_name }}</strong>. {{ __('common.copyright') }}
        </div>
        <div class="text-muted small">
            {{ __('common.footer_note') }}
        </div>
    </div>
</footer>
