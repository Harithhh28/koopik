<?php

namespace App\Http\Controllers\Api\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolHeartbeat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HeartbeatController extends Controller
{
    /**
     * Receive a heartbeat from a school system.
     *
     * Authentication: Bearer token matching school.api_token
     * The school system should POST this endpoint on a configurable interval (e.g. every 2 minutes).
     */
    public function store(Request $request): JsonResponse
    {
        // Resolve school by API token from Authorization header
        $token  = $request->bearerToken();
        $school = School::where('api_token', $token)->where('status', 'active')->first();

        if (! $school) {
            return response()->json(['message' => 'Invalid or missing API token.'], 401);
        }

        $validated = $request->validate([
            'status'          => 'sometimes|in:online,degraded,offline,maintenance',
            'api_status'      => 'sometimes|in:healthy,degraded,down',
            'db_status'       => 'sometimes|in:healthy,degraded,down',
            'response_time_ms'=> 'sometimes|integer|min:0|max:60000',
            'active_users'    => 'sometimes|integer|min:0',
            'app_version'     => 'sometimes|string|max:30',
            // metadata must NOT contain passwords, tokens or personal data
            'metadata'        => 'sometimes|array',
        ]);

        SchoolHeartbeat::create([
            'school_id'        => $school->id,
            'status'           => $validated['status'] ?? 'online',
            'api_status'       => $validated['api_status'] ?? 'healthy',
            'db_status'        => $validated['db_status'] ?? 'healthy',
            'response_time_ms' => $validated['response_time_ms'] ?? null,
            'active_users'     => $validated['active_users'] ?? 0,
            'app_version'      => $validated['app_version'] ?? null,
            'metadata'         => $validated['metadata'] ?? null,
            'recorded_at'      => now(),
        ]);

        return response()->json([
            'message'    => 'Heartbeat recorded.',
            'school'     => $school->name,
            'recorded_at'=> now()->toIso8601String(),
        ]);
    }
}
