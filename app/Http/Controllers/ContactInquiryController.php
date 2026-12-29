<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\InquiryReceivedMail;
use App\Models\ContactInquiry;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactInquiryController extends Controller
{
    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        $inquiry = ContactInquiry::create($request->validated());

        try {
            Mail::to(SiteSettings::email())->send(new InquiryReceivedMail('contact', [
                'Nombre' => $inquiry->name,
                'Email' => $inquiry->email,
                'Teléfono' => $inquiry->phone,
                'Mensaje' => $inquiry->message,
            ]));
        } catch (\Throwable) {
            // Keep the lead even if mail is not configured.
        }

        return redirect()->route('gracias');
    }
}
