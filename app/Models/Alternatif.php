<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alternatif extends Model
{
    protected $fillable = ['nama_lokasi', 'kepadatan_penduduk', 'daya_beli', 'kompetitor_terdekat', 'biaya_sewa', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
