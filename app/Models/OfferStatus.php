<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferStatus extends Model
{
    public function offers()
    {
        return $this->hasMany(Offer::class, 'status_id');
    }
}
