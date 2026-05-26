<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;
    protected $fillable = [
        'paket',
        // 'sub_kegiatan',
        'komponen',
        'spek',
        'jumlah',
        'satuan',
        'gabung',
        'ta',
        'status',
        'role_paket'
    ];
}
