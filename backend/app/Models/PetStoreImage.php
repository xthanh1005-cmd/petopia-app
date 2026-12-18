<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetStoreImage extends Model
{
    use HasFactory;
    
    protected $table = 'pet_store_images';

    public const UPDATED_AT = null;

    protected $fillable = ['pet_store_id', 'image_url', 'caption', 'sort_order'];

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function store() { return $this->belongsTo(PetStore::class, 'pet_store_id'); }

}