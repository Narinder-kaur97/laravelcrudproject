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
            <a href="{{route('products.index')}}">Back</a>

        </div>
        <div class="row d=flex justyfy-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-lg my-3">
                    <div class="card-header bg-dark">
                        <h3 class="text-white">Edit Product</h3>
                    </div>
                    <form enctype="multipart/form-data" action="{{ route('products.update',$product->id) }}" method="post">
                        @method('put')
                        @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="" class="form-label h5">Name</label>
                            <input value="{{old('name',$product->name)}}" type="text" class="form-control form-controll-lg" paceholder="Name" name="name">
                            @error('name')
                            <p>{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label h5">Sku</label>
                            <input value="{{old('sku',$product->sku)}}" type="text" class="form-control form-controll-lg" paceholder="Sku" name="sku">
                             @error('sku')
                            <p>{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label h5">Price</label>
                            <input value="{{old('price',$product->price)}}" type="text" class="form-control form-controll-lg" paceholder="Price" name="price">
                             @error('price')
                            <p>{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label h5">Description</label>
                            <textarea value="{{old('description',$product->descripion)}}" placeholder="Description" class="form-control" name="description" cols="30" rows="5"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label h5">Image</label>
                            <input type="file" class="form-control form-controll-lg" paceholder="Price" name="image">
                            @if ($product->image != "")
                            <img class="w-50 my-3" src="{{ asset('uploads/products/' . $product->image) }}" alt="">
                             @endif
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-lg btn-primary">Update</button>

                        </div>

                    </div>
                   </form>

                </div>

            </div>

        </div>

    </div>
  </body>
</html>