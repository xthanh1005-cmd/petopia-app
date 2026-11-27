<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = ['role_id', 'full_name', 'email', 'phone', 'password', 'avatar', 'date_of_birth', 'gender', 'address', 'status', 'email_verified_at'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    public function role() { return $this->belongsTo(Role::class); }

    public function userRoles() { return $this->hasMany(UserRole::class); }

    public function pets() { return $this->hasMany(Pet::class); }

    public function posts() { return $this->hasMany(Post::class); }

    public function comments() { return $this->hasMany(Comment::class); }

    public function petStores() { return $this->hasMany(PetStore::class, 'owner_id'); }

    public function notifications() { return $this->hasMany(Notification::class); }

    public function getInitialAttribute(): string
    {
        $parts = preg_split('/\s+/u', trim((string) $this->full_name)) ?: [];
        $lastName = end($parts) ?: 'U';

        return mb_strtoupper(mb_substr($lastName, 0, 1, 'UTF-8'), 'UTF-8');
    }
}