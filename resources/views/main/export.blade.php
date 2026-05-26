@push('style')
    <style>
        td {
  white-space: normal !important;
  word-wrap: break-word;
        }
        table {
        table-layout: fixed;
        }
 </style>
@endpush
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card-block table-border-style">
        <div class="table-responsive">
                    {{-- <table class="table table-sm table-bordered" id="tabel1">
                        <thead>
                            <tr>
                                <th rowspan="2">No</th>
                                <th rowspan="2">NIK</th>
                                <th rowspan="2">Kecamatan</th>
                                <th rowspan="2">Desa/Kelurahan</th>
                                <th rowspan="2">Nama Kapal/Nama Kelompok</th>
                                <th rowspan="2">Struktur Kel. Penerima</th>
                                <th rowspan="2">Program</th>
                                <th rowspan="2" style="width:30%">Kegiatan</th>
                                <th rowspan="2">Sub-Kegiatan</th>
                                <th rowspan="2">Nama Paket</th>
                                <th rowspan="2">Jenis dan Spesifikasi Barang</th>
                                <th colspan="2">Jumlah Paket Yang diterima</th>
                                <th rowspan="2">Dokumen Proposal</th>
                                <th colspan="3">BAST Penerima</th>
                                <th colspan="3">Dokumen NPHD</th>
                                <th colspan="8">Foto Foto</th>

                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <th>Satuan</th>

                                <th>Nomer</th>
                                <th>Tanggal</th>
                                <th>Dokumen</th>

                                <th>Nomer</th>
                                <th>Tanggal</th>
                                <th>Dokumen</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // $no = 1;
                            @endphp
                            @foreach ($data as $item)

                            <tr>
                                <td>{{$no}}</td>
                                <td>{{$item->nik}}</td>
                                <td>{{$item->kecamatan}}</td>
                                <td>{{$item->desa}}</td>
                                <td>{{$item->kelompok}} <br> {{$item->kapal}}</td>
                                <td>
                                   Ketua : {{$item->ketua}} <br>
                                   Sekertaris :  {{$item->ketua}}<br>
                                   Bendahara : {{$item->ketua}}<br>
                                   Anggotaa : {{$item->ketua}}
                                </td>
                                <td  width="20%">{{$item->program}}</td>
                                <td  width="20%">{{$item->kegiatan}}</td>
                                <td  width="20%">{{$item->sub_kegiatan}}</td>
                                <td>{{$item->paket}}</td>
                                <td>{{$item->komponen}} <br>
                                    {{$item->spek}}
                                </td>
                                <td>{{$item->jumlah}}</td>
                                <td>{{$item->satuan}}</td>
                                <td><a href="{{asset('assets/images/'.$item->proposal.'')}}"></a></td>
                                <td>{{$item->nik}}</td>
                                <td>{{$item->nik}}</td>
                                <td>{{$item->nik}}</td>
                                <td>{{$item->nik}}</td>
                                <td>{{$item->nik}}</td>
                            </tr>
                            @php
                                 $no++;
                            @endphp

                            @endforeach
                        </tbody>
                    </table> --}}
                    <table id="tabel1">
                        <thead>
                        <tr>
                            <th>Kelompok</th>
                            <th>program</th>
                            <th>Kegiatan</th>
                            <th>Sub Kegiatan</th>
                            <th>Anggaran</th>
                            <th>Tahun</th>
                            <th>Paket</th>
                            <th>Komponen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                        <tr>
                            <td style="max-width: 100px;">{{$item->kelompok}}</td>
                            <td style="max-width: 160px;">{{$item->program}}</td>
                            <td style="max-width: 160px;">{{$item->kegiatan}}</td>
                            <td style="max-width: 160px;">{{$item->sub_kegiatan}}</td>
                            <td>{{$item->anggaran}}</td>
                            <td>{{$item->tahun}}</td>
                            <td style="max-width: 160px;">{{$item->paket}}</td>
                            <td>
                                    @inject('paket','App\Models\Paket') {{-- inject before foreach --}}
                                    @foreach(explode(',', $item->komponen) as $info)
                                        @php
                                           $pak =  $paket->where('id','=',(int)$info)->first();
                                        @endphp
                                        {{$pak->komponen}} <br>
                                        {{$pak->spek}}
                                        <br>
                                    @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
            </div>
</x-app-layout>

@push('js')
<script src={{asset("dist/js/datatables.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
        // toastr.info('Form Input Arsip')
        $('#tabel1').DataTable()
        // isi()
    });

    // function isi() {   //datatable
    //     $("#tabel1").DataTable({
    //         processing: true,
    //         serverSide: t=            ajax: {
    //             url: "{{route('datapaket')}}",
    //         },
    //         'columnDefs': [
    //         {
    //             "targets": 2, // your case first column
    //             "className": "dt-body-left",
    //             // "width": "6%"
    //         },
    //         ],
    //         columns: [
    //             {
    //                 "data": null,
    //                 "sortable": false,
    //                 render: function (data, type, row, meta) {
    //                     return meta.row + meta.settings._iDisplayStart + 1;
    //                 } /// Auto Numbering
    //             },
    //             {
    //                 data: 'nama',
    //                 name: 'nama',
    //                 orderable: false
    //             },

    //             {
    //                 data: 'program',
    //                 name: 'program'
    //             },
    //             {
    //                 data: 'kegiatan',
    //                 name: 'kegiatan'
    //             },
    //             {
    //                 data: 'sub_kegiatan',
    //                 name: 'sub_kegiatan'
    //             },
    //             {
    //                 data: 'komponen',
    //                 name: 'komponen'
    //             },
    //             {
    //                 data: 'th_anggaran',
    //                 name: 'th_anggaran'
    //             },
    //             {
    //                 data: 'action',
    //                 name: 'action',
    //                 orderable: false
    //             }
    //         ]
    //     });
    // }

</script>
