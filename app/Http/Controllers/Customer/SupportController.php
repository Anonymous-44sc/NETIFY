<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportTicket;
use App\Models\SupportMessage;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = Auth::user()->supportTickets()->latest()->get();
        return view('customer.support', compact('tickets'));
    }

    public function createTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|in:technical,billing,general,service',
            'priority' => 'required|string|in:low,medium,high',
            'message' => 'required|string',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        SupportMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        // Notify Admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewSupportTicket());

        return redirect()->route('customer.support')->with('success', 'Support ticket created successfully!');
    }

    public function showTicket(SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);
        
        $messages = $ticket->messages()->with('user')->get();
        return view('customer.support-ticket', compact('ticket', 'messages'));
    }

    public function replyTicket(Request $request, SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        $request->validate(['message' => 'required|string']);

        SupportMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $ticket->update(['status' => 'open']); // Re-open or update status if needed

        return back()->with('success', 'Reply sent!');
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