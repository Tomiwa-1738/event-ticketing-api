<?php

namespace App\services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class qrCodeGenerator
{
    /**
     * Generate a QR code PNG for the given token and store it on the
     * public disk. Returns the path relative to that disk.
     */
    public static function generateForToken(string $token, string $filename): string{
        $qrCode = new QrCode($token);
        $writer = new PngWriter;
        $result = $writer->write($qrCode);

        $path = "qrcodes/{$filename}.png";
        Storage::disk('public')->put($path, $result->getString());

        return $path;
    }
}
