@push('style')
    <style>
        td {
        white-space: normal !important;
        word-wrap: break-word;
        }
        table {
        table-layout: fixed;
        }
        .js-example-basic-multiple {
            position:relative; // or absolute/fixed
            z-index: 1100; // or > 1050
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
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"> Tahun Anggaran</label>
                    <div class="col-sm-3">
                        <select name="filterTahun" class="form-control" id="filterTahun">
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
        <div class="table-responsive">
            <table class="table table-sm table-bordered" width="100%"  id="tabel1">
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>Program</th>
                        <th>Kegiatan</th>
                        <th>Sub Kegiatan</th>
                        <th>Paket</th>
                        <th>Tahun <br> Anggaran</th>
                        <th>Target</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</x-app-layout>
<button type="button" hidden class="btn btn-primary" id="btn-edit" data-toggle="modal" data-target=".bd-example-modal-lg">Edit</button>

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" id="modaledit" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="card">
            <div class="card-header">
                <h5>Edit Data Program</h5>
            </div>
              <div class="card-block tab-icon">
                <form name="formEdit" id="formEdit" method="post">
                    {{--  --}}
                    @csrf
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tahun </label>
                        <div class="col-sm-10">
                            <input type="text" hidden name="id" id="id" class="form-control" id="exampleFormControlInput1" placeholder="">
                            <input type="text" required onkeypress="return number(event)" maxlength="4" name="tahun" id="tahun" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="exampleFormControlInput1" class="col-sm-2 col-form-label">Ditujukan Untuk</label>
                            <div class="col-sm-10">
                                <select name="status" class="js-example-basic" required style="width:100%" id="status">
                                    <option value=""></option>
                                    <option value="Perorangan">Perorangan</option>
                                    <option value="Kelompok">Kelompok</option>
                                </select>
                            </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Program</label>
                        <div class="col-sm-10">
                            <input type="text" name="program" id="program" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                        <div class="col-sm-10">
                            <input type="text" name="kegiatan" id="kegiatan" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Sub Kegiatan</label>
                        <div class="col-sm-10">
                            <input type="text" name="sub_kegiatan" id="sub_kegiatan" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Anggaran</label>
                            <div class="col-sm-10">
                                <select name="anggaran" class="form-control" id="anggaran">
                                    <option value="DAU">Dana Alokasi Umum (DAU)</option>
                                    <option value="DAK">Dana Alokasi Khusus (DAK)</option>
                                    <option value="TP">Tugas Pembantuan (TP)</option>
                                    <option value="APBN">Anggaran Pendapatan dan BElanja Negara (APBN)</option>
                                    <option value="Bansos">Bantuan Sosial (Bansos)</option>
                                    <option value="dll">dan lain - lain (dll)</option>
                                </select>
                            </div>
                    </div>
                    <div class="form-group row">
                        <label for="exampleFormControlInput1" class="col-sm-2 col-form-label">Paket</label>
                            <div class="col-sm-10">
                                <select name="paket[]" class="js-example-basic-multiple" required style="width:100%" id="paket" multiple="multiple">
                                    <option value=""></option>
                                </select>
                            </div>
                    </div>


                    <div>
                        <button type="button" id="simpan" class="btn waves-effect waves-light hor-grd btn-grd-info ">Simpan</button>
                        <button type="button" hidden class="close" id="closemodal" data-dismiss="modal" aria-label="Close">Tutup</button>
                    </div>
                </form>
                <div id="rinci">

                </div>
             </div>
        </div>
    </div>
  </div>
</div>

@push('js')
<script src={{asset("dist/js/select2.min.js")}}></script>
<script src={{asset("dist/js/datatables.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
         $('#paket').select2({ dropdownParent: $("#modaledit")})
         selectbox()
        isi()
    });
    function selectbox() {
        $.ajax({
        url : '{{route("getEditPakets")}}' ,
        type: 'get'
        ,success: function (res) {
                $.each(res.data, function (i, item) {
                    $('#paket').append('<option value="'+item.id+'">'+item.paket+'</option>')
                 });
                // let html =
            }
        })
    }
    // filter
    $('#filterBidang').change(function(){
        // console.log($(this).val());
             let bidang = $(this).val()
             let tahuns = $('#filterTahun').val()
            $('#tabel1').DataTable().destroy()
            isi(bidang,tahuns)
        })
    $('#filterTahun').change(function(){
    // console.log($(this).val());
            let tahuns = $(this).val()
            let bidang = $('#filterBidang').val()
        $('#tabel1').DataTable().destroy()
        isi(bidang,tahuns)
    })
    function isi(bidang,tahuns) {   //datatable
        $("#tabel1").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('dataprogram')}}",
                data:{
                    bidang:bidang,
                    tahuns:tahuns
                }
            },
            columnDefs: [
                { "width": "1%", "targets": 0 },
                { "width": "6%", "targets": 1 },
                { "width": "5%", "targets": 5 },
                { "width": "6%", "targets": 6 }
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
                    data: 'program',
                    name: 'program'
                },
                {
                    data: 'kegiatan',
                    name: 'kegiatan',
                    orderable: false
                },

                {
                    data: 'sub_kegiatan',
                    name: 'sub_kegiatan'
                },
                {
                    data: 'paket',
                    name: 'paket'
                },
                {
                    data: 'tahun_anggaran',
                    name: 'tahun_anggaran'
                },
                {
                    data: 'tujuan',
                    name: 'tujuan'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ]
        });
    }

    $(document).on('click', '.edit', function () {
    $('#btn-edit').click();
    $.ajax({
    url : '{{route("editProgram")}}' ,
    type: 'post',
    data: {
    '_token' : '{{csrf_token()}}',
     id   :     $(this).attr('id'),
    },success: function (res) {
        console.log(res.data);
        var arrayArea = res.data.paket.split(',');
        console.log(arrayArea);
        $('#id').val(res.data.id)
           $('#program').val(res.data.program)
           $('#kegiatan').val(res.data.kegiatan)
           $('#sub_kegiatan').val(res.data.sub_kegiatan)
           $('#tahun').val(res.data.tahun)
           $('#anggaran').val(res.data.anggaran)
           $('#status').val(res.data.status)
           $('#paket').val(arrayArea)
           $('#paket').trigger('change')
        },error: function (xhr) {
        console.log(xhr.text);
        }
    })
})
// SImpan Updae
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
            url: "{{route('updateProgram')}}",
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: res.text,
                    showConfirmButton: false,
                    timer: 1000
                    })

                $('#tabel1').DataTable().ajax.reload()
                $('#formEdit')[0].reset()
                $('#closemodal').click ();
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON.text,{
                timeOut: 2000,
                preventDuplicates: true,
                positionClass: "toast-top-full-width",
                })
            }
        });
    });

    $(document).on('click', '.hapus', function () {
    $.ajax({
    url : '{{route("hapusProgram")}}' ,
    type: 'post',
    data: {
    '_token' : '{{csrf_token()}}',
     id   :     $(this).attr('id'),
        },
        success: function (res) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: res.text,
                    showConfirmButton: false,
                    timer: 1000
                    })
                $('#tabel1').DataTable().ajax.reload()
        },
        error: function(xhr) {
                toastr.error(xhr.responseJSON.text,{
                timeOut: 2000,
                preventDuplicates: true,
                positionClass: "toast-top-full-width",
                })
            }
    })
})
</script>
