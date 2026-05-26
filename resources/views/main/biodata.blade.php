<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- <div class="col-md-12"> --}}
        <div class="card">
            <div class="card-header">
                <h5>Form Input Data Identitas</h5>
                    <div class="col-md-6">
                         <a href="{{route('databio')}}" class="btn  btn-sm btn-block btn-primary"> Data</a>
                    </div>
                </div>
            </div>
            <div class="card-block">
                    <form action="" name="formTambah" class="dropzone" id="formTambah" enctype="multipart/form-data">
                        {{--  --}}
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nomer Induk Kependudukan</label>
                            <div class="col-sm-10">
                                <input type="text" required onkeypress="return number(event)" maxlength="16" name="nik" id="nik" class="form-control"  id="exampleFormControlInput1" placeholder="">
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
                                    <input type='text' class='datepicker-here form-control' autocomplete="off"
                                        data-language='en' data-date-format="yyyy-mm-dd" name="tanggal_lahir"  id="tanggal_lahir"
                                        class="form-control" />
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
                                    <select name="kelurahan" id="kelurahan" class="form-control">
                                        <option value="">Pilih Kelurahan</option>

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
                                <input type="text" required  onkeypress="return number(event)"  maxlength="16" name="kusuka" id="kusuka" class="form-control" id="exampleFormControlInput1" placeholder="">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Perorangan / Kelompok</label>
                            {{-- <div class="input-group mb-3"> --}}
                                <div class="col-sm-4">
                                    <input class="form-check-input" type="radio" name="jenis_bantuan" id="jenis_bantuan" value="Perorangan">
                                    <label class="form-check-label">Perorangan</label>
                                </div>
                                <span class="input-group-text">-</span>
                                 <div class="col-sm-4">
                                    <input class="form-check-input" type="radio" name="jenis_bantuan" id="jenis_bantuan" value="Kelompok">
                                    <label class="form-check-label">Kelompok</label>
                                </div>
                            {{-- </div> --}}
                        </div>
                        {{-- <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input class="form-control" type="file" name="foto" id="foto" id="foto">
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input class="form-control" type="file" name="foto" id="foto" id="foto">
                        </div> --}}
                        <div>
                            <label for="description" >Foto</label>
                            <div class="dz-default dz-message dz-dropzoneDragArea" id="dropzoneDragArea" >
                                <span>upload Foto</span>
                            </div>
                            <div class="previews">

                            </div>
                        </div>
                        <div>
                            <button type="submit" id="simpan" class="btn btn-info">Simpan</button>
                        </div>
                        {{--  --}}
                    </form>
            </div>
        </div>
        {{-- </div> --}}

</x-app-layout>

@push('js')
<script src={{asset("dist/js/dropzone.min.js")}}></script>
<script src={{asset("dist/js/select2.min.js")}}></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}
<script>
     $(document).ready(function (){
        console.log('Aktif');
        toastr.info('Form Input Arsip')
        $('#kecamatan').select2()
        $('#kelurahan').select2()
    });

    $("#simpan").click(function(){
        // console.log('simpan');
        // simpan()
    })

    // dropzone
    let token = '{{csrf_token()}}'

    Dropzone.options.formTambah = { // camelized version of the `id`
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 5, // MB
        url : "{{route('simpanBiodata')}}",
        addRemoveLinks: true,
        autoDiscover: false,
        uploadMultiple: false,
        parallelUploads: 10,
        maxFiles: 1,
        acceptedFiles: ".jpeg,.jpg,.png",
        autoProcessQueue: false,
        params: {
                _token: token
            },
        // previewsContainer : "div.previews",
        // The setting up of the dropzone
        init: function() {
                var myDropzone = this;

                // First change the button to actually tell Dropzone to process the queue.
                this.element.querySelector("button[type=submit]").addEventListener("click", function(e) {
                // Make sure that the form isn't actually being sent.

                    e.preventDefault();
                    e.stopPropagation();
                    myDropzone.processQueue();
                });

                // Listen to the sendingmultiple event. In this case, it's the sendingmultiple event instead
                // of the sending event because uploadMultiple is set to true.
                this.on("sendingmultiple", function() {
                // Gets triggered when the form is actually being sent.
                // Hide the success button or the complete form.

                });
                this.on("successmultiple", function(files, response) {

                });
                this.on("errormultiple", function(files, response) {

                });
                this.on("error", function(file, response) {
                  console.log(response);
                    myDropzone.removeFile(file);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: response.text,
                        showConfirmButton: false,
                        timer: 1500
                        });
                })
                this.on("success", function(file,res) {
                     $('#formTambah')[0].reset()
                     myDropzone.removeFile(file);
                     Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        timer: 1500
                        })
                    //     .then(function() {
                    //         window.location.replace('datapaket');
                    //    })
                });
            }
        }
</script>
<script>
    $('#kecamatan').change(function () {
        $.ajax({
        url : '{{route("getKelurahan")}}' ,
        type: 'post',
        data: {
        '_token' : '{{csrf_token()}}',
           id  :    $('#kecamatan').val(),
        },success: function (res) {
            // data = JSON.parse(data);
            var toAppend = '';
            $('#kelurahan').empty();
            $.each(res.data, function(i,o){
            toAppend += '<option value="'+ o.id +'">'+o.kelurahan+'</option>';
            });
                 $('#kelurahan').append(toAppend);
        }
        })
    })


</script>
