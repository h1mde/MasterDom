<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationStatus extends Model
{
    public function applications()
    {
        return $this->hasMany(Application::class, 'status_id');
    }

    public function histories()
    {
        return $this->hasMany(ApplicationHistory::class, 'status_id');
    }
}
