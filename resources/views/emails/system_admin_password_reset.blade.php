<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('system_admin.reset_mail_subject') }}</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; background-color: #f1f5f9; padding: 24px; color: #0f172a;">
    <div style="max-width: 580px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: linear-gradient(135deg, #0f172a, #1e293b); padding: 24px; color: #ffffff;">
            <h2 style="margin: 0; font-size: 20px;">{{ __('system_admin.portal_title') }}</h2>
            <p style="margin: 6px 0 0; font-size: 13px; color: #94a3b8;">{{ $appBranding->software_name ?? config('app.name') }}</p>
        </div>

        <div style="padding: 28px;">
            <p style="margin-top: 0;">{{ __('system_admin.reset_mail_greeting') }}</p>
            <p style="line-height: 1.6; color: #334155;">{{ __('system_admin.reset_mail_body') }}</p>

            <div style="text-align: center; margin: 28px 0;">
                <a href="{{ $resetUrl }}"
                   style="display: inline-block; padding: 12px 28px; background-color: #0f172a; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    {{ __('system_admin.reset_password_btn') }}
                </a>
            </div>

            <p style="font-size: 13px; color: #64748b; line-height: 1.6;">
                {{ __('system_admin.reset_mail_expiry', ['minutes' => $expiryMinutes]) }}
            </p>
        </div>
    </div>
</body>
</html>
