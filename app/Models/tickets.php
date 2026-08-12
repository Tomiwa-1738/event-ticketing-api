<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tickets extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'user_id', 'signed_hash', 'status', 'used_at'];

    protected function casts(): array{
        return ['used_at' => 'datetime'];
    }

    public function event(){
        return $this->belongsTo(events::class);

    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function scans () {
       return $this->hasMany(ticket_scans::class);
   }

  public function isUsed(): bool {

    return $this->status === 'used';
  }



}
