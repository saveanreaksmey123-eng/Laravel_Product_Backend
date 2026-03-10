@extends("components.index")

@section("content")
    <h1>Edit Page</h1>

    <div class="row">
    <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <form class="forms-sample formCreateProduct" action="{{ route('products_update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                      <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" value="{{ $product->name != null ? $product->name : '' }}" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Product Name">
                        @error("name")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="price">Product Price</label>
                        <input type="number" value="{{ $product->price != null ? $product->price : 0 }}" name="price" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="Product Price">
                        @error("price")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="qty">Quantity</label>
                        <input type="number" value="{{ $product->qty != null ? $product->qty : 0 }}" class="form-control @error('qty') is-invalid @enderror" id="qty" name="qty" placeholder="Quantity">
                        @error("qty")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="form-group">                                              
                        <label>File upload</label>
                        <input type="text" name="old_image" value="{{ $product->image }}">
                        <input type="file" name="image" class="form-control" id="image">         
                        <p></p> 
                        <div>
                            @if ($product->image == true)
                                <img src="{{ asset('uploads/' . $product->image) }}" alt="" width="100px" height="100px">
                            @endif
                        </div>   
                      </div>                      
                      <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" rows="2" name="description">{{ $product->description }}</textarea>
                        @error("description")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                      </div>
                      <button type="submit" onclick="storeProduct('.formCreateProduct')" class="btn btn-success mr-2" id="btn">Update</button>
                      <a href="{{ route('products_list') }}" class="btn btn-light">Back</a>
                    </form>
                  </div>
            </div>
        </div>
    </div>
@endsection