<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageStatus extends Model
{
    public function messages()
    {
        return $this->hasMany(Message::class, 'status_id');
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class, 'status_id');
    }
}
