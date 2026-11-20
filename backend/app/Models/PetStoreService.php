<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetStoreService extends Model
{
    use HasFactory;
    
    protected $table = 'pet_store_services';

    protected $fillable = ['pet_store_id', 'service_name', 'description', 'price_from', 'price_to', 'status'];

    public function store() { return $this->belongsTo(PetStore::class, 'pet_store_id'); }

}