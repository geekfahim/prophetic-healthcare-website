<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'phone'   => ['required', 'string', 'max:30'],
            'service' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
            'website' => ['prohibited'], // honeypot
        ]);

        Inquiry::create($data);

        return redirect()->route('contact', ['locale' => 'bn'])->with('ok', 'আপনার অনুরোধ পাঠানো হয়েছে। আমরা শীঘ্রই যোগাযোগ করব।');
    }
}
