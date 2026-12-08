<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPersetujuanUmumPembuatPernyataan extends Model
{
    use HasFactory;

    protected $table = 'surat_persetujuan_umum_pembuat_pernyataan';
    protected $primaryKey = 'no_surat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'no_surat',
        'photo',
    ];
}
