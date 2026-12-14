<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BuktiLaporan extends Model
{
    protected static function booted(): void
    {
        static::deleting(function (BuktiLaporan $bukti): void {
            if ($bukti->file_path && Storage::disk('public')->exists($bukti->file_path)) {
                Storage::disk('public')->delete($bukti->file_path);
            }
        });
    }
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
