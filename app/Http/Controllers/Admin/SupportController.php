<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;
use App\Notifications\CustomerNotification;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with(['user', 'messages'])
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('user_id', '!=', Auth::id())
                      ->where('created_at', '>', now()->subDays(30));
            }]);

        // Filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('priority') && $request->priority != '') {
            $query->where('priority', $request->priority);
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $tickets = $query->latest()->paginate(10);

        return view('admin.support-tickets.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        $messages = $ticket->messages()->with('user')->get();
        return view('admin.support-tickets.show', compact('ticket', 'messages'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate(['message' => 'required|string']);

        SupportMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $ticket->update(['status' => 'answered']);

        // Send notification to the ticket owner
        $ticket->user->notify(new CustomerNotification(
            'ticket',
            'Balasan Tiket Support',
            'Admin telah membalas tiket "' . $ticket->subject . '". Klik untuk melihat balasannya.',
            route('customer.support.ticket.show', $ticket->id)
        ));

        return back()->with('success', 'Reply sent!');
    }

    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed.');
    }

    public function updateMessage(Request $request, SupportMessage $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate(['message' => 'required|string']);

        $message->update(['message' => $request->message]);

        return back()->with('success', 'Message updated successfully.');
    }

    public function deleteMessage(SupportMessage $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        $message->delete();

        return back()->with('success', 'Message deleted successfully.');
    }
}
