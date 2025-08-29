<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data_karyawan extends Model
{
    use HasFactory;

    protected $table = 'data_karyawan';
    protected $fillable = [
        'nama',
        'ttl',
        'alamat',
        'jabatan',
        'awal_kontrak',
        'akhir_kontrak',
        'scan_spk',
        'foto'
    ];
}
