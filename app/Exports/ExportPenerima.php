<?php

namespace App\Exports;

use App\Models\Penerima;
use App\Models\Paket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportPenerima implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function headings(): array
    {
        return [
            'nik',
            'kecamatan',
            'desa',
            'kelompok',
            'penerima',
            'program',
            'kegiatan',
            'sub_kegiatan'
        ];
    }
    public function collection()
    {
        $data = Penerima::tesJoin();

        $xport[] = [
            'nik',
            'kecamatan',
            'desa',
            'kelompok',
            'penerima',
            'program',
            'kegiatan',
            'sub_kegiatan'
        ];

        $no = 1;
        foreach ($data as $key) {

            $export[] = [
                'no'           => $no,
                'nik'          => $key->nik,
                'kecamatan'    => $key->kecamatan,
                'desa'         => $key->desa,
                'kelompok'     => $key->kelompok.'<br>'.$key->kapal,
                'penerima'     => $key->ketua.'<br>'.$key->sekertaris.'<br>'.$key->bendahara.'<br>'.$key->anggota,
                'program'      => $key->program,
                'kegiatan'     => $key->kegiatan,
                'sub-Kegiatan' => $key->sub_kegiatan,


                'paket'        =>$paket,

            ];
            $no++;
        }
        return collect($export);
    }
}
