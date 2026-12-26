<?php

namespace App\Mail;

use App\Models\SystemAdmin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SystemAdminPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SystemAdmin $admin,
        public string $resetUrl,
        public int $expiryMinutes = 30
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('system_admin.reset_mail_subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.system_admin_password_reset',
        );
    }
}
