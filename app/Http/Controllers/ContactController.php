<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.required' => 'Lütfen adınızı giriniz.',
            'name.max' => 'Adınız en fazla 100 karakter olabilir.',
            'email.required' => 'Lütfen e-posta adresinizi giriniz.',
            'email.email' => 'Lütfen geçerli bir e-posta adresi giriniz.',
            'email.max' => 'E-posta adresiniz en fazla 100 karakter olabilir.',
            'subject.required' => 'Lütfen bir konu başlığı seçiniz veya giriniz.',
            'subject.max' => 'Konu başlığı en fazla 150 karakter olabilir.',
            'message.required' => 'Lütfen mesajınızı yazınız.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
            'message.max' => 'Mesajınız en fazla 5000 karakter olabilir.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Log the submission (simulating database storage or email notification)
        Log::info('New Contact Form Submission from Kadıoğlu Dijital Group:', [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mesajınız başarıyla iletildi. Kadıoğlu Dijital Group temsilcileri sizinle en kısa sürede iletişime geçecektir.'
        ]);
    }
}

