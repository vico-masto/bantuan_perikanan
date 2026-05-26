<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Kelompok;
use App\Models\Penerima;
use App\Models\Program;
use App\Models\Biodata;
use App\Models\DataPerorangan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Excel;
use DB;


class PenerimaController extends Controller
{
   public function index()
   {
        if (request()->ajax())
         {
            if (!empty($request->bidang)) {

                $data = Penerima::tesJoin()
                ->where('penerimas.role_penerima',$request->bidang)
                ->where('penerimas.tahun',$request->ta)
                ->orderBy('penerimas.id','DESC')
                ->get();
            // dd($data);
            }else{
                // foreach (Auth::user()->roles()->get() as $key);
                $data = Penerima::tesJoin()
                ->orderBy('penerimas.id','DESC')
                // ->where('role_kelompok',$key->name)
                ->get();
            }
              return datatables()->of($data)
                 ->addColumn('action', function ($data){
                $user = Auth::user();
                if ($data->role_penerima == 'tangkap') {
                    if ($user->hasrole('tangkap')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPenerima.'" >Ubah</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        // $button .= ' <button class="dokumentasi btn btn-info btn-sm" name="dokumentasi" id="'.$data->idPenerima.'" >Dokumentasi</button>';
                        $button .= '&nbsp';'&nbsp';
                        // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_penerima == 'budi_daya') {
                     if ($user->hasrole('budi_daya')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPenerima.'" >Ubah</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        // $button .= ' <button class="dokumentasi btn btn-info btn-sm" name="dokumentasi" id="'.$data->idPenerima.'" >Dokumentasi</button>';
                        $button .= '&nbsp';'&nbsp';
                        // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_penerima == 'pengolahan') {
                     if ($user->hasrole('pengolahan')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPenerima.'" >Ubah</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        // $button .= ' <button class="dokumentasi btn btn-info btn-sm" name="dokumentasi" id="'.$data->idPenerima.'" >Dokumentasi</button>';
                        $button .= '&nbsp';'&nbsp';
                            // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }

                return $button;
            })


            // ->addColumn('action', function ($data){

            //         $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPenerima.'" >Ubah</button>';
            //         $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
            //         // $button .= ' <button class="dokumentasi btn btn-info btn-sm" name="dokumentasi" id="'.$data->idPenerima.'" >Dokumentasi</button>';
            //         $button .= '&nbsp';'&nbsp';

            //         return $button;
            // })
            ->addColumn('proposals', function ($data){
                $proposals = '<a href="/images/proposal/'.$data->proposal.'"><i class="ti-hand-point-down"></i><br>';
                $proposals .= 'Proposal </a>';

                return $proposals;
            })
            ->addColumn('dokBasts', function ($data){
                $abc = '<a href="/images/dokumen/'.$data->dokBast.'"><i class="ti-hand-point-down"></i><br>';
                $abc .= 'Dok BAST </a>';

                return $abc;
            })
            ->addColumn('dokNphds', function ($data){
                $abcd = '<a href="/images/dokumen/'.$data->dokNphd.'"><i class="ti-hand-point-down"></i><br>';
                $abcd .= 'Dok NPHD </a>';

                return $abcd;
            })
            ->addColumn('struktur', function ($data){
                $struktur = '<li>Ketua :'.$data->ketua.' </li>';
                $struktur .= '<li>Sekertaris :'.$data->sekertaris.' </li>';
                $struktur .= '<li>Bendahara :'.$data->bendahara.' </li>';
                $struktur .= '<li>Anggota :'.$data->anggota.'</li>';
               return $struktur;
            })
            ->addColumn('kapal', function ($data){
                $kapal =$data->kelompok.' <br>';
                $kapal .= $data->kapal.' </li>';

               return $kapal;
            })
            // pakets
            ->addColumn('pakets', function ($data){
                $a = explode(',',$data->paket);
                $paket = '';
                foreach ($a as $key ) {
                   $b = Paket::where('id',$key)->first();
                   $paket .=  $b->paket .'<br><hr><br>';
                }

                return $paket;
            })
            ->addColumn('komponen', function ($data){
                $a = explode(',',$data->paket);
                $komponen = '';
                $arr = [];
                foreach ($a as $key ) {
                   $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->komponen));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $komponen .= $value. '<br>';
                    }
                    $komponen .= '<hr>';
                }
                return $komponen;
            })
            ->addColumn('jumlah', function ($data){
                $a = explode(',',$data->paket);
                $jumlah = '';
                $arr = [];
                foreach ($a as $key ) {
                   $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->jumlah));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $jumlah .= $value. '<br>';
                    }
                    $jumlah .= '<hr>';
                }
                return $jumlah;
            })
            ->addColumn('satuan', function ($data){
                $a = explode(',',$data->paket);
                $satuan = '';
                $arr = [];
                foreach ($a as $key ) {
                   $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->satuan));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $satuan .= $value. '<br>';
                    }
                    $satuan .= '<hr>';
                }
                return $satuan;
            })
            ->rawColumns(['action','pakets','komponen','jumlah','satuan','struktur','kapal','proposals','dokBasts','dokNphds'])
            ->make(true);
        }

        return view('main.datapenerima');
   }

   public function inputData()
   {
        foreach (Auth::user()->roles()->get()as $item);
        $program = Program::where('role_program',$item->name)->where('status','kelompok')->orderBy('id','desc')->get();
        $kelompok = Kelompok::where('status','n')->get();
        return view('main.inputpenerima2',compact('program','kelompok'));
   }
