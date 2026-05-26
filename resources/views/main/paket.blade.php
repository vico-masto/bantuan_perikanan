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
                <form name="formTambah" id="formTambah" method="post">
                    @csrf
                    {{-- <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Nama Paket</label>
                        <select name="paket" class="form-control" id="paket">
                            <option value=""></option>
                            @foreach ($kegiatan as $item)
                                <option value="{{$item->id}}">{{$item->paket}}</option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Paket</label>
                         <div class="col-sm-10">
                            <input type="text" required  name="paket" id="paket" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tahun</label>
                         <div class="col-sm-10">
                            <input type="text" required  name="ta" id="ta" class="form-control" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    {{-- komponen --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Jenis Barang</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="komponen[]" id="komponen" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">QTY</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="jumlah[]" id="jumlah" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Satuan</label>
                                 <div class="col-sm-8">
                                    <select  name="satuan[]" id="satuan" class="form-control">
                                        <option value="Unit">Unit</option>
                                        <option value="Botol">Botol</option>
                                        <option value="Buah">Buah</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Set">Set</option>
                                        <option value="Kg">Kg</option>
                                        <option value="Liter">Liter</option>
                                    </select>
                                    {{-- <input type="text" required  name="satuan[]" id="satuan" class="form-control" id="exampleFormControlInput1" placeholder=""> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Spesifikasi</label>
                                 <div class="col-sm-8">
                                   <textarea name="spek[]" required class="form-control" id="spek" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Komponen 2 --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Jenis Barang</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="komponen[]" id="komponen" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">QTY</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="jumlah[]" id="jumlah" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Satuan</label>
                                 <div class="col-sm-8">
                                    <select  name="satuan[]" id="satuan" class="form-control">
                                        <option value="Unit">Unit</option>
                                        <option value="Botol">Botol</option>
                                        <option value="Buah">Buah</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Set">Set</option>
                                        <option value="Kg">Kg</option>
                                        <option value="Liter">Liter</option>
                                    </select>
                                    {{-- <input type="text" required  name="satuan[]" id="satuan" class="form-control" id="exampleFormControlInput1" placeholder=""> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Spesifikasi</label>
                                 <div class="col-sm-8">
                                   <textarea name="spek[]" required class="form-control" id="spek" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Komponen 3 --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Jenis Barang</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="komponen[]" id="komponen" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">QTY</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="jumlah[]" id="jumlah" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Satuan</label>
                                 <div class="col-sm-8">
                                    <select  name="satuan[]" id="satuan" class="form-control">
                                        <option value="Unit">Unit</option>
                                        <option value="Botol">Botol</option>
                                        <option value="Buah">Buah</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Set">Set</option>
                                        <option value="Kg">Kg</option>
                                        <option value="Liter">Liter</option>
                                    </select>
                                    {{-- <input type="text" required  name="satuan[]" id="satuan" class="form-control" id="exampleFormControlInput1" placeholder=""> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Spesifikasi</label>
                                 <div class="col-sm-8">
                                   <textarea name="spek[]" required class="form-control" id="spek" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- komponen 4 --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Jenis Barang</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="komponen[]" id="komponen" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">QTY</label>
                                 <div class="col-sm-8">
                                    <input type="text" required  name="jumlah[]" id="jumlah" class="form-control" id="exampleFormControlInput1" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Satuan</label>
                                 <div class="col-sm-8">
                                    <select  name="satuan[]" id="satuan" class="form-control">
                                        <option value="Unit">Unit</option>
                                        <option value="Botol">Botol</option>
                                        <option value="Buah">Buah</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Set">Set</option>
                                        <option value="Kg">Kg</option>
                                        <option value="Liter">Liter</option>
                                    </select>
                                    {{-- <input type="text" required  name="satuan[]" id="satuan" class="form-control" id="exampleFormControlInput1" placeholder=""> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Spesifikasi</label>
                                 <div class="col-sm-8">
                                   <textarea name="spek[]" required class="form-control" id="spek" cols="30" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button type="button" id="simpan" class="btn btn-info">Simpan</button>
                    </div>
                    {{--  --}}

                </form>
            </div>
        </div>
</x-app-layout>

@push('js')
<script src={{asset("dist/js/dropzone.min.js")}}></script>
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
                url: "{{route('storePaket')}}",
                data: datastring,
                dataType: "json",
                success: function(res) {
                    console.log(res.data);
                    toastr.success(res.text,{
                    timeOut: 2000,
                    preventDuplicates: true,
                    positionClass: "toast-top-full-width",
                    // Redirect
                    // onHidden: function() {
                    //     window.location.href = '/';
                    // }
                })
                $('#formTambah')[0].reset()
                },
                error: function(xhr) {
                    toastr.success(xhr.responseJSON.text,{
                    timeOut: 2000,
                    preventDuplicates: true,
                    positionClass: "toast-top-full-width",
                })
                }
            });

    }

</script>
