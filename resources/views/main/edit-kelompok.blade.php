<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card bg-success">
        <div class="card-header">
            <h5>Form Edit Kelompok</h5>
        </div>
        <div class="col-md-3">
            <a href="{{route('datakelompok')}}" class="btn btn-sm btn-block btn-warning">Data Kelompok</a>
        </div>
        <div class="card-block table-border-style">
            <div class="row">

            </div>

            <form action="" name="formTambah" class="dropzone" id="formTambah" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nama Kelompok</label>
                    <input type="text" name="id" hidden id="id" required class="form-control" value="{{$data->id}}" id="exampleFormControlInput1" placeholder="">
                    <input type="text" name="kelompok" id="kelompok" required class="form-control" value="{{$data->kelompok}}" id="exampleFormControlInput1" placeholder="">
                </div>

                {{-- Ketua --}}
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Ketua</label>
                        <div class="mb-12">
                            <select name="ketua" class="js-example-basic-single" style="width:100%" id="ketua">
                                <option value=""></option>
                                @foreach ($identitas as $value)
                                    <option value="{{ $value->id }}" {{ ( $value->id == $data->ketua) ? 'selected' : '' }}>
                                    {{ $value->nik }} | {{ $value->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                </div>
                {{-- Sekretaris --}}
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Sekertaris</label>
                        <div class="mb-12">
                            <select name="sekertaris" class="js-example-basic-single" style="width:100%" id="sekertaris">
                                <option value=""></option>
                                @foreach ($identitas as $value)
                                 <option value="{{ $value->id }}" {{ ( $value->id == $data->sekertaris) ? 'selected' : '' }}>
                                    {{ $value->nik }} | {{ $value->nama }}
                                  </option>
                                @endforeach
                            </select>
                        </div>
                </div>
                {{--  --}}
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Bendahara</label>
                        <div class="mb-12">
                            <select name="bendahara" class="js-example-basic-single" required style="width:100%" id="bendahara">
                                @foreach ($identitas as $value)
                                <option value="{{ $value->id }}" {{ ( $value->id == $data->bendahara) ? 'selected' : '' }}>
                                   {{ $value->nik }} | {{ $value->nama }}
                                 </option>
                               @endforeach
                            </select>
                        </div>
                </div>
                {{--  --}}
                <div class="mb-3">
                    @for ($i = 0; $i < count($pecah = explode(',',$data->anggota)); $i++)
                    <label for="exampleFormControlInput1" class="form-label">Anggota</label>
                        <div class="mb-12">
                            <select name="anggota[]" class="js-example-basic-single" required style="width:100%" id="anggota">
                                @foreach ($identitas as $value)
                                <option value="{{ $value->id }}" {{ ( $value->id == $pecah[$i]) ? 'selected' : '' }}>
                                    {{ $value->nik }} | {{ $value->nama }}
                                  </option>
                                @endforeach
                            </select>

                        </div>
                    @endfor
                </div>
                {{-- <div class="mb-3">
                 <label for="exampleFormControlInput1" class="form-label">Anggota</label>
                    <div class="mb-12">
                        <select name="anggota[]" class="js-example-basic-singlee" required style="width:100%" id="anggota">
                            <option value=""></option>
                            @foreach ($identitas as $value)
                            <option value="{{ $value->id }}">
                                {{ $value->nik }} | {{ $value->nama }}
                                </option>
                            @endforeach
                        </select>

                    </div>
                </div> --}}
                <hr>
                <hr>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Tempat/Tanggal Lahir Ketua</label>
                    <div class="input-group mb-3">
                        <input type="text" readonly name="tempat_lahir" value="{{$data->ttl_ketua}}" readonly id="tempat_lahir" class="form-control" placeholder="" aria-label="">
                        {{-- <span class="input-group-text">-</span> --}}
                        {{-- <input type="text" readonly name="tanggal_lahir" value="{{$data->tanggal_lahir}}" readonly id="tanggal_lahir" class="form-control" placeholder="" aria-label=""> --}}
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Alamat</label>
                    <input type="text" readonly name="alamat" id="alamat" class="form-control"  value="{{$data->alamat}}" placeholder="" aria-label="">
                </div>
                <hr>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nomer Handphone</label>
                    <input type="text" readonly maxlength="12" name="hp" id="hp" class="form-control" value="{{$data->hp_kel}}" id="exampleFormControlInput1" placeholder="">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nomer Kusuka</label>
                    <input type="text" readonly maxlength="12" name="kusuka" id="kusuka" class="form-control" value="{{$data->kusuka}}" id="exampleFormControlInput1" placeholder="">
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nama Kapal</label>
                    <input type="text" name="kapal" id="kapal" required class="form-control" value="{{$data->kapal}}" id="exampleFormControlInput1" placeholder="">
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
</x-app-layout>


@push('js')
<script src={{asset("dist/js/dropzone.min.js")}}></script>
<script src={{asset("dist/js/select2.min.js")}}></script>
<script>
    $(document).ready(function (){
        console.log('Aktif');
        $('.js-example-basic-single').select2();
        $('.js-example-basic-singlee').select2();
        $('.js-example-basic-multiple').select2();
    });
</script>

<script>

    $('#simpan').click(function () {
        // simpan()
    })


    $(document).on('change','#sekertaris', function () {
        let sek = $(this).val()
        let ket = $('#ketua').val()
        let ben = $('#bendahara').val()
        if ((ket == sek) || (ben == sek) ) {
            toastr.error('Inputan tidak boleh samass',{
                        timeOut: 1500,
                        preventDuplicates: true,
                        positionClass: "toast-top-full-width",
                    })
        }
    })
    $(document).on('change','#bendahara', function () {
        let ben = $(this).val()
        let ket = $('#ketua').val()
        let sek = $('#sekertaris').val()
        if ((ket == ben) || (ben == sek) ) {
            toastr.error('Inputan tidak boleh samasss',{
                        timeOut: 1500,
                        preventDuplicates: true,
                        positionClass: "toast-top-full-width",
                    })
        }
    })


    //
    function getIdentitas() {

        $.ajax({
        url : '{{route("getIdentitas")}}' ,
        type: 'post',
        data: {
        '_token' : '{{csrf_token()}}',
          id     :    $('#ketua').val(),
        },success: function (res) {
            console.log(res.data);
            $('#tempat_lahir').val(res.data.tempat_lahir)
            $('#tanggal_lahir').val(res.data.tanggal_lahir)
            $('#alamat').val(res.data.alamat+', '+ res.data.desas+' - '.res.data.kecamatans)
            $('#hp').val(res.data.hp)
            $('#kusuka').val(res.data.kusuka)
        },error: function (xhr) {

            // $('#kapal').val(res.data.kap
        }
        })

    }

    //
</script>
<script>
       // dropzone
       let token = '{{csrf_token()}}'

    Dropzone.options.formTambah = { // camelized version of the `id`
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 5, // MB
        url : "{{route('updateKelompok')}}",
        addRemoveLinks: true,
        autoDiscover: false,
        uploadMultiple: false,
        parallelUploads: 10,
        maxFiles: 1,
        acceptedFiles: ".pdf,.jpg",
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
                // toastr.success(res.text,{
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
                console.log(res.data);

                });
                this.on("errormultiple", function(files, response) {
                    // myDropzone.removeFile(files);
                    // toastr.error(response.text,{
                    //     positionClass: "toast-top-full-width",
                    // })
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
                        })
                });
                this.on("success", function(file,res) {
                    console.log(res.data);
                    myDropzone.removeFile(file);
                     Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: res.text,
                        showConfirmButton: false,
                        timer: 1500
                        })
                        .then(function() {
                            window.location.replace('/datakelompok');
                       })
                    $('#formTambah')[0].reset()
                    // $('#seksi').empty()
                    myDropzone.removeFile(file);
                });
            }

    }

</script>
<script>
    $('#ketua').change(function () {
        console.log('ganti');
        if ($('#sekertaris').val() == $('#ketua').val() || $('#bendahara').val() == $('#ketua').val() || $('#anggota').val() == $('#ketua').val()) {
              toastr.error('Inputan tidak boleh samas',{
                        timeOut: 1500,
                        preventDuplicates: true,
                        positionClass: "toast-top-full-width",
                    })
        }else{
            getIdentitas()
        }
    })
</script>

