<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'role_id',
    'fio',
    'login',
    'avatar',
    'phone',
    'email',
    'password',
    'rules',
    'is_blocked',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rules' => 'boolean',
            'is_blocked' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function contractor()
    {
        return $this->hasOne(Contractor::class, 'user_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'user_id');
    }

    public function adminMessages()
    {
        return $this->hasMany(Message::class, 'admin_id');
    }

    public function applicationHistories()
    {
        return $this->hasMany(ApplicationHistory::class, 'changed_by');
    }

    public function isBlocked(): bool
    {
        return (bool) $this->is_blocked;
    }

    public function isAdmin(): bool
    {
        return $this->role?->title === 'Администратор';
    }

    public function isContractor(): bool
    {
        return $this->role?->title === 'Исполнитель';
    }

    public function isCustomer(): bool
    {
        return $this->role?->title === 'Заказчик';
    }
}
