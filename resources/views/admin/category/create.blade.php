@extends('admin.layout.app');

@section('content')

<div class="row">
    
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="mb-0">Create Category</h2>
          <a class="btn btn-secondary m-5" href="{{route('categories.index')}}">Back</a>
        </div>
    
        <div class="card-body">
            <form action="" method="POST" id="categoryForm" name="categoryForm">
                <div class="row">

                  <div class="col-lg-6">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" name="name" class="form-control" id="name" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>
                  <div class="col-lg-6">
                      <label for="slug" class="form-label">Slug</label>
                      <input type="text" name="slug" readonly class="form-control" id="slug" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>

                    

                <div class="col-lg-6">
                    <label>Image</label>
                    <div id="imageDropzone" class="dropzone border border-dashed rounded p-5 text-center">
                        <div class="dz-message">Drop files here or click to upload</div>
                    </div>
                </div>

                <input type="hidden" name="image_id" id="image_id" value="">


                  <div class="col-lg-6 mt-4">
                      <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status" aria-label="Default select example" fdprocessedid="ga2d5t">
                            <option value="1">Active</option>
                            <option value="0">Block</option>
                        </select>
                  </div>

                </div>
                <div class="row">

                    <div class="col-sm-10 mt-3">
                        <button type="submit" class="btn btn-primary" fdprocessedid="9a4bc">Create</button>
                        <a href="{{route('categories.index')}}" class="btn btn-secondary ">Cancel</a>
                    </div>
                </div>
            </form>
            
        </div>
      </div>
</div>



@endsection

@section('customJs')

<script>
    $("#categoryForm").submit(function(event){
        event.preventDefault();
        var element = $(this);

        $.ajax({
            url: '{{ route("categories.store")}}',
            type: 'POST',
            data: element.serializeArray(),
            dataType: 'json',
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
            success: function(response){

                if (response['status'] == true){

                    window.location.href="{{route('categories.index')}}";


                    $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");


                    $("#slug").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                }else{
                    var errors = response['errors'];
                    if(errors['name']){
                        $("#name").addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback').html(errors['name']);
                    }else{
                        $("#name").removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback').html("");
                    }
                }

                if(errors['slug']){
                    $("#slug").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback').html(errors['slug']);
                }else{
                    $("#slug").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");
                }

                

            },error: function(jqXHR,exception){
                console.log("something went wrong");
            }
        })
    })


    $("#name").change(function(){
        element = $(this);
        $.ajax({
                url: '{{ route("getSlug")}}',
                type: 'get',
                data: {title: element.val()},
                dataType: 'json',
                success: function(response){
                    if(response["status"] == true ){
                        $("#slug").val(response["slug"]);
                    }
                }
            })
    })


    Dropzone.autoDiscover = false;
    // const dropzone = $("#imageDropzone").dropzone({
    //     url:"{{route('temp-images.create')}}",
    //     maxFiles: 1,
    //     paramName: 'image',
    //     addRemoveLinks : true,
    //     acceptedFiles : "image/jpeg,image/png,image/gif",
    //     headers: {
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //     }, success: function(file,response){
    //         $('#image_id').val(response.image_id);

    //     },
    //     init: function(){
    //         this.on('addedfile',function(file){
    //             if(this.files.length > 1){
    //                 this.removeFile(this.files[0]);
    //             }
    //         });
    //     }
    // });
    new Dropzone("#imageDropzone",{
        url:"{{route('temp-images.create')}}",
        maxFiles: 1,
        paramName: 'image',
        addRemoveLinks : true,
        acceptedFiles : "image/jpeg,image/png,image/gif",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }, success: function(file,response){
            $('#image_id').val(response.image_id);

        },
        init: function(){
            this.on('addedfile',function(file){
                if(this.files.length > 1){
                    this.removeFile(this.files[0]);
                }
            });
        }
        
    });
</script>

@endsection