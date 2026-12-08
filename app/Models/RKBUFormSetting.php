<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RKBUFormSetting extends Model
{
    protected $table = 'rkbu_form_settings';

    protected $fillable = ['slug', 'is_public', 'opens_at', 'closes_at','id_tahun_anggaran'];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'opens_at'  => 'datetime',
            'closes_at' => 'datetime',
            
        ];
    }
    public function tahunAnggaran(){
        return $this->belongsTo(TahunAnggaran::class, 'id_tahun_anggaran');
    }
}