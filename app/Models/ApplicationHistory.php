<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationHistory extends Model
{
    public function status()
    {
        return $this->belongsTo(ApplicationStatus::class, 'status_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}
