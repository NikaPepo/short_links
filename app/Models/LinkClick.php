<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LinkClick extends Model
{
    protected $fillable = [
        'link_id',
        'ip_address',
        'user_agent',
        'clicked_at',
    ];

    protected function casts(): array
    {
        return [
            'clicked_at' => 'datetime',
        ];
    }

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }

    /**
     * Mask the last octet (IPv4) or last group (IPv6) for a basic privacy hint in the cabinet.
     */
    public function getMaskedIpAttribute(): string
    {
        if (! $this->ip_address) {
            return '—';
        }

        if (str_contains($this->ip_address, ':')) {
            $parts = explode(':', $this->ip_address);

            return implode(':', array_slice($parts, 0, -1)).':****';
        }

        $parts = explode('.', $this->ip_address);

        return implode('.', array_slice($parts, 0, -1)).'.***';
    }
}
