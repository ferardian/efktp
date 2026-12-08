<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPersetujuanUmum extends Model
{
    use HasFactory;

    protected $table = 'surat_persetujuan_umum';
    protected $primaryKey = 'no_surat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'no_surat',
        'no_rawat',
        'tanggal',
        'pengobatan_kepada',
        'nilai_kepercayaan',
        'nama_pj',
        'umur_pj',
        'no_ktppj',
        'jkpj',
        'bertindak_atas',
        'no_telp',
        'nip',
    ];

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'nip', 'nip');
    }

    public function bukti()
    {
        return $this->hasOne(SuratPersetujuanUmumPembuatPernyataan::class, 'no_surat', 'no_surat');
    }
}
