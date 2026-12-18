<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PetStore extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pet_stores';

    protected $fillable = ['owner_id', 'category_id', 'name', 'description', 'phone', 'email', 'website', 'address', 'province_code', 'district_code', 'ward_code', 'latitude', 'longitude', 'opening_hours', 'status', 'approved_by', 'approved_at'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }

    public function category() { return $this->belongsTo(PetStoreCategory::class, 'category_id'); }

    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }

    public function images() { return $this->hasMany(PetStoreImage::class)->orderBy('sort_order')->orderBy('id'); }

    public function services() { return $this->hasMany(PetStoreService::class); }

    public function reviews() { return $this->hasMany(PetStoreReview::class); }

}