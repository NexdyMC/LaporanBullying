<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    protected static function booted(): void
    {
        static::deleting(function (Laporan $laporan): void {
            foreach ($laporan->bukti()->get() as $bukti) {
                if ($bukti->file_path && Storage::disk('public')->exists($bukti->file_path)) {
                    Storage::disk('public')->delete($bukti->file_path);
                }
            }
        });
    }
    protected $table = 'laporan';

    protected $fillable = [
        'pelapor_id',
        'korban_id',
        'peran_pelapor',
        'tanggal_kejadian',
        'lokasi_kejadian',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function korban(): BelongsTo
    {
        return $this->belongsTo(User::class, 'korban_id');
    }

    public function kategori(): BelongsToMany
    {
        return $this->belongsToMany(Kategori::class, 'laporan_kategori', 'laporan_id', 'kategori_id')
            ->withTimestamps();
    }

    public function terlapor(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'laporan_terlapor', 'laporan_id', 'terlapor_id')
            ->withTimestamps();
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(BuktiLaporan::class, 'laporan_id');
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(Tanggapan::class, 'laporan_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'laporan_id');
    }
}
