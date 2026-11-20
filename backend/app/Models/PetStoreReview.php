<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PetStoreReview extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pet_store_reviews';

    protected $fillable = ['pet_store_id', 'user_id', 'rating', 'content', 'status'];

    public function store() { return $this->belongsTo(PetStore::class, 'pet_store_id'); }

    public function user() { return $this->belongsTo(User::class); }

}