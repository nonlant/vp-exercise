<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Source extends Model implements Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'enabled',
        'company',
        'prefix',
        'default_internal',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'default_internal' => 'boolean',
        ];
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getAuthIdentifier()
    {
        return $this->id;
    }

    public function getAuthPassword()
    {
        return null;
    }
    public function getRememberToken()
    {
        return null;
    }

    public function setRememberToken($value)
    {
        return null;
    }

    public function getRememberTokenName()
    {
        return null;
    }

    public function getAuthPasswordName()
    {
        return 'password';
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Get a Source by comparing full ad string to prefix.
     */
    public static function firstOrDefault(string $ad_source): Source
    {
        $source = self::whereRaw("LOCATE(prefix, '$ad_source') <> 0")->where('enabled', true)->first();
        if (empty($source)) {
            $source = self::whereDefaultInternal(true)->first();
        }

        return $source;
    }
}
