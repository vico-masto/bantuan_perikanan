<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    <div class="card-block table-border-style">
        <div class="row">
            <div class="col-md-3">
                <a href="{{route('biodata')}}" class="btn btn-sm btn-block btn-warning">Input Data</a>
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
        <hr>
        <br><br>
        <div class="table-responsive">
                    <table class="table table-sm table-striped table-sm  text-center" style="width:100%" id="tabel1">
                        <thead style="text-align: center">
                            <tr>
                                <td>No</td>
                                <td>NIK</td>
                                <th>Nama</th>
                                <th>Tempat/Tgl. Lahir</th>
                                <th>Alamat</th>
                                <th>No. HP</th>
                                <td>Foto</td>
                                <td>Opsi</td>
                                {{-- <th>Foto KTP</th> --}}
                            </tr>
                        </thead>
                    </table>
                </div>
                <button type="button"  hidden class="btn btn-primary" id="btn-detail" data-toggle="modal" data-target="#modaldetail">Detail</button>
                {{-- </div>
            {{-- </div> --}}
        </div>
    </div>
</x-app-layout>
<button type="button" hidden class="btn btn-primary" id="btn-edit" data-toggle="modal" data-target=".bd-example-modal-lg">Edit</button>

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" id="modaledit" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="card">
            <div class="card-header">
                <h5>Edit Data</h5>
            </div>
              <div class="card-block tab-icon">
                <form action="" name="formEdit" id="formEdit" enctype="multipart/form-data">
                    {{--  --}}
                    @csrf
                    <input type="text" hidden name="id" id="id">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nomer Induk Kependudukan</label>
                        <div class="col-sm-10">
                            <input type="text" required onkeypress="return number(event)" maxlength="20" name="nik" id="nik" class="form-control"  id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                        <div class="col-sm-10">
                            <input type="text" required  name="nama" id="nama" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tempat/Tanggal Lahir</label>
                        {{-- <div class="input-group mb-3"> --}}
                            <div class="col-sm-4">
                                <input type="text" required  name="tempat_lahir" id="tempat_lahir" class="form-control" placeholder="" aria-label="">
                            </div>
                            <span class="input-group-text">-</span>
                            <div class="col-sm-4">
                                <input type="text" required  name="tanggal_lahir" id="tanggal_lahir" class="form-control" placeholder="" aria-label="">
                            </div>
                        {{-- </div> --}}
                    </div>
                    <hr>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Alamat</label>
                        <div class="col-sm-10">
                            <input type="text" required  name="jl" id="jl" class="form-control" placeholder="" aria-label="">
                        </div>
                        <br>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Kecamatan</label>
                        {{-- <div class="input-group mb-3"> --}}
                            <div class="col-sm-4">
                                <select name="kecamatan" id="kecamatan" class="form-control">
                                    <option value="">Pilih Kecamatan</option>
                                    @foreach ($kecamatan as $kecamatans)
                                        <option value="{{$kecamatans->id}}">{{$kecamatans->kecamatan}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="input-group-text">Kelurahan</span>
                            <div class="col-sm-4">
                                <select name="desa" id="desa" class="form-control">
                                    <option value="">Pilih Kelurahan</option>
                                    @foreach ($kelurahan as $kelurahans)
                                        <option value="{{$kelurahans->id}}">{{$kelurahans->kelurahan}}</option>
                                    @endforeach
                                </select>
                            </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nomer Handphone</label>
                        <div class="col-sm-10">
                            <input type="text" required onkeypress="return number(event)" maxlength="12" name="hp" id="hp" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nomer Kusuka</label>
                        <div class="col-sm-10">
                            <input type="text" required  onkeypress="return number(event)"  maxlength="12" name="kusuka" id="kusuka" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="col-md-12">
                        {{-- <img id="foto" src="" alt=""> --}}
                        <img src="" id="fotos" class=" img-thumbnail rounded mx-auto d-block">
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Ptoposal</label>
                        <div class="col-sm-10">
                            <input type="file" name="fotos" id="fotos" class="form-conrol">
                        </div>
                    </div>
                    <div>
                        <button type="submit" id="simpan" class="btn btn-info">Simpan</button>
                        <button type="button" hidden class="close" id="closemodal" data-dismiss="modal" aria-label="Close">Tutup</button>
                    </div>
                    {{--  --}}

                </form>
             </div>
        </div>
    </div>
  </div>
</div>
{{-- Modal Detail --}}
{{-- <button type="button" hidden class="btn btn-primary" id="btn-detail" data-toggle="modal" data-target=".modaldetail">Detail</button> --}}


<div class="modal fade bd-example-modal-lg modaldetail" tabindex="-1" role="dialog" id="modaldetail" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        {{-- Tab --}}
        <div class="card">
            <div class="card-header">
                <h5>Detail</h5>
            </div>
              <div class="card-block tab-icon">
            <!-- <h6 class="sub-title">Tab With Icon</h6> -->
                 {{-- <div class="sub-title">Tab With Icon</div> --}}
            <!-- Nav tabs -->
                    <ul class="nav nav-tabs md-tabs " role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#home7" role="tab"><i class="icofont icofont-home"></i>Biodata</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#profile7" role="tab"><i class="icofont icofont-ui-user "></i>Bantuan Yang Diterima</a>
                            <div class="slide"></div>
                        </li>
                    </ul>
            <!-- Tab panes -->
                    <div class="tab-content card-block">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            {{-- <div class="table-responsive"> --}}
                                <table class="table table-sm" id="tabel1">
                                    <tr>
                                        <td>NIK</td>
                                        <td><label for="" id="niks"></label></td>
                                        <td colspan="2" rowspan="3"><img src="" width="100%"  id="fotoKtp" alt=""></td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td><label for="" id="namaBio"></label></td>
                                        {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                    </tr>
                                    <tr>
                                        <td>Tempat/Tggl. Lahir</td>
                                        <td><label for="" id="ttl"></label></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td colspan="3"><label for="" id="alamat"></label></td>
                                    </tr>
                                    <tr>
                                        <td>Kecamatan</td>
                                        <td><label for="" id="detailKecamatan"></label></td>
                                        {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                    </tr>
                                    <tr>
                                        <td>Desa/Kel.</td>
                                        <td><label for="" id="detailDesa"></label></td>
                                        {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                    </tr>
                                    <tr>
                                        <td>No. Kusuka</td>
                                        <td><label for="" id="detailKusuka"></label></td>
                                        {{-- <td colspan="2" rowspan="3"><img src="" width="50%" class="rounded mx-auto d-block" id="fotoKtp" alt=""></td> --}}
                                    </tr>

                                </table>
                                <div class="col-md-12">
                                    <form action="{{route('pdfSolo')}}" method="POST" target="_blank">
                                        <input type="text" hidden  id="idProfil" name="idProfil">
                                       @csrf
                                     <button class="btn btn-block btn-sm btn-success">Cetak Profil dan Rincian Bantuan</button></form>
                                </div>
                            </div>

                        {{-- </div> --}}
                        <div class="tab-pane" id="profile7" role="tabpanel">
                            <h4>Kelompok</h4>
                            <div>
                                <label for="" id="kelompokss">Program : </label>
                          </div>
                            <div>
                                  <label for="" id="programss">Program : </label>
                            </div>
                            <div>
                                  <label for="" id="kegiatanss">KEgiatan : </label>
                            </div>
                            <div>
                                <label for="" id="sub_kegiatanss">Sub Kegiatan : </label>
                            </div>
                            <div>
                                <label for="" id="thnss">Tahun Anggaran : </label>
                            </div>
                            <hr>
                            <h4>Perorangan</h4>
                            <label for="" id="status"></label>
                        </div>
                    </div>
              </div>
        </div>
        {{--  --}}
      </div>
    </div>
  </div>
{{--  --}}
@push('js')
<script src={{asset("dist/js/datatables.min.js")}}></script>
<script src={{asset('assets/assets/js/sweetalert2.all.min.js')}}></script>
{{-- <script src={{asset("dist/js/select2.min.js")}}></script> --}}

<script>
     $(document).ready(function (){
        console.log('Aktif');
        // $('#kecamatan').select2()
        // $('#desa').select2()
        isi()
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
            serverSide: true,
            ajax: {
                url: "{{route('databio')}}",
                data:{
                    bidang:bidang
                }
            },
            columns: [
                {
                    "data": null,
                    "sortable": false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    } /// Auto Numbering
                },
                {
                    data: 'nik',
                    name: 'nik'
                },
                {
                    data: 'nama',
                    name: 'nama',
                    orderable: false
                },

                {
                    data: 'ttl',
                    name: 'ttl'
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
                    data: 'foto',
                    name: 'foto'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ]
        });
    }

// Fungsi Ubah/hapus/detail
$(document).on('click', '.edit', function () {
    $('#btn-edit').click();
    $.ajax({
    url : '{{route("editbio")}}' ,
    type: 'post',
    data: {
    '_token' : '{{csrf_token()}}',
     id   :     $(this).attr('id'),
    },success: function (res) {
        console.log(res.data);
            $('#id').val(res.data.id)
            $('#nik').val(res.data.nik)
            $('#nama').val(res.data.nama)
            $('#jabatan').val(res.data.jabatan)
            $('#tempat_lahir').val(res.data.tempat_lahir)
            $('#tanggal_lahir').val(res.data.tanggal_lahir)
            $('#jl').val(res.data.alamat)
            $('#kecamatan').val(res.data.kecamatan)
            $('#desa').val(res.data.desa)
            $('#hp').val(res.data.hp)
            $('#kusuka').val(res.data.kusuka)
            $('#fotos').attr('src','{{asset("/images//")}}'+ '/'+res.data.foto)
            // $('#foto').append('<div class="thumbnail"><img src="{{ url('images/') }} ' + res.data.foto +'" alt=""></div>');
            // $('#foto').html('<img src="{{url('images/')}}' + res.data.foto + '" alt="" class="responsive-img" style="height: 132px; width: 132px;">')
        },error: function (xhr) {
        console.log(xhr.text);
    }
    })


})
// Akir edit
// ?Detail
$(document).on('click', '.detail', function () {
    console.log('detail');
    $('#btn-detail').click();
    $.ajax({
    url : '{{route("detailbio")}}' ,
    type: 'post',
    data: {
    '_token' : '{{csrf_token()}}',
     id   :     $(this).attr('id'),
        },success: function (res) {
            console.log(res.data.id);
            $('#idProfil').val(res.data.id);
            console.log(res.bantuan);
            $('#niks').text(res.data.nik)
            $('#namaBio').text(res.data.nama)
            $('#ttl').text(res.data.tempat_lahir+', '+res.data.tanggal_lahir)
            $('#alamat').text(res.data.alamat)
            $('#detailKusuka').text(res.data.kusuka)
            $('#detailKecamatan').text(res.data.kecamatans)
            $('#detailDesa').text(res.data.desas)
            $('#fotoKtp').attr('src','{{asset("/images//")}}'+ '/'+res.data.foto)
            // bantuan
            $('#kelompokss').text('Kelompok : '+ res.kelompoks.namakelompok + ', Kapal : '+ res.kelompoks.namakelompok)
            $('#programss').text('Program : '+ res.bantuan.program)
            $('#kegiatanss').text('Kegiatan : '+ res.bantuan.kegiatan)
            $('#sub_kegiatanss').text('Sub Kegiatan : '+ res.bantuan.sub_kegiatan)
            $('#thnss').text('Tahun : '+ res.bantuan.anggaran+ "-" + res.bantuan.tahun)
            $('#status').text(res.status)
            // bantuan
            // $('#programss').text(res.)

        },error: function (xhr) {
        console.log(xhr.text);
        }
    })
})

    $(document).on('click', '#simpan', function(e){
        console.log('update');
        e.preventDefault();
        e.stopImmediatePropagation();
        var form = $("#formEdit").closest("form");
        var formData = new FormData(form[0]);

        $.ajax({
            type: "POST",
            data: formData,
            dataType: "json",
            url: "{{route('updateBio')}}",
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({
                    position: 'top-end',
                    type: 'success',
                    title: res.text,
                    showConfirmButton: false,
                    timer: 1000
                    })

                $('#tabel1').DataTable().ajax.reload()

                $('#formEdit')[0].reset()
                $('#closemodal').click ();
            },
            error: function(xhr) {
                Swal.fire({
                    type: 'error',
                    title: xhr.responseJSON.text,
                    text: 'gagal menghapus!',
                    })
            }
        });
    });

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
                    url: "{{route('deleteBio')}}",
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
