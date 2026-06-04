<?php

namespace App\Http\Controllers;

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
     * Display a listing of personal tickets.
     */
    public function index()
    {
        $tickets = Auth::user()->tickets()->with('category')->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    /**
     * Store a newly created ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $this->ticketService->createTicket(Auth::user(), $validated);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    /**
     * Display the ticket details and history.
     */
    public function show(Ticket $ticket)
    {
        // Ensure user owns the ticket
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $ticket->load('category', 'logs.user');
        return view('tickets.show', compact('ticket'));
    }
}
