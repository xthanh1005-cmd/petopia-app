<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetStoreCategory extends Model
{
    use HasFactory;
    
    protected $table = 'pet_store_categories';

    protected $fillable = ['name', 'slug', 'description', 'status'];

    public function stores() { return $this->hasMany(PetStore::class, 'category_id'); }

}