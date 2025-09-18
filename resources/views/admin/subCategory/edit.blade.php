@extends('admin.layout.app');

@section('content')

<div class="row">
    
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h2 class="mb-0">Edit Sub-Category</h2>
          <a class="btn btn-secondary m-5" href="{{route('sub-categories.index')}}">Back</a>
        </div>
    
        <div class="card-body">
            <form action="" method="POST" id="subCategoryForm" name="subCategoryForm">
                <div class="row">

                  <div class="col-lg-6">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" name="name" class="form-control" value="{{$subCategory->name}}" id="name" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>
                  <div class="col-lg-6">
                      <label for="category" class="form-label">Category</label>
                      <select name="category" class="form-select" id="category">
                        <option value="">Select a Category</option>
                        @if ($categories->isNotEmpty())
                            @foreach ($categories as $category )
                                <option {{($subCategory->category_id == $category->id) ? 'selected' : '' }} value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                            
                        @endif
                      </select>
                      <p class="form-text"></p>
                  </div>
                  <div class="col-lg-6">
                      <label for="slug" class="form-label">Slug</label>
                      <input type="text" name="slug" readonly class="form-control" value="{{$subCategory->slug}}" id="slug" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                      <p class="form-text"></p>
                  </div>

                  <div class="col-lg-6">
                      <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status" aria-label="Default select example" fdprocessedid="ga2d5t">
                            <option {{($subCategory->status == 1) ? 'selected' : '' }} value="1">Active</option>
                            <option {{($subCategory->status == 0) ? 'selected' : '' }} value="0">Block</option>
                        </select>
                  </div>

                

                </div>
                <div class="row">

                    <div class="col-sm-10 mt-3">
                        <button type="submit" class="btn btn-primary" fdprocessedid="9a4bc">Create</button>
                        <a href="{{route('sub-categories.index')}}" class="btn btn-secondary ">Cancel</a>
                    </div>
                </div>
            </form>
            
        </div>
      </div>
</div>



@endsection

@section('customJs')

<script>
    $("#subCategoryForm").submit(function(event){
        event.preventDefault();
        var element = $(this);

        $.ajax({
            url: '{{ route("sub-categories.update",$subCategory->id)}}',
            type: 'PUT',
            data: element.serializeArray(),
            dataType: 'json',
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
            success: function(response){

                if (response['status'] == true){

                    window.location.href="{{route('sub-categories.index')}}";


                    $("#name").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");


                    $("#slug").removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback').html("");

                    $("#category").removeClass('is-invalid')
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

                if(errors['category']){
                    $("#category").addClass('is-invalid')
                    .siblings('p')
                    .addClass('invalid-feedback').html(errors['category']);
                }else{
                    $("#category").removeClass('is-invalid')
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
</script>

@endsection