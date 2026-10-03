<?php

namespace App\Http\Controllers\ControlCenter;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;

class SecurityEventController extends Controller
{
    public function index(Request $request)
    {
        $query = SecurityEvent::with('school', 'affectedUser');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $events  = $query->orderByDesc('occurred_at')->paginate(30)->withQueryString();
        $schools = School::orderBy('name')->pluck('name', 'id');

        return view('control-center.security.index', compact('events', 'schools'));
    }

    public function acknowledge(SecurityEvent $event)
    {
        $event->update(['status' => 'acknowledged']);

        return back()->with('success', 'Security event acknowledged.');
    }
}
