<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StageImage extends Model
{
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
    }
}
