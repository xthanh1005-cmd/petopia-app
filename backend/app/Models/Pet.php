<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pets';

    protected $fillable = ['user_id', 'name', 'species', 'breed', 'gender', 'date_of_birth', 'weight', 'height', 'color', 'description', 'avatar', 'status'];

    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function user() { return $this->belongsTo(User::class); }

    public function images() { return $this->hasMany(PetImage::class); }

    public function healthRecords() { return $this->hasMany(PetHealthRecord::class); }

    public function reminders() { return $this->hasMany(HealthReminder::class); }

    public function lostReports() { return $this->hasMany(LostPetReport::class); }

    public function adoptionPosts() { return $this->hasMany(AdoptionPost::class); }

}