<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table style="width: 100%" >
        <tr >
            <td style="text-align: center; vertical-align: middle">
              <img src="{{ public_path("/images/".$data->foto) }}" alt="" class="image img-thumbnail" height="100px" width="100px">
            </td>
        </tr>
    </table>


    {{-- <img src="{{url('/images/')}}"{{$data->foto}} style="width:30%" alt=""> --}}
    <div class="col-md-12">
        <table style="width: 100%" >
            <tr >
                <td style="text-align: center; vertical-align: middle">
                  <h3>  Profil Nelayan </h3>
                </td>
            </tr>
        </table>    <hr>
    </div>


    <br>
    <table style="width:100%">
        <tr>
            <td width="40%">Nama Lengkap</td>
            <td width="5%">:</td>
            <td>{{$data->nama}}</td>
        </tr>
        <tr>
            <td>Nomer NIK</td>
            <td>:</td>
            <td>{{$data->nik}}</td>
        </tr>
        <tr>
            <td>Nomer Kusuka</td>
            <td>:</td>
            <td>{{$data->kusuka}}</td>
        </tr>
        <tr>
            <td>Tempat/Tanggal Lahir</td>
            <td>:</td>
            <td>{{$data->tempat_lahir}}/

                @php
                $tanggal = [];
                // dd(explode('-',$data->tanggal_lahir));
                  $arr =   explode('-',$data->tanggal_lahir);
                  for ($i= count($arr) - 1; $i >= 0 ; $i--) {
                        array_push($tanggal,$arr[$i]);
                  }
                  echo implode('-',$tanggal)
                @endphp
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{$data->alamat}}</td>
        </tr>
        <tr>
            <td>Kecamatan</td>
            <td>:</td>
            <td>{{$data->kecamatans}}</td>
        </tr>
        <tr>
            <td>Keluarahan</td>
            <td>:</td>
            <td>{{$data->desas}}</td>
        </tr>
        <tr>
            <td>Nomer HP</td>
            <td>:</td>
            <td>{{$data->hp}}</td>
        </tr>

    </table>
<hr>
{{-- Data Kelompok --}}
@if ($kelompoks != null)
@inject('bio','App\Models\Biodata')
    @php
        $dt_ketua =  $bio->where('id',$kelompoks->ketua)->first();
        $dt_sekertaris =  $bio->where('id',$kelompoks->sekertaris)->first();
        $dt_bendahara =  $bio->where('id',$kelompoks->bendahara)->first();

    @endphp
    <br>
    <table>
        <tr>
            <td>Nama Kelompok</td>
            <td>:</td>
            <td >{{$kelompoks->kelompok}}</td>
            {{-- <td style="30%"></td> --}}
        </tr>
        <tr>
            <td>Nama Kapal</td>
            <td>:</td>
            <td> {{$kelompoks->kapal}}</td>
        </tr>
        <tr>
            <td>Nama Ketua</td>
            <td>:</td>
            <td > {{$dt_ketua->nama}} - Nik :  {{$dt_ketua->nik}}</td>
        </tr>
        <tr>
            {{-- <td style="30%"></td> --}}
            <td>Nama Skertaris</td>
            <td>:</td>
            <td > {{$dt_sekertaris->nama}} - Nik :  {{$dt_sekertaris->nik}}</td>
        </tr>
        <tr>
            <td>Nama Bendahara</td>
            <td>:</td>
            <td > {{$dt_bendahara->nama}} - Nik :  {{$dt_bendahara->nik}}  </td>
        </tr>
        <tr>
            {{-- <td style="30%"></td> --}}
            <td>Nama Anggota</td>
            <td>:</td>
            <td>



               @for ($i = 0; $i < count($exAnggota = explode(',',$kelompoks->anggota)); $i++)
                   @php    $dt_ben =  $bio->where('id',$exAnggota[$i])->first();  @endphp
                    {{$dt_ben['nama']}}- Nik :  {{$dt_ben['nik']}} <br>
               @endfor


            </td>
        </tr>

    </table>
