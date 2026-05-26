<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class DataPerorangan extends Model
{
    use HasFactory;
    protected $fillable = [
        'idBiodata',
        'paket',
        'noBast',
        'tgl_bast',
        'dokBast',
        'noNphd',
        'tgl_nphd',
        'dokNphd',
        'dokumentasi',
        'proposal',
        'noSk',
        'tgl_sk',
        'dokSk',
        'role_solo'
    ];

    public static function tesJoin()
    {
        $data = DB::table('data_perorangans')
            ->join('programs','data_perorangans.paket','=','programs.id')
            ->join('biodatas','data_perorangans.idBiodata', '=', 'biodatas.id')
            ->join('kecamatans','biodatas.kecamatan','kecamatans.id')
            ->join('kelurahans','biodatas.desa','kelurahans.id')
            ->select('programs.*', 'data_perorangans.id as idPerorangan',  'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas',
            'data_perorangans.dokumentasi','data_perorangans.role_solo',
            'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas',
            'biodatas.*','data_perorangans.*','programs.paket as dtPaket','programs.tahun as tahuns');

            // ->groupBy('kelompoks.kelompok');
            return $data;
    }
}
