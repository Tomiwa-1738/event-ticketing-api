@component('mail::message')
# youre going to {{$ticket->event->title}}!

Hi {{$ticket->user->name}},

your ticket has been confirmed. Here are the details

-  **Event:** {{$ticket->event->title}}
-  **Venue:** {{$ticket->event->venue}}
-  **Date:** {{$ticket->event->starts_at->format('D, d M Y\a\t H:i')}}
-  **Ticket ID:** #{{$ticket->id}}

Your QR code is attached to this email. Present it at the entrance - it will be scaned and validated by the event organizer.

@component('mail::panel')
Keep this QR code safe. Its uniquely tied to your ticket and cannot be reused once scanned
@endcomponent

Thanks for booking with us!

{{config('app.name')}}
@endcomponent