@push('style')
<style>
    td {
        white-space: normal !important;
        word-wrap: break-word;
    }
        table {
        /* table-layout: fixed; */
    }
</style>
@endpush
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h5>Data Penerima Bantuan</h5>
            {{-- <span>lorem ipsum dolor sit amet, consectetur adipisicing elit</span> --}}
        </div>
        <div class="card-block">
            <!-- Row start -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tahun Anggaran</label>
                    <div class="col-sm-3">
                        <select name="filter_kelompok" class="form-control" id="filter_kelompok">
                            <option value="">Pilih Tahun Anggaran</option>
                            @for ($i = 2015; $i < 2075; $i++)
                                <option value="{{$i}}">{{$i}}</option>
                            @endfor
                        </select>
                     </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Pilih Bidang</label>
                    <div class="col-sm-3">
                        <select name="filterBidang" class="form-control" id="filterBidang">
                                <option value=""></option>
                                <option value="tangkap">Bidang Tangkap</option>
                                <option value="budi_daya">Bidang Budi Daya</option>
                                <option value="pengolahan">Bidang Pengolahan</option>
                        </select>
                     </div>
                    </div>
                </div>
            </div>
                <div class="col-lg-12">
                    <div class="sub-title"></div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs  tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#home1" role="tab">Data Penerima Kelompok</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#profile1" role="tab">Data Penerima Perorangan</a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content tabs card-block">
                        <div class="col-md-12">

                            {{-- <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Pilih Tahun Anggaran</label>
                                <div class="col-sm-6">
                                    <select name="filter_kelompok" class="form-control" id="filter_kelompok">
                                        <option value="">Pilih Tahun Anggaran</option>
                                        @for ($i = 2010; $i < 2050; $i++)
                                            <option value="{{$i}}">{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                            <div class="tab-pane active" id="home1" role="tabpanel">
                            {{-- isi Table --}}
                            <div class="col-md-6">
                                <form action="{{route('exportView')}}">
                                    <input type="text" hidden  name="id" id="id" class="form-control"  id="exampleFormControlInput1" placeholder="">
                                    <input type="text"  hidden name="cetak_bidangs_Kel" id="cetak_bidangs_Kel" class="form-control"  id="exampleFormControlInput1" placeholder="">
                                    <button type="submit" class="btn waves-effect btn-block waves-light hor-grd btn-grd-success"">Export Data Kelompok Ke Excel</button>
                                </form>
                            </div>

                            {{-- <a href="{{route('exportView')}}" class="btn waves-effect btn-block waves-light hor-grd btn-grd-info"><i class="ti-save"></i>Export Excel</a> --}}
                            <br>
                                <div class="table-responsive">
                                    <small>
                                        <table class="table table-sm table-bordered"  id="tabel1">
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
                                                    <th rowspan="2">Dokumen Proposal</th>
                                                    <th rowspan="2">SK-Bupati</th>
                                                    <th colspan="3">BAST Penerima</th>
                                                    <th colspan="3">Dokumen NPHD</th>
                                                    <th rowspan="2">Dokumentasi</th>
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
                                                    <th>Opsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </small>
                                </div>
                            {{-- Akhir --}}
                            </div>
                        <div class="tab-pane" id="profile1" role="tabpanel">
                            <div class="col-md-6">
                                <form action="{{route('exportPerorangan')}}">
                                    <input type="text" hidden  name="ids" id="ids" class="form-control"  id="exampleFormControlInput1" placeholder="">
                                    <input type="text" hidden  name="cetak_bidangs_solo" id="cetak_bidangs_solo" class="form-control"  id="exampleFormControlInput1" placeholder="">
                                    <button type="submit" class="btn waves-effect btn-block waves-light hor-grd btn-grd-info">Export Data Perorangan Ke Excel</button>
                                </form>
                            </div>

                            {{-- <a href="{{route('exportPerorangan')}}" class="btn waves-effect btn-block waves-light hor-grd btn-grd-success"><i class="ti-save"></i>Export Excel</a> --}}
                            <br>
                            <div class="table-responsive">
                                <small>
                                        <table class="table table-sm table-bordered"  id="tabel">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2">No</th>
                                                    <th rowspan="2">NIK</th>
                                                    <th rowspan="2">Kecamatan</th>
                                                    <th rowspan="2">Desa / <br>Kelurahan</th>
                                                    <th rowspan="2">Nama Penerima</th>
                                                    {{-- <th rowspan="2">Struktur Kel. Penerima</th> --}}
                                                    <th rowspan="2">Program</th>
                                                    <th rowspan="2">Kegiatan</th>
                                                    <th rowspan="2">Sub-Kegiatan</th>
                                                    <th rowspan="2">Nama Paket</th>
                                                    {{-- <th rowspan="2">Jenis Barang</th>
                                                    <th colspan="2">Jumlah Paket Yang diterima</th> --}}
                                                    <th rowspan="2">Dokumen Proposal</th>
                                                    <th rowspan="2">SK Bupati</th>
                                                    <th colspan="3">BAST Penerima</th>
                                                    <th colspan="3">Dokumen NPHD</th>
                                                    <th rowspan="2">Dokumentasi</th>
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
                                                    <th>Opsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </small>
                                </div>
                            {{-- Akhir --}}
                        </div>
                    </div>
                </div>
            </div>
            <!-- Row end -->
    </div>




</x-app-layout>
<button type="button"  class="btn btn-primary" id="btn-detail" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target=".modaldetail">Edit</button>
{{-- Modal kelompok--}}
<div class="modal fade bd-example-modal-lg modaldetail" tabindex="-1" role="dialog" id="modaldetail" aria-labelledby="myLargeModalLabel" aria-hidden="true">
      <div class="modal-content">
          <div class="card">
              <div class="card-header">
                  <h5>Detail</h5>
                  <div id="spek">

                  </div>
                  <div class="row">
                    <div class="col-md-4">
                       <form action="{{route('cetakSpekKelompok')}}">
                           <input hidden type="text" id="idPakKel" name="idPakKel">
                           <button class="btn btn-sm btn-block btn-info" type="submit">Cetak Spek</button>
                       </form>
                   </div>
                   <div class="col-md-4">
                    <form action="{{route('pdfSolo')}}" method="POST" target="_blank">
                        <input type="text" hidden id="idProfil" name="idProfil">
                       @csrf
                     <button class="btn btn-block btn-sm btn-success">Cetak Rincian Bantuan</button></form>
                    </div>
                   <div class="col-md-4">
                        <a href="{{route('datapenerima')}}" class="btn  btn-block btn-sm btn-secondary">Kembali</a>
                   </div>

                 </div>
                  {{-- <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Close</button> --}}
              </div>
          </div>
      </div>
    </div>
  </div>

  {{-- Perorangan --}}
  <button type="button"  class="btn btn-primary" id="btn-detail-perorangan" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target=".modaldetailperorangan">Edit</button>
{{-- Modal detail solo --}}
<div class="modal fade bd-example-modal-lg modaldetailperorangan" tabindex="-1" role="dialog" id="modaldetail" aria-labelledby="myLargeModalLabel" aria-hidden="true">
      <div class="modal-content">
          <div class="card">
              <div class="card-header">
                  <h5>Detail Perorangan</h5>
                  <div id="speks">

                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <form action="{{route('cetakSpekSolo')}}">
                            <input hidden type="text" id="idPakSolo" name="idPakSolo">
                           <button class="btn btn-sm btn-secondary" type="submit">Cetak</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                         <a href="{{route('datapenerima')}}" class="btn btn-sm btn-secondary">Kembali</a>
                    </div>

                  </div>


                  {{-- <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Close</button> --}}
              </div>
          </div>
      </div>
    </div>
  </div>
  {{--  --}}

  <button type="button"  class="btn btn-primary" id="btn-dokumentasi" data-toggle="modal" data-target=".modaldokumentasi">Edit</button>
{{-- Modal --}}
<div class="modal fade bd-example-modal-lg modaldokumentasi" tabindex="-1" role="dialog" id="modaldokumentasi" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="card">
              <div class="card-header">
                  <h5>Dokukentasi Kelompok</h5>
              </div>
              <div id="dokk">

              </div>

          </div>
      </div>
    </div>
  </div>

  {{-- Dokumentasi Solo --}}
  <button type="button"  class="btn btn-primary" id="btn-dokumentasisolo" data-toggle="modal" data-target=".modaldoksolo">Edit</button>
{{-- Modal --}}
<div class="modal fade bd-example-modal-lg modaldoksolo" tabindex="-1" role="dialog" id="modaldokumentasi" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="card">
              <div class="card-header">
                  <h5>Dokumentasi Solo</h5>
              </div>
              <div id="dokksolo">

              </div>

          </div>
      </div>
    </div>
  </div>
  {{--  --}}
@push('js')
<script src={{asset("dist/js/datatables.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
      loadKelompok()
      loadPerorangan()

    });

    $(document).on('click', '.detail', function () {
        $('#btn-detail').click()
        let id = $(this).attr('id');
        $.ajax({
        url : "{{route('detailspek')}}" ,
        type: 'post',
        data: {
                '_token' : '{{csrf_token()}}',
                  id  :   id,
            },success: function (res) {
                // let jumlah = res.data.length()
                console.log(res);
                $('#idPakKel').val(res.datas.id)
                $('#idProfil').val(res.datas.idKetua)
                $('#spek').append( '<h4>' +res.datas.program+ '</h4>' )
                $('#spek').append( '<h6>' +res.datas.kegiatan+ '</h6>' )
                $('#spek').append( '<h6>' +res.datas.anggaran+'-' +res.datas.tahun+'</h6>' )
                        for (let a = 0; a < res.data.length; a++) {
                            // console.log();
                            $('#spek').append( '<table class="table table-sm table-bordered"><thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Spek</th></tr><tbody id="tes">')
                                // console.log(res.data[i]);</tbody></thead></table>

                            for (let i = 0; i < res.data[a].length; i++) {
                                $('#tes').append('<tr>') // console.log(res.data[a][i]);
                                    // console.log(res.data[a]);
                                for (let s = 0; s <= res.data[a].length; s++) {
                                    // console.log(res.data[a][i][s]);
                                    $('#tes').append('<td>'+res.data[a][i][s].replace(' ; ','</br>')+'</td>')
                                }
                                $('#tes').append('</tr>')

                            }
                            $('#spek').append('</tbody></table>')
                            // console.log(res.data[0])
                        // console.log(res.data);
                        }
            },error: function (xhr) {

            }
        })
    })
    $(document).on('click', '.detailsolo', function () {
        $('#btn-detail').click()
        let id = $(this).attr('id');
        $.ajax({
        url : "{{route('detailspeksolo')}}" ,
        type: 'post',
        data: {
                '_token' : '{{csrf_token()}}',
                  id  :   id,
            },success: function (res) {
                // let jumlah = res.data.length()
                // console.log(res.data.length);
                $('#idPakKel').val(res.datas.id)
                $('#idProfil').val(res.datas.idBiodata)

                $('#spek').append( '<h4>' +res.datas.program+ '</h4>' )
                $('#spek').append( '<h6>' +res.datas.kegiatan+ '</h6>' )
                $('#spek').append( '<h6>' +res.datas.anggaran+'-' +res.datas.tahun+'</h6>' )
                        for (let a = 0; a < res.data.length; a++) {
                            // console.log();
                            $('#spek').append( '<table class="table table-sm table-bordered"><thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Spek</th></tr><tbody id="tes">')
                                // console.log(res.data[i]);</tbody></thead></table>

                            for (let i = 0; i < res.data[a].length; i++) {
                                $('#tes').append('<tr>') // console.log(res.data[a][i]);
                                    console.log(res.data[a]);
                                for (let s = 0; s <= res.data[a].length; s++) {
                                    // console.log(res.data[a][i][s]);
                                    $('#tes').append('<td>'+res.data[a][i][s].replace(' ; ','</br>')+'</td>')
                                }
                                $('#tes').append('</tr>')

                            }
                            $('#spek').append('</tbody></table>')
                            // console.log(res.data[0])
                        // console.log(res.data);
                        }
            },error: function (xhr) {

            }
        })
    })
</script>
{{-- Perorangan --}}
<script>
    $(document).on('click', '.detail-solo', function () {
        $('#btn-detail-perorangan').click()
        let id = $(this).attr('id');
        $.ajax({
        url : "{{route('detailspeksolo')}}" ,
        type: 'post',
        data: {
                '_token' : '{{csrf_token()}}',
                  id  :   id,
            },success: function (res) {
                $('#idPakSolo').val(res.datas.id)
                $('#idProfil').val(res.datas.idBiodata)
                // let jumlah = res.data.length()
                // console.log(res.data.length);
                $('#speks').append( '<h4>' +res.datas.program+ '</h4>' )
                $('#speks').append( '<h6>' +res.datas.kegiatan+ '</h6>' )
                $('#speks').append( '<h6>' +res.datas.anggaran+'-'+res.datas.tahun+'</h6>' )

                        for (let a = 0; a < res.data.length; a++) {
                            // console.log();

                            $('#speks').append( '<table class="table table-sm table-bordered"><thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Spek</th></tr><tbody id="tess">')
                                // console.log(res.data[i]);</tbody></thead></table>

                            for (let i = 0; i < res.data[a].length; i++) {
                                $('#tess').append('<tr>') // console.log(res.data[a][i]);
                                    console.log(res.data[a]);
                                for (let s = 0; s <= res.data[a].length; s++) {
                                    // console.log(res.data[a][i][s]);
                                    $('#tess').append('<td>'+res.data[a][i][s].replace(' ; ','</br>')+'</td>')
                                }
                                $('#tess').append('</tr>')

                            }
                            $('#speks').append('</tbody></table>')
                            // console.log(res.data[0])
                        // console.log(res.data);
                        }
            },error: function (xhr) {

            }
        })
    })

</script>
<script>
    $('#filter_kelompok').change(function(){
        console.log($(this).val());

            let ta = $('#filter_kelompok').val()
            let bidang = $('#filterBidang').val()
            $('#tabel1').DataTable().destroy()
            loadKelompok(ta,bidang)
            // cetak
            $('#id').val(ta)
            $('#cetak_bidangs_solo').val(bidang)
            $('#cetak_bidangs_Kel').val(bidang)
            $('#ids').val(ta)
            $('#tabel').DataTable().destroy()
            loadPerorangan(ta,bidang)

    })

    $('#filterBidang').change(function(){
    // console.log($(this).val());
            let ta = $('#filter_kelompok').val()
            let bidang = $('#filterBidang').val()
            $('#tabel1').DataTable().destroy()
            loadKelompok(ta,bidang)
            $('#id').val(ta)
            $('#ids').val(ta)
            $('#cetak_bidangs_solo').val(bidang)
            $('#cetak_bidangs_Kel').val(bidang)
            $('#tabel').DataTable().destroy()
            loadPerorangan(ta,bidang)
    })

</script>

<script>
    function loadPerorangan(ta,bidang) {   //datatable
        $("#tabel").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('filterPerorangan')}}",
                data: {
                    ta : ta,
                    bidang: bidang,
                    _token: "{{csrf_token()}}"
                },
                type: 'POST'
            },
            columnDefs: [
                { "width": "3%", "targets": 12},
                { "width": "3%", "targets": 15 }
             ],
            columns: [
                {
                    "data": null,
                    "sortable": false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    } /// Auto Numbering
                },
                { data: 'nik', name: 'nik', orderable: false},
                {data: 'kecamatans', name: 'kecamatans'},
                {data: 'alamats', name: 'alamats'}, //alamat + desa
                {data: 'nama', name: 'nama'},
                {data: 'program', name: 'program'},
                {data: 'kegiatan',name: 'kegiatan'},
                {data: 'sub_kegiatan',name: 'sub_kegiatan'},
                {data: 'pakets',name: 'pakets'},
                // {data: 'komponen',name: 'komponen'},
                // {data: 'jumlah',name: 'jumlah'},
                // {data: 'satuan',name: 'satuan'},
                {data: 'proposals',name: 'proposals '},
                // BAST/NPHD
                 {data: 'surat_keputusan',name: 'surat_keputusan'},
                {data: 'noBast',name: 'noBast'},
                {data: 'tgl_bast',name: 'tgl_bast'},
                {data: 'dokBasts',name: 'dokBasts'},
                {data: 'noNphd',name: 'noNphd'},
                {data: 'tgl_nphd',name: 'tgl_nphd'},
                {data: 'dokNphds',name: 'dokNphds'},
                {data: 'dokumentasis',name: 'dokumentasis'},
                {data: 'action',name: 'action', orderable: false}
            ]
        });
    }

    function loadKelompok(ta,bidang) {   //datatable
        $("#tabel1").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('filterKelompok')}}",
                data: {
                    ta : ta,
                    bidang: bidang,
                    _token: "{{csrf_token()}}"
                },
                type: 'POST'
            },
            columnDefs: [
                // { "width": "1%", "targets": 0 },
                // { "width": "90%", "targets": 9 }
             ],
            columns: [
                {
                    "data": null,
                    "sortable": false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    } /// Auto Numbering
                },
                { data: 'nik', name: 'nik', orderable: false},

                {data: 'kecamatans', name: 'kecamatans'},
                {data: 'alamats', name: 'alamats'},
                {data: 'kapal', name: 'sub_kegiatan'},
                {data: 'struktur', name: 'struktur'},
                {data: 'program', name: 'program'},
                {data: 'kegiatan',name: 'kegiatan'},
                {data: 'sub_kegiatan',name: 'sub_kegiatan'},
                {data: 'pakets',name: 'pakets'},
                // {data: 'komponen',name: 'komponen'},
                // {data: 'jumlah',name: 'jumlah'},
                // {data: 'satuan',name: 'satuan'},
                {data: 'proposals',name: 'proposals '},
                // BAST/NPHD
                {data: 'surat_keputusan',name: 'surat_keputusan'},
                {data: 'noBast',name: 'noBast'},
                {data: 'tgl_bast',name: 'tgl_bast'},
                {data: 'dokBasts',name: 'dokBasts'},
                {data: 'noNphd',name: 'noNphd'},
                {data: 'tgl_nphd',name: 'tgl_nphd'},
                {data: 'dokNphds',name: 'dokNphds'},
                {data: 'dokumentasis',name: 'dokumentasis'},
                {data: 'action',name: 'action', orderable: false}
            ]
        });
    }
