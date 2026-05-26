<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    <div class="card">
        <div class="card-header">
            <h5>Form Input Data Perorangan</h5>
        </div>
        <div class="card-block">
            <form action="{{route('saveSolo')}}" method="post" name="bast" id="bast" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Nama Lengkap</label>
                        <div class="mb-12">
                            <select name="idBiodata" required class="js-example-basic-single" style="width:100%" id="idBiodata">
                                <option value=""></option>
                                @foreach ($solo as $item)
                                    <option value="{{$item->id}}">{{$item->nik}} | {{$item->nama}}</option>
                                @endforeach
                            </select>
                        </div>
                </div>
                <div class="mb-3">
                    @inject('paket','App\Models\Paket')
                    {{-- @php
                    dd($paket->get())
                    @endphp --}}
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
                <div id="speksifikasi">
                    {{-- detail spek --}}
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
                      <input type="file" required name="dokSk" id="dokSk" class="form-control">
                    </div>
                </div>
                {{-- akhir --}}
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
                      <input type="file" required name="dokBast" id="dokBast" class="form-control">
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
                    <label class="col-sm-2 col-form-label">Tanggal NPHD</label>
                    <div class="col-sm-10">
                        <input type='text' class='datepicker-here form-control' autocomplete="off"
                                        data-language='en' data-date-format="yyyy-mm-dd" name="tgl_nphd"  id="tgl_nphd"
                                        class="form-control" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Dokumen</label>
                    <div class="col-sm-10">
                      <input type="file" required name="dokNphd" id="dokNphd" class="form-control">
                    </div>
                </div>
                <div class="card-header">
                    <h5>Foto Dokumentasi/Propposal</h5>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Foto Dokumentasi</label>
                    <div class="col-sm-10">
                      <input type="file" required name="dokSolo" id="dokSolo" class="form-control">
                    </div>
                </div>
                <div class="card-header">
                    <h5></h5>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Proposal</label>
                    <div class="col-sm-10">
                      <input type="file" required name="proposal" id="proposal" class="form-control">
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
                        {{-- <input type="file" name="file" /> --}}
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
{{-- <script src={{asset('assets/assets/js/sweetalert2.all.min.js')}}></script> --}}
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
=
<script>

$(document).on('submit', '#bast', function () {
    event.preventDefault()
    var formData = new FormData(this)
    // console.log(formData);
    $.ajax({
            url : "{{route('saveSolo')}}",
            type: 'post',
            data: formData,
            processData: false,
            contentType: false,
                success: function (res) {
                    Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text : res.text,
                        })
                       $('#bast')[0].reset()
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


