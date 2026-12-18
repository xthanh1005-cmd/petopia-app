<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetHealthRecord extends Model
{
    use HasFactory;
    
    protected $table = 'pet_health_records';

    protected $fillable = ['pet_id', 'record_type', 'title', 'description', 'clinic_name', 'record_date', 'next_due_date', 'attachment_url'];

    protected function attachmentUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function pet() { return $this->belongsTo(Pet::class); }

}