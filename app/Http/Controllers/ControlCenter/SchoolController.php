<?php

namespace App\Http\Controllers\ControlCenter;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    public function index(Request $request)
    {
        $query = School::with('latestHeartbeat')
            ->withCount([
                'supportTickets as open_tickets_count' => fn ($q) => $q->whereIn('status', ['open', 'assigned', 'in_progress']),
                'incidents as open_incidents_count'    => fn ($q) => $q->whereIn('status', ['open', 'investigating', 'in_progress']),
            ]);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $schools = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('control-center.schools.index', compact('schools'));
    }

    public function show(School $school)
    {
        $school->load([
            'latestHeartbeat',
            'heartbeats' => fn ($q) => $q->orderByDesc('recorded_at')->limit(24),
            'supportTickets' => fn ($q) => $q->with('creator', 'assignee')->orderByDesc('created_at')->limit(10),
            'incidents' => fn ($q) => $q->orderByDesc('created_at')->limit(10),
            'securityEvents' => fn ($q) => $q->orderByDesc('occurred_at')->limit(10),
            'activityLogs' => fn ($q) => $q->with('actor')->orderByDesc('created_at')->limit(20),
        ]);

        return view('control-center.schools.show', compact('school'));
    }

    public function create()
    {
        return view('control-center.schools.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'code'    => 'required|string|max:20|unique:schools',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'city'    => 'nullable|string|max:100',
            'state'   => 'nullable|string|max:100',
            'status'  => 'required|in:active,inactive,suspended',
        ]);

        $validated['slug'] = Str::slug($validated['name'] . '-' . $validated['code']);

        $school = School::create($validated);

        ActivityLogger::log('school.created', $school, "School '{$school->name}' created.");

        return redirect()
            ->route('control-center.schools.show', $school)
            ->with('success', "School '{$school->name}' created successfully.");
    }

    public function edit(School $school)
    {
        return view('control-center.schools.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'code'    => ['required', 'string', 'max:20', Rule::unique('schools')->ignore($school->id)],
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'city'    => 'nullable|string|max:100',
            'state'   => 'nullable|string|max:100',
            'status'  => 'required|in:active,inactive,suspended',
        ]);

        $school->update($validated);

        ActivityLogger::log('school.updated', $school, "School '{$school->name}' updated.");

        return redirect()
            ->route('control-center.schools.show', $school)
            ->with('success', 'School updated successfully.');
    }

    public function destroy(School $school)
    {
        $name = $school->name;
        $school->delete();

        ActivityLogger::log('school.deleted', null, "School '{$name}' deleted.");

        return redirect()
            ->route('control-center.schools.index')
            ->with('success', "School '{$name}' has been removed.");
    }

    /**
     * Regenerate the school's API token used for heartbeat authentication.
     */
    public function regenerateToken(School $school)
    {
        $token = $school->generateApiToken();

        ActivityLogger::log('school.token_regenerated', $school, "API token regenerated for '{$school->name}'.");

        return back()->with('api_token', $token)
                     ->with('success', 'API token regenerated. Copy it now — it will not be shown again.');
    }
}
