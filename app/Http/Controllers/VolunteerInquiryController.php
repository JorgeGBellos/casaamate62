<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVolunteerInquiryRequest;
use App\Mail\InquiryReceivedMail;
use App\Models\VolunteerInquiry;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class VolunteerInquiryController extends Controller
{
    public function store(StoreVolunteerInquiryRequest $request): RedirectResponse
    {
        $inquiry = VolunteerInquiry::create($request->validated());

        try {
            Mail::to(SiteSettings::email())->send(new InquiryReceivedMail('volunteer', [
                'Nombre' => $inquiry->name,
                'Email' => $inquiry->email,
                'Teléfono' => $inquiry->phone,
                'Mes' => __('site.months')[$inquiry->month] ?? $inquiry->month,
            ]));
        } catch (\Throwable) {
            // Keep the lead even if mail is not configured.
        }

        return redirect()->route('gracias');
    }
}
