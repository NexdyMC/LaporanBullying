<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SosAlert extends Model
{
    protected $table = 'sos_alerts';

    protected $fillable = [
        'user_id',
        'lokasi',
        'status',
        'diakhiri_oleh_id',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diakhiriOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diakhiri_oleh_id');
    }
}
