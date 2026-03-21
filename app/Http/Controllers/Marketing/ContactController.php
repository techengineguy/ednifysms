<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Notifications\ContactUsNotification;
use App\Support\ContactNotifiable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'  => ['required', 'string', 'max:100'],
            'last_name'   => ['required', 'string', 'max:100'],
            'email'       => ['required', 'string', 'email', 'max:255'],
            'user_kind'   => ['required', 'in:school_admin,school_owner,teacher,parent,student'],
            'plan_type'   => ['required', 'in:standard,premium,corporate'],
            'school_type' => ['required', 'in:nursery,primary,secondary,tertiary'],
            'phone'       => ['required', 'string', 'max:50'],
            'school_name' => ['required', 'string', 'max:255'],
            'message'     => ['required', 'string', 'max:5000'],
        ]);

        try {
            //Log::info('Sending request to ednifyInquiry API', ['data' => $validated]);
            
            $payload = [
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'user_kind' => $validated['user_kind'],
                'plan_type' => $validated['plan_type'],
                'school_type' => $validated['school_type'],
                'phone' => $validated['phone'],
                'school_name' => $validated['school_name'],
                'message' => $validated['message'],
            ];
            
            $response = Http::asForm()->post('https://ofm.anettcom.com/api/ednifyInquiry', $payload);
            
            Log::info('API Response from ednifyInquiry', [
               'status' => $response->status(),
               'successful' => $response->successful(),
               'body' => $response->json(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send inquiry to API', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        $toEmail = (string) config('services.contact.to_email', 'info@anettcom.com');
        $toName = (string) config('services.contact.to_name', 'Ednify SMS');

        $notifiable = new ContactNotifiable(
            first_name: $toName,
            last_name: '',
            email: $toEmail,
        );

        $notifiable->notify(new ContactUsNotification(
            firstName: $validated['first_name'],
            lastName: $validated['last_name'],
            email: $validated['email'],
            userKind: $validated['user_kind'],
            planType: $validated['plan_type'],
            schoolType: $validated['school_type'],
            phone: $validated['phone'] ?? '',
            schoolName: $validated['school_name'] ?? '',
            message: $validated['message'],
        ));

        return back()
            ->with('contact_success', true)
            ->withInput([]);
    }
}