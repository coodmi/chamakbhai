<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/') }}/assets/css/auth.css">

    

</head>

<body>
    <!-- login__Template -->
    <section class="auth">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 ">
                    <div class="left-card card">
                        <img src="{{ asset('frontend/assets/images/auth/login.png') }}" class="img-fluid" alt="Login">
                    </div>
                </div>
                <div class="col-md-6 ">
                    
                    <!--<div class="alert alert-success alert-dismissible fade show" role="alert">-->
                    <!--    {{ session()->get('studentId') }}.-->
                    <!--    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>-->
                    <!--</div>-->
                    
                    
                    <div class="right-card card">
                        <a href="{{ url('/') }}">
                            <div class="auth-logo">
                                <img src="{{ asset('frontend/assets/images/auth/auth-logo.png') }}" class="img-fluid" alt="student logo">
                            </div>
                        </a>
                        <div class="title">
                            <h3>Set Password</h3>
                        </div>
                        <form action="{{ route('student.reset.password') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" id="password" 
                                placeholder="Enter your new password">
                                <span class="text-danger">{{ $errors->has('password') ? $errors->first('password') : ' ' }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" 
                                placeholder="Enter your password confirmation">
                                <span class="text-danger">{{ $errors->has('password_confirmation') ? $errors->first('password_confirmation') : ' ' }}</span>
                            </div>
                            
                            
                            
                            <div class="mb-3 links">
                                <button type="submit" class="btn-login">Set Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- login__Template -->



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    
    <script>
    document.querySelectorAll(".toggle-password").forEach(function(toggleIcon) {
        toggleIcon.addEventListener("click", function() {
            const targetFieldId = this.getAttribute("data-target");
            const passwordField = document.getElementById(targetFieldId);


            if (passwordField) {
                // Toggle the input type
                const type = passwordField.type === "password" ? "text" : "password";
                passwordField.type = type;

                // Toggle the icon class
                this.classList.toggle("fa-eye");
                this.classList.toggle("fa-eye-slash");
            }
        });
    });
</script>
</body>

</html>
