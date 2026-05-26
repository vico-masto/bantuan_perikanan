<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\Penerima;
use Illuminate\Http\Request;

class ExportViewPenerima implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     //
    // }

    protected $id,$bidang;

    public function __construct ( $id,$bidang)
    {
       $this->id = $id;
       $this->bidang = $bidang;
    }
    public function view(): View
    {
        // dd($this->bidang,$this->id);
        if ($this->id == null and $this->bidang == null) {
            $data = Penerima::tesJoin()
            // ->where('programs.tahun',$this->id)
            // ->where('penerimas.role_penerima',$this->bidang)
            ->get();
        } elseif ($this->id == null and $this->bidang != null) {
            $data = Penerima::tesJoin()
            // ->where('programs.tahun',$this->id)
            ->where('penerimas.role_penerima',$this->bidang)
            ->get();
        } elseif ($this->id != null and $this->bidang == null) {
            $data = Penerima::tesJoin()
            ->where('programs.tahun',$this->id)
            // ->where('penerimas.role_penerima',$this->bidang)
            ->get();
        }else{
            $data = Penerima::tesJoin()
            ->where('programs.tahun',$this->id)
            ->where('penerimas.role_penerima',$this->bidang)
            ->get();
        }

        // dd($data);
        return view('exportview',compact('data'));
    }
}
