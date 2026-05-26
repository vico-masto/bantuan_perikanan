<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerima;
use App\Models\Program;
use App\Models\Kecamatan;
use App\Models\DataPerorangan;
use DB;

class DashboardController extends Controller
{
   public function chart()
   {
        $dtKecamatan = Kecamatan::all();
        $kecamatan = [];
        $id = [];
        foreach ($dtKecamatan as $key ) {
           array_push($kecamatan,$key->kecamatan);
           array_push($id,$key->id);

        }

        $tangkap = count(Program::where('role_program','tangkap')->get());
        $budi_daya = count(Program::where('role_program','budi_daya')->get());
        $pengolahan = count(Program::where('role_program','pengolahan')->get());
        $semua = ($tangkap + $budi_daya) + $pengolahan;

        // dd($datas);
        $data = [];
        for ($i=0; $i < count($id) ; $i++) {
            $real =  DB::table('penerimas')
                    ->join('kelompoks','penerimas.kelompok','=','kelompoks.id')
                    ->join('programs','penerimas.paket','=','programs.id')
                    ->join('biodatas','kelompoks.ketua', '=', 'biodatas.id')
                    ->join('kecamatans','biodatas.kecamatan','kecamatans.id')
                    ->join('kelurahans','biodatas.desa','kelurahans.id')
                    ->select('biodatas.kecamatan','penerimas.*')->where('biodatas.kecamatan',$id[$i])->get();
            array_push($data,count($real));
        }
        // dd($id,$kecamatan,$data);
        return response()->json(['label'=>$kecamatan,
                'data'=>$data,
                'semua'=>$semua,
                'tangkap'=>$tangkap,
                'budi_daya'=>$budi_daya,
                'pengolahan'=>$pengolahan,
        ]);
   }
}
