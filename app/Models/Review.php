<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function offer()
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }
}
