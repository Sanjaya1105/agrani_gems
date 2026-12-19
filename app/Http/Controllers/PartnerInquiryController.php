<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartnerInquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['supplier', 'agent', 'workshop'])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:500'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $type = match ($data['type']) {
            'supplier' => 'Supplier',
            'agent' => 'Agent',
            'workshop' => 'Gem workshop applicant',
        };
        $message = "Hello, I would like to apply as a {$type}.\n\nName: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\nAddress: {$data['address']}";
        if (! empty($data['details'])) {
            $message .= "\nAdditional details: {$data['details']}";
        }

        return redirect()->away('https://wa.me/94766567710?text='.rawurlencode($message));
    }
}
