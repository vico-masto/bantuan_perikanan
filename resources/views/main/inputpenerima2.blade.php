<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    <div class="card">
        <div class="card-header">
            <h5>Form Input Data Kelompok</h5>
        </div>
        <div class="card-block">
            <form action="{{route('inputPenerimas')}}" method="post" name="bast" id="bast" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nama Kelompok</label>
                        <div class="mb-12">
                            <select name="kelompok" required class="js-example-basic-single" style="width:100%" id="kelompok">
                                <option value=""></option>
                                @foreach ($kelompok as $item)
                                    <option value="{{$item->id}}">{{$item->kelompok}}</option>
                                @endforeach
                            </select>
                        </div>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nama Paket</label>
                        <div class="mb-12">
                            <select name="paket" required class="js-example-basic-single" style="width:100%" id="paket">
                                <option value=""></option>
                                @inject('paket','App\Models\Paket')
                                @foreach ($program as $item)


                                    <option value="{{$item->id}}">  {{$item->sub_kegiatan}}  || PAKET :
                                        <em><small>
                                            @php
                                            $b = explode(',',$item->paket);
                                            $no = 1;
                                            @endphp
                                            @for ($i=0; $i < count($b); $i++)
                                                @php
                                                    $as = $paket->where('id',$b[$i])->first();
                                                @endphp
                                                    {{$no}}  {{$as['paket']}} ||
                                                    @php
                                                        $no++
                                                    @endphp
                                            @endfor
                                        </small></em>
                                        {{$item->anggaran}}-{{$item->tahun}}</option>
                                @endforeach
                            </select>
                        </div>
                </div>
                <hr>
                <div class="card-header">
                    <h5>Surat Keputusan Bupati</h5>
                </div>
                {{-- SK Bupati --}}

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Nomer Surat Keputusan Bupati</label>
                    <div class="col-sm-10">
                        <input type="text" required name="noSk" id="noSk" class="form-control"  id="exampleFormControlInput1" placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Tanggal Surat Keputusan (SK)</label>
                    <div class="col-sm-10">
                        <input type='text' required class='datepicker-here form-control' autocomplete="off"
                        data-language='en' data-date-format="yyyy-mm-dd" name="tgl_sk"  id="tgl_sk"
                        class="form-control"/>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Upload Surat Keputusan</label>
                    <div class="col-sm-10">
                      <input type="file" accept="application/pdf"  required  name="dokSk" id="dokSk" class="form-control">
                    </div>
                </div>
                {{--  --}}
                <div class="card-header">
                    <h5>Berita Acara Serah Terima</h5>
                </div>
                {{-- BAST --}}

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Nomer BAST</label>
                    <div class="col-sm-10">
                        <input type="text" required name="noBast" id="noBast" class="form-control"  id="exampleFormControlInput1" placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Tanggal BAST</label>
                    <div class="col-sm-10">
                        <input type='text' required class='datepicker-here form-control' autocomplete="off"
                        data-language='en' data-date-format="yyyy-mm-dd" name="tgl_bast"  id="tgl_bast"
                        class="form-control" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Dokumen</label>
                    <div class="col-sm-10">
                      <input type="file" accept="application/pdf"  required name="dokBast" id="dokBast" class="form-control">
                    </div>
                </div>

                {{-- BPHD --}}
                <div class="card-header">
                    <h5>NPHD</h5>
                </div>
                {{-- BAST --}}
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Nomer NPHD</label>
                    <div class="col-sm-10">
                        <input type="text" required name="noNphd" id="noNphd" class="form-control"  id="exampleFormControlInput1" placeholder="">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">TanggalNPHD</label>
                    <div class="col-sm-10">
                        <input type='text' class='datepicker-here form-control' autocomplete="off"
                                        data-language='en' data-date-format="yyyy-mm-dd" name="tgl_nphd"  id="tgl_nphd"
                                        class="form-control" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Dokumen</label>
                    <div class="col-sm-10">
                      <input type="file" accept="application/pdf"  required name="dokNphd" id="dokNphd" class="form-control">
                    </div>
                </div>

                <hr>
                <hr>
                <button class="btn waves-effect waves-light hor-grd btn-grd-info" type="submit" id="save" >Save</button>
            </form>

            <br><br>
                {{-- Dokumentasi --}}
            <form action="" name="formTambah" class="dropzone" id="formTambah" enctype="multipart/form-data">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Penerima</label>
                        <div class="col-sm-10">
                            <input type="text" readonly  name="idPenerima" id="idPenerima" class="form-control"  id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div id="dokumentasi">
                        <label for="description" >Dokumentasi</label>
                        <div class="dz-default dz-message dz-dropzoneDragArea" id="dropzoneDragArea" >
                            <span>upload</span>
                        </div>
                        <div class="previews">

                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn waves-effect waves-light hor-grd btn-grd-info " id="simpan" >Simpan</button>
                    </div>
            </form>
        </div>
    </div>

