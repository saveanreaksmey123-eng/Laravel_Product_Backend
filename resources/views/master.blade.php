@extends("components.index")

@section("content")

    @if (Session::has("success"))
      <script>
        Swal.fire({
          title: "{{ Session::get('success') }}",
          icon: "success",
          draggable: true
        });
      </script>
    @endif
    

  <div class="container-fluid w-100">
    <div>
      <h1>Products Page</h1>
    </div>

    <form method="get">
        <input type="text" name="search" value="{{ Request::get('search') }}" placeholder="Enter for search name" id="search" class="form-control my-2" style="height: 50px; font-size: 18px;">
        <input type="submit" value="Search" class="btn btn-primary p-2 my-2" style="font-size: 18px;">
    </form>
</div>

<div class="col-md-12 grid-margin">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">List Products</h4>
                <a href="/products/create" class="btn btn-primary font-bold">New Product</a>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Product ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      @if ($name == true)
                    <tr>
                        <td colspan="7" class="text-center text-danger">{{ $name }}</td>
                    </tr>
                    @else
                        @foreach ($products as $product)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input product-check" style="transform: scale(2);" value="{{ $product->id }}">
                            </td>
                            <td>{{ $product->id }}</td>
                            <td>
                                <img src="{{ asset('uploads/' . $product->image) }}" style="width: 100px; height: 100px;">
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->qty }}</td>
                            <td>
                                <a href="{{ route('products_edit', $product->id) }}" class="btn btn-outline-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <!-- <button type="button" class="btn btn-outline-danger delete"><i class="fa-solid fa-trash" ></i>  Delete</button> -->
                                 <!-- <button class="btn btn-danger delete" data-url="{{ route('products_delete', $product->id) }}">
                                    <i class="fa-solid fa-trash" ></i> Delete
                                </button> -->
                                <button class="btn btn-danger delete" data-url="/delete/{{ $product->id }}">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                                <a href="{{ route('download.pdf', $product->id) }}" class="btn btn-success">Download Pdf</a>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal-{{ $product->id }}">
                                    Details
                                </button>

                            </td>
                            <!-- Modal -->
                                <div class="modal fade" id="exampleModal-{{ $product->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5 text-center" id="exampleModalLabel">Product Details</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body d-flex justify-content-center align-items-center ">
                                        <div >
                                            <p style="font-size: 25px;">Product ID: {{ $product->id }}</p>
                                            <p style="font-size: 25px;">Product Name: {{ $product->name }}</p>
                                            <p style="font-size: 25px;">Price: {{ $product->price }}</p>
                                            <p style="font-size: 25px;">Quantity: {{ $product->qty }}</p>
                                            <img src="{{ asset('uploads/' . $product->image) }}" style="width: 100px; height: 100px;">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </div>
                                </div>
                        </tr>
                        @endforeach
                      @endif
                    </tbody>
                </table>

                <div class="my-3">
                    {{ $products->links() }}
                </div>

                <div class="text-center mt-3">
                    <button class="btn btn-danger d-none" id="multipleDeleteBtn" data-id="">Multiple Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Button trigger modal -->




<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        }
    });

    $(document).ready(function () {
        $(".product-check").change(function () {
            let selectedIds = [];
            $(".product-check:checked").each(function () {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length > 1) {
                $("#multipleDeleteBtn").removeClass("d-none");
                $("#multipleDeleteBtn").attr("data-id", selectedIds.join(","));
            } else {
                $("#multipleDeleteBtn").addClass("d-none");
            }
        });

        $("#multipleDeleteBtn").on("click", function () {
            let ids = $(this).attr("data-id");

            if (confirm("Are you sure you want to delete these products?")) {
                $.ajax({
                    url: "{{ route('products.multiple.delete') }}",
                    type: "POST",
                    data: { id: ids },
                    success: function (response) {
                        if (response.status === 200) {
                            location.reload();
                        }
                    }
                });
            }
        });
    });
</script>

 <script>

    $(document).ready(function () {
        $(".delete").click(function () {
            const deleteUrl = $(this).data("url"); // ✅ this is correct now

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });

            swalWithBootstrapButtons.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl; // ✅ Use the correct URL
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: "Cancelled",
                        text: "Your data is safe :)",
                        icon: "error"
                    });
                }
            });
        });
    });
        
</script>

@endsection

