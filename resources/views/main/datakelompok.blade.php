@push('js')
<style>
     /* li {
     display: table-cell;
     width: 50%;
     } */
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
            <h5>Data Kelompok</h5>
        </div>


        <div class="card-block table-border-style">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{route('kelompok')}}" class="btn btn-sm btn-warning">Input Data</a>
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

            <div class="table-responsive">
                <table class="table table-striped table-sm  text-center" style="width:100%" id="tabel1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Struktur</th>
                            <th>Alamat</th>
                            <th>No. HP</th>
                            <th>Kapal</th>
                            <th>Opsi</th>
                            {{-- <th>Foto KTP</th> --}}
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
{{-- tombol modal --}}
<button type="button"  hidden class="btn btn-primary" id="btn-detail" data-toggle="modal" data-target="#modaldetail">Detail</button>
<button type="button" hidden  class="btn btn-primary" id="btn-edit" data-toggle="modal" data-target="#modaledit">Edit</button>
{{-- Modal --}}
    <div class="modal fade bd-example-modal-lg modaldetail" tabindex="-1" role="dialog" id="modaldetail" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            {{-- Tab --}}
            <div class="card">
                <div class="card-header">
                    <h5>Detail </h5>
                </div>
                <div class="card-block tab-icon">
                <!-- <h6 class="sub-title">Tab With Icon</h6> -->
                    {{-- <div class="sub-title">Tab With Icon</div> --}}
                <!-- Nav tabs -->
                        <ul class="nav nav-tabs md-tabs " role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#home7" role="tab"><i class="icofont icofont-home"></i>Kelompok</a>
                                <div class="slide"></div>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#profile7" role="tab"><i class="icofont icofont-ui-user "></i>Bantuan Yang Diterima</a>
                                <div class="slide"></div>
                            </li> --}}
                        </ul>
                <!-- Tab panes -->
                        <div class="tab-content card-block">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                {{-- <div class="table-responsive"> --}}
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Nama Kelompok</td>
                                            <td><label for="" id="namadetail"></label></td>
                                            <td colspan="2" rowspan="3">
                                                <a href=""><img src="" width="100%"  id="fotoKtp" alt=""></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ketua</td>
                                            <td><label for="" id="ketuadetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>
                                        <tr>
                                            <td>Sekertaris</td>
                                            <td><label for="" id="sekertarisdetail"></label></td>
                                        </tr>
                                        <tr>
                                            <td>Bendahara</td>
                                            <td colspan="3"><label for="" id="bendaharadetail"></label></td>
                                        </tr>
                                        <tr>
                                            <td>Anggota</td>
                                            <td><label for="" id="anggotadetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>

                                        <tr>
                                            <td>Alamat</td>
                                            <td><label for="" id="alamatdetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>
                                        <tr>
                                            <td>No Handphone</td>
                                            <td><label for="" id="hpdetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>
                                        <tr>
                                            <td>No Kusuka</td>
                                            <td><label for="" id="kusukadetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>
                                        <tr>
                                            <td>Nama Kapal</td>
                                            <td><label for="" id="kapaldetail"></label></td>
                                            {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                        </tr>

                                    </table>
                                </div>
                                <form action="{{route('editKelompok')}}" method="post">
                                    @csrf
                                    <input hidden type="text" id="idKelompok" name="idKelompok">
                                    <button class="btn btn-success float-right">Edit Data</button>
                                </form>
                                {{-- <a href="{{route('editKelompok',.)}}" target="_blank" rel="noopener noreferrer"></a> --}}

                        </div>
                </div>
            </div>
            {{--  --}}
        </div>
        </div>
    </div>

{{-- End Modal --}}
{{-- modal Edit --}}
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" id="modaledit" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="card">
              <div class="card-header">
                  <h5>Form edit data</h5>

              </div>
                <div class="card-block tab-icon">
                    <form action="" name="formTambah" class="dropzone" id="formTambah" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nama Kelompok</label>
                            <input type="text" name="kelompok" id="kelompok" required class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                        <hr>
                        <h4>Struktur Kelompok</h4>
                        {{-- Ketua --}}
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Ketua</label>
                                <div class="mb-12">
                                    <select name="ketua" class="js-example-basic-single" style="width:100%" id="ketua">
                                        {{-- <option value="" selected="selected"></option>
                                        @foreach ($identitas as $item)
                                            <option value="{{$item->id}}">{{'NIK : '.$item->nik}} | Nama : {{$item->nama}}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                        </div>
                        {{-- Sekretaris --}}
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Sekertaris</label>
                                <div class="mb-12">
                                    <select name="sekertaris" class="js-example-basic-single" style="width:100%" id="sekertaris">
                                        <option value=""></option>

                                    </select>
                                </div>
                        </div>
                        {{--  --}}
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Bendahara</label>
                                <div class="mb-12">
                                    <select name="bendahara" class="js-example-basic-single" required style="width:100%" id="bendahara">
                                        <option value=""></option>

                                    </select>
                                </div>
                        </div>
                        {{--  --}}
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Anggota</label>
                                <div class="mb-12">
                                    <select name="anggota[]" class="js-example-basic-multiple" required style="width:100%" id="anggota" multiple="multiple">
                                        <option value=""></option>

                                    </select>
                                </div>
                        </div>
                        <hr>
                        {{--  --}}
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Tempat/Tanggal Lahir Ketua</label>
                            <div class="input-group mb-3">
                                <input type="text" readonly name="tempat_lahir" readonly id="tempat_lahir" class="form-control" placeholder="" aria-label="">
                                <span class="input-group-text">-</span>
                                <input type="text" readonly name="tanggal_lahir" readonly id="tanggal_lahir" class="form-control" placeholder="" aria-label="">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Alamat</label>
                            <input type="text" readonly name="alamat" id="alamat" class="form-control" placeholder="" aria-label="">
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nomer Handphone</label>
                            <input type="text" readonly maxlength="12" name="hp" id="hp" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nomer Kusuka</label>
                            <input type="text" readonly maxlength="12" name="kusuka" id="kusuka" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Nama Kapal</label>
                            <input type="text" name="kapal" id="kapal" required class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>


                        <div>
                            {{-- <input type="file" name="file" /> --}}
                            <label for="description" >Proposal</label>
                            <div class="dz-default dz-message dz-dropzoneDragArea" id="dropzoneDragArea" >
                                <span>upload</span>
                            </div>
                            <div class="previews">
                            </div>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-info" type="submit" id="simpan" >Simpan</button>
                        </div>
                    </form>
               </div>

          </div>
      </div>
    </div>
  </div>
{{-- Akhisr Modal --}}

@push('js')
<script src={{asset("dist/js/datatables.min.js")}}></script>
<script src={{asset('assets/assets/js/sweetalert2.all.min.js')}}></script>
<script src={{asset("dist/js/select2.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
        $('.js-example-basic-single').select2({
            tags: true,
            multiple: true,
            tokenSeparators: [',', ' '],
            minimumInputLength: 2,
            minimumResultsForSearch: 10,
            ajax: {
                url: "{{route('getIdent')}}",
                dataType: "json",
                type: "GET",
                data: function (params) {

                    var queryParameters = {
                        term: params.term
                    }
                    return queryParameters;
                },
                processResults: function (data) {
                    return {
                        results: $.map(data.identitas, function (item) {
                            console.log(data.identitas);
                            return {
                                text: item.nama,
                                id: item.id
                            }
                        })
                    };
                }
            }
        });
        $('.js-example-basic-multiple').select2();
        isi()
        // getIdent()
    });
    $('#filterBidang').change(function(){
        // console.log($(this).val());
             let bidang = $(this).val()
            $('#tabel1').DataTable().destroy()
            isi(bidang)
        })

    function isi(bidang) {   //datatable
        $("#tabel1").DataTable({
            processing: true,
            dom: 'Bfrtip',
            serverSide: true,
            buttons: [
                'copy', 'excel', 'pdf'
            ],
            ajax: {
                url: "{{route('datakelompok')}}",
                data:{
                    bidang:bidang
                }
            },
            'columnDefs': [
            {
                "targets": 2, // your case first column
                "className": "dt-body-left",
                // "width": "6%"
            },
            ],
            columns: [
                {
                    "data": null,
                    "sortable": false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    } /// Auto Numbering
                },
                {
                    data: 'namakelompok',
                    name: 'namakelompok',
                    orderable: false
                },

                {
                    data: 'struktur',
                    name: 'struktur'
                },
                {
                    data: 'alamats',
                    name: 'alamats'
                },
                {
                    data: 'hp',
                    name: 'hp'
                },
                {
                    data: 'kapal',
                    name: 'kapal'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ]
        });
    }

</script>
<script>
    $(document).on('click', '.detail', function () {
    console.log('detail');
    $('#btn-detail').click();
    $.ajax({
    url : '{{route("detailkelompok")}}' ,
    type: 'post',
    data: {
    '_token' : '{{csrf_token()}}',
     id   :     $(this).attr('id'),
        },success: function (res) {
            console.log(res.data);
            // console.log(res.bantuan);
            $('#hpdetail').text(res.data.hp)
            $('#idKelompok').val(res.data.idKelompok)
            $('#namadetail').text(res.data.namakelompok)
            $('#alamatdetail').text(res.data.alamat)
            $('#kusukadetail').text(res.data.kusuka)
            $('#kapaldetail').text(res.data.kapal)
            $('#ketuadetail').text(res.data.ketua)
            $('#sekertarisdetail').text(res.data.sekertaris)
            $('#bendaharadetail').text(res.data.bendahara)
            $('#anggotadetail').text(res.data.anggota)
        },error: function (xhr) {
        console.log(xhr.text);
        }
    })
})
</script>
<script>
        $(document).on('click', '.edit', function () {
        $('#btn-edit').click();
        $.ajax({
        url : '{{route("editKelompok")}}' ,
        type: 'post',
        data: {
            '_token' : '{{csrf_token()}}',
            id   :     $(this).attr('id'),
            },success: function (res) {
              console.log(res);
            }
        })


    })


    $(document).on('click', '.delete', function () {
        console.log('hapus');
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
                    url: "{{route('deleteKelompok')}}",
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
