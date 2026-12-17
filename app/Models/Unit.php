<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    public function services()
    {
        return $this->hasMany(Service::class, 'unit_id');
    }
}
