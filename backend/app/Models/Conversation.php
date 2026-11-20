<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;
    
    protected $table = 'conversations';

    protected $fillable = ['conversation_type'];

    public function members() { return $this->hasMany(ConversationMember::class); }

    public function messages() { return $this->hasMany(Message::class); }

}