<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h5>Form Input Program </h5>
        </div>
        <div class="card-block">
            <form name="formTambah" id="formTambah" method="post">
                {{--  --}}
                @csrf
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Tahun </label>
                    <div class="col-sm-10">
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
                                {{-- @foreach ($paket as $item)
                                    <option value="{{$item->id}}">{{$item->paket}}</option>
                                @endforeach --}}
                            </select>
                        </div>
                </div>


                <div>
                    <button type="button" id="simpan" class="btn waves-effect waves-light hor-grd btn-grd-info ">Simpan</button>
                </div>
            </form>
            <div id="rinci">

            </div>
        </div>
    </div>

</x-app-layout>

@push('js')
<script src={{asset("dist/js/select2.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
        $('.js-example-basic-multiple').select2();
        // toastr.info('Form Input Arsip')
        $('.js-example-basic').select2()
    });

    $("#simpan").click(function(){
        // console.log('simpan');
        simpan()
    })

    function simpan() {
        var datastring = $("#formTambah").serialize();
        // datastring.push({  name :'_token', value:'{{csrf_token()}}'})
            $.ajax({
                type: "POST",
                url: "{{route('storeprogram')}}",
                data: datastring,
                dataType: "json",
                success: function(res) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: res.text,
                        showConfirmButton: false,
                        timer: 1000
                        }).then(function() {
                            window.location.replace('/dataprogram');
                       })
                    $('#formTambah')[0].reset()
                },
                error: function(xhr) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: xhr.responseJson.text,
                        showConfirmButton: false,
                        timer: 1000
                        })
                }
            });

    }

</script>

<script>
    $('#paket').change(function () {

        let id = $(this).val();

        $.ajax({
        url : '{{route("getPaket")}}' ,
        type: 'post',
        data: {
        '_token' : '{{csrf_token()}}',
          id  :    id,
        },success: function (res) {
            $('#rinci').empty()
            $('#spek').empty()
            for (let a = 0; a < res.data.length; a++) {
                $('#rinci').append( '<table class="table table-sm table-bordered"><thead><tr><th>Barang</th><th>Jumlah</th><th>Satuan</th><th>Spek</th></tr><tbody id="tess">')
                    for (let i = 0; i < res.data[a].length; i++) {
                        $('#tess').append('<tr>') // console.log(res.data[a][i]);
                            console.log(res.data[a]);
                        for (let s = 0; s <= res.data[a].length; s++) {
                            $('#tess').append('<td>'+res.data[a][i][s].replace(' ; ','</br>')+'</td>')
                        }
                        $('#tess').append('</tr>')
                }
                $('#rinci').append('</tbody></table>')
            }
        },error: function (xhr) {

        }
        })
    })
</script>
<script>
    $('#tahun').blur(function(){
        $('#paket').empty()
        let tahun = $('#tahun').val()
        let status  = $('#status').val()
        if (tahun == '') {
            console.log('Pilih inputan Ditujukan');
        }

        $.ajax({
        url : '{{route("getPakets")}}' ,
        type: 'post',
        data: {
            '_token' : '{{csrf_token()}}',
            tahun  : tahun,
            status : status,
            },success: function (res) {
                $.each(res.data, function (i, item) {
                    $('#paket').append('<option value="'+item.id+'">'+item.paket+'</option>')
                 });
            },error: function (xhr) {

            }
        })
    })
    $('#status').change(function(){
        $('#paket').empty()
        let tahun = $('#tahun').val()
        let status  = $('#status').val()
        if (tahun == '') {
            console.log('masukkan tahun');
        }
        $.ajax({
        url : '{{route("getPakets")}}' ,
        type: 'post',
        data: {
        '_token' : '{{csrf_token()}}',
          tahun  :    tahun,
          status : status
            },success: function (res) {
                $.each(res.data, function (i, item) {
                    $('#paket').append('<option value="'+item.id+'">'+item.paket+'</option>')
                 });
                // let html =
            }
        })

    })
</script>
<script>

</script>
