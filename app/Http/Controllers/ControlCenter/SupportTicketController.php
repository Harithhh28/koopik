<?php

namespace App\Http\Controllers\ControlCenter;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with('school', 'creator', 'assignee');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('ticket_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }

        $tickets = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $schools = School::orderBy('name')->pluck('name', 'id');
        $staff   = User::whereIn('role', ['koopik_super_admin', 'koopik_staff'])->orderBy('name')->get();

        return view('control-center.tickets.index', compact('tickets', 'schools', 'staff'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load('school', 'creator', 'assignee', 'replies.user');
        $staff = User::whereIn('role', ['koopik_super_admin', 'koopik_staff'])->orderBy('name')->get();

        return view('control-center.tickets.show', compact('ticket', 'staff'));
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status'      => 'required|in:open,assigned,in_progress,waiting_for_school,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,normal,high,urgent',
        ]);

        if ($validated['status'] === 'resolved' && ! $ticket->resolved_at) {
            $validated['resolved_at'] = now();
        }
        if ($validated['status'] === 'closed' && ! $ticket->closed_at) {
            $validated['closed_at'] = now();
        }

        $ticket->update($validated);

        ActivityLogger::log('ticket.updated', $ticket, "Ticket {$ticket->ticket_number} status changed to: {$validated['status']}");

        return back()->with('success', 'Ticket updated.');
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message'     => 'required|string|max:5000',
            'is_internal' => 'boolean',
        ]);

        $reply = TicketReply::create([
            'ticket_id'   => $ticket->id,
            'user_id'     => auth()->id(),
            'message'     => $validated['message'],
            'is_internal' => $validated['is_internal'] ?? false,
        ]);

        // Auto-update ticket status to in_progress if it was open
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        ActivityLogger::log('ticket.reply_added', $ticket, "Reply added to ticket {$ticket->ticket_number}.");

        return back()->with('success', 'Reply posted.');
    }
}
