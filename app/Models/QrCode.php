<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QrCode extends Model
{
    protected $fillable = [
        'location_id',
        'code',
        'type',
        'expired_at',
        'is_active',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Check if QR code is still valid
     */
    public function isValid(): bool
    {
        return $this->is_active && $this->expired_at->isFuture();
    }

    /**
     * Generate unique QR code
     */
    public static function generateCode(): string
    {
        do {
            $code = Str::random(32);
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Create new QR code with expiry
     */
    public static function createQrCode(int $locationId, string $type, int $expiryMinutes = 5): self
    {
        return self::create([
            'location_id' => $locationId,
            'code' => self::generateCode(),
            'type' => $type,
            'expired_at' => Carbon::now()->addMinutes($expiryMinutes),
            'is_active' => true,
        ]);
    }
}
