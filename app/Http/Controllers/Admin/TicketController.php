<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    /**
     * Display a listing of all tickets with filters.
     */
    public function index(Request $request)
    {
        $query = Ticket::with('user', 'category')->latest();

        // Apply Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $tickets = $query->paginate(10);
        $categories = Category::all();

        return view('admin.tickets.index', compact('tickets', 'categories'));
    }

    /**
     * Display ticket details for IT Support.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load('user', 'category', 'logs.user');
        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,on_progress,resolved,closed',
            'note' => 'required|string',
        ]);

        // Logic check: Validate status transitions if needed (e.g. from Open -> On Progress)
        // For simplicity, we allow any valid status change as long as it's provided with a note.

        $this->ticketService->updateStatus($ticket, Auth::user(), $validated['status'], $validated['note']);

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket status updated.');
    }
}
