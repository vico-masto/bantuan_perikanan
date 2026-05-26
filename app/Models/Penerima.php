<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Kelompok;
use App\Models\Paket;
use App\Models\Biodata;

class Penerima extends Model
{
    use HasFactory;
    protected $fillable = [
        'kelompok',
        'paket',
        'noBast',
        'tgl_bast',
        'dokBast',
        'noNphd',
        'tgl_nphd',
        'dokNphd',
        'dokumentasi',
        'noSk',
        'tgl_sk',
        'role_penerima',
        'dokSk'
    ];

    public static function joinPenerima()
    {
        $data = DB::table('penerimas')
            ->join('kelompoks','penerimas.kelompok','kelompoks.id')
            ->join('pakets','penerimas.paket','pakets.id')
            ->join('biodatas','kelompoks.ketua','biodatas.id')
                ->join('biodatas  as biosek','kelompoks.sekertaris','biosek.id')
                ->join('biodatas as biobendahara','kelompoks.bendahara','biobendahara.id')
                ->join('biodatas as bioanggota','kelompoks.anggota','bioanggota.id')

            ->select('penerimas.id as idPenerima',
                    'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas',
                    'biodatas.*',
                    'kelompoks.kelompok as kelompok',
                    'pakets.paket as paket',
                    'pakets.id as idPaket',
                    'pakets.*',
                    'kelompoks.kapal',
                    // Data Individu
                    'biodatas.nama as ketua',
                    'biosek.nama as sekertaris',
                    'biobendahara.nama as bendahara',
                    'bioanggota.nama as anggota'
                    //
    );
            return $data;
    }

    public function joinData()
    {
       $data  = DB::table('pakets')

       ->join('programs','pakets.paket','=','programs.id')
       ->join('penerimas','pakets.paket', '=', 'programs.id')
       ->join('kelompoks','penerimas.kelompok', '=', 'kelompoks.id')
            ->join('biodatas','kelompoks.ketua', '=', 'biodatas.id')
            ->join('biodatas  as biosek','kelompoks.sekertaris', '=', 'biosek.id')
            ->join('biodatas as biobendahara','kelompoks.bendahara', '=', 'biobendahara.id')
            ->join('biodatas as bioanggota','kelompoks.anggota', '=', 'bioanggota.id')
        ->select('pakets.komponen',
                    'pakets.spek',
                    'pakets.jumlah',
                    'pakets.satuan',

                    'programs.program',
                    'programs.id',
                    'programs.kegiatan',
                    'programs.sub_kegiatan',
                    'programs.paket',

                    'kelompoks.kelompok',
                    'kelompoks.kapal',
                    'kelompoks.ketua',
                    'kelompoks.alamat',
                    'kelompoks.hp_kel',
                    'kelompoks.ttl_ketua',
                    'kelompoks.kusuka',
                    'kelompoks.proposal',


    //    Bidata
                    'biodatas.nik',
                    'biodatas.kecamatan',
                    'biodatas.desa',
                    'biodatas.nama as ketua',
                    'biosek.nama as sekertaris',
                    'biobendahara.nama as bendahara',
                    'bioanggota.nama as anggota')

    //    )
        // ->selectRaw('GROUP_CONCAT(pakets.komponen) as barang')
        // ->selectRaw('GROUP_CONCAT(pakets.spek) as spesifikasi')
        // ->orderBy('pakets.komponen')
        ->get();
        // ->groupBy('programs.id');
        // ->groupBy('kelompoks.ketua','programs.program','programs.kegiatan');
       return $data;
    }


    public static function tesJoin()
    {
        $data = DB::table('penerimas')
            ->join('kelompoks','penerimas.kelompok','=','kelompoks.id')
            ->join('programs','penerimas.paket','=','programs.id')
                ->join('biodatas','kelompoks.ketua', '=', 'biodatas.id')
                ->join('biodatas  as biosek','kelompoks.sekertaris', '=', 'biosek.id')
                ->join('biodatas as biobendahara','kelompoks.bendahara', '=', 'biobendahara.id')
                ->join('biodatas as bioanggota','kelompoks.anggota', '=', 'bioanggota.id')
                ->join('kecamatans','biodatas.kecamatan','kecamatans.id')
                ->join('kelurahans','biodatas.desa','kelurahans.id')
            ->select('kelompoks.kelompok','programs.*', 'penerimas.id as idPenerima','kelompoks.anggota as anggotas',
            'programs.role_program',
            'penerimas.role_penerima',
            'penerimas.noBast',
            'penerimas.tgl_bast',
            'penerimas.noSk',
            'penerimas.tgl_sk',
            'penerimas.dokSk',
            'penerimas.noNphd',
            'penerimas.tgl_nphd',
            'penerimas.dokBast',
            'penerimas.dokNphd',
            'penerimas.dokumentasi',
            'programs.tahun as tahuns',
            'kecamatans.kecamatan as kecamatans','kelurahans.kelurahan as desas',
                        'kelompoks.kapal',
                        'kelompoks.proposal',
                            'biodatas.nik',
                            'biodatas.kecamatan',
                            'biodatas.desa',
                            'biodatas.alamat',
                            'biodatas.nama as ketua',
                            'biosek.nama as sekertaris',
                            'biobendahara.nama as bendahara',
                            'bioanggota.nama as anggota');

            // ->groupBy('kelompoks.kelompok');
            return $data;
    }
}
