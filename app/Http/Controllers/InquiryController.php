<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'inquiry_type' => ['nullable', 'string', 'max:80'],
            'preferred_contact' => ['nullable', 'string', 'max:40'],
            'preferred_date' => ['nullable', 'date'],
            'message' => ['required', 'string', 'max:2000'],
            'service_id' => ['nullable', 'integer'],
            'facility_id' => ['nullable', 'integer'],
        ]);

        Inquiry::create($validated + ['status' => 'new']);

        return redirect()
            ->route('contact.create')
            ->with('status', 'Your request has been received. MediGuide will follow up soon.');
    }
}
