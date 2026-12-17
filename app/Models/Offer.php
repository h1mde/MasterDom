<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function contractor()
    {
        return $this->belongsTo(Contractor::class, 'contractor_id');
    }

    public function status()
    {
        return $this->belongsTo(OfferStatus::class, 'status_id');
    }

    public function stages()
    {
        return $this->hasMany(Stage::class, 'offer_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'offer_id');
    }
}
