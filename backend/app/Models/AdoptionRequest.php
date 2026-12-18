<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;
    
    protected $table = 'adoption_requests';

    protected $fillable = ['adoption_post_id', 'requester_id', 'message', 'living_conditions', 'living_images', 'experience', 'contact_phone', 'status', 'admin_note'];

    protected function livingImages(): Attribute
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

    public function adoptionPost() { return $this->belongsTo(AdoptionPost::class); }

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }

}