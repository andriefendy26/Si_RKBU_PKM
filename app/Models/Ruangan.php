<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = ['nama_ruangan'];

    public function kategoriBarangs(): HasMany
    {
        return $this->hasMany(RKBU::class, 'ruangan_id');
    }
}

