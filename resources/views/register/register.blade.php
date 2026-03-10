<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>
<body>
    
    <div class="container-fluid d-flex justify-content-center align-items-center w-50" style="height: 100vh;">
        <div class="container bg-body-secondary p-5 rounded-5">
            <form action="{{ route('register.post') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-sm-12">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control my-2 @error('username') is-invalid @enderror" placeholder="Input username">
                        @error("username")
                            <p class="text-warning">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control my-2 @error('email') is-invalid @enderror" placeholder="Input email">
                        @error("email")
                            <p class="text-warning">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control my-2 @error('password') is-invalid @enderror" placeholder="Input password">
                        @error("password")
                            <p class="text-warning">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <label for="confirm_password" class="form-label my-2">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control @error('confirm_password') is-invalid @enderror" placeholder="Input confirm password">
                        @error("confirm_password")
                            <p class="text-warning">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="row my-3">
                    <div class="col-sm-12">
                        <input type="submit" value="Register" id="btn-register" class="btn btn-primary">
                    </div>
                </div>
            </form>
            <div class="d-flex justify-content-center">
                <p><b>Already have and account? </b> <a href="{{ route('login') }}" class="text-decoration-none text-black">Login</a></p>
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
            $("#btn-register").click(function(event){
                event.preventDefault();
                let username = $("#username").val();
                let email = $("#email").val();
                let password = $("#password").val();
                let confirm_password = $("#confirm_password").val();

                $.ajax({
                    url: "{{ route('register.post') }}",
                    type: "POST",
                    dataType: "JSON",
                    data: {
                        username: username,
                        email: email,
                        password: password,
                        confirm_password: confirm_password
                    },
                    success: function(data, status){
                        window.location.href = "{{ route('login') }}";
                    },
                    error:function(xhr, status, error){

                    }
                });
            });
        });
    </script>
</body>
</html>