<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function status()
    {
        return $this->belongsTo(MessageStatus::class, 'status_id');
    }
}
