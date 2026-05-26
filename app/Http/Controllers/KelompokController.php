<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\Kelompok;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KelompokController extends Controller
{
    // protected $bidang;
    // public function __construct()
    // {
    //     foreach (Auth::user()->roles()->get()as $item);
    //     $this->bidang = $item->name;
    // }
    public function index()
    {
       $identitas = Biodata::orderBy('id','DESC')->where(['status'=>'N'])
       ->get();
       return view('main.kelompok', compact('identitas'));
    }
    public function store(Request $request)
    {

        foreach (Auth::user()->roles()->get()as $item);

        // validasi
        $rules = [
            // 'nama' => 'required|unique:obats,nama',
            'kelompok' => 'required|unique:kelompoks,kelompok',
            'ketua' => 'required|unique:kelompoks,ketua',
            'sekertaris' => 'required|unique:kelompoks,ketua|unique:kelompoks,sekertaris|unique:kelompoks,bendahara|unique:kelompoks,anggota',
            'bendahara' => 'required|unique:kelompoks,ketua|unique:kelompoks,sekertaris|unique:kelompoks,bendahara|unique:kelompoks,anggota',
            // 'anggota' => 'required|unique:kelompoks,ketua|unique:kelompoks,sekertaris|unique:kelompoks,bendahara|unique:kelompoks,anggota',
            'kapal' => 'required|unique:kelompoks,kapal',
            // 'proposal' => 'required',

        ];
        $text = [
            'kelompok.required' => 'Nama kelompok tidak boleh kosong',
            'kelompok.unique' => 'Nama Kelompok Sudah terdaftar',
            'sekertaris.unique' => 'Sekertaris Sudah Pernah Menjadi ketua/sekertaris/bendahara',
            'bendahara.unique' => 'Bendahara Sudah Pernah Menjadi ketua/sekertaris/bendahara',
         //   'anggota.unique' => 'Anggota Sudah Pernah Menjadi ketua/sekertaris/bendahara',
            'ketua.unique' => 'Nik Ketua Sudah Terdaftar',
            'sekertaris.required' => 'sekertaris Tidak Boleh Kosong',
            'ketua.required' => 'ketua Tidak Boleh Kosong',
            'bendahara.required' => 'bendahara Tidak Boleh Kosong',
         //   'anggota.required' => 'Alamat Tidak Boleh Kosong',
            'kapal.required' => 'kapal Tidak Boleh Kosong',
            'kapal.unique' => 'Nama kapal Sudah terdaftar',
            // 'proposal.required' => 'Proposal Tidak Boleh Kosong',


        ];

        $validasi = Validator::make($request->all(), $rules, $text);

        if ($validasi->fails()) {
            return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
        }


        // dd($request->all());
       if ($request->hasFile('file')) {
                $gambar = $request->file('file');
                $names = $gambar->getClientOriginalName();
                $pindah = $gambar->move(public_path('images/kelompok/proposal'), $names);
            }
               if ($pindah) {
                    $data = [
                            'kelompok'      => $request->kelompok,
                            'ttl_ketua'     => $request->tempat_lahir.' - '. $request->tanggal_lahir,
                            'ketua'         => $request->ketua,
                            'sekertaris'    => $request->sekertaris,
                            'bendahara'     => $request->bendahara,
                            'anggota'       => implode(',',$request->anggota),
                            'alamat'        => $request->alamat,
                            'hp_kel'        => $request->hp,
                            'kusuka'        => $request->kusuka,
                            'kapal'         => $request->kapal,
                            'proposal'      => $names,
                            'role_kelompok' => $item->name
                    ];
                //    dd($data);
                   $simpan = Kelompok::create($data);
                    if ($simpan) {
                        // $array = [(int)$request->ketua,(int)$request->sekertaris,(int)$request->bendahara];
                        // dd(count($array));
                          $ketuas =  Biodata::where('id',$request->ketua)->first();
                          $update = $ketuas->update(['status' => 'Y']);
                        return response()->json(['text' => 'Data  Berhasil Disimpan dan Set Status'], 200);
                    }else{
                        return response()->json(['text' => 'Foto/Gambar  Harus Diupload'], 422);
                    }
                }

    }

    public function getIdentitas(request $request)
    {
       $id = $request->id;
       $identitas = Biodata::getData()->where('biodatas.id',$id)->first();
       return response()->json(['data'=> $identitas],200);
    }

    public function datakelompok(Request $request)
    {

        $identitas = Biodata::orderBy('id','DESC')
        ->get();
        // dd($identitas);
        if (request()->ajax())
         {
            if (!empty($request->bidang)) {

                $data = Kelompok::join()
                ->orderBy('kelompoks.id','DESC')
                ->where('kelompoks.role_kelompok',$request->bidang)
                ->get();
            }else{
                // foreach (Auth::user()->roles()->get() as $key);
                $data = Kelompok::join()
                ->orderBy('kelompoks.id','DESC')
                // ->where('role_kelompok',$key->name)
                ->get();
            }

            return datatables()->of($data)
            ->addColumn('action', function ($data){
                $user = Auth::user();
                if ($data->role_kelompok == 'tangkap') {
                    if ($user->hasrole('tangkap')) {
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idKelompok.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_kelompok == 'budi_daya') {
                     if ($user->hasrole('budi_daya') || $user->hasrole('superadmin')) {
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idKelompok.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_kelompok == 'pengolahan') {
                     if ($user->hasrole('pengolahan') || $user->hasrole('superadmin')) {
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->idKelompok.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idKelompok.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                    }
                 }
                    return $button;
            }) ->addColumn('alamats', function ($data){
                        $alamats = $data->alamat. "\r\n";
                        $alamats .= $data->kecamatans.' - '.$data->desas;
                return $alamats;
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
            ->rawColumns(['action','struktur'])
            ->make(true);
        }

        return  view('main.datakelompok',compact('identitas'));
    }

    public function detailkelompok(Request $request)
    {
        $id = $request->id;
        $data = Kelompok::join()->where('kelompoks.id',$id)->first();
        return response()->json(['data' =>$data]);
    }

    public function editKelompok(Request $request)
    {
        $identitas = Biodata::select('nama','nik','id')->get();
        $id = $request->idKelompok;
        $data = Kelompok::where('id',$id)->first();
        foreach (Auth::user()->roles()->get()as $item);
        // dd($data->role_kelompok,$item->name);
        if ($data->role_kelompok != $item->name) {
            return redirect()->route('datakelompok');
        } else {
            return view('main.edit-kelompok',compact('identitas','data'));
            // return redirect()->route('', );
         }
    }

    public function getIdent()
    {
        $identitas = Biodata::select('nama','nik','id')->get();

        return response()->json(['identitas'=>$identitas]);
    }

    public function updates(Request $request)
    {
    //    dd($request->all());
    foreach (Auth::user()->roles()->get()as $item);

    $idKetua = $request->ketua;
    // cek ketua
    $cekKetua = Kelompok::where('ketua',$idKetua)->get();
    $cek = count($cekKetua);

    if ($cek <= 1) {
        if ($request->hasFile('file')) {
                    $gambar = $request->file('file');
                    $names = $gambar->getClientOriginalName();
                    $pindah = $gambar->move(public_path('images/proposal'), $names);
                }
                if ($pindah) {
                        $data = [
                                'kelompok'      => $request->kelompok,
                                'ttl_ketua'     => $request->tempat_lahir.' - '. $request->tanggal_lahir,
                                'ketua'         => $request->ketua,
                                'sekertaris'    => $request->sekertaris,
                                'bendahara'     => $request->bendahara,
                                'anggota'       => implode(',',$request->anggota),
                                'alamat'        => $request->alamat,
                                'hp_kel'        => $request->hp,
                                'kusuka'        => $request->kusuka,
                                'kapal'         => $request->kapal,
                                'proposal'      => $names,
                                'role_kelompok' => $item->name
                        ];
                    //    dd($data);
                    $simpan = Kelompok::where('id',$request->id)->update($data);
                        if ($simpan) {
                            $ketuas =  Biodata::where('id',$request->ketua)->first();
                            $update = $ketuas->update(['status' => 'Y']);
                            return response()->json(['text' => 'Data  Berhasil Disimpan dan Set Status'], 200);
                        }else{
                            return response()->json(['text' => 'Foto/Gambar  Harus Diupload'], 422);
                        }
            }
        } else {
            return response()->json(['text' => 'Ketua Sudah Terdaftar'], 422);
        }
    }
    public function deletes(Request $request)
    {
        // dd($request->all());
        $data = Kelompok::find($request->id);
       $simpan = $data->delete();
       if ($simpan) {
           return response()->json(['text' => 'Data Berhasil Dihapus'], 200);
       } else {
           return response()->json(['text' => 'Data Gagal Dihapus'], 400);
       }
    }
}
