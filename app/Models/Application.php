<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function status()
    {
        return $this->belongsTo(ApplicationStatus::class, 'status_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function images()
    {
        return $this->hasMany(ApplicationImage::class, 'application_id');
    }

    public function histories()
    {
        return $this->hasMany(ApplicationHistory::class, 'application_id');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'application_id');
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class, 'application_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'application_id');
    }
}
