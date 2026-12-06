<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        $data = $request->safe()->except('website');
        $enquiry = Enquiry::create($data);
        // Mail::to(config('klyvanta.email'))->send(new EnquiryReceived($enquiry));
        return back()->with('success', 'Thank you. Your enquiry has been received.');
    }
}
