<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversationMember extends Model
{
    use HasFactory;
    
    protected $table = 'conversation_members';

    public $timestamps = false;

    protected $fillable = ['conversation_id', 'user_id', 'joined_at', 'last_read_at'];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'last_read_at' => 'datetime',
        ];
    }

    public function conversation() { return $this->belongsTo(Conversation::class); }

    public function user() { return $this->belongsTo(User::class); }

}