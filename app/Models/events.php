<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class events extends Model
{
    use HasFactory;

    protected $fillable =[
        'organizer_id', 'title', 'description', 'venue', 'starts_at', 'ends_at', 'capacity', 'tickets_sold', 'price', 'status'
    ];


    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'price' => 'decimal:2'
        ];
    }

    public function Organiser(){
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function hasStarted(): bool {

        return $this->starts_at->isPast();
    }

    public function tickets(){
        return $this->hasMnay(tickets::class);
    }

    public function isSoldOut(): bool {
        return $this->tickets_sold >= $this->capacity;
    }






}
