<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Services\TicketService;

class TicketsController extends Controller
{

    public function index(Request $request, TicketService $service)
    {
        $query = Ticket::with('customer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('email')) {
            $query->whereHas('customer', fn($q) => $q->where('email', 'like', "%{$request->email}%"));
        }

        if ($request->filled('phone')) {
            $query->whereHas('customer', fn($q) => $q->where('phone', 'like', "%{$request->phone}%"));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = $service->getStatistics();

        return view('admin.tickets.index', compact('tickets', 'stats'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('customer', 'media');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,done',
        ]);

        $ticket->status = $request->status;
        $ticket->manager_replied_at = now();
        $ticket->save();

        return redirect()->back()->with('success', 'Status updated');
    }
}
