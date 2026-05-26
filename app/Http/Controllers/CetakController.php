<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\Kelompok;
use App\Models\Penerima;
use PDF;
use App\Models\DataPerorangan;

class CetakController extends Controller
{
    public function pdfSolo(Request $request)
    {
        // dd($request->idProfil);
        $id = $request->idProfil;
        $data = Biodata::getData()->where('biodatas.id',$id)->first();
        // $idBio = $data->id;

        $tampungSolo = [];
        $cekPerorangan = DataPerorangan::where('idBiodata',$id)->get();
        for ($i=0; $i < count($cekPerorangan) ; $i++) {
            array_push($tampungSolo,$cekPerorangan[$i]);
        }

        if ($tampungSolo != null) {
           $bantuanSolo = $tampungSolo;

        } else {
            $bantuanSolo = [];
        }

        $cekKetua = Kelompok::where('ketua',$id)->first();
        // dd($cekKetua->ketua);
        if ($cekKetua != null) {

            $kelompoks = $cekKetua;
            $idBantuan = $kelompoks->id;
            $bantuan = $cekKetua;
            $bantuan = Penerima::where('kelompok',$idBantuan)->get();
            }else{
                // $ids = $kelompoks->idKelompok;
                $kelompoks = [];
                $bantuan = [];
        }
        //  dd($bantuan);
        // dd($bantuan);
        $pdf = PDF::loadView('cetakpdf',compact('data','kelompoks','bantuan','bantuanSolo'));
        return $pdf->stream('profil.pdf',array('Attachment'=>false));
        exit(0);
        // dd(['data'=> $data,'kelompoks'=> $cekKetua,'bantuan' => $bantuan,'bantuanWSolo' => $bantuanSolo]);
        // return response()->json(['data'=> $data,'kelompoks'=> $kelompoks,'bantuan' => $bantuan,'bantuanWSolo' => $bantuanSolo], 200);
    }
}
