@extends('admin.layout.app');

@section('content')

<div class="row">
    
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="mb-0">Edit Category</h2>
          <a class="btn btn-secondary m-5" href="{{route('categories.index')}}">Back</a>
        </div>
    
        <div class="card-body">
            <form action="" method="put" id="categoryForm" name="categoryForm">
                <div class="row">

                  <div class="col-lg-6">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" name="name" class="form-control" id="name" value="{{$category->name}}" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>
                  <div class="col-lg-6">
                      <label for="slug" class="form-label">Slug</label>
                      <input type="text" name="slug" readonly class="form-control" value="{{$category->slug}}" id="slug" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>
                  

                    
                    <div class="col-lg-6">
                        <label class="form-label">Image</label>
                        <div id="imageDropzone" class="dropzone border border-dashed rounded p-5 text-center">
                            <div class="dz-message">Drop files here or click to upload</div>
                        </div>
                    </div>

                    <div class="col-lg-6 ">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status" aria-label="Default select example" fdprocessedid="ga2d5t">
                            <option {{($category->status == 1) ? 'selected' : ''}} value="1">Active</option>
                            <option {{($category->status == 0) ? 'selected' : ''}} value="0">Block</option>
                        </select>
                    </div>

                    {{-- untuk menampilkan gambar sebelumnya --}}
                    @if (!empty($category->image))
                        <div class="col-lg-6" >
                            <img width="150" src="{{asset('uploads/category/thumb/'.$category->image)}}" alt="">
                        </div>
                        
                    @endif

                    <input class="" type="hidden" name="image_id" id="image_id" value="">

                </div>
                <div class="row">

                    <div class="col-sm-10 mt-3">
                        <button type="submit" class="btn btn-primary" fdprocessedid="9a4bc">Update</button>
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
            url: '{{ route("categories.update",$category->id)}}',
            type: 'put',
            data: element.serializeArray(),
            dataType: 'json',
            success: function(response){
                $("button[type=submit]").prop('disabled',false);

                if (response['status'] == true){

                    window.location.href="{{route('categories.index')}}";

                    $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");


                    $("#slug").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                }else{

                    if (response['notFound'] == true){
                        window.location.href="{{route('categories.index')}}"
                    }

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