<?php

namespace App\Http\Controllers\ControlCenter;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\School;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::with('school', 'assignee');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('incident_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $incidents = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $schools   = School::orderBy('name')->pluck('name', 'id');
        $staff     = User::whereIn('role', ['koopik_super_admin', 'koopik_staff'])->orderBy('name')->get();

        return view('control-center.incidents.index', compact('incidents', 'schools', 'staff'));
    }

    public function create()
    {
        $schools = School::active()->orderBy('name')->get();
        $staff   = User::whereIn('role', ['koopik_super_admin', 'koopik_staff'])->orderBy('name')->get();

        return view('control-center.incidents.create', compact('schools', 'staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_id'   => 'nullable|exists:schools,id',
            'assigned_to' => 'nullable|exists:users,id',
            'category'    => 'required|string|max:100',
            'severity'    => 'required|in:low,medium,high,critical',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['reported_by']      = auth()->id();
        $validated['incident_number']  = $this->generateIncidentNumber();
        $validated['status']           = 'open';

        $incident = Incident::create($validated);

        ActivityLogger::log('incident.created', $incident, "Incident {$incident->incident_number} opened: {$incident->title}");

        return redirect()
            ->route('control-center.incidents.show', $incident)
            ->with('success', "Incident {$incident->incident_number} created.");
    }

    public function show(Incident $incident)
    {
        $incident->load('school', 'reporter', 'assignee');
        $staff = User::whereIn('role', ['koopik_super_admin', 'koopik_staff'])->orderBy('name')->get();

        return view('control-center.incidents.show', compact('incident', 'staff'));
    }

    public function update(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'status'           => 'required|in:open,investigating,in_progress,resolved,closed',
            'assigned_to'      => 'nullable|exists:users,id',
            'severity'         => 'required|in:low,medium,high,critical',
            'resolution_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'resolved' && ! $incident->resolved_at) {
            $validated['resolved_at'] = now();
        }

        if ($validated['status'] === 'closed' && ! $incident->closed_at) {
            $validated['closed_at'] = now();
        }

        $incident->update($validated);

        ActivityLogger::log('incident.updated', $incident, "Incident {$incident->incident_number} updated to status: {$validated['status']}");

        return back()->with('success', 'Incident updated.');
    }

    private function generateIncidentNumber(): string
    {
        $latest = Incident::max('id') ?? 0;
        return 'KP-' . str_pad($latest + 1, 4, '0', STR_PAD_LEFT);
    }
}
