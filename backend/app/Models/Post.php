<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'posts';

    protected $fillable = ['user_id', 'category_id', 'content', 'visibility', 'status'];

    public function user() { return $this->belongsTo(User::class); }

    public function category() { return $this->belongsTo(PostCategory::class, 'category_id'); }

    public function images() { return $this->hasMany(PostImage::class); }

    public function comments() { return $this->hasMany(Comment::class); }

    public function likes() { return $this->hasMany(PostLike::class); }

}