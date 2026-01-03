<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LottoDraw extends Model
{
    protected $table = 'lotto_draws';

    protected $fillable = ['numbers'];

    protected $casts = [
        'numbers' => 'array',
    ];
}
