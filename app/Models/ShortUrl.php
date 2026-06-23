<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ShortUrl extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'original_url',
        'short_code',
        'clicks',
    ];

    protected static function booted(): void
    {
        static::creating(function (ShortUrl $shortUrl) {
            if (empty($shortUrl->short_code)) {
                do {
                    $code = Str::random(6);
                } while (static::where('short_code', $code)->exists());

                $shortUrl->short_code = $code;
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getShortUrlAttribute(): string
    {
        return url('/s/' . $this->short_code);
    }
}
