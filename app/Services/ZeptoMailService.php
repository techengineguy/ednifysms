<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ZeptoMailService
{
    protected string $apiKey;
    protected string $fromAddress;
    protected string $fromName;
    protected string $apiUrl = 'https://api.zeptomail.com/v1.1/email';

    public function __construct()
    {
        $this->apiKey      = config('services.zeptomail.key');
        $this->fromAddress = config('services.zeptomail.from');
        $this->fromName    = config('services.zeptomail.from_name');
    }

    public function send(string $toEmail, string $toName, string $subject, string $htmlBody): array
    {
        $response = Http::withHeaders([
            'accept'        => 'application/json',
            'content-type'  => 'application/json',
            'authorization' => $this->apiKey,
        ])->post($this->apiUrl, [
            'from' => [
                'address' => $this->fromAddress,
                'name'    => $this->fromName,
            ],
            'to' => [
                [
                    'email_address' => [
                        'address' => $toEmail,
                        'name'    => $toName,
                    ]
                ]
            ],
            'subject'  => $subject,
            'htmlbody' => $htmlBody,
        ]);

        return [
            'status'  => $response->status(),
            'success' => $response->successful(),
            'body'    => $response->json(),
        ];
    }

    public function isEmailSuppressed(string $email): bool
    {
        $response = Http::withHeaders([
            'accept'        => 'application/json',
            'authorization' => $this->apiKey,
        ])->get('https://api.zeptomail.com/v1.1/email/suppression', [
            'email' => $email,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            // If any suppression records exist for this email, it's suppressed
            return !empty($data['data']);
        }

        return false;
    }
}