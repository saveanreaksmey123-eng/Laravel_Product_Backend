<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    
    <div class="container-fluid d-flex justify-content-center align-items-center w-50" style="height: 100vh;">
        <div class="container bg-body-secondary p-5 rounded-5">
            @if(Session::has("status"))
                <script>
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: "Your work has been saved",
                        showConfirmButton: false,
                        timer: 1500
                    });
                </script>
            @endif
            @if(Session::has("error"))
                <script>
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "{{ Session::get('error') }}",
                        footer: '<a href="#">Why do I have this issue?</a>'
                        });
                </script>
            @endif
            <form action="{{ route('login.post') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-sm-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control my-2" placeholder="Input email">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control my-2" placeholder="Input password">
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <label for="confirm_password" class="form-label my-2">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Input confirm password">
                    </div>
                </div>
                <div class="row my-3">
                    <div class="col-sm-12">
                        <input type="submit" value="Login" id="btn-login" class="btn btn-primary">
                    </div>
                </div>
            </form>
            <div class="d-flex justify-content-between">
                <div class="d-flex">
                    <div>
                        <input type="checkbox" id="isCheck" class="form-check ">
                    </div>
                    <div>
                        <label for="isCheck" class="form-label mx-2">Keep me signed in</label>
                    </div>
                </div>
                <div>
                    <a href="#" class="text-decoration-none text-black">Forgot Password</a>
                </div>
            </div>
             <div class="my-1">
                <a href="#" class="btn btn-light d-block py-2 my-2">Login With Google</a>
            </div>
            <div class="d-flex justify-content-center">
                <p><b>Not a member ? </b> <a href="#" class="text-decoration-none text-black">Create new account</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script>
        $(document).ready(function(){
            $("#btn-login").click(function(e){
                e.preventDefault();
                $.ajax({
                    url: "{{ route('login.post') }}",
                    type: "POST",
                    dataType: "JSON",
                    data: {
                        email: $("#email").val(),
                        password: $("#password").val(),
                        confirm_password: $("#confirm_password").val()
                    },
                    success: function(data, status){
                        window.location.href = "{{ route('products_list') }}";
                    },            
                    error: function(xhr, status, error){
                        alert(`Error: ${error}, status: ${status}`);
                    }
                });
            });
        });
    </script>
</body>
</html>