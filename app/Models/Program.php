<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Program extends Model
{
    use HasFactory;
    protected $fillable = [
        'sub_kegiatan',
        'kegiatan',
        'program',
        'tahun',
        'anggaran',
        'paket',
        'role_program',
        'status'
    ];

    public static function join()
    {
        $data = DB::table('programs')
            ->join('pakets','programs.paket','pakets.id')
            ->select('programs.*','pakets.komponen','pakets.jumlah','pakets.satuan','programs.role_program','programs.id as idProgram',
                    'pakets.paket as nama_paket','programs.status as tujuan');
            // ->get();
            return $data;
    }
}
