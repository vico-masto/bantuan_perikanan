<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
class Biodata extends Model
{
    use HasFactory;
    protected $fillable = [
        'nik',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'kecamatan',
        'desa',
        'hp',
        'foto',
        // 'jabatan',
        'kusuka',
        'status',
        'jenis',
        'role_bio'

    ];

    public static function join()
    {
        $data = DB::table('kelompoks')
                ->join('biodatas','kelompoks.ketua','biodatas.id')
                ->join('biodatas  as biosek','kelompoks.sekertaris','biosek.id')
                ->join('biodatas as biobendahara','kelompoks.bendahara','biobendahara.id')
                ->join('biodatas as bioanggota','kelompoks.anggota','bioanggota.id')
                ->select('kelompoks.kelompok as namakelompok','kelompoks.kapal',
                            'kelompoks.id as idKelompok',
                            'biodatas.nama as ketua',
                            'biosek.nama as sekertaris',
                            'biobendahara.nama as bendahara',
                            'bioanggota.nama as anggota'

        );
        return $data;
    }

    public static function cekBantuan()
    {
        $data = DB::table('penerimas')
            ->join('kelompoks','penerimas.kelompok','kelompoks.id')
            ->join('programs','penerimas.paket','programs.id')
            ->select('programs.*','penerimas.paket');
        return $data;

    }

    public static function getData()
    {
       return $data = DB::table('biodatas')
       ->join('kecamatans','biodatas.kecamatan','kecamatans.id')
       ->join('kelurahans','biodatas.desa','kelurahans.id')
       ->select('biodatas.*',
            'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas');

    }
}
