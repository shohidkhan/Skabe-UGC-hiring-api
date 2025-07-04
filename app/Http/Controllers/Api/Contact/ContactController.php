<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'email' => 'nullable|email',
            'message' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->error(
                $validator->errors(),
                'Validation Error',
                422
            );
        }

        $Contact = Contact::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ]);

        Mail::to('admin@admin.com')->send(new ContactMail($Contact));

        return $this->success(
            null,
            'thank you for your message. We will get back to you soon.',
            201
        );
    }
}
