<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'ad_source',
        'first_name',
        'last_name',
        'phone',
        'email',
        'extra_data',
        'valid',
    ];

    protected function casts(): array
    {
        return [
            'extra_data' => 'array',
            'valid'      => 'boolean',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function isValid(): bool
    {
        return $this->valid;
    }
}
