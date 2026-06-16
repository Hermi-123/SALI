<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_read')) {
            $query->where('is_read', (bool) $request->query('is_read'));
        }

        $inquiries = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($inquiries);
    }

    public function show(Inquiry $inquiry)
    {
        $inquiry->update(['is_read' => true]);

        return response()->json($inquiry);
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return response()->json(null, 204);
    }

    public function markAllRead()
    {
        Inquiry::where('is_read', false)->update(['is_read' => true]);

        return response()->json(['message' => 'All marked as read']);
    }
}
