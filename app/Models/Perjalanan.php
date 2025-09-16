<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perjalanan extends Model
{
    use HasFactory;

    protected $table = 'perjalanan'; // nama tabel

    protected $fillable = [
        'driver_id',
        'tanggal_perjalanan',
        'waktu_mulai',
        'waktu_selesai_estimasi',
        'waktu_selesai_aktual',
        'leadtime_tercapai',
        'poin_didapat',
        'keterangan',
    ];

    /**
     * Relasi ke model Driver
     * Satu perjalanan dimiliki oleh satu driver
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
