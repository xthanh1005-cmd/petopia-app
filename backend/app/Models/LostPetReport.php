<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LostPetReport extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lost_pet_reports';

    protected $fillable = ['user_id', 'pet_id', 'title', 'description', 'species', 'breed', 'last_seen_address', 'latitude', 'longitude', 'lost_date', 'contact_phone', 'reward', 'status'];

    public function user() { return $this->belongsTo(User::class); }

    public function pet() { return $this->belongsTo(Pet::class); }

}