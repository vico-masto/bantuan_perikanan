<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\DataPerorangan;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Maatwebsite\Excel\Concerns\ToModel;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class ExportPerorangan extends DefaultValueBinder implements FromView,WithCustomValueBinder
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $id,$bidang;

    public function bindValue(Cell $cell, $value)
    {
        if (is_numeric($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_NUMERIC);

            return true;
        }

        // else return default behavior
        return parent::bindValue($cell, $value);
    }

    public function __construct ( $id,$bidang)
    {
       $this->id = $id;
       $this->bidang = $bidang;
    }
    public function view(): View
    {
        // dd($this->bidang,$this->id);
        if ($this->id == null and $this->bidang == null) {
            $data = DataPerorangan::tesJoin()
            ->get();
        } elseif ($this->id == null and $this->bidang != null) {
            $data = DataPerorangan::tesJoin()
            ->where('data_perorangans.role_solo',$this->bidang)
            ->get();
        } elseif ($this->id != null and $this->bidang == null) {
            $data = DataPerorangan::tesJoin()
            ->where('programs.tahun',$this->id)
            ->get();
        }else{
            $data = DataPerorangan::tesJoin()
                ->where('programs.tahun',$this->id)
                ->where('data_perorangans.role_solo',$this->bidang)
                ->get();
        }
        // dd($data);
        return view('exportperorangan',compact('data'));
    }
}
