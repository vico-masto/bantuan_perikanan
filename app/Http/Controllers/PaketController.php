<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Program;
use Illuminate\Support\Facades\Validator;
use DB;
use Illuminate\Support\Facades\Auth;

class PaketController extends Controller
{
    public function index()
    {
       $kegiatan = Program::all();
       return view('main.inputPaket',compact('kegiatan'));
    }

    public function data(Request $request)
    {

        $id = $request->tahuns;
        $bidang = $request->bidang;
        if (request()->ajax())
        {
         if ($bidang == null and $id == null) {
            $data = Paket::orderBy('pakets.id','DESC')
               ->get();
         }elseif ($bidang != null and $id == null) {
            $data = Paket::where('pakets.role_paket',$request->bidang)
            // ->where('pakets.ta',$request->tahuns)
            ->orderBy('pakets.id','DESC')
            ->get();

         }elseif ($bidang == null and $id != null) {
            $data = Paket::where('pakets.ta',$request->tahuns)
            ->orderBy('pakets.id','DESC')
            ->get();

         }else{
            $data = Paket::where('pakets.role_paket',$request->bidang)
            ->where('pakets.ta',$request->tahuns)
            ->orderBy('pakets.id','DESC')
            ->get();

         }

        //    dd($data);
           return datatables()->of($data)
           ->addColumn('action', function ($data){
               $user = Auth::user();
               if ($data->role_paket == 'tangkap') {
                   if ($user->hasRole('tangkap')) {
                       $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                       $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->id.'" >Hapus</button>';
                       $button .= '&nbsp';'&nbsp';
                    //    dd('disana');
                   }else{
                        $button = '';
                   }
                }elseif ($data->role_paket == 'budi_daya') {
                    // dd('disini');
                    if ($user->hasRole('budi_daya')) {
                       $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                       $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->id.'" >Hapus</button>';
                       $button .= '&nbsp';'&nbsp';
                   }else{
                    $button = '';
                   }
                }elseif ($data->role_paket == 'pengolahan') {
                    if ($user->hasRole('pengolahan')) {
                       $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->id.'" >Ubah</button>';
                       $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->id.'" >Hapus</button>';
                       $button .= '&nbsp';'&nbsp';
                    //    dd('disitu');
                   }else{
                       $button = '';
                   }
                }

               return $button;
           })

           ->addColumn('komponens', function ($data){

                    $komponen = '';
                    $a = json_decode($data->komponen);

                    for ($i=0; $i < count($a) ; $i++) {
                        $komponen .= $a[$i]."<br>";
                    }
                return $komponen;
            })
            ->addColumn('jumlahs', function ($data){

                $jumlah = '';
                $a = json_decode($data->jumlah);

                for ($i=0; $i < count($a) ; $i++) {
                    $jumlah .= $a[$i]."<br>";
                }
                 return $jumlah;
            })
            ->addColumn('satuans', function ($data){

                $satuan = '';
                $a = json_decode($data->satuan);

                for ($i=0; $i < count($a) ; $i++) {
                    $satuan .= $a[$i]."<br>";
                }
                return $satuan;
            })
            ->addColumn('speks', function ($data){

                $spek = '';
                $a = json_decode($data->spek);

                for ($i=0; $i < count($a) ; $i++) {
                $spek .= str_replace(';',"<br>",$a[$i])."<br>";
                }
                return $spek;
            })
           ->rawColumns(['action','komponens','tahun_anggaran','jumlahs','satuans','speks'])
           ->make(true);
       }
        return view('main.datapaket');
    }



    public function store(Request $request)
    {
        $rules = [
            'paket' => 'required',
            'komponen'     => 'required',
            'jumlah'      => 'required',
            'satuan'        => 'required',
            'status'     => 'required',
            'ta'     => 'required',
        ];
        $text = [
            'komponen.required'       => 'Kolom komponen tidak boleh kosong',
            'jumlah.required'      => 'jumlah tidak boleh kosong',
            'satuan.required'   => 'Satuan tidak boleh kosong',
            'ta.required'         => 'Tahun Tidak Boleh Kosong',
            'paket.required'         => 'Pilih Paket',
            'status.required'        => 'Pilih perorangan atau kelompok',

        ];

        $validasi = Validator::make($request->all(), $rules, $text);

        if ($validasi->fails()) {
            return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
        }
        // return response()->json(['data' => $request->all()]);
        $komponen = array_slice(array_filter($request->komponen),0);
        $spek = array_slice(array_filter($request->spek),0);
        $jumlah = array_slice(array_filter($request->jumlah),0);
        $satuan = array_slice(array_filter($request->satuan),0);
        // $spek = array_slice(array_filter($request->spek),0);
        // dd($arr_speks);
        $arr_komponen = [];
        $arr_jumlah = [];
        $arr_satuan = [];
        $arr_spek = [];
        $gabung = [];

        for ($i=0; $i < count($komponen) ; $i++) {
            $a = array_push($arr_komponen,$komponen[$i]);
            $b = array_push($arr_jumlah,$jumlah[$i]);
            $d = array_push($arr_spek,$spek[$i]);
            $c = array_push($arr_satuan,$satuan[$i]);
            array_push($gabung,[$arr_komponen[$i],$arr_jumlah[$i],$arr_satuan[$i],str_replace(';','<br>',$arr_spek[$i])  ]);
        }
        // die();
        // dd($gabung);
        // dd(json_encode($gabung));
        $roles = Auth::user()->roles()->get();
        foreach ($roles as $key);

        $data = [
            'paket' => $request->paket,
            'komponen' => json_encode($arr_komponen),
            'jumlah' => json_encode($arr_jumlah),
            'spek' => json_encode($arr_spek),
            'satuan' => json_encode($arr_satuan),
            'gabung' => json_encode($gabung),
            'ta'    => $request->ta,
            'role_paket' => $key->name,
            'status' => $request->status
           ];
        //    dd($data);
        $simpan = Paket::create($data);
        if ($simpan) {
            return response()->json(['text' => 'Berhasil Menambah Paket'], 200);
        } else {
            return response()->json(['text' => 'Gagal'], 422);
        }
    }

    public function edits(Request $request)
    {
    //    dd($request->id);
       $data = Paket::where('id',$request->id)->first();
    //    dd($data);
       $komponen = json_decode($data->komponen);
       $jumlah = json_decode($data->jumlah);
       $satuan = json_decode($data->satuan);
       $spek = json_decode($data->spek);
       $status = $data->status;
       $gabung = json_decode($data->gabung);
    //    dd(compact('data','komponen','jumlah','satuan','spek'));
       return response()->json(
        [
            'data'  => $data,
            'komponen'  => $komponen,
            'jumlah'  => $jumlah,
            'satuan'  => $satuan,
            'spek'  => $spek,
            'status' => $status,
            'gabung' => $gabung
        ]

       );
    //    return view('main.edit_paket',compact('data','komponen','jumlah','satuan','spek','status'));
    }

    public function updates(Request $request)
    {
    //    dd($request->all());
       $komponen = array_slice(array_filter($request->komponen),0);
        $spek = array_slice(array_filter($request->spek),0);
        $jumlah = array_slice(array_filter($request->jumlah),0);
        $satuan = array_slice(array_filter($request->satuan),0);

        $arr_komponen = [];
        $arr_jumlah = [];
        $arr_satuan = [];
        $arr_spek = [];
        $gabung = [];

        for ($i=0; $i < count($komponen) ; $i++) {
            $a = array_push($arr_komponen,$komponen[$i]);
            $b = array_push($arr_jumlah,$jumlah[$i]);
            $d = array_push($arr_spek,$spek[$i]);
            $c = array_push($arr_satuan,$satuan[$i]);
            array_push($gabung,[$arr_komponen[$i],$arr_jumlah[$i].'<br>',$arr_satuan[$i],str_replace(';','<br>',$arr_spek[$i]) ]);
        }
        // die();
        // dd($gabung);
        // dd(json_encode($gabung));
        $data = [
            'paket' => $request->paket,
            'komponen' => json_encode($arr_komponen),
            'jumlah' => json_encode($arr_jumlah),
            'spek' => json_encode($arr_spek),
            'satuan' => json_encode($arr_satuan),
            'gabung' => json_encode($gabung),
            'status' => $request->status,
            'ta'    => $request->ta
           ];
        //    dd($data);
        $edit = Paket::where('id',$request->id)->first();
         $simpan =   $edit->update($data);
        //  $simpan = Paket::create($data);
         if ($simpan) {
             return response()->json(['text' => 'Berhasil merubah data'], 200);
         } else {
             return response()->json(['text' => 'System Error'], 422);
         }

    }

    public function getPaket(Request $request)
    {
       $idPaket = $request->id;
       $datas= [];
        for ($i=0; $i < count($idPaket); $i++) {
            $abc = Paket::where('id',$idPaket[$i])->first();
            array_push($datas,json_decode($abc['gabung']));
        }
       return response()->json(['data'=>$datas]);
    }

    public function hapusPaket(Request $request)
    {
    //    dd($request->id);
       $data = Paket::where('id',$request->id)->first();
       $hapus = $data->delete();
       if ($hapus) {
            return response()->json(['text' => 'Berhasil menghapus data'], 200);
            } else {
                return response()->json(['text' => 'System Error'], 422);
            }

    }
}
