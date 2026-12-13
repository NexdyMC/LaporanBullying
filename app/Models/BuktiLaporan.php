<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiLaporan extends Model
{
    protected $table = 'bukti_laporan';

    protected $fillable = [
        'laporan_id',
        'tipe',
        'file_path',
        'diambil_pada',
    ];

    protected function casts(): array
    {
        return [
            'diambil_pada' => 'datetime',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
}
