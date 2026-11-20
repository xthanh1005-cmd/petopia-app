<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    
    protected $table = 'reports';

    protected $fillable = ['reporter_id', 'target_type', 'target_id', 'reason', 'description', 'status', 'handled_by', 'handled_at'];

    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }

    public function handler() { return $this->belongsTo(User::class, 'handled_by'); }

}