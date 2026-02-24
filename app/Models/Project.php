<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'provider',
        'api_key',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $project): void {
            if (!is_string($project->api_key) || $project->api_key === '') {
                $project->api_key = self::generateUniqueApiKey();
            }
        });
    }

    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    private static function generateUniqueApiKey(): string
    {
        // Plenty of entropy, URL-safe, and easy to copy/paste.
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $apiKey = Str::random(40);

            $exists = self::query()->where('api_key', $apiKey)->exists();
            if (!$exists) {
                return $apiKey;
            }
        }

        // Extremely unlikely to ever hit, but keep it deterministic.
        return bin2hex(random_bytes(32));
    }
}

