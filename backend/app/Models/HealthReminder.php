<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthReminder extends Model
{
    use HasFactory;
    
    protected $table = 'health_reminders';

    protected $fillable = ['pet_id', 'user_id', 'title', 'reminder_type', 'reminder_date', 'repeat_type', 'note', 'status'];

    public function pet() { return $this->belongsTo(Pet::class); }

    public function user() { return $this->belongsTo(User::class); }

}