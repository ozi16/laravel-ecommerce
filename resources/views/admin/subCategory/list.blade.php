@extends('admin.layout.app');

@section('content')

@include('admin.message')

<div class="card">

    <div class="d-flex justify-content-between align-items-center">
      <h2 class="card-header">Sub Categories</h2>
      <a class="btn btn-info m-5" href="{{route('sub-categories.create')}}">New Sub Category</a>
    </div>

    <form class="d-flex  col-lg-6 m-auto" method="get" >
      <div class="input-group">
        <button class="input-group-text" type="submit" ><i class="icon-base bx bx-search"></i></button>
        <input type="text" name="keyword" value="{{request('keyword')}}"  class="form-control" placeholder="Search..." fdprocessedid="x47i4e">
      </div>
    </form>
    
    <div class="table-responsive text-nowrap mt-4">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        
        <tbody class="table-border-bottom-0">
          @if ($subCategories -> isNotEmpty())
            @foreach ($subCategories as $subCategory )
                <tr>
                  <td> {{$subCategory->id}} </td>
                  <td> {{$subCategory->name}} </td>
                  <td> {{$subCategory->slug}} </td>
                  <td> {{$subCategory->categoryName}} </td>
                  
                  @if ($subCategory->status == 1)
                    <td><span class="badge bg-label-primary me-1">Active</span></td>
                  @else
                    <td><span class="badge bg-label-danger me-1">Block</span></td>
                  @endif
                  
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="icon-base bx bx-dots-vertical-rounded"></i></button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{route('sub-categories.edit',$subCategory->id)}}"><i class="icon-base bx bx-edit-alt me-1"></i> Edit</a>
                        <a class="dropdown-item" href="#" onclick="deleteSubCategory({{$subCategory->id}})"><i class="icon-base bx bx-trash me-1"></i> Delete</a>
                      </div>
                    </div>
                  </td>
                </tr>
            @endforeach
            
        @else
            <tr>
              <td colspan="5">Record Not Found</td>
            </tr>
        @endif
          
        </tbody>
      </table>
    </div>
    <div class="row">
            <div class="col-lg-12 mt-4 ">
              <div class="demo-inline-spacing">
                <!-- Basic Pagination -->
                <nav aria-label="Page navigation">
                  {{$subCategories->links()}}
                  {{-- <ul class="pagination justify-content-center">
                    <li class="page-item first">
                      <a class="page-link" href="javascript:void(0);"><i class="icon-base bx bx-chevrons-left icon-sm"></i></a>
                    </li>
                    <li class="page-item prev">
                      <a class="page-link" href="javascript:void(0);"><i class="icon-base bx bx-chevron-left icon-sm"></i></a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="javascript:void(0);">1</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="javascript:void(0);">2</a>
                    </li>
                    <li class="page-item active">
                      <a class="page-link" href="javascript:void(0);">3</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="javascript:void(0);">4</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="javascript:void(0);">5</a>
                    </li>
                    <li class="page-item next">
                      <a class="page-link" href="javascript:void(0);"><i class="icon-base bx bx-chevron-right icon-sm"></i></a>
                    </li>
                    <li class="page-item last">
                      <a class="page-link" href="javascript:void(0);"><i class="icon-base bx bx-chevrons-right icon-sm"></i></a>
                    </li>
                  </ul> --}}
                </nav>
                <!--/ Basic Pagination -->
              </div>
            </div>
          </div>
  </div>



@endsection

@section('customJs')
<script>
  function deleteSubCategory(id){
    var url = '{{route("sub-categories.delete","ID")}}'
    var newUrl = url.replace("ID",id)

    if (confirm("Are you sure want to delete")){
      $.ajax({
            url: newUrl,
            type: 'delete',
            data: {},
            dataType: 'json',
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                if (response['status']){
                    window.location.href="{{route('sub-categories.index')}}";
                }
            }
          })
    }
  }
</script>

@endsection