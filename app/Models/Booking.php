<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Mass-assignable fields
    protected $fillable = [
        'user_id',
        'venue_id',
        'start_time',
        'end_time',
    ];

    /**
     * A booking belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A booking belongs to a venue.
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
}
