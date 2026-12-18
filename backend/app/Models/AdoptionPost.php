<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdoptionPost extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'adoption_posts';

    protected $fillable = ['user_id', 'pet_id', 'title', 'description', 'images', 'species', 'breed', 'age_description', 'gender', 'health_status', 'adoption_conditions', 'contact_phone', 'status'];

    protected function images(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value): ?array {
                if ($value === null || $value === '') {
                    return null;
                }
                $arr = is_array($value) ? $value : json_decode((string) $value, true);
                return is_array($arr) ? MediaUrl::toArrayUrls($arr) : null;
            },
            set: function (mixed $value): ?string {
                if ($value === null) {
                    return null;
                }
                $arr = is_array($value) ? $value : json_decode((string) $value, true);
                if (!is_array($arr)) {
                    return null;
                }
                return json_encode(MediaUrl::toStoragePaths($arr), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            },
        );
    }

    public function user() { return $this->belongsTo(User::class); }

    public function pet() { return $this->belongsTo(Pet::class); }

    public function requests() { return $this->hasMany(AdoptionRequest::class); }

}