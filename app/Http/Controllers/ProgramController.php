<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Paket;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class ProgramController extends Controller
{
    public function index()
    {
        $paket = Paket::all();
        return view('main.inputProgram',compact('paket'));
    }

    public function store(Request $request)
    {
        //    dd($request->all());
        foreach (Auth::user()->roles()->get()as $item);
        $rules = [
            'sub_kegiatan' => 'required',
            'kegiatan'     => 'required',
            'program'      => 'required',
            'tahun'        => 'required',
            'anggaran'     => 'required',
            'paket'        => 'required',
            'status'       => 'required',
        ];
        $text = [
            'program.required'       => 'Kolom program tidak boleh kosong',
            'kegiatan.required'      => 'Kegiatan tidak boleh kosong',
            'sub_kegiatan.required'  => 'Sub KegiatanNomer NPHD tidak boleh kosong',
            'tahun.required'         => 'Tahun Tidak Boleh Kosong',
            'anggaran_nphd.required' => 'Anggaran Tidak Boleh Kosong',
            'paket.required'         => 'Pilih Paket',
            'status.required'        => 'Pilih Status',

        ];

        $validasi = Validator::make($request->all(), $rules, $text);

        if ($validasi->fails()) {
            return response()->json(['success' => 0, 'text' => $validasi->errors()->first()], 422);
        }
            $hitungpakets = count($request->paket);
            if ($hitungpakets > 1) {
            $paket = implode(',',$request->paket);
            } else {
                $paket = implode(' ',$request->paket);
            }
            // dd($paket);
            $data = [
                'sub_kegiatan' => $request->sub_kegiatan,
                'kegiatan' => $request->kegiatan,
                'program' => $request->program,
                'tahun' => $request->tahun,
                'anggaran' => $request->anggaran,
                'paket' => $paket,
                'status' => $request->status,
                'role_program' => $item->name
            ];
        $simpan = Program::create($data);
        if ($simpan) {
                return response()->json(['text'=> 'Berhasil'],200);
        }else{
            return response()->json(['text'=> 'gagal'],500);
        }
    }

    public function data(Request $request)
    {


        if (request()->ajax())
         {
            if (!empty($request->bidang)) {

                $data = Program::join()
                ->where('programs.role_program',$request->bidang)
                ->where('programs.tahun',$request->tahuns)
                ->orderBy('programs.id','DESC')
                ->get();
            // dd($data);
            }else{
                // foreach (Auth::user()->roles()->get() as $key);
                $data = Program::join()
                ->orderBy('programs.id','DESC')
                // ->where('role_kelompok',$key->name)
                ->get();
                // dd($data);
            }
            return datatables()->of($data)
            ->addColumn('action', function ($data){
                $user = Auth::user();
                if ($data->role_program == 'tangkap') {
                    if ($user->hasrole('tangkap')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idProgram.'" >Ubah</button>';
                        // $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->idProgram.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                      //  $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button = '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_program == 'budi_daya') {
                     if ($user->hasrole('budi_daya')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idProgram.'" >Ubah</button>';
                        // $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->idProgram.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                      //  $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button = '&nbsp';'&nbsp';
                    }
                 }elseif ($data->role_program == 'pengolahan') {
                     if ($user->hasrole('pengolahan')) {
                        $button = ' <button class="edit btn btn-primary btn-sm" name="edit" id="'.$data->idProgram.'" >Ubah</button>';
                        // $button .= ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button .= ' <button class="hapus btn btn-danger btn-sm" name="hapus" id="'.$data->idProgram.'" >Hapus</button>';
                        $button .= '&nbsp';'&nbsp';
                    }else{
                        // $button = ' <button class="detail btn btn-warning btn-sm" name="detail" id="'.$data->idProgram.'" >Detail</button>';
                        $button = '&nbsp';'&nbsp';
                    }
                 }

                return $button;
            })
            ->addColumn('tahun_anggaran', function ($data){
                $tahun_anggaran = $data->anggaran.' - '.$data->tahun;
                return $tahun_anggaran;
            })

            ->addColumn('paket', function ($data){
                $a = explode(',',$data->paket);
                $paket = '';
                foreach ($a as $key ) {
                   $b = Paket::where('id',$key)->first();
                   $paket .=  $b->paket .'<hr><br><br>';

                }

                return $paket;
            })
            ->rawColumns(['action','paket','tahun_anggaran'])
            ->make(true);
        }
        return view('main.program');
    }

    public function getPakets(Request $request)
    {
        // dd($request->all());
        foreach (Auth::user()->roles()->get()as $item);
        $role = $item->name;
        $data = Paket::where('role_paket',$role)
                    ->where('ta',$request->tahun)
                    ->where('status',$request->status)
                    ->get();
        return response()->json(['data'=> $data]);
    }
    public function editProgram(Request $request)
    {
    //    dd($request->id);
       $data = Program::where('id',$request->id)->first();
    //    dd($data);
       return response()->json(['data'=>$data]);
    }
    public function getEditPakets()
    {
        // dd($request->all());
        foreach (Auth::user()->roles()->get()as $item);
        $role = $item->name;
        $data = Paket::where('role_paket',$role)
                    ->get();
        return response()->json(['data'=> $data]);
    }

    public function updates(Request $request)
    {
        // dd($request->all());
        $hitungpakets = count($request->paket);
            if ($hitungpakets > 1) {
            $paket = implode(',',$request->paket);
            } else {
                $paket = implode(' ',$request->paket);
            }
            // dd($paket);
            $datas = [
                'sub_kegiatan' => $request->sub_kegiatan,
                'kegiatan' => $request->kegiatan,
                'program' => $request->program,
                'tahun' => $request->tahun,
                'anggaran' => $request->anggaran,
                'paket' => $paket,
                'status' => $request->status,
                // 'role_program' => $item->name
            ];
            // dd($data);
        $data = Program::where('id',$request->id)->first();
        // dd($data);
        $update = $data->update($datas);
        if ($update) {
            return response()->json(['text' => 'Data Berhasil Diubah'], 200);
        }else{
            return response()->json(['text' => 'Gangguan System'], 422);
        }

    }

    public function hapusProgram(Request $request)
    {
    //    dd($request->id);
       $data = Program::where('id',$request->id)->first();
       $hapus = $data->delete();

       if ($hapus) {
        return response()->json(['text' => 'Data Berhasil Dihapus'], 200);
        }else{
            return response()->json(['text' => 'Gangguan System'], 422);
        }
    }

}
