<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ticket_scans extends Model
{
    protected $fillable = ['ticket_id', 'scanned_by', 'was_successful', 'reason'];

    protected function casts(): array
    {
        return ['was_successful' => 'boolean'];
    }

    public function ticket()
    {
        return $this->belongsTo(tickets::class);
    }

    public function scannedBy()
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }
}
