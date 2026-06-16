<x-mail::message>
# New Contact Inquiry

You have received a new inquiry from the SALI website.

**Name:** {{ $inquiry->name }}  
**Email:** {{ $inquiry->email }}  
@if($inquiry->phone)
**Phone:** {{ $inquiry->phone }}  
@endif
**Message:**  
{!! nl2br(e($inquiry->message)) !!}

---

Received at: {{ $inquiry->created_at->format('Y-m-d H:i') }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
