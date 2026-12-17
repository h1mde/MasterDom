<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StageStatus extends Model
{
    public function stages()
    {
        return $this->hasMany(Stage::class, 'stage_status_id');
    }
}
