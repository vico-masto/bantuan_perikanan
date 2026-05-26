<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\Program;
use App\Models\Paket;

class ExportSpekSolo implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $id;

    public function __construct ( $id)
    {
       $this->id = $id;
    }

    public function view(): View
    {
        $data = Program::where('id',$this->id)->first();
        $pakets = $data->paket;
        // jabar
        $spek = [];
        $a = explode(',',$pakets);
        for ($i=0; $i < count($a); $i++) {
            $b = Paket::where('id',$a[$i])->first();
            array_push($spek,json_decode($b['gabung']));
        }
        // dd($spek,$data);

        return view('exportspeksolo',compact('data','spek'));
    }
}
