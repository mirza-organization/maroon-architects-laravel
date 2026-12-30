<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class EnquiryController extends Controller
{
    /**
     * Save the enquiry for the admin panel and email it to MARC.
     *
     * Brief v03, section 7 (Contact):
     * - Send each enquiry to our email and save it in the admin panel.
     * - Show "Thank you" only after the message has really been sent.
     *   If it fails, say so and show our phone number.
     * - Stop spam without puzzles. Do not ask for CNIC, full address or files.
     */
    public function store(Request $request): RedirectResponse
    {
        $phone = config('sitedetails.mobile');
        $failedMessage = 'Sorry, your message could not be sent. Please call us on '.$phone.'.';

        // Spam check without puzzles: bots fill the hidden honeypot field,
        // and bots submit faster than a person can type.
        $startedAt = (int) $request->input('form_started_at', 0);
        $secondsTaken = time() - $startedAt;

        if ($request->filled('website') || $secondsTaken < 3 || $secondsTaken > 7200) {
            return back()
                ->withInput($request->except('website'))
                ->with('error', $failedMessage);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'project_type' => ['required', Rule::in([
                'House',
                'Renovation',
                'Office',
                'Shop or restaurant',
                'Other',
            ])],
            'place' => ['required', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:2000'],
            'agreement' => ['accepted'],
        ]);

        $validated['agreement'] = true;

        // Save first, so the enquiry is in the admin panel even if email fails.
        $enquiry = Enquiry::create($validated);

        try {
            Mail::to(config('sitedetails.email'))->send(new EnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            Log::error('Contact enquiry email failed.', [
                'enquiry_id' => $enquiry->id,
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', $failedMessage);
        }

        // Thank you is shown only after the enquiry is saved and emailed.
        return back()->with(
            'success',
            'Thank you. Your enquiry has been sent. We will contact you soon.'
        );
    }
}
