<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\events;
use App\Models\tickets;
use App\services\qrCodeGenerator;
use App\services\ticketSigner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ticketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function purchase(events $events)
    {
        $user = request()->user();

        if ($events->status !== 'publiashed') {
            return response()->jsom([
                'success' => false,
                'message' => 'Event is not open for registration, please try again later.'
            ], 422);
        }

        if ($events->hasStarted()) {
            return response()->json([
                'success' => false,
                'message' => 'This event has already started, you can no longer purchase tickets'
            ], 422);
        }

        if (tickets::where('event_id', $events->id)->where('user_id', $user->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already purchased a ticket for this event, want to purchase more?'
            ], 422);
        }

        try{
            $ticket = DB::transaction(function() use ($events, $user) {
                $lockedEvent = events::where('id', $events->id)->lockForUpdate()->first();

                if ($lockedEvent->isSoldOut()) {
                    throw ValidationException::withMessages([
                        'events' => ' all tickets for this event is sold out, please wiat for further information'
                    ]);
                }

                $ticket = tickets::create([
                    'event_id' => $lockedEvent->id,
                    'user_id' => $user->id,
                    'status' => 'valid',              
                ]);

                $ticket->signed_hash = ticketSigner::sign($ticket);
                $ticket-> save();

                $lockedEvent->increment('tickets_sold');

                return $ticket;
            });    

        }catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }

        $qrPath = qrCodeGenerator::generateForToken($ticket ->signed_hash, "ticket-{$ticket->id}");

        Mail::to($user)->queue(new TicketPurchased($ticket, $qrPath));

        return response()->json([
            'success' => true,
            'message' => 'Ticket purchased, check your email for your qr code',
            'data' => $ticket->load('events')
        ], 201);

    }

    public function myTickets() {
        $tickets = request()->user()->tickets()->with('events')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $tickets
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(tickets $ticket)
    {
        $this->authorize('view', $ticket);

        return response()->json([
            'success' => true,
            'data' =>$ticket->load('events')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
