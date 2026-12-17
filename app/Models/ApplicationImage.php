<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationImage extends Model
{
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}
