<?php

// File: app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        // tambahkan field lain jika dibutuhkan
    ];
    public function alternatifs(): HasMany
    {
        return $this->hasMany(Alternatif::class);
    }
}
