<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_url',
        'slug',
        'clicks_count',
        'last_clicked_at',
    ];

    protected function casts(): array
    {
        return [
            'last_clicked_at' => 'datetime',
            'clicks_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(LinkClick::class);
    }

    public function getShortUrlAttribute(): string
    {
        return url('/'.$this->slug);
    }

    /**
     * Generate a unique slug. Base62 length grows from 6 up to 12 if collisions repeat.
     */
    public static function generateUniqueSlug(int $length = 6): string
    {
        $reserved = [
            'login', 'logout', 'register', 'password', 'admin', 'dashboard',
            'profile', 'verify', 'confirm', 'links', 'storage', 'livewire',
            'api', 'sanctum', 'up', 'build', 'public',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $slug = Str::lower(Str::random($length));

            if (in_array($slug, $reserved, true)) {
                continue;
            }

            if (! self::where('slug', $slug)->exists()) {
                return $slug;
            }
        }

        // Unlikely path: extend slug and retry once more.
        return self::generateUniqueSlug($length + 1);
    }
}
