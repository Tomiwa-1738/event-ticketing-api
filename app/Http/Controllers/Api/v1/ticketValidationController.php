<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ValidateTicketRequest;
use App\Models\events;
use App\Models\ticket_scans;
use App\Models\tickets;
use App\services\ticketSigner;

class ticketValidationController extends Controller {
    public function validateTicket(ValidateTicketRequest $request) {
        $scanner = $request->user();
        // Step 1: cryptographic check — does the signature match the payload?
        // This alone tells us the token wasn't forged or altered. It does NOT
        // tell us whether the ticket has already been used — that's a
        // database fact, not something a signature can encode.
        $payload = ticketSigner::verify($request->token);

        if ($payload === null) {
            $this->logScan(null, $scanner, false, 'invalid_signature');
            return response()->json([
                'success' => false,
                'message' => 'this qr code is invalid or has been tampered with'
            ], 422);
        }

        $ticket = tickets::with('events')->find($payload['ticket_id']);

        if(! $ticket) {
            $this->logScan(null, $scanner, false, 'ticket_not_found');
            return response()->json([
                'success' => false,
                'message' => 'ticket not found'
            ], 404);
        }

        // Step 2: authorization — this organizer must own the event this
        // ticket belongs to. Prevents Organizer A scanning Organizer B's tickets.

        $this->authorize('validate', $ticket);

        // Step 3: state check — the actual source of truth for "used or not".

        if ($ticket->status === 'used') {
            $this->logScan($ticket, $scanner, false, 'already_used');

            return response()->json([
                'success' => false,
                'message' =>  "ticket already checked in at {$ticket->used_at}"
            ], 409);

        }

        if ($ticket->status === 'cancelled') {
            $this->logScan($ticket, $scanner, false, 'cancelled');

            return response()->json([
                'success' => false,
                'message' => 'this ticket / event has been cancelled'
            ], 422);
        }

        $ticket->update(['status' => 'used', 'used_at' => now()]);
        $this->logScan($ticket, $scanner, true, null);

        return response()->json([
            'success' => true,
            'message' => 'ticket validated. entry granted',
            'data' => $ticket->load('user')
        ]);




    }

    public function scanHistory(events $event){
        $this->authorize('update', $event); // reuse EventPolicy: only the owning organizer

        $scans = ticket_scans::whereas('ticket', fn($q) =>$q
        ->where('event_id', $event->id))
        ->with(['ticket.user','scannedBy'])
        ->latest()
        ->paginate(30);

        return response()->json([
            'success' => true,
            'data' => $scans
        ]);

    }

        protected function logScan(?tickets $ticket, $scanner, bool $success, ?string $reason): void {
            ticket_scans::create([
                'ticket_id' => $ticket?->id,
                'scanned_by' => $scanner->id,
                'was_successful'  => $success,
                'reason' => $reason,
            ]);
        }




    
}