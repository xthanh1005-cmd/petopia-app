<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetImage extends Model
{
    use HasFactory;
    
    protected $table = 'pet_images';

    protected $fillable = ['pet_id', 'image_url', 'caption', 'sort_order'];

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function pet() { return $this->belongsTo(Pet::class); }

}