@endif
{{-- Daftar Bantuan Kelompok --}}
@if ($bantuan != null)
<br>
<h3 style="text-align: center">Bantuan Kelompok</h3>
@inject('paket','App\Models\Paket') {{-- inject class --}}
@inject('program','App\Models\Program')
<br>
    @foreach ($bantuan as $item)
    <table style="border: solid 1px black;" width="100%">
        <tr>
            <td>No SK Bupati</td>
            <td>:</td>
            <td >{{$item->noSk}}</td>
            <td style="30%"></td>
            <td>Tanggal SK Bupati</td>
            <td>:</td>
            <td>
                @php
                $tanggal = [];
                // dd(explode('-',$data->tanggal_lahir));
                  $arr =   explode('-',$item->tgl_sk);
                  for ($i= count($arr) - 1; $i >= 0 ; $i--) {
                        array_push($tanggal,$arr[$i]);
                  }
                  echo implode('-',$tanggal)
                @endphp

            </td>
        </tr>
        <tr>
                <td>No BAST</td>
                <td>:</td>
                <td >{{$item->noBast}}</td>
                <td style="30%"></td>
                <td>Tanggal BAST</td>
                <td>:</td>
                <td>
                    @php
                    $tanggal = [];
                    // dd(explode('-',$data->tanggal_lahir));
                      $arr =   explode('-',$item->tgl_bast);
                      for ($i= count($arr) - 1; $i >= 0 ; $i--) {
                            array_push($tanggal,$arr[$i]);
                      }
                      echo implode('-',$tanggal)
                    @endphp

                </td>
            </tr>
            <tr>
                <td>No NPHD</td>
                <td>:</td>
                <td >{{$item->noNphd}}</td>
                <td style="30%"></td>
                <td>Tanggal NPHD</td>
                <td>:</td>
                <td> @php
                    $tanggal = [];
                    // dd(explode('-',$data->tanggal_lahir));
                      $arr =   explode('-',$item->tgl_nphd);
                      for ($i= count($arr) - 1; $i >= 0 ; $i--) {
                            array_push($tanggal,$arr[$i]);
                      }
                      echo implode('-',$tanggal)
                    @endphp
            </td>
            </tr>
     </table>

     <br><br>
        @for ($i = 0; $i < count($pecah = explode(',',$item->paket)); $i++)

                @php $programs = $program->where('id',(int)$pecah[$i])->first() @endphp
                  <b> Program : {{$programs['program']}} <br>
                    Kegiatan : {{$programs['kegiatan']}} <br>
                    Sub Kegiatan : {{$programs['sub_kegiatan']}}<br>
                    Tahun Anggaran : {{$programs->anggaran}} - {{$programs->tahun}}
                </b>
                <hr>
                {{-- pecah program->paket --}}

                @for ($a = 0; $a < count($pecahs = explode(',',$programs->paket)); $a++)
                    @php
                        $pakets = $paket->where('id',(int)$pecahs[$a])->first();
                        // dd($pecahs);
                    @endphp

                       <b>  Nama Paket :  {{$pakets['paket']}} <br></b>
                       {{-- Komponen --}} <br><br> <br><br>
                       @php $kom = json_decode($pakets['gabung']) @endphp
                       <table style="border: solid 1px black;" width="100%">
                           <thead>
                               <tr style="border: solid 1px black;">
                                   <th>Barang</th>
                                   <th>Jumlah</th>
                                   <th>Satuan</th>
                                   <th>Spek</th>
                               </tr>
                           </thead>
                           <tbody>
                               @for ($x = 0; $x < count($kom); $x++)
                                   <tr style="border: solid 1px black;">
                                       @for ($y = 0; $y < count($kom[$x]); $y++)
                                       @php
                                           $tes = explode('<br>',$kom[$x][$y]);
                                           //  echo '<td>' str_replace($kom[$i][$j]) '</td>'
                                       @endphp
                                               <td>
                                                   @foreach ($tes as $set)
                                                       {{$set}} <br>
                                                   @endforeach
                                               </td>
                                       @endfor
                                   </tr>
                               @endfor
                           </tbody>
                       </table>
                       <hr>
                       {{-- Akhir Komponen --}}
                @endfor
        @endfor
    @endforeach
