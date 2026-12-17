<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractorStatus extends Model
{
    public function contractors()
    {
        return $this->hasMany(Contractor::class, 'status_id');
    }
}
