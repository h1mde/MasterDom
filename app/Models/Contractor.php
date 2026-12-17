<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    public $incrementing = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mainCategory()
    {
        return $this->belongsTo(Category::class, 'main_category_id');
    }

    public function status()
    {
        return $this->belongsTo(ContractorStatus::class, 'status_id');
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class, 'contractor_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'contractor_id');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'contractor_id');
    }
}
