<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    public function contractor()
    {
        return $this->belongsTo(Contractor::class, 'contractor_id');
    }
}
