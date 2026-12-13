<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama'];

    public function laporan(): BelongsToMany
    {
        return $this->belongsToMany(Laporan::class, 'laporan_kategori', 'kategori_id', 'laporan_id')
            ->withTimestamps();
    }
}
