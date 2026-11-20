<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;
    
    protected $table = 'adoption_requests';

    protected $fillable = ['adoption_post_id', 'requester_id', 'message', 'living_conditions', 'experience', 'contact_phone', 'status', 'admin_note'];

    public function adoptionPost() { return $this->belongsTo(AdoptionPost::class); }

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }

}