<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EfktpAntreanSumber extends Model
{
    use HasFactory;

    protected $table = 'efktp_antrean_sumber';
    protected $guarded = [];

    protected $casts = [
        'antrean_add_sent'     => 'boolean',
        'antrean_panggil_sent' => 'boolean',
    ];
}