//    Perorangan
   public function inputDataSolo()
   {
        foreach (Auth::user()->roles()->get()as $item);

        $program = Program::where('role_program',$item->name)->where('status','perorangan')->orderBy('id','desc')->get();

        $solo = Biodata::all();
        // dd($program,$solo);
        return view('main.inputpenerimasolo',compact('program','solo'));
   }

//    public function store(Request $request)
    //    {
    //         // dd($request->all());
    //          //    dd($request);
    //     $hitung = count($request->file);
    //     if ($request->hasFile('file')) {
    //      $gambar = $request->file('file');
    //      $tampungNama = [];    // cek jumlah gambar
    //      if ($hitung == 1) { // 1 file
    //          foreach ($request->file as $image) {
    //              $names = (date("Ymd") .$image->getClientOriginalName());
    //              array_push($tampungNama,$names);
    //              $pindah = $image->move(public_path('images/dokumentasi'), $names);
    //             }
    //             $namaFile = $tampungNama[0]; /// ambil nama pada array 0

    //             if ($pindah) {
    //                 $data = [
    //                  'kelompok'      => $request->kelompok,
    //                  'paket'         => $request->paket,
    //                  'dokumentasi'   => $request->kelompok.$namaFile,
    //                 ];
    //              //    dd($data);

    //             //  dd($updates);
    //                 $simpan = Penerima::create($data);
    //                  if ($simpan) {
    //                     Kelompok::where('id',$request->kelompok)->first()->update(['status'=>'y']);
    //                      return response()->json(['text' => 'Data Arsip Berhasil Disimpan'], 200);
    //                  }else{
    //                      return response()->json(['text' => 'dokumentasi/Gambar Arsip Harus Diupload'], 422);
    //                  }
    //              }
    //          }else{
    //              // Multi Upload
    //              foreach ($request->file as $image) {
    //                  $names = (date("Ymd") .$image->getClientOriginalName());
    //                  $pindah = $image->move(public_path('images/dokumentasi'), $names);
    //                  array_push($tampungNama,$names);
    //                 }
    //                  $namaFile = implode(';',$tampungNama);

    //                  if ($pindah) {
    //                     $data = [
    //                         'kelompok'      => $request->kelompok,
    //                         'paket'         => $request->paket,
    //                         'dokumentasi'   => $request->kelompok.$namaFile,
    //                        ];

    //                      $simpan = Penerima::create($data);
    //                         if ($simpan) {
    //                             Kelompok::where('id',$request->kelompok)->first()->update(['status'=>'y']);
    //                             return response()->json(['text' => 'Data Arsip Berhasil Disimpan'], 200);
    //                         }else{
    //                             return response()->json(['text' => 'Foto/Gambar Arsip Harus Diupload'], 422);
    //                         }
    //                     }
    //          }
    //      }
