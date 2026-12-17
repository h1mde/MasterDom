<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    public function offer()
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }

    public function status()
    {
        return $this->belongsTo(StageStatus::class, 'status_id');
    }

    public function images()
    {
        return $this->hasMany(StageImage::class, 'stage_id');
    }
}
