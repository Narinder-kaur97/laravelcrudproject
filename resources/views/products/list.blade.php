<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>simple laravel11 crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="bg-dark py-3" >
        <h3 class="text-white text-center">simple laravel11 crud</h3>
    </div>
    <div class="container">
        <div class="justyfy-content-center mt-4">
            <div class="col-md-10 d-flex justify-content-end" ></div>
            <a href="{{route('products.create')}}">create</a>

        </div>
        <div class="row d=flex justify-content-center">
            <div class="col-md-10">
                @if(session('success'))
               <div class="alert alert-success">
                {{ session('success') }}
               </div>
                @endif
            </div>
            <div class="col-md-10">
                <div class="card border-0 shadow-lg my-3">
                    <div class="card-header bg-dark">
                        <h3 class="text-white">Products</h3>
                    </div>
                    <div class="cars-body">
                        <table class="table">
                            <tr>
                                <th>Id</th>
                                <th></th>
                                <th>Nmae</th>
                                <th>Sku</th>
                                <th>Price</th>
                                 <th>Created at</th>
                                 <th>Action</th>
                            </tr>
                            @if ($products->isNotEmpty())
                            @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id}}</td>
                              <td>
    @if ($product->image != "")
        <img width="50" src="{{ asset('uploads/products/' . $product->image) }}" alt="">
    @endif
</td>

                                <td>{{ $product->name}}</td>
                                <td>{{ $product->sku}}</td>
                                <td>{{ $product->price}}</td>
                                <td>{{ \Carbon\Carbon::parse($product->created_at)->format('d M, y') }}</td>

                                <td>
                                    <a href="{{ route('products.edit',$product->id) }}" class="btn btn-dark">Edit</a>
                                    <a href="javascript:void(0);" onclick="deleteProduct({{ $product->id }})" class="btn btn-danger">
        Delete
    </a>

    <form id="delete-product-form-{{ $product->id }}" 
          action="{{ route('products.destroy', $product->id) }}" 
          method="POST" 
          style="display: none;">
        @csrf
        @method('DELETE')
    </form>
                                </td>
                            </tr>
                            @endforeach
                            @endif

                        </table>

                    </div>
                 

                </div>

            </div>

        </div>

    </div>
  </body>
</html>
<script>
    function deleteProduct(id){
        if (confirm("Are you sure you want to delete product")){
            document.getElementById("delete-product-form-"+id).submit();
        }
        
    }
</script>