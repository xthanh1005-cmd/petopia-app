<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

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

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function role() { return $this->belongsTo(Role::class); }

    public function userRoles() { return $this->hasMany(UserRole::class); }

    public function roles() { return $this->belongsToMany(Role::class, 'user_roles'); }

    public function pets() { return $this->hasMany(Pet::class); }

    public function posts() { return $this->hasMany(Post::class); }

    public function comments() { return $this->hasMany(Comment::class); }

    public function petStores() { return $this->hasMany(PetStore::class, 'owner_id'); }

    public function notifications() { return $this->hasMany(Notification::class); }

    public function followers() { return $this->hasMany(Follow::class, 'following_id'); }

    public function following() { return $this->hasMany(Follow::class, 'follower_id'); }

    public function lostPetReports() { return $this->hasMany(LostPetReport::class); }

    public function adoptionPosts() { return $this->hasMany(AdoptionPost::class); }

    public function adoptionRequests() { return $this->hasMany(AdoptionRequest::class, 'requester_id'); }

    public function healthReminders() { return $this->hasMany(HealthReminder::class); }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_members')
            ->withPivot(['joined_at', 'last_read_at']);
    }

    public function hasRole(string|array $slugs): bool
    {
        $slugList = is_array($slugs) ? $slugs : [$slugs];
        if ($this->role && in_array($this->role->slug, $slugList, true)) {
            return true;
        }

        return $this->roles()->whereIn('slug', $slugList)->exists();
    }

    public function getInitialAttribute(): string
    {
        $parts = preg_split('/\s+/u', trim((string) $this->full_name)) ?: [];
        $lastName = end($parts) ?: 'U';

        return mb_strtoupper(mb_substr($lastName, 0, 1, 'UTF-8'), 'UTF-8');
    }
}