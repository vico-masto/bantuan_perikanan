// drop
    let token = $('meta[name="csrf-token"]').attr('content')

    Dropzone.options.formTambah = { // camelized version of the `id`
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 5, // MB
        url : "http://127.0.0.1:8000/simpanBiodata",
        addRemoveLinks: true,
        autoDiscover: false,
        uploadMultiple: true,
        parallelUploads: 10,
        maxFiles: 10,
        acceptedFiles: ".jpeg,.jpg,.png,.pdf",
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
                    myDropzone.removeFile(files);
                    toastr.error(response.text,{
                        positionClass: "toast-top-full-width",
                    })
                });
                this.on("error", function(file, response) {
                    // myDropzone.removeFile(file);
                    // toastr.error(response.text,{
                    //     positionClass: "toast-top-full-width",
                    // })
                });
                this.on("success", function(file,res) {
                    console.log(res.data);
                    // toastr.success(res.text,{
                    //     timeOut: 2000,
                    //     preventDuplicates: true,
                    //     positionClass: "toast-top-full-width",
                    //     // Redirect
                    //     // onHidden: function() {
                    //     //     window.location.href = '/';
                    //     // }
                    // })
                    $('#formTambah')[0].reset()
                    // $('#seksi').empty()
                    myDropzone.removeFile(file);
                });
            }

        }
s
