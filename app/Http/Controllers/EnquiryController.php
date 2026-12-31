<?php

namespace App\Http\Controllers;

use App\Enums\ProjectTypesEnum;
use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'project_type' => ['required', Rule::enum(ProjectTypesEnum::class)],
            'place' => ['required', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:2000'],
            'agreement' => ['accepted'],
        ]);

        try {
            /*
             * Spam check without puzzles: bots fill the hidden honeypot field,
             * and bots submit faster than a person can type.
             */
            $startedAt = (int) $request->input('form_started_at', 0);
            $secondsTaken = time() - $startedAt;

            if ($request->filled('website') || $secondsTaken < 3 || $secondsTaken > 7200) {
                return back()
                    ->withInput($request->except('website'))
                    ->with('error', 'Sorry, Spam detected. Your message could not be sent.');
            }

            /* Save first, so the enquiry is in the admin panel even if email fails. */
            $enquiry = Enquiry::create($validatedData);

            Mail::to(config('sitedetails.email'))->send(new EnquiryReceivedMail($enquiry));

            /* Thank you is shown only after the enquiry is saved and emailed. */
            return back()->with(
                'success',
                'Thank you. Your enquiry has been sent. We will contact you soon.'
            );
        } catch (Throwable $error) {
            report($error);

            return back()
                ->withInput()
                ->with('error', 'Sorry, your message could not be sent. Please call us on '.config('sitedetails.whatsapp').'.');
        }
    }
}
