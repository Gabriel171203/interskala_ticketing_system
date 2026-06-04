<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Create a new ticket and log the initial action.
     */
    public function createTicket(User $user, array $data): Ticket
    {
        return DB::transaction(function () use ($user, $data) {
            $ticket = Ticket::create([
                'ticket_no' => $this->generateTicketNo(),
                'user_id' => $user->id,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'status' => 'open',
            ]);

            $this->logAction($ticket, $user, 'Ticket Created', 'Ticket has been submitted successfully.');

            return $ticket;
        });
    }

    /**
     * Update ticket status and log the change.
     */
    public function updateStatus(Ticket $ticket, User $user, string $newStatus, ?string $note = null): Ticket
    {
        return DB::transaction(function () use ($ticket, $user, $newStatus, $note) {
            $oldStatus = $ticket->status;
            $ticket->update(['status' => $newStatus]);

            $this->logAction(
                $ticket,
                $user,
                "Status updated to " . ucfirst(str_replace('_', ' ', $newStatus)),
                $note,
                $oldStatus,
                $newStatus
            );

            return $ticket;
        });
    }

    /**
     * Generate a unique Ticket Number (e.g., TKT-20231027-0001).
     */
    private function generateTicketNo(): string
    {
        $date = now()->format('Ymd');
        $count = Ticket::whereDate('created_at', now()->toDateString())->count() + 1;
        $sequence = str_pad($count, 4, '0', STR_PAD_LEFT);

        return "TKT-{$date}-{$sequence}";
    }

    /**
     * Record a log entry for a ticket.
     */
    private function logAction(Ticket $ticket, User $user, string $action, ?string $note, ?string $oldStatus = null, ?string $newStatus = null): void
    {
        TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'action' => $action,
            'note' => $note,
            'previous_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);
    }
}
