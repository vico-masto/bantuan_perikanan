<?php

namespace App\Http\Controllers;

use App\Exports\ExportPenerima;
use App\Exports\ExportViewPenerima;
use App\Exports\ExportPerorangan;
use Illuminate\Http\Request;
use App\Exports\ExportSpek;
use App\Exports\ExportSpekSolo;
use Excel;

class ExportController extends Controller
{
   public function exportPenerima()
   {
        return Excel::download(new exportPenerima(), 'penerima.xlsx');
   }

   public function exportView(Request $request)
   {
           $id = $request->id;
           $bidang = $request->cetak_bidangs_Kel;
        //    dd($request->all());
           return Excel::download(new exportViewPenerima($id,$bidang), 'DataKelompok.xlsx');
   }
   public function exportPerorangan(Request $request)
   {
           $id = $request->ids;
           $bidang = $request->cetak_bidangs_solo;
            //    dd($request->all());
        return Excel::download(new exportPerorangan($id,$bidang), 'DataPerorangan.xlsx');
   }

   public function cetakSpekKelompok(Request $request)
   {
    //    dd($request->all());
       $id = $request->idPakKel;
       return Excel::download(new exportSpek($id), 'SpekKelompok.xlsx');
   }
   public function cetakSpekSolo(Request $request)
   {
    //    dd($request->all());
       $id = $request->idPakSolo;
       return Excel::download(new exportSpekSolo($id), 'SpekPerorangan.xlsx');
   }
}
