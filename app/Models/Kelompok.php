<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Kelompok extends Model
{
    use HasFactory;
    protected $fillable = [
        'kelompok',
        'ttl_ketua',
        'ketua',
        'sekertaris',
        'bendahara',
        'anggota',
        'alamat',
        'hp_kel',
        'kusuka',
        'kapal',
        'proposal',
        'status',
        'role_kelompok'
    ];

    public static function join()
    {
        $data = DB::table('kelompoks')
                ->join('biodatas','kelompoks.ketua','biodatas.id')
                ->join('biodatas  as biosek','kelompoks.sekertaris','biosek.id')
                ->join('biodatas as biobendahara','kelompoks.bendahara','biobendahara.id')
                ->join('biodatas as bioanggota','kelompoks.anggota','bioanggota.id')
                ->join('kecamatans','biodatas.kecamatan','kecamatans.id')
                ->join('kelurahans','biodatas.desa','kelurahans.id')
                ->select('kelompoks.kelompok as namakelompok','kelompoks.kapal','biodatas.*','kelompoks.id as idKelompok',
                'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas',
                            'biodatas.nama as ketua',
                            'biosek.nama as sekertaris',
                            'biobendahara.nama as bendahara',
                            'bioanggota.nama as anggota',
                            'kelompoks.anggota as anggotas',
                            'kelompoks.role_kelompok');

                return $data;
    }
}
