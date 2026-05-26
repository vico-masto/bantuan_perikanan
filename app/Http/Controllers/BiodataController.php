<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\Biodata;
use App\Models\Kelompok;
use App\Models\Penerima;
use App\Models\Kelurahan;
use App\Models\DataPerorangan;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Contracts\DataTable;
use Illuminate\Support\Facades\Validator;

class BiodataController extends Controller
{
    // protected $roles;

    // public function __construnct()
    // {
    //     $this->$roles = '';
    //     // $data = Biodata::all();
    //     foreach (Auth::user()->roles()->get() as $value){
    //        $this->$roles .= $value->name;
    //     }
    // }

    public function biodata()
    {
        $kecamatan = Kecamatan::all();
      return  view('main.biodata',compact('kecamatan'));
    }

    public function databio(Request $request)
    {
        $kecamatan = Kecamatan::all();
        $kelurahan = Kelurahan::all();

        if (request()->ajax())
         {
            if (!empty($request->bidang)) {
                $data = Biodata::getData()->where('biodatas.role_bio',$request->bidang)
                ->get();
            }else{
                $data = Biodata::getData()->get();
            }
            // dd($data);
            return datatables()->of($data)
            ->addColumn('action', function ($data){
                $user = Auth::user();
                // dd($user);
                if ($data->role_bio == 'tangkap') {
                   if ($user->hasrole('tangkap')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->id.'" >Hapus</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                   }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                   }
                }elseif ($data->role_bio == 'budi_daya') {
                    if ($user->hasrole('budi_daya') || $user->hasrole('superadmin')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->id.'" >Hapus</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                       }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                       }
                }elseif ($data->role_bio == 'pengolahan') {
                    if ($user->hasrole('pengolahan') || $user->hasrole('superadmin')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                        $button .= ' <button class="delete btn btn-danger btn-sm" name="delete" id="'.$data->id.'" >Hapus</button>';
                        $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                       }else{
                        $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->id.'" >Detail</button>';
                        $button .= '&nbsp';'&nbsp';
                       }
                }


                    return $button;
            })

            ->addColumn('ttl', function ($data){
                $ttl = $data->tempat_lahir.'/'.$data->tanggal_lahir;

               return $ttl;
            }) ->addColumn('alamats', function ($data){
                $alamats = $data->alamat.'<br>'.$data->kecamatans.'-'.$data->desas;

               return $alamats;
            })

            ->addColumn('foto', function ($data){
                // pecah array column foto
                $pecah = explode(';',$data->foto);
                $tampung = [];

                foreach ($pecah as $key) {
                   $gambar = '    <div class="col">
                                    <img src="images/'.$key.'" width="40" class="img-rounded" align="center" alt="">
                                </div> ';
                //    $gambar = '<img src="{{ asset("images".$key) }}">' ;
                   array_push($tampung,$gambar);
                }
                $foto = '<div class="row">'.implode(',',$tampung).'</div>';
                // dd(implode(',',$foto));
                return $foto;
            })
            ->rawColumns(['action','ttl','foto','alamats'])
            ->make(true);
        }
        return  view('main.databio',compact('kecamatan','kelurahan'));


    }

    //
    public function store(Request $request)
    {
    //    dd($request->all());


    foreach (Auth::user()->roles()->get()as $role);
    // dd($key->display_name);
    // validasi
    $rules = [
        // 'nama' => 'required|unique:obats,nama',
        'nik' => 'required|unique:biodatas,nik',
        // 'kusuka' => 'required|unique:biodatas,kusuka',
        'nama' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'jl' => 'required',
        'kecamatan' => 'required',
        // 'jenis_bantuan' => 'required',
        'kelurahan' => 'required',
        'hp' => 'required|unique:biodatas,hp',

    ];
    $text = [
        'nik.required' => 'Kolom nik tidak boleh kosong',
        'nik.unique' => 'Nomor Sudah terdaftar',
        // 'kusuka.required' => 'Isi Nomer kusuka anda',
        'kusuka.unique' => 'Nomor Kusuka Sudah terdaftar',
        'hp.required' => 'HP Tidak Boleh Kosong',
        'hp.unique' => 'Nomer Sudah Terdaftar',

        'nama.required' => 'nama Tidak Boleh Kosong',
        'tempat_lahir.required' => 'tempat_lahir Tidak Boleh Kosong',
        'tanggal_lahir.required' => 'tanggal_lahir Tidak Boleh Kosong',
        'jl.required' => 'Alamat Tidak Boleh Kosong',
        'kecamatan.required' => 'Kecamatan Tidak Boleh Kosong',
        // 'jenis.required' => 'Pilih Perorangan atau Kelompok',
        'kelurahan.required' => 'Kelurahan Tidak Boleh Kosong',


    ];

    $validasi = Validator::make($request->all(), $rules, $text);

    if ($validasi->fails()) {
        return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
    }
       if ($request->hasFile('file')) {
        $gambar = $request->file('file');
        $names = (date("Ymd") .$gambar->getClientOriginalName());
        $pindah = $gambar->move(public_path('images'), $names);

            if ($pindah) {
                $data = [
                'nik'           => $request->nik,
                'nama'          => $request->nama,
                // 'jabatan'       => $request->jabatan,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->jl,
                'kecamatan'     => $request->kecamatan,
                'desa'          => $request->kelurahan,
                'hp'            => $request->hp,
                'kusuka'        => $request->kusuka,
                // 'jenis'        => $request->jenis_bantuan,
                'foto'          => $names,
                'role_bio' => $role->name,

                ];
                //    dd($data);

                $simpan = Biodata::create($data);
                if ($simpan) {
                    return response()->json(['text' => 'Data Berhasil Disimpan'], 200);
                }else{
                    return response()->json(['text' => 'Foto/Gambar Arsip Harus Diupload'], 422);
                }
        }
        }
    }
    public function edit(Request $request)
    {
        $id = $request->id;
        $data = Biodata::where('id',$id)->first();
        return response()->json(['data'=> $data], 200);
    }

    public function update(Request $request)
    {
        $id = $request->id;
        $datas   = Biodata::find($id);
        // dd($datas);
        if ($request->hasFile('fotos')) {
            $gambar = $request->file('fotos');
            $names = $gambar->getClientOriginalName();
            $pindah = $gambar->move(public_path('images'), $names);

                if ($pindah) {
                    $data = [
                                'nik'           => $request->nik,
                                'nama'          => $request->nama,
                                'tempat_lahir'  => $request->tempat_lahir,
                                'tanggal_lahir' => $request->tanggal_lahir,
                                'alamat'        => $request->jl,
                                'kecamatan'     => $request->kecamatan,
                                'desa'          => $request->desa,
                                'hp'            => $request->hp,
                                'kusuka'        => $request->kusuka,
                                'foto'          => $names,
                            ];


                    $simpan = $datas->update($data);
                    if ($simpan) {
                        return response()->json(['text' => 'Data Arsip Berhasil Disimpan'], 200);
                    }else{
                        return response()->json(['text' => 'Foto/Gambar Arsip Harus Diupload'], 422);
                    }
                }
            }else{
                $data = [
                            'nik'           => $request->nik,
                            'nama'          => $request->nama,
                            'tempat_lahir'  => $request->tempat_lahir,
                            'tanggal_lahir' => $request->tanggal_lahir,
                            'alamat'        => $request->jl,
                            'kecamatan'     => $request->kecamatan,
                            'desa'          => $request->desa,
                            'hp'            => $request->hp,
                            'kusuka'        => $request->kusuka,
                        ];

                    $simpan = $datas->update($data);
                    if ($simpan) {
                        return response()->json(['text' => 'Data Arsip Berhasil Disimpan'], 200);
                    }else{
                        return response()->json(['text' => 'Foto/Gambar Arsip Harus Diupload'], 422);
                    }
            }
    }
    public function detail(Request $request)
    {
        $id = $request->id;
        $data = Biodata::getData()->where('biodatas.id',$id)->first();
        $idBio = $data->id;


        // $kelompok = Kelompok::all();
        $dataanggota = Kelompok::all();
        // $cekKetua = Kelompok::where('ketua',$id)->first();
        // $cekSek = Kelompok::where('sekertaris',$id)->first();
        // $cekBen = Kelompok::where('bendahara',$id)->first();
        $cekKetua = Biodata::join()->where('kelompoks.ketua',$id)->first();
        $cekSek = Biodata::join()->where('kelompoks.sekertaris',$id)->first();
        $cekBen = Biodata::join()->where('kelompoks.bendahara',$id)->first();
        $anggotas = null;


        foreach ($dataanggota as $key ) {
          $hit =  explode(',',$key->anggota);
            if (sizeof($hit) > 1 ) {
                for ($i=0; $i < sizeof($hit); $i++) {
                    if ($hit[$i] == $id) {
                        // $anggotas = true;
                        $anggotas = $key->id;
                    }
                }
            }
        }
        // CekBantuan
        // dd($cekKetua,$cekBen,$cekSek);


        $cekPerorangan = DataPerorangan::where('idBiodata',$id)->first();
        if ($cekPerorangan != null) {
            $status = 'Sudah Pernah Mendapat Bantuan';

        } else {
            $status = 'Belum Pernah Mendapat Bantuan';
        }


        $kelompoks = ['kelompoks'=>'Belum pernah ...'];



        if ($cekKetua != null) {

            $kelompoks = $cekKetua;
            $ids = $kelompoks->idKelompok;
            $bantuan = Biodata::cekBantuan()->where('penerimas.kelompok',$ids)->first();

            }elseif ($cekSek  != NULL) {
                $kelompoks = $cekSek;
                $ids = $kelompoks->idKelompok;
                $bantuan = Biodata::cekBantuan()->where('penerimas.kelompok',$ids)->first();

                }elseif ($cekBen  != NULL) {
                    $kelompoks = $cekBen;
                    $ids = $kelompoks->idKelompok;
                    $bantuan = Biodata::cekBantuan()->where('penerimas.kelompok',$ids)->first();
                }elseif ($anggotas != null) {
                    $bantuan = Biodata::cekBantuan()->where('penerimas.kelompok',$anggotas)->first();
            }else{
                $kelompoks = ['Belum pernah'];
                // $ids = $kelompoks->idKelompok;
                $bantuan = [
                    "program" => "Belum Pernah Dapat",
                    "kegiatan" => "Belum Pernah Dapat",
                    "sub_kegiatan" => "Belum Pernah Dapat",
                    "anggaran" => "Belum Pernah Dapat",
                    "tahun" => "Belum Pernah Dapat",

                ];
        }
        //  dd($bantuan);
        return response()->json(['data'=> $data,'kelompoks'=> $kelompoks,'bantuan' => $bantuan,'status' => $status], 200);
    }

    public function hapus(Request $request)
    {
    //    dd($request->all());
       $data = Biodata::find($request->id);
       $simpan = $data->delete();
       if ($simpan) {
           return response()->json(['text' => 'Data Berhasil Dihapus'], 200);
       } else {
           return response()->json(['text' => 'Data Gagal Dihapus'], 400);
       }
    }

    public function getKelurahan(Request $request)
    {
        $id = $request->id;
        $data = Kelurahan::where('idKecamatan',$id)->get();

        return response()->json(['data'=>$data]);
    }
}
