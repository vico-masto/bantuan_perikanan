<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h5>Form Input Data Identitas</h5>
        </div>
        <div class="card-block">
            @php
                // dd($data);
            @endphp
                <form name="formTambah" id="formTambah" method="post">
                    @csrf

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Paket</label>
                         <div class="col-sm-10">
                            <input type="text" required  name="paket" id="paket" class="form-control" id="exampleFormControlInput1" value="{{$data->paket}}" placeholder="">
                            <input type="text" required hidden name="id" id="id" class="form-control" id="exampleFormControlInput1" value="{{$data->id}}" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tahun</label>
                         <div class="col-sm-10">
                            <input type="text" required  name="ta" id="ta" class="form-control" id="exampleFormControlInput1" value="{{$data->ta}}" placeholder="">
                        </div>
                    </div>
                    {{-- komponen --}}
                       @for ($i = 0; $i < count($komponen); $i++)
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Jenis Barang</label>
                                    <div class="col-sm-8">
                                        <input type="text" required  name="komponen[]" id="komponen" class="form-control" value="{{$komponen[$i]}}" id="exampleFormControlInput1" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">QTY</label>
                                    <div class="col-sm-8">
                                        <input type="text" required  name="jumlah[]" id="jumlah" class="form-control" value="{{$jumlah[$i]}}" id="exampleFormControlInput1" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Satuan</label>
                                    <div class="col-sm-8">
                                        <input type="text" required  name="satuan[]" id="satuan" class="form-control" value="{{$satuan[$i]}}" id="exampleFormControlInput1" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Spesifikasi</label>
                                    <div class="col-sm-8">
                                    <textarea name="spek[]" required class="form-control" {{$spek[$i]}} id="spek" cols="30" rows="3">{{$spek[$i]}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                       @endfor
                    {{--  --}}
                    <div>
                        <button type="button" id="simpan" class="btn btn-info">Simpan</button>
                    </div>
                    {{--  --}}

                </form>
            </div>
        </div>
</x-app-layout>

@push('js')
<script>
     $(document).ready(function (){
        console.log('Aktif');
        // toastr.info('Form Input Arsip')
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
                url: "{{route('updatespaket')}}",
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
                            window.location.replace('/datapaket');
                       })

                    // $('#tabel1').DataTable().ajax.reload()
                    $('#formEdit')[0].reset()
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
