<?php

namespace App\Notifications;

use App\Contracts\ZeptoNotification as ZeptoNotificationContract;
use App\Services\ZeptoMailService;
use Carbon\Carbon;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class ContactUsNotification extends Notification implements ZeptoNotificationContract
{
    public function __construct(
        protected string $firstName,
        protected string $lastName,
        protected string $email,
        protected string $userKind,
        protected string $planType,
        protected string $schoolType,
        protected string $phone,
        protected string $schoolName,
        protected string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['zepto'];
    }

    public function toZepto(object $notifiable): void
    {
        $authorName = trim(($notifiable->first_name ?? '') . ' ' . ($notifiable->last_name ?? ''));

        $variables = [
            'first_name'        => $this->firstName,
            'last_name'         => $this->lastName,
            'email'             => $this->email,
            'user_kind'         => $this->userKind,
            'plan_type'         => $this->planType,
            'school_type'       => $this->schoolType,
            'phone'             => $this->phone,
            'school_name'       => $this->schoolName,
            'message'           => $this->message,
        ];

        $subject = "New Contact Us Submission - {$variables['first_name']} {$variables['last_name']}";
        $htmlBody = $this->buildHtmlBody($variables);
        try {
            $zepto  = app(ZeptoMailService::class);
            $result = $zepto->send(
                toEmail:  $notifiable->email,
                toName:   $authorName,
                subject:  $subject,
                htmlBody: $htmlBody
            );
        } catch (\Throwable $e) {
            Log::error('Contact Us Notification Error: ' . $e->getMessage());
        }
    }

    protected function buildHtmlBody(array $variables): string
    {
        return "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <h2 style='color: #000;'>New Contact Us Submission</h2>
                <p>A new message was submitted from the Ednify SMS marketing site.</p>
                <p><strong>Sender:</strong> {$variables['first_name']} {$variables['last_name']}</p>
                <p><strong>Sender Email:</strong> {$variables['email']}</p>
                <hr style='border: none; border-top: 1px solid #e5e7eb; margin: 18px 0;'>
                <p><strong>Details</strong></p>
                <p><strong>User Kind:</strong> {$variables['user_kind']}</p>
                <p><strong>Plan Type:</strong> {$variables['plan_type']}</p>
                <p><strong>School Type:</strong> {$variables['school_type']}</p>
                <p><strong>Phone:</strong> {$variables['phone']}</p>
                <p><strong>School Name:</strong> {$variables['school_name']}</p>
                <p><strong>Message:</strong> {$variables['message']}</p>
                <hr style='border: none; border-top: 1px solid #e5e7eb; margin: 30px 0;'>

                <p style='color: #9ca3af; font-size: 12px;'>
                    This is an automated notification from Ednify SMS.<br>
                    Reply to the sender at <a href='mailto:{$variables['email']}'>{$variables['email']}</a>.
                </p>
            </div>
        ";
    }
}
