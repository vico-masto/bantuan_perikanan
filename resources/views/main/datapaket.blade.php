@push('js')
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
@endpush>
@endpush
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card-block table-border-style">
        <a href="{{route('paket')}}" class="btn btn-sm btn-block btn-warning">Input Data Paket</a>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tahun Anggaran</label>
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
    <div class="card-block table-border-style">
        <div class="table-responsive">
            <small>
                <table class="table table-striped table-sm " style="width:100%" id="tabel1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Komponen</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Spek</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </small>
        </div>
    </div>

</x-app-layout>
{{--  modal --}}
    <button type="button" hidden class="btn btn-primary" id="btn-edit" data-toggle="modal" data-target=".bd-example-modal-lg">Edit</button>

    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" id="modaledit" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="card">
                <div class="card-header">
                    <h5>Edit Data</h5>
                </div>
                <div class="card-block tab-icon">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Paket</label>
                         <div class="col-sm-10">
                            <input type="text"   name="id" id="id" class="form-control" id="exampleFormControlInput1" placeholder="asdsasda">
                            <input type="text" required  name="paket" id="paket" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tahun</label>
                         <div class="col-sm-10">
                            <input type="text" required  name="ta" id="ta" class="form-control" id="exampleFormControlInput1" placeholder="">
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
                    {{-- komponen --}}
                        <div class="col-md-12">
                            <table class="table table-sm" id="tabel">
                                <thead>
                                    <tr>
                                        <th>Jenis Barang</th>
                                        <th>Jumlah</th>
                                        <th>Satuan</th>
                                        <th>Spesifikasi</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody id="tables">
                                    <tr>
                                        <td contenteditable="true" class="komponen"></td>
                                        <td contenteditable="true" class="jumlah"></td>
                                        <td contenteditable="true" class="satuan"></td>
                                        <td contenteditable="true" class="spek"></td>
                                        <td> <button id="kurang" class="btn btn-sm btn-secondary">-</button> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <div>
                        <button class="btn btn-primary btn-sm" id="tambah">Tambah Item</button>
                        <button type="button" id="simpan" class="btn btn-info  btn-sm">Simpan</button>
                         <button type="button"  class="close" id="closemodal" data-dismiss="modal" aria-label="Close">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
{{-- akhir modal --}}

@push('js')

<script src={{asset("dist/js/datatables.min.js")}}></script>
<script src={{asset("dist/js/select2.min.js")}}></script>
<script>

    // edit
    $(document).on('click', '.edit', function () {
        $('#tables').empty()
    $('#btn-edit').click();
    $.ajax({
    url : '{{route("edit_paket")}}' ,
    type: 'post',
    // contentType: "application/json; charset=utf-8",
    // dataType: 'json',
    data: {
        '_token': '{{csrf_token()}}',
        id      : $(this).attr('id'),
    },success: function (res) {

        // let komponen = res.komponen.
        console.log(res.data);
        let htmls = ''
        let no = 1
        for (let a = 0; a < res.komponen.length; a++) {
                htmls += '<tr id="baris"'+ no+'>'
                htmls += '<td contenteditable="true" class="komponen">'+ res.komponen[a]+'</td>'
                htmls += '<td contenteditable="true" class="jumlah">'+ res.jumlah[a]+'</td>'
                htmls += '<td contenteditable="true" class="satuan">'+ res.satuan[a]+'</td>'
                htmls += '<td contenteditable="true" class="spek">'+ res.spek[a]+'</td>'
                htmls += '<td> <button id="kurang" data-row="baris"'+no+'" class="btn btn-sm btn-secondary">-</button></td>'
                no = no + 1
        }
            $('#id').val(res.data.id)
            $('#paket').val(res.data.paket)
            $('#ta').val(res.data.ta)
            $('#status').val(res.data.status)
         console.log(htmls);
            $('#tables').append(htmls)

        },error: function (xhr) {
        console.log(xhr.text);
    }
    })


})
    var no = 1
        $('#tambah').click(function () {
            no = no + 1
            var html = '<tr id="baris"'+ no+'>'
                html += '<td contenteditable="true" class="komponen"></td>'
                html += '<td contenteditable="true" class="jumlah"></td>'
                html += '<td contenteditable="true" class="satuan"></td>'
                html += '<td contenteditable="true" class="spek"></td>'
                html += '<td> <button id="kurang" data-row="baris"'+no+'" class="btn btn-sm btn-secondary">-</button></td>'

                $('table').append(html)
        })

        $(document).on('click','#kurang',function(){
            // console.log('kurang');
            let kurangs = $(this).data('row')
            // console.log(kurangs);
            $('#'+kurangs).remove()
        })

            $("#simpan").click(function(){
                let komponen = []
                let jumlah   = []
                let satuan   = []
                let spek     = []

                $('.komponen').each(function(){
                    komponen.push($(this).text())
                })
                $('.jumlah').each(function(){
                    jumlah.push($(this).text())
                })
                $('.satuan').each(function(){
                    satuan.push($(this).text())
                })
                $('.spek').each(function(){
                    spek.push($(this).text())
                })

                var data = {
                        paket: $('#paket').val(),
                        ta: $('#ta').val(),
                        komponen: komponen,
                        jumlah: jumlah,
                        satuan: satuan,
                        spek: spek,
                        id: $('#id').val(),
                        status: $('#status').val(),
                        "_token" : "{{csrf_token()}}"
                    }

                    // console.log(data);
                simpan(data)
            })
            function simpan(data) {
                $.ajax({
                    type: "POST",
                    url: "{{route('update_paket')}}",
                    data: data,
                    dataType: "json",
                    success: function(res) {
                        console.log(res.data);
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: res.text,
                            showConfirmButton: false,
                            timer: 1500
                            })
                            $('#closemodal').click()
                            $('#id').val('')
                            $('#paket').val('')
                            $('#ta').val('')
                            $('#status').val('')
                            $('#table').empty()

                            $('#tabel1').DataTable().ajax.reload()
                            // $('#closemodal').click ();
                    // $('#formTambah')[0].reset()
                    // window.location.replace('/Checkout/AddressAndPayment');
                    },
                    error: function(xhr) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: xhr.responseJSON.text,
                            showConfirmButton: false,
                            timer: 1500
                            })

                    console.log(xhr);

                    }
                });

        }

    // akhir edit script
     $(document).ready(function (){
        console.log('Aktif');
        // $('.js-example-basic').select2();
        isi()
    });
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
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{route('datapaket')}}",
            data: {
                bidang : bidang,
                tahuns : tahuns
            }
            },
            'columnDefs': [
                { "width": "20%", "targets": 1 },
                { "width": "5%", "targets": 3 },
                { "width": "5%", "targets": 4},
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
                    data: 'paket',
                    name: 'paket',
                    orderable: false
                },
                {
                    data: 'komponens',
                    name: 'komponens'
                },
                {
                    data: 'jumlahs',
                    name: 'jumlahs'
                },
                {
                    data: 'satuans',
                    name: 'satuans'
                },
                {
                    data: 'speks',
                    name: 'speks'
                },

                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ]
        });
    }

    // hapus
    $(document).on('click', '.hapus', function () {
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
                    url: "{{route('deletePaket')}}",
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
