<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PetStoreService extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $table = 'pet_store_services';

    protected $fillable = ['pet_store_id', 'service_name', 'description', 'price_from', 'price_to', 'status'];

    public function store() { return $this->belongsTo(PetStore::class, 'pet_store_id'); }

}
