<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;
    
    protected $table = 'adoption_requests';

    protected $fillable = ['adoption_post_id', 'requester_id', 'message', 'living_conditions', 'living_images', 'experience', 'contact_phone', 'status', 'admin_note'];

    protected function casts(): array
    {
        return [
            'living_images' => 'array',
        ];
    }

    public function adoptionPost() { return $this->belongsTo(AdoptionPost::class); }

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }

}