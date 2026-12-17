<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'subcategory_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'subcategory_id');
    }
}