//    }

   public function detailspek(Request $request)
   {
        $id = $request->id;
        $data = DB::table('penerimas')
            ->join('programs','penerimas.paket','programs.id')
            ->select('programs.paket')
            ->where('penerimas.id',$id)
            ->first();
        $datas = DB::table('penerimas')
            ->join('kelompoks','penerimas.kelompok','=','kelompoks.id')
            ->join('programs','penerimas.paket','=','programs.id')
            ->join('biodatas','kelompoks.ketua', '=', 'biodatas.id')
        ->select('programs.*','biodatas.id as idKetua')
        // ->select()
        ->where('penerimas.id',$id)
        ->first();
            $spek = [];
            $a = explode(',',$data->paket);
            for ($i=0; $i < count($a); $i++) {
                $b = Paket::where('id',$a[$i])->first();
                array_push($spek,json_decode($b['gabung']));
            }

            // dd($spek);
            return response()->json(['data' =>$spek,'datas'=>$datas]);
   }
   public function dokumentasi(Request $request)
   {
        $id = $request->id;
        $dok = Penerima::where('id',$id)->first();
        $dokumentasi =  $dok->dokumentasi;
        $foto = explode(';',$dokumentasi);
        // $namaFile = implode(';',$dokumentasi);
        return response()->json(['data'=> $foto]);
   }

   public function storeDatas(Request $request)
   {

        $rules = [
            'kelompok' => 'required|unique:penerimas,kelompok',
            'noBast' => 'required|unique:penerimas,noBast',
            'noNphd' => 'required|unique:penerimas,noNphd',
            'tgl_bast' => 'required',
            'tgl_nphd' => 'required',
            'dokBast' => 'required',
            'dokNphd' => 'required',
            'noSk' => 'required',
            'tgl_sk' => 'required',
            'dokSk' => 'required',
        ];
        $text = [
            'kelompok.required' => 'Kolom kelompok tidak boleh kosong',
            'kelompok.unique' => 'Nama Kelompok Sudah terdaftar',
            'noBast.required' => 'Nomer Bast tidak boleh kosong',
            'noBast.unique' => 'Nomer BAST Sudah terdaftar',
            'noNphd.required' => 'Nomer NPHD tidak boleh kosong',
            'noNphd.unique' => 'Nomer NPHD Sudah terdaftar',
            'noSk.required' => 'Isi Nomer Surat Keputusan',
            // 'kusuka.required' => 'Isi Nomer kusuka anda',
            'dokSk.required' => 'Upload Surat Keputusan Bupati',
            'tgl_sk.required' => 'Tanggal SK-Bupati Tidak Boleh Kosong',
            // 'kusuka.required' => 'Isi Nomer kusuka anda',
            'tgl_bast.required' => 'Tanggal BAST Tidak Boleh Kosong',
            'tgl_nphd.required' => 'Tanggal NPHD Tidak Boleh Kosong',
            'dokBast.required' => 'Dokumen BAST Tidak Boleh Kosong',
            'dokNphd.required' => 'Dokumen NPHD Tidak Boleh Kosong',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);

        if ($validasi->fails()) {
            return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
        }
        // upload BAST
        $kelompok = Kelompok::where('id',$request->kelompok)->first();
        $nmKelompok = $kelompok->kelompok;

        if ($request->hasFile('dokBast')) {
            foreach (Auth::user()->roles()->get()as $item);
            $gambar = $request->file('dokBast');
            $bast = str_replace(' ','_',$nmKelompok). "_BAST_".date('Y').$gambar->getClientOriginalName();
            $pindah = $gambar->move(public_path('images/kelompok/dokumen'), $bast);
            // dd('upload bast');
                if ($pindah) {
                    // if ($request->hasFile('dokNphd')) {
                        $gambars = $request->file('dokNphd');
                        $nphd = str_replace(' ','_',$nmKelompok). "_NPHD_".date('Y').$gambars->getClientOriginalName();
                        $upload = $gambars->move(public_path('images/kelompok/dokumen'), $nphd);
                        // dd('upload nphd');
                        if ($upload) {
                            // if ($request->hasFile('dokSk')) {
                                // dd($request->file('dokSk'));
                                $gambarss = $request->file('dokSk');
                                $namask = str_replace(' ','_',$nmKelompok). "_SK_".date('Y').$gambarss->getClientOriginalName();
                                $uploads = $gambarss->move(public_path('images/kelompok/sk'), $namask);
                                // dd('upload sk');
                                    if ($uploads) {
                                        $data = [
                                            'kelompok' => $request->kelompok,
                                            'paket' => $request->paket,
                                            'noBast' => $request->noBast,
                                            'tgl_bast' => $request->tgl_bast,
                                            'noNphd' => $request->noNphd,
                                            'tgl_nphd' => $request->tgl_nphd,
                                            'dokBast' => $bast,
                                            'dokNphd' => $nphd,
                                            'noSk'        => $request->noSk,
                                            'tgl_sk'      => $request->tgl_sk,
                                            'dokSk'       => $namask,
                                            'role_penerima' => $item->name
                                            ];
                                            // dd($data);
                                            $sData = Penerima::create($data);
                                            $idData = $sData->id;
                                            return response()->json(['text'=>'Silahkan Upload Domkumentasi Untuk Melanjutkan','id'=>$idData],200);
                                        }else{
                                return response()->json(['text'=>'Gangguan System'],422);
                            }
                        // }
                    // }
                 }
            }
        }else{
            return response()->json(['text'=>'Gangguan System'],422);
        }

   }

    //    dokumentasi
    public function stores(Request $request)
    {
        $ceks = Penerima::where('id',$request->idPenerima)->first();
        $kelompok = Kelompok::where('id',$ceks->kelompok)->first();
        $nmKelompok = $kelompok->kelompok;
        if ($request->hasFile('file')) {
        $image = $request->file('file');
        $names = str_replace(' ','_',$nmKelompok). "_".$image->getClientOriginalName();
        $pindah = $image->move(public_path('images/kelompok/dokumentasi'), $names);
                if ($pindah) {
                    $data = [
                    'dokumentasi'   => $names,
                    ];

                    $simpan = $ceks->update($data);
                    if ($simpan) {
                        Kelompok::where('id',$ceks->kelompok)->first()->update(['status'=>'y']);
                        return response()->json(['text' => 'Data Arsip Berhasil Disimpan'], 200);
                    }else{
                        return response()->json(['text' => 'dokumentasi/Gambar Arsip Harus Diupload'], 422);
                    }
                }
        }
    }

    // solo save
    public function storeSolo(Request $request)
    {
        // $request->all();
        // dd($request->all());
        // $ceks = Penerima::where('id',$request->idPenerima)->first();
        $solo = Biodata::where('id',$request->idBiodata)->first();
        foreach (Auth::user()->roles()->get()as $item);
        $rules = [
            // 'idBiodata' => 'required|unique:data_perorangans,idBiodata',
            'noBast' => 'required|unique:data_perorangans,noBast',
            'noNphd' => 'required|unique:data_perorangans,noNphd',
            'noSk' => 'required',
            'tgl_sk' => 'required',
            'dokSk' => 'required',
            'tgl_bast' => 'required',
            'tgl_nphd' => 'required',
            'dokBast' => 'required',
            'dokNphd' => 'required',
            'dokSolo' => 'required',
            'proposal' => 'required',
        ];
        $text = [
            // 'idBiodata.required' => 'Pilih/Masukkan Nama',
            'idBiodata.unique' => 'NIK Sudah terdaftar',
            'noBast.required' => 'Nomer Bast tidak boleh kosong',
            'noBast.unique' => 'Nomer BAST Sudah terdaftar',
            'noNphd.required' => 'Nomer NPHD tidak boleh kosong',
            'noNphd.unique' => 'Nomer NPHD Sudah terdaftar',
            'noSk.required' => 'Isi Nomer Surat Keputusan',
            // 'kusuka.required' => 'Isi Nomer kusuka anda',
            'dokSk.required' => 'Upload Surat Keputusan Bupati',
            'tgl_sk.required' => 'Tanggal SK-Bupati Tidak Boleh Kosong',
            'tgl_bast.required' => 'Tanggal BAST Tidak Boleh Kosong',
            'tgl_nphd.required' => 'Tanggal NPHD Tidak Boleh Kosong',
            'dokBast.required' => 'Dokumen BAST harus diupload',
            'dokNphd.required' => 'Dokumen NPHD harus diupload',

            'dokSolo.required' => 'Dokumentasi harus diupload',
            'proposal.required' => 'Upload Proposal harus diupload',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);

        if ($validasi->fails()) {
            return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
        }
        // die();
        if ($request->hasFile('dokBast')) {
            $gambar = $request->file('dokBast');
            $bast = $solo->nik."BAST".date('Y').'_' .$gambar->getClientOriginalName();
            $pindah = $gambar->move(public_path('images/perorangan/dokumen'), $bast);
            // upload NPHD
                if ($pindah) {
                    if ($request->hasFile('dokNphd')) {
                        $gambars = $request->file('dokNphd');
                        $nphd = $solo->nik."NPHD_".date('Y').'_' .$gambars->getClientOriginalName();
                        $upload = $gambars->move(public_path('images/perorangan/dokumen'), $nphd);
                        if ($upload) {
                            $dokumentasis = $request->file('dokSolo');
                            $dokumentasiname = $solo->nik."dokumentasi".date('Y').'_'  .$dokumentasis->getClientOriginalName();
                            $uploads= $dokumentasis->move(public_path('images/perorangan/dokumentasi'), $dokumentasiname);
                            if ($uploads) {
                                $proposals = $request->file('proposal');
                                $propname = $solo->nik."Proposal".date('Y').'_' .$proposals->getClientOriginalName();
                                $uploadss= $proposals->move(public_path('images/perorangan/proposal'), $propname);
                                if ($uploadss) {
                                    $sk = $request->file('dokSk');
                                    $namask = $solo->nik."SK".date('Y').'_' .$proposals->getClientOriginalName();
                                    $uploadsss= $sk->move(public_path('images/perorangan/sk'), $namask);
                                        if ($uploadsss) {
                                            $data = [
                                                'idBiodata'   => $request->idBiodata,
                                                'paket'       => $request->paket,
                                                'noBast'      => $request->noBast,
                                                'tgl_bast'    => $request->tgl_bast,
                                                'noNphd'      => $request->noNphd,
                                                'tgl_nphd'    => $request->tgl_nphd,
                                                'dokBast'     => $bast,
                                                'dokNphd'     => $nphd,
                                                'dokumentasi' => $dokumentasiname,
                                                'proposal'    => $propname,
                                                'noSk'        => $request->noSk,
                                                'tgl_sk'      => $request->tgl_sk,
                                                'dokSk'       => $namask,
                                                'role_solo'  =>$item->name
                                            ];
                                            // dd($data);
                                            $sData = DataPerorangan::create($data);
                                        // Biodata::where('id',$request->idBiodata)->first()->update(['status'=>'y']);
                                      return response()->json(['text'=>'Berhasil menambah Data'],200);
                                }else{
                                    return response()->json(['text'=>'Gagal menyimpan Data'],4242);
                                 }
                                }
                            }else{
                                return response()->json(['text'=>'Gangguan System'],422);
                            }
                        }else{
                            return response()->json(['text'=>'Gangguan System'],422);
                        }
                    }
                }else{
                    return response()->json(['text'=>'Gangguan System'],422);
                }

        }
    }

    // dataSolo
    public function dataSolo()
    {
        $data = DataPerorangan::tesJoin();
        // dd($data);
         if (request()->ajax())
          {
             $data = DataPerorangan::tesJoin();
             // dd($data);
             return datatables()->of($data)
             ->addColumn('action', function ($data){

                     $button = ' <button class="detail-solo btn btn-warning btn-sm" name="detail-solo" id="'.$data->idPerorangan.'" >Detail</button>';
                     $button .= ' <button class="dokumentasi-solo btn btn-info btn-sm" name="dokumentasi-solo" id="'.$data->idPerorangan.'" >Dokumentasi</button>';
                     $button .= '&nbsp';'&nbsp';

                     return $button;
             })
             ->addColumn('dokBasts', function ($data){
                $abc = '<a href="/images/dokumen/'.$data->dokBast.'"><i class="ti-hand-point-down"></i><br>';
                $abc .= 'Dok BAST </a>';

                return $abc;
            })
            ->addColumn('dokNphds', function ($data){
                $abcd = '<a href="/images/dokumen/'.$data->dokNphd.'"><i class="ti-hand-point-down"></i><br>';
                $abcd .= 'Dok NPHD </a>';

                return $abcd;
            })
             ->addColumn('proposals', function ($data){
                 $proposals = '<a href="/images/proposal/'.$data->proposal.'"><i class="ti-hand-point-down"></i><br>';
                 $proposals .= 'Proposal </a>';

                 return $proposals;
             })
             ->addColumn('alamats', function ($data){
                $alamats = $data->desa. '<br>   '. $data->alamat;

                return $alamats;
            })
             // pakets
             ->addColumn('pakets', function ($data){
                 $a = explode(',',$data->dtPaket);

                 $paket = '';
                 foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                    // dd($b);
                    $paket .=  $b->paket .'<br><hr><br>';
                 }

                 return $paket;
             })
             ->addColumn('komponen', function ($data){
                 $a = explode(',',$data->dtPaket);
                 $komponen = '';
                 $arr = [];
                 foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                 //    $paket .=  $b->paket .'<br><br>';
                     array_push($arr,json_decode($b->komponen));
                 }
                 // Pecah ke li
                 foreach ($arr as $key ) {
                     foreach ($key as $value) {
                         $komponen .= $value. '<br>';
                     }
                     $komponen .= '<hr>';
                 }
                 return $komponen;
             })
             ->addColumn('jumlah', function ($data){
                 $a = explode(',',$data->dtPaket);
                 $jumlah = '';
                 $arr = [];
                 foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                 //    $paket .=  $b->paket .'<br><br>';
                     array_push($arr,json_decode($b->jumlah));
                 }
                 // Pecah ke li
                 foreach ($arr as $key ) {
                     foreach ($key as $value) {
                         $jumlah .= $value. '<br>';
                     }
                     $jumlah .= '<hr>';
                 }
                 return $jumlah;
             })
             ->addColumn('satuan', function ($data){
                 $a = explode(',',$data->dtPaket);
                 $satuan = '';
                 $arr = [];
                 foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                 //    $paket .=  $b->paket .'<br><br>';
                     array_push($arr,json_decode($b->satuan));
                 }
                 // Pecah ke li
                 foreach ($arr as $key ) {
                     foreach ($key as $value) {
                         $satuan .= $value. '<br>';
                     }
                     $satuan .= '<hr>';
                 }
                 return $satuan;
             })
             ->rawColumns(['action','pakets','alamats','proposals','dokBasts','dokNphds'])
             ->make(true);
         }

        //  return view('main.datapenerima');
    }

    public function detailspeksolo(Request $request)
   {
    // dd($request->all());
        $id = $request->id;
        $data = DB::table('data_perorangans')

            ->join('programs','data_perorangans.paket','programs.id')
            ->select('programs.paket')
            // ->select()
            ->where('data_perorangans.id',$id)
            ->first();
        $datas = DB::table('data_perorangans')
            ->join('programs','data_perorangans.paket','programs.id')

            ->select('programs.*','data_perorangans.idBiodata')
            // ->select()
            ->where('data_perorangans.id',$id)
            ->first();
            // dd($data);

            $spek = [];
            $a = explode(',',$data->paket);
            for ($i=0; $i < count($a); $i++) {
                $b = Paket::where('id',$a[$i])->first();
                array_push($spek,json_decode($b['gabung']));
            }

            // dd($spek);
            return response()->json(['data' =>$spek,'datas'=>$datas]);
   }
   public function dokumentasisolo(Request $request)
   {
        $id = $request->id;
        $dok = DataPerorangan::where('id',$id)->first();
        $dokumentasi =  $dok->dokumentasi;
        // dd($dokumentasi);
        // $foto = explode(';',$dokumentasi);
        // $namaFile = implode(';',$dokumentasi);
        return response()->json(['data'=> $dokumentasi]);
   }


