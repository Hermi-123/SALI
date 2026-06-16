<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'],
            'source' => 'contact',
        ]);

        try {
            Mail::to(env('INQUIRY_EMAIL_RECIPIENT', 'hello@example.com'))
                ->send(new \App\Mail\InquiryNotification($inquiry));
        } catch (\Throwable $e) {
            \Log::warning('Inquiry email failed: ' . $e->getMessage());
        }

        try {
            $this->sendWhatsAppNotification($inquiry);
        } catch (\Throwable $e) {
            \Log::warning('WhatsApp notification failed: ' . $e->getMessage());
        }

        try {
            $this->sendSmsNotification($inquiry);
        } catch (\Throwable $e) {
            \Log::warning('SMS notification failed: ' . $e->getMessage());
        }

        return response()->json(['message' => 'Inquiry received successfully.', 'id' => $inquiry->id], 200);
    }

    protected function sendWhatsAppNotification(\App\Models\Inquiry $inquiry): void
    {
        $phone = env('ADMIN_WHATSAPP_NUMBER');
        $token = env('WHATSAPP_TOKEN');

        if (!$phone || !$token) {
            return;
        }

        $text = "New SALI Inquiry:\nName: {$inquiry->name}\nEmail: {$inquiry->email}\nPhone: " . ($inquiry->phone ?? 'N/A') . "\nMessage: {$inquiry->message}";

        Http::withToken($token)
            ->post("https://graph.facebook.com/v19.0/{$phone}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'text',
                'text' => ['body' => $text],
            ]);
    }

    protected function sendSmsNotification(\App\Models\Inquiry $inquiry): void
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');
        $to = env('SMS_TO');

        if (!$sid || !$token || !$from || !$to) {
            return;
        }

        $text = "New SALI Inquiry from {$inquiry->name}: {$inquiry->message}";

        Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post('https://api.twilio.com/2010-04-01/Accounts/' . $sid . '/Messages.json', [
                'From' => $from,
                'To' => $to,
                'Body' => $text,
            ]);
    }
}
