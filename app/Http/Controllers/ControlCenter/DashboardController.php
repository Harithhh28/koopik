<?php

namespace App\Http\Controllers\ControlCenter;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\School;
use App\Models\SchoolHeartbeat;
use App\Models\SecurityEvent;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Top-level summary metrics
        $totalSchools   = School::count();
        $activeSchools  = School::where('status', 'active')->count();

        // Derive school statuses from latest heartbeats
        $schools = School::with('latestHeartbeat')->get();

        $onlineCount      = 0;
        $degradedCount    = 0;
        $offlineCount     = 0;
        $maintenanceCount = 0;

        foreach ($schools as $school) {
            match ($school->derived_status) {
                'online'      => $onlineCount++,
                'degraded'    => $degradedCount++,
                'maintenance' => $maintenanceCount++,
                default       => $offlineCount++,
            };
        }

        // Open incidents count
        $openIncidents = Incident::whereIn('status', ['open', 'investigating', 'in_progress'])->count();

        // Open tickets count
        $openTickets = SupportTicket::whereIn('status', ['open', 'assigned', 'in_progress'])->count();

        // Recent security events (last 24 hours, warning+)
        $recentSecurityEvents = SecurityEvent::with('school')
            ->whereIn('severity', ['warning', 'critical'])
            ->where('occurred_at', '>=', now()->subDay())
            ->orderByDesc('occurred_at')
            ->limit(5)
            ->get();

        // Recent incidents
        $recentIncidents = Incident::with('school')
            ->whereIn('status', ['open', 'investigating', 'in_progress'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // School health overview for the table
        $schoolHealth = School::with('latestHeartbeat')
            ->withCount([
                'supportTickets as open_tickets_count' => fn ($q) => $q->whereIn('status', ['open', 'assigned', 'in_progress']),
            ])
            ->orderBy('name')
            ->get();

        return view('control-center.dashboard', compact(
            'totalSchools',
            'activeSchools',
            'onlineCount',
            'degradedCount',
            'offlineCount',
            'maintenanceCount',
            'openIncidents',
            'openTickets',
            'recentSecurityEvents',
            'recentIncidents',
            'schoolHealth',
        ));
    }
}
