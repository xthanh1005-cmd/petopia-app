<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    
    protected $table = 'messages';

    protected $fillable = ['conversation_id', 'sender_id', 'message_type', 'content', 'attachment_url', 'read_at'];

    protected function attachmentUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => MediaUrl::toUrl($value),
            set: fn (?string $value) => MediaUrl::toStoragePath($value),
        );
    }

    public function conversation() { return $this->belongsTo(Conversation::class); }

    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }

}