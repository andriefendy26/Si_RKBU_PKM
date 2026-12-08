<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RKBUFormSetting extends Model
{
    protected $table = 'rkbu_form_settings';

    protected $fillable = ['slug', 'is_public', 'opens_at', 'closes_at'];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'opens_at'  => 'datetime',
            'closes_at' => 'datetime',
        ];
    }
}