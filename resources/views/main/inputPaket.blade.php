<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card">
        <div class="card-header">
            <h5>Form Input Data Paket</h5>
        </div>
        <div class="card-block">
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
                            <tbody>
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
                </div>
                {{--  --}}

            {{-- </form> --}}

              {{-- <button class="btn btn-primary btn-sm" id="simpan">Simpan</button> --}}
        </div>
    </div>
</x-app-layout>

@push('js')
{{-- <script src={{asset("dist/js/dropzone.min.js")}}></script> --}}
<script src={{asset("dist/js/select2.min.js")}}></script>
<script>
     $(document).ready(function (){
        console.log('Aktif');
        $('.js-example-basic').select2();
        // toastr.info('Form Input Arsip')
    });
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
                status: $('#status').val(),
                "_token" : "{{csrf_token()}}"
            }

            // console.log(data);
        simpan(data)
    })

    function simpan(data) {

        // datastring.push({  name :'_token', value:'{{csrf_token()}}'})

            $.ajax({
                type: "POST",
                url: "{{route('storePaket')}}",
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
                        }).then(function() {
                            window.location.replace('/datapaket');
                        });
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

</script>