</x-app-layout>


@push('js')
<script src={{asset("dist/js/dropzone.min.js")}}></script>
<script src={{asset("dist/js/select2.min.js")}}></script>

<script>
      $('.datepicker-here').datepicker({
         autoClose: true
    })
    $(document).ready(function (){

        $('#formTambah').hide()
        console.log('Aktif');
        $('.js-example-basic-single').select2();
        // $('.js-example-basic-multiple').select2();
    });
</script>
<script>
     // dropzone
     let token = '{{csrf_token()}}'

 Dropzone.options.formTambah = { // camelized version of the `id`
    paramName: "file", // The name that will be used to transfer the file
    maxFilesize: 5, // MB
    url : "{{route('storePenerimas')}}",
    addRemoveLinks: true,
    autoDiscover: false,
    uploadMultiple: false,
    parallelUploads: 10,
    maxFiles: 1,
    acceptedFiles: ".pdf",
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
            // Gets triggered when the files have successfully been sent.
            // Redirect user or notify of success.
            // toastr.success(response.text,{
            //         timeOut: 2000,
            //         preventDuplicates: true,
            //         positionClass: "toast-top-full-width",
            //         // Redirect
            //         // onHidden: function() {
            //         //     window.location.href = '/';
            //         // }
            //     })
            //     $('#formTambah')[0].reset()
            //     myDropzone.removeFile(file);
            //      console.log(res.data);

                });
                this.on("errormultiple", function(files, response) {
                    // Swal.fire({
                    //             icon: 'error',
                    //             title: 'Error',
                    //             text : response.text,
                    //         })
                });
                this.on("error", function(file, response) {
                    myDropzone.removeFile(file);
                    Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text : response.text,
                            })
                });
                this.on("success", function(file,res) {
                    console.log(res.data);
                    Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: res.text,
                            showConfirmButton: false,
                            timer: 1500
                            })
                            .then(function() {
                                // $('#formTambah')[0].reset()
                                // $('#formTambah1')[0].reset()
                                // $('#formTambah').hide()
                                // $('#save').attr('type','submit')
                                // $('#seksi').empty()
                                myDropzone.removeFile(file);
                                window.location.replace('/inputPenerima');
                            })

            });
        }

    }
</script>
{{-- INput NPHD --}}
<script>

$(document).on('submit', '#bast', function () {
    event.preventDefault()
    var formData = new FormData(this)
    // console.log(formData);
    $.ajax({
            url : "{{route('inputPenerimas')}}",
            type: 'post',
            data: formData,
            processData: false,
            contentType: false,
                success: function (res) {
                    console.log(res.data);
                    $('#idPenerima').val(res.id)
                    $('#formTambah').show()
                    $('#save').attr('type','button')
                    Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text : res.text,
                        })

                },error: function (xhr) {
                    Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text : xhr.responseJSON.text,
                        })
                }
            })
})

$(document)
function simpan(){

    // datastring.append('')
        var formData = new FormData($("#formTambah1"))

}



</script>


