@extends('admin.layout.app');

@section('content')
<div class="card  mb-3">
    <div class="card-header">
        <h2 class="mb-0 ">Create Product</h2>
    </div>
</div>

<div class="row border ">
    <form action="" method="POST" id="productForm" name="productForm">
        <div class="d-flex flex-row gap-2 border">

            <div class="col-md-8">
                <div class="card ">
                    <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" id="title" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                                    <p class="form-text"></p>
                                    
                                </div>
                                <div class="col-lg-6">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" name="slug" readonly class="form-control" id="slug" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                                    <p class="form-text"></p>
                                </div>
    
                                <div class="col-lg-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="summernote" id="description" ></textarea>
                                </div>
                            </div>
                    </div>
                </div>
            </div> 
            
            
            <div class="col-md-4 border">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Product Status</h5>
                        {{-- <label for="status" class="form-label">Product Status</label> --}}
                            <select class="form-select" name="status" id="status" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="1">Active</option>
                                <option value="0">Block</option>
                            </select>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Product Category</h5>
                        <label for="status" class="form-label fw-bold">Category</label>
                            <select class="form-select mb-3" name="category" id="category" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="">Select a Category</option>
                                @if ($categories -> isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                @endif
                                
                            </select>
                            <label for="sub_category" class="form-label fw-bold">Sub Category</label>
                            <select class="form-select" name="sub_category" id="sub_category" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="">Select a Sub Category</option>
                            </select>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Product Brand</h5>
                        <label for="status" class="form-label fw-bold">Category</label>
                            <select class="form-select mb-3" name="category" id="category" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="">Select a Category</option>
                                @if ($categories -> isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                @endif
                                
                            </select>
                            <label for="sub_category" class="form-label fw-bold">Sub Category</label>
                            <select class="form-select" name="sub_category" id="sub_category" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="">Select a Sub Category</option>
                            </select>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>featured Product</h5>
                        <label for="is_featured" class="form-label fw-bold">Featured Product</label>
                            <select class="form-select mb-3" name="is_featured" id="is_featured" aria-label="Default select example" fdprocessedid="ga2d5t">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                    </div>
                </div>
            </div>
        </div>
            
        <div class="col-md-8  ">
            <div class="card mb-3">
                <div class="card-body">
                        <div class="col-lg-12">
                            <label class="form-label ">Media</label>
                            <div id="imageDropzone" class="dropzone border border-dashed rounded p-5 text-center">
                                <div class="dz-message">Drop files here or click to upload</div>
                            </div>
                        </div>
                        <input type="hidden" name="image_id" id="image_id" value="">
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Pricing</h5>
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="slug" class="form-label">Price</label>
                            <input type="text" name="price"  class="form-control" id="price" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                            <p class="form-text"></p>
                        </div>
                        <div class="col-lg-6">
                            <label for="slug" class="form-label">Compare at Price</label>
                            <input type="text" name="compare_price"  class="form-control" id="compare_price" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                            <p class="form-text">To show a reduced price, move the product’s original price into Compare at price. Enter a lower value into Price.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Inventory</h5>
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <label for="sku" class="form-label">SKU (Stock Keeping Unit)</label>
                            <input type="text" name="sku"  class="form-control" id="sku" placeholder="" aria-describedby="defaultFormControlHelp" fdprocessedid="6ncxlh">
                            <p class=""></p>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <label for="barcode" class="form-label">Barcode</label>
                            <input type="text" name="barcode"  class="form-control" id="barcode" placeholder="barcode" >
                        </div>
                        <div class="col-md-12">
                            <div class="mt-3">
                                <input type="hidden" name="track_qty" value="No">
                                <input class="track_qty" type="checkbox" id="track_qty" name="track_qty" value="Yes" checked>
                                <label for="track_qty" class="form-check-label">Track Quantity</label>
                            </div>
                            <div class="mt-3">
                                <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty">
                                

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-10 mt-4">
                            <button type="submit" class="btn btn-primary" fdprocessedid="9a4bc">Create</button>
                            <a href="{{route('categories.index')}}" class="btn btn-secondary ">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


@endsection

@section('customJs')

<script>
    $("#productForm").submit(function(event){
        event.preventDefault();
        var formArray = $(this).serializeArray();

        $.ajax({
            url: '{{ route("products.store")}}',
            type: 'POST',
            data: formArray,
            dataType: 'json',
            success: function(response){

                if(response['status'] == true){

                } else {
                    var errors = response['errors'];

                    // if(errors['title']){
                    //     $('#title').addClass('is-invalid')
                    //     .siblings('p')
                    //     .addClass('invalid-feedback')
                    //     .html(errors['title']);
                    // } else {
                    //     $('title').removeClass('is-invalid')
                    //     .siblings('p')
                    //     .removeClass('invalid-feedback')
                    //     .html("");
                    // }

                    $(".error").removeClass('invalid-feedback').html('');

                    $.each(errors, function(key, value){
                        $(`#${key}`).addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(value);
                    });

                }

            },error: function(){
                
            }
        })
    })


    $("#category").change(function(){
        event.preventDefault();
        var category_id = $(this).val();
        $.ajax({
                url: '{{ route("product-subcategories.index")}}',
                type: 'get',
                data: {category_id: category_id},
                dataType: 'json',
                success: function(response){
                    $('#sub_category').find("option").not(":first").remove();
                    $.each(response["subCategories"], function(key, item){
                        $('#sub_category').append(`<option value='${item.id}'>${item.name}</option>`)
                    })

                },
                error:function(){
                    console.log('something wrong');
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