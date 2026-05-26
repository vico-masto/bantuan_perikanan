{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body> --}}
    {{-- @php
        dd($data);
    @endphp --}}
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">NIK</th>
                <th rowspan="2">Kecamatan</th>
                <th rowspan="2">Desa/Kelurahan</th>
                <th rowspan="2">Nama Kapal/Nama Kelompok</th>
                <th rowspan="2">Struktur Kel. Penerima</th>
                <th rowspan="2">Program</th>
                <th rowspan="2">Kegiatan</th>
                <th rowspan="2">Sub-Kegiatan</th>
                <th rowspan="2">Nama Paket</th>
                {{-- <th rowspan="2">Jenis Barang</th>
                <th colspan="2">Jumlah Paket Yang diterima</th> --}}
                <th rowspan="2">SK Bupati</th>
                <th rowspan="2">Dokumen Proposal</th>
                <th colspan="3">BAST Penerima</th>
                <th colspan="3">Dokumen NPHD</th>
                {{-- <th colspan="8">Foto Foto</th> --}}
            </tr>
            <tr>
                {{-- <th>Jumlah</th>
                <th>Satuan</th> --}}
                <th>Nomer</th>
                <th>Tanggal</th>
                <th>Dokumen</th>
                <th>Nomer</th>
                <th>Tanggal</th>
                <th>Dokumen</th>
                {{-- <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th>
                <th>Foto</th> --}}
                {{-- <th>Opsi</th> --}}
            </tr>
        </thead>
        <tbody>

            @php
                $no = 1;
            @endphp
             @foreach ($data as $item)
             <tr>
                 <td>{{$no}}</td>
                 <td>'{{$item->nik}}</td>
                 <td>{{$item->kecamatans}}</td>
                 <td>{{$item->desas}}</td>
                 <td>{{$item->kelompok}} <br> {{$item->kapal}}</td>
                 <td>Ketua     : {{$item->ketua}} <br>
                     Sekertaris: {{$item->sekertaris}} <br>
                     Bendahara : {{$item->bendahara}} <br>
                     Anggota   : {{$item->anggota}}
                 </td>
                 <td>{{$item->program}}</td>
                 <td>{{$item->kegiatan}}</td>
                 <td>{{$item->sub_kegiatan}}</td>
                 <td>
                    @inject('paket','App\Models\Paket') {{-- inject class --}}
                    {{-- @inject('program','App\Models\Program') --}}
                    @php
                        $a = explode(',',$item->paket);
                        // dd($a)
                    @endphp
                    @foreach ($a as $val)
                        @php
                           $pak =  $paket->where('id',(int)$val)->first();
                            // dd($pak->paket);
                        @endphp

                        {{$pak->paket}} <br><br><br>
                    @endforeach

                 </td>
                 <td>{{$item->noSk.'<br>'.$item->tgl_sk}}</td>
                 <td>{{$item->proposal}}</td>
                 <td>{{$item->noBast}}</td>
                 <td>{{$item->tgl_bast}}</td>
                 <td>{{$item->dokBast}}</td>
                 <td>{{$item->noNphd}}</td>
                 <td>{{$item->tgl_nphd}}</td>
                 <td>{{$item->dokNphd}}</td>
                 {{-- @php
                     $tes = explode(';',$item->dokumentasi)
                 @endphp

                 @for ($i = 0; $i < count($tes); $i++)
                 <td>
                    <img src="{{asset('images/dokumentasi/'.$tes[$i])}}" alt="foto" srcset="">
                 </td>
                 @endfor --}}




                 @php
                //   die();
                     $no++
                 @endphp
                </tr>

             @endforeach

        </tbody>
    </table>
{{-- </body>
</html> --}}