//    Filter
    public function filterkelompok(Request $request)
    {
       $id = $request->ta;
       $bidang = $request->bidang;
    //    dd($id,$bidang);
       if (request()->ajax())
       {
        if ($bidang == null and $id == null) {
            $data = Penerima::tesJoin()
            ->orderBy('penerimas.id','DESC')
            ->get();
        // dd($data);
        }elseif ($bidang != null and $id == null) {
            $data = Penerima::tesJoin()
            ->where('penerimas.role_penerima',$request->bidang)
            // ->where('programs.tahun',$id)
            ->orderBy('penerimas.id','DESC')
            ->get();
            // dd('disini'.$id,$bidang);
        }elseif ($bidang == null and $id != null) {
            $data = Penerima::tesJoin()
            // ->where('penerimas.role_penerima',$request->bidang)
            ->where('programs.tahun',$id)
            ->orderBy('penerimas.id','DESC')
            ->get();
        }else{
            $data = Penerima::tesJoin()
            ->where('penerimas.role_penerima',$request->bidang)
            ->where('programs.tahun',$id)
            ->orderBy('penerimas.id','DESC')
            ->get();
        }
          return datatables()->of($data)
             ->addColumn('action', function ($data){
            $user = Auth::user();
            if ($data->role_penerima == 'tangkap') {
                if ($user->hasrole('tangkap')) {
                    // $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPenerima.'" >Ubah</button>';
                    $button = ' <button class="detail btn btn-success btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idPenerima.'" >Hapus</button>';
                    $button .= '&nbsp';'&nbsp';
                    // $button .= '&nbsp';'&nbsp';
                }else{
                    $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= '&nbsp';'&nbsp';
                }
             }elseif ($data->role_penerima == 'budi_daya') {
                 if ($user->hasrole('budi_daya')) {
                    $button = ' <button class="detail btn btn-success btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idPenerima.'" >Hapus</button>';
                    $button .= '&nbsp';'&nbsp';
                    $button .= '&nbsp';'&nbsp';
                    // $button .= '&nbsp';'&nbsp';
                }else{
                    $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= '&nbsp';'&nbsp';
                }
             }elseif ($data->role_penerima == 'pengolahan') {
                 if ($user->hasrole('pengolahan')) {
                    $button = ' <button class="detail btn btn-success btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idPenerima.'" >Hapus</button>';
                    $button .= '&nbsp';'&nbsp';
                    $button .= '&nbsp';'&nbsp';
                        // $button .= '&nbsp';'&nbsp';
                }else{
                    $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPenerima.'" >Detail</button>';
                    $button .= '&nbsp';'&nbsp';
                }
             }

            return $button;
        })
          ->addColumn('dokumentasis', function ($data){
            $doku = '<a href="/images/kelompok/dokumentasi/'.$data->dokumentasi.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
            $doku .= 'Dokumentasi </a>';

            return $doku;
          })
          ->addColumn('proposals', function ($data){
              $proposals = '<a href="/images/kelompok/proposal/'.$data->proposal.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
              $proposals .= 'Proposal </a>';

              return $proposals;
          })
          ->addColumn('dokBasts', function ($data){
              $abc = '<a href="/images/kelompok/dokumen/'.$data->dokBast.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
              $abc .= 'BAST </a>';
              return $abc;
          })
          ->addColumn('dokNphds', function ($data){
              $abcd = '<a href="/images/kelompok/dokumen/'.$data->dokNphd.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
              $abcd .= 'NPHD </a>';
              return $abcd;
          })
          ->addColumn('surat_keputusan', function ($data){
                // $abcd = "<br>";
                $abcd = '<a href="/images/kelompok/sk/'.$data->dokSk.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
                $abcd .= $data->noSk.'<br>'.$data->tgl_sk . '</a>';
                return $abcd;
           })
          ->addColumn('struktur', function ($data){
              $struktur = '<li>Ketua :'.$data->ketua.' </li>';
              $struktur .= '<li>Sekertaris :'.$data->sekertaris.' </li>';
              $struktur .= '<li>Bendahara :'.$data->bendahara.' </li>';
              $a = explode(',',$data->anggotas);

              for ($i=0; $i < count($a) ; $i++) {
                  $names = DB::table('biodatas')->where('id',(int)$a[$i])->first();
                  // dd($names);
                  $struktur .= '<li>Anggota :'.$names->nama.' </li>';
              }
             return $struktur;
          })
          ->addColumn('kapal', function ($data){
              $kapal =$data->kelompok.' <br>';
              $kapal .= $data->kapal.' </li>';

             return $kapal;
          })
          // pakets
          ->addColumn('pakets', function ($data){
              $a = explode(',',$data->paket);
              $paket = '';
              foreach ($a as $key ) {
                 $b = Paket::where('id',$key)->first();
                 $paket .=  $b->paket .'<br><hr><br>';
              }

              return $paket;
          })
          ->addColumn('komponen', function ($data){
              $a = explode(',',$data->paket);
              $komponen = '';
              $arr = [];
              foreach ($a as $key ) {
                 $b = Paket::where('id',$key)->first();
              //    $paket .=  $b->paket .'<br><br>';
                  array_push($arr,json_decode($b->komponen));
              }
              // Pecah ke li
              foreach ($arr as $key ) {
                  foreach ($key as $value) {
                      $komponen .= $value. '<br>';
                  }
                  $komponen .= '<hr>';
              }
              return $komponen;
          })
          ->addColumn('jumlah', function ($data){
              $a = explode(',',$data->paket);
              $jumlah = '';
              $arr = [];
              foreach ($a as $key ) {
                 $b = Paket::where('id',$key)->first();
              //    $paket .=  $b->paket .'<br><br>';
                  array_push($arr,json_decode($b->jumlah));
              }
              // Pecah ke li
              foreach ($arr as $key ) {
                  foreach ($key as $value) {
                      $jumlah .= $value. '<br>';
                  }
                  $jumlah .= '<hr>';
              }
              return $jumlah;
          })
          ->addColumn('alamats', function ($data){
             $alamats = $data->alamat."<br>".$data->desas;

            return $alamats;
        })
          ->addColumn('satuan', function ($data){
              $a = explode(',',$data->paket);
              $satuan = '';
              $arr = [];
              foreach ($a as $key ) {
                 $b = Paket::where('id',$key)->first();
              //    $paket .=  $b->paket .'<br><br>';
                  array_push($arr,json_decode($b->satuan));
              }
              // Pecah ke li
              foreach ($arr as $key ) {
                  foreach ($key as $value) {
                      $satuan .= $value. '<br>';
                  }
                  $satuan .= '<hr>';
              }
              return $satuan;
          })
          ->rawColumns(['action','pakets','komponen','jumlah','satuan',
            'struktur','kapal','proposals','dokBasts','dokumentasis',
            'dokNphds','alamats','surat_keputusan'])
          ->make(true);
      }
    }

    public function filterperorangan(Request $request)
    {
        $id = $request->ta;
       $bidang = $request->bidang;
    //    dd($id,$bidang);
       if (request()->ajax())
       {
        if ($bidang == null and $id == null) {
            $data = DataPerorangan::tesJoin()
            ->orderBy('data_perorangans.id','DESC')
            ->get();
        // dd($data);
        }elseif ($bidang != null and $id == null) {
            $data = DataPerorangan::tesJoin()
            ->where('data_perorangans.role_solo',$request->bidang)
            // ->where('programs.tahun',$id)
            ->orderBy('data_perorangans.id','DESC')
            ->get();
            // dd('disini'.$id,$bidang);
        }elseif ($rbidang = null and $id != null) {
            $data = DataPerorangan::tesJoin()
            // ->where('data_perorangans.role_solo',$request->bidang)
            ->where('programs.tahun',$id)
            ->orderBy('data_perorangans.id','DESC')
            ->get();
        }else{
            $data = DataPerorangan::tesJoin()
            ->where('data_perorangans.role_solo',$request->bidang)
            ->where('programs.tahun',$id)
            ->orderBy('data_perorangans.id','DESC')
            ->get();
        }
            return datatables()->of($data)
            ->addColumn('action', function ($data){
                $user = Auth::user();
                if ($data->role_solo == 'tangkap') {
                    if ($user->hasrole('tangkap')) {
                        // $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idPerorangan.'" >Ubah</button>';
                        $button = ' <button class="detailsolo btn btn-warning btn-sm" name="detailsolo" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= ' <button class="deletesolo btn btn-danger btn-sm" name="deletesolo" id="'.$data->idPerorangan.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                        // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                    }elseif ($data->role_solo == 'budi_daya') {
                        if ($user->hasrole('budi_daya')) {
                        $button = ' <button class="detailsolo btn btn-warning btn-sm" name="detailsolo" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= ' <button class="deletesolo btn btn-danger btn-sm" name="deletesolo" id="'.$data->idPerorangan.'" >Hapus</button>';
                        // $button .= ' <button class="Hapus btn btn-danger btn-sm" name="Hapus" id="'.$data->idPerorangan.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                        // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                    }elseif ($data->role_solo == 'pengolahan') {
                        if ($user->hasrole('pengolahan')) {
                        $button = ' <button class="detailsolo btn btn-warning btn-sm" name="detailsolo" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= ' <button class="deletesolo btn btn-danger btn-sm" name="deletesolo" id="'.$data->idPerorangan.'" >Hapus</button>';
                        // $button .= ' <button class="Hapus btn btn-danger btn-sm" name="dokumentasi" id="'.$data->idPerorangan.'" >Dokumentasi</button>';
                        $button .= '&nbsp';'&nbsp';
                            // $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idPerorangan.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                    }

                return $button;
            })
            ->addColumn('surat_keputusan', function ($data){
                $abcd = '<a href="/images/perorangan/sk/'.$data->dokSk.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
                $abcd .= $data->noSk.'<br>'.$data->tgl_sk;
                return $abcd;
                })
            ->addColumn('dokBasts', function ($data){
                $abc = '<a href="/images/perorangan/dokumen/'.$data->dokBast.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
                $abc .= 'BAST</a>';

                return $abc;
            })
            ->addColumn('dokNphds', function ($data){
                $abcd = '<a href="/images/perorangan/dokumen/'.$data->dokNphd.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
                $abcd .= 'NPHD </a>';

                return $abcd;
            })
            ->addColumn('proposals', function ($data){
                $proposals = '<a href="/images/perorangan/proposal/'.$data->proposal.'" target="_blank"><i class="ti-hand-point-down"></i><br>';
                $proposals .= 'Proposal </a>';

                return $proposals;
            })
            ->addColumn('alamats', function ($data){
                $alamats = $data->alamat."<br>".$data->desas;

                return $alamats;
            })
            // pakets
            ->addColumn('pakets', function ($data){
                $a = explode(',',$data->dtPaket);

                $paket = '';
                foreach ($a as $key ) {
                $b = Paket::where('id',$key)->first();
                // dd($b);
                $paket .=  $b->paket .'<br><hr><br>';
                }

                return $paket;
            })
            ->addColumn('komponen', function ($data){
                $a = explode(',',$data->dtPaket);
                $komponen = '';
                $arr = [];
                foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->komponen));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $komponen .= $value. '<br>';
                    }
                    $komponen .= '<hr>';
                }
                return $komponen;
            })
            ->addColumn('jumlah', function ($data){
                $a = explode(',',$data->dtPaket);
                $jumlah = '';
                $arr = [];
                foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->jumlah));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $jumlah .= $value. '<br>';
                    }
                    $jumlah .= '<hr>';
                }
                return $jumlah;
            })
            ->addColumn('satuan', function ($data){
                $a = explode(',',$data->dtPaket);
                $satuan = '';
                $arr = [];
                foreach ($a as $key ) {
                    $b = Paket::where('id',$key)->first();
                //    $paket .=  $b->paket .'<br><br>';
                    array_push($arr,json_decode($b->satuan));
                }
                // Pecah ke li
                foreach ($arr as $key ) {
                    foreach ($key as $value) {
                        $satuan .= $value. '<br>';
                    }
                    $satuan .= '<hr>';
                }
                return $satuan;
            })
            ->addColumn('dokumentasis', function ($data){
                $doku = '<a href="/images/perorangan/dokumentasi/'.$data->dokumentasi.'"><i class="ti-hand-point-down"></i><br>';
                $doku .= 'Dokumentasi </a>';

                return $doku;
                })
            ->rawColumns(['action','pakets','alamats','proposals','dokBasts','dokNphds','dokumentasis','surat_keputusan'])
            ->make(true);
         }

        //  return view('main.datapenerima');
    }
    public function delete_kelompok(Request $request)
    {
        // dd($request->id);
        $data = Penerima::find($request->id);
        $simpan = $data->delete();
        if ($simpan) {
            return response()->json(['text' => 'Data Berhasil Dihapus'], 200);
        } else {
            return response()->json(['text' => 'Data Gagal Dihapus'], 400);
        }
    }
    public function delete_solo(Request $request)
    {
        // dd($request->id);
        $data = DataPerorangan::find($request->id);
        $simpan = $data->delete();
        if ($simpan) {
            return response()->json(['text' => 'Data Berhasil Dihapus'], 200);
        } else {
            return response()->json(['text' => 'Data Gagal Dihapus'], 400);
        }
    }

}