</script>
<script>
    $(document).on('click', '.delete', function () {
            Swal.fire({
                title: 'Yakin Akan Menghapus ?',
                text: "Data akan hilang selamanya !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus !'
                }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                    url: "{{route('delete_kelompok')}}",
                    type: 'post',
                    data: {
                        id: $(this).attr('id'),
                        _token: "{{csrf_token()}}"
                    },
                        success: function (res, status) {
                            if (status = '200') {
                                setTimeout(() => {
                                    Swal.fire({
                                        position: 'top-end',
                                        type: 'success',
                                        title: res.text,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then((res) => {
                                        $('#tabel1').DataTable().ajax.reload()

                                    })
                                });
                            }
                        },
                        error : function (xhr) {
                            console.log(xhr);
                            Swal.fire({
                            type: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.text,
                            })
                        }
                    })
                }
            })
        })
        $(document).on('click', '.deletesolo', function () {
            Swal.fire({
                title: 'Yakin Akan Menghapus ?',
                text: "Data akan hilang selamanya !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus !'
                }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                    url: "{{route('delete_solo')}}",
                    type: 'post',
                    data: {
                        id: $(this).attr('id'),
                        _token: "{{csrf_token()}}"
                    },
                        success: function (res, status) {
                            if (status = '200') {
                                setTimeout(() => {
                                    Swal.fire({
                                        position: 'top-end',
                                        type: 'success',
                                        title: res.text,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then((res) => {
                                        $('#tabel1').DataTable().ajax.reload()

                                    })
                                });
                            }
                        },
                        error : function (xhr) {
                            console.log(xhr);
                            Swal.fire({
                            type: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.text,
                            })
                        }
                    })
                }
            })
        })
</script>