@endif

{{-- Daftar Bantuan Perorangan --}}
@if ($bantuanSolo != null)
<h3 style="text-align: center">Bantuan Perorangan</h3>
@inject('paket','App\Models\Paket') {{-- inject class --}}
@inject('program','App\Models\Program')

    @foreach ($bantuanSolo as $item)
    <table style="border: solid 1px black;" width="100%">
        <tr>
            <td>No SK Bupati</td>
            <td>:</td>
            <td >{{$item->noSk}}</td>
            <td style="30%"></td>
            <td>Tanggal SK Bupati</td>
            <td>:</td>
            <td>{{$item->tgl_sk}}</td>
        </tr>
            <tr>
                <td>No BAST</td>
                <td>:</td>
                <td >{{$item->noBast}}</td>
                <td style="30%"></td>
                <td>Tanggal BAST</td>
                <td>:</td>
                <td>{{$item->tgl_bast}}</td>
            </tr>
            <tr>
                <td>No NPHD</td>
                <td>:</td>
                <td >{{$item->noNphd}}</td>
                <td style="30%"></td>
                <td>Tanggal NPHD</td>
                <td>:</td>
                <td>{{$item->tgl_nphd}}</td>
            </tr>
     </table>

        @for ($i = 0; $i < count($pecah = explode(',',$item->paket)); $i++)

                @php $programs = $program->where('id',(int)$pecah[$i])->first() @endphp
                  <b> Program : {{$programs['program']}} <br>
                    Kegiatan : {{$programs['kegiatan']}} <br>
                    Sub Kegiatan : {{$programs['sub_kegiatan']}}<br>
                    Tahun Anggaran : {{$programs->anggaran}} - {{$programs->tahun}}
                </b>
                <hr>
                {{-- pecah program->paket --}}

                @for ($a = 0; $a < count($pecahs = explode(',',$programs->paket)); $a++)
                    @php
                        $pakets = $paket->where('id',(int)$pecahs[$a])->first();
                        // dd($pecahs);
                    @endphp
                       <b>  Nama Paket :  {{$pakets['paket']}} <br></b>
                       {{-- Komponen --}}
                       @php $kom = json_decode($pakets['gabung']) @endphp
                       <table style="border: solid 1px black;" width="100%">
                           <thead>
                               <tr style="border: solid 1px black;">
                                   <th>Barang</th>
                                   <th>Jumlah</th>
                                   <th>Satuan</th>
                                   <th>Spek</th>
                               </tr>
                           </thead>
                           <tbody>
                               @for ($x = 0; $x < count($kom); $x++)
                                   <tr style="border: solid 1px black;">
                                       @for ($y = 0; $y < count($kom[$x]); $y++)
                                       @php
                                           $tes = explode('<br>',$kom[$x][$y]);
                                           //  echo '<td>' str_replace($kom[$i][$j]) '</td>'
                                       @endphp
                                               <td>
                                                   @foreach ($tes as $set)
                                                       {{$set}} <br>
                                                   @endforeach
                                               </td>
                                       @endfor
                                   </tr>
                               @endfor
                           </tbody>
                       </table>
                       <hr>
                       {{-- Akhir Komponen --}}
                @endfor
        @endfor
    @endforeach
@endif

<script type="text/php">
    if (isset($pdf)) {
       $font = $fontMetrics->getFont("Arial", "bold");
       $pdf->page_text(520, 800, "HYNEN {PAGE_NUM}/{PAGE_COUNT}", $font, 7, array(0, 0, 0));
    }
</script>
</body></html>
