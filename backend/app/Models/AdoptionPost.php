<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdoptionPost extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'adoption_posts';

    protected $fillable = ['user_id', 'pet_id', 'title', 'description', 'images', 'species', 'breed', 'age_description', 'gender', 'health_status', 'adoption_conditions', 'contact_phone', 'status'];

    protected function casts(): array
    {
        return ['images' => 'array'];
    }

    public function user() { return $this->belongsTo(User::class); }

    public function pet() { return $this->belongsTo(Pet::class); }

    public function requests() { return $this->hasMany(AdoptionRequest::class); }

}