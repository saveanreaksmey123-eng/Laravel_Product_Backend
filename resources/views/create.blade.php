@extends("components.index")

@section("content")
    
    <div class="d-flex justify-content-between align-items-center">
        <h1>Create Page</h1>
        <a href="/products" class="btn btn-outline-danger">Back</a>
    </div>

    <div class="row">
    <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <form class="forms-sample formCreateProduct" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Product Name">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="price">Product Price</label>
                        <input type="number" name="price" class="form-control" id="price" placeholder="Product Price">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="qty">Quantity</label>
                        <input type="number" class="form-control" id="qty" name="qty" placeholder="Quantity">
                        <p></p>
                      </div>
                      <div class="form-group">                                              
                        <label>File upload</label>
                        <input type="file" name="image" class="form-control" id="image">         
                        <p></p>    
                      </div>                      
                      <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" rows="2" name="description"></textarea>
                        <p></p>
                      </div>
                      <button type="button" onclick="storeProduct('.formCreateProduct')" class="btn btn-success mr-2" id="btn">Submit</button>
                      <button type="reset" class="btn btn-light">Cancel</button>
                    </form>
                  </div>
            </div>
        </div>
    </div>
@endsection

@section("scripts")
  <script>
    const storeProduct = (form) => {
      let payloads = new FormData($(form)[0]);

      $.ajax({
        type: "POST",
        url: "{{ route('products_post') }}",
        data: payloads,
        dataType: "json",
        processData: false,
        contentType: false,
        success: function(response){
          if(response.status == 200){
            $(form).trigger("reset");
            $("input").removeClass("is-invalid");
            $("input").siblings("p").removeClass("text-danger").text("");
            window.location.href = "{{ route('products_list') }}";
          }else{
            if(response.errors.name){
              $("#name").addClass("is-invalid");
              $("#name").siblings("p").text(response.errors.name[0]).addClass("text-danger");
            }else{
              $("#name").removeClass("is-invalid");
              $("#name").siblings("p").text("").removeClass("text-danger");
            }

            if(response.errors.price){
              $("#price").addClass("is-invalid");
              $("#price").siblings("p").text(response.errors.price[0]).addClass("text-danger");
            }else{
              $("#price").removeClass("is-invalid");
              $("#price").siblings("p").text("").removeClass("text-danger");
            }

            if(response.errors.qty){
              $("#qty").addClass("is-invalid");
              $("#qty").siblings("p").text(response.errors.qty[0]).addClass("text-danger");
            }else{
              $("#qty").removeClass("is-invalid");
              $("#qty").siblings("p").text("").removeClass("text-danger");
            }
            if(response.errors.image){
              $("#image").addClass("is-invalid");
              $("#image").siblings("p").text(response.errors.image[0]).addClass("text-danger");
            }else{
              $("#image").removeClass("is-invalid");
              $("#image").siblings("p").text("").removeClass("text-danger");
            }
            if(response.errors.description){
              $("#description").addClass("is-invalid");
              $("#description").siblings("p").text(response.errors.description[0]).addClass("text-danger");
            }else{
              $("#description").removeClass("is-invalid");
              $("#description").siblings("p").text("").removeClass("text-danger");
            }
          }
        }
      });
    } 
  </script>
@endsection