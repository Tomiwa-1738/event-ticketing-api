<?php

namespace App\services;

use App\Models\tickets;
use InvalidArgumentException;


/**
 * Turns a Ticket into a tamper-evident token, and verifies one coming back
 * off a scanned QR code.
 *
 * How it works:
 *   1. Build a plain-text payload describing the ticket (ticket_id, event_id, issued_at).
 *   2. Sign that payload with HMAC-SHA256 using a secret key only the server knows.
 *   3. Ship "base64(payload).signature" as the token — the payload is readable,
 *      but nobody can produce a valid signature for a payload they invented
 *      without knowing the secret key.
 *
 * This is SIGNING, not ENCRYPTION: the payload isn't a secret, it's just
 * tamper-evident. Change one character and the recomputed HMAC won't match.
 */

 class ticketSigner{
    public static function sign(tickets $tickets): string{
        $payload = self::buildPayload($tickets->id, $tickets->event_id, now()->timestamp);

        $encodedPayload = base64_encode($payload);
        $signature = self::hmac($payload);

        return "{$encodedPayload}.{$signature}";

    }


    /**
     * Verify a scanned token.
     *
     * @return array{ticket_id: string, event_id: string, issued_at: string}|null
     *         Decoded payload on success, or null if the token is malformed
     *         or the signature doesn't match.
     */
    public static function verify(string $token): ?array
    {

        $parts = explode('.', $token);

        if (count($parts) !== 2){
            return null;
        }

        [$encodedPayload, $providedSignature] = $parts;

        $payload = base64_decode($encodedPayload, true);

        if ($payload === false) {
            return null;
        }

        $expectedSignature = self::hmac($payload);

        // hash_equals() runs in constant time regardless of where the first
        // mismatched byte is. A plain === comparison short-circuits at the
        // first difference, which leaks timing information an attacker could
        // use to guess a valid signature one byte at a time.

        if (! hash_equals($expectedSignature, $providedSignature)) {
            return null;
        }
        return self::parsePayload($payload);
    }

    protected static function buildPayload(int $ticketId, int $eventId, int $issuedAt): string{
        return "ticket_id={$ticketId}|event_id={$eventId}|issued_at={$issuedAt}";

    }

    protected static function parsePayload(string $payload):array{
        $data = [];

        foreach (explode('|', $payload) as $pair) {
            [$key, $value] = array_pad(explode('=', $pair, 2),2, null);
            $data[$key] = $value;
        }

        return $data;
    }

    protected static function hmac(string $payload): string {
        $key = config('ticketing.signing_key');

        if (empty($key)) {
            throw new InvalidArgumentException(
                'TICKET_SIGNING_KEY is not set. Add it to your .env file.'
            );
        }

        return hash_hmac('sha256', $payload, $key);
    }

    
 }