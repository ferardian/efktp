<?php

namespace App\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiCpptRanap extends Model
{
    use HasFactory, Compoships;

    protected $table = 'verifikasi_cppt_ranap';
    protected $guarded = [];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function dpjp()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_dpjp', 'kd_dokter');
    }

    public function verifikator()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_verifikator', 'kd_dokter');
    }
}
