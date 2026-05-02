<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/auth.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

</head>

<body>
    <!-- SignUp__Template -->
    <section class="auth">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 ">
                    <div class="left-card card">
                        <img src="{{ asset('frontend/assets/images/auth/login.png') }}" class="img-fluid" alt="Login">
                    </div>
                </div>
                <div class="col-md-6 ">
                    
                    <div class="right-card card">
                        <a href="{{ url('/') }}">
                            <div class="auth-logo">
                                <img src="{{ asset('frontend/assets/images/auth/auth-logo.png') }}" class="img-fluid" alt="auth-logo">
                            </div>
                        </a>
                        
                        <div class="title">
                            <h3>Welcome</h3>
                            <p>jump into the best learning platform in Bangladesh</p>
                        </div>
                        @if(session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success</strong> {{ session()->get('success') }}.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        <form action="{{ route('student.register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="FullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" id="FullName" placeholder="Enter your name" required>
                                <span class="text-danger">{{ $errors->has('name') ? $errors->first('name') : ' ' }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
                                <span class="text-danger">{{ $errors->has('email') ? $errors->first('email') : ' ' }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter your phone" required>
                                <span class="text-danger">{{ $errors->has('phone') ? $errors->first('phone') : ' ' }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="PasswordField2" class="form-label">Password</label>
                                <div class="custom-group">
                                    <input type="password" name="password" placeholder="Enter password" class="form-control" id="PasswordField2" required>
                                    <i class="far fa-eye toggle-password" data-target="PasswordField2"></i>
                                    <span class="text-danger">{{ $errors->has('password') ? $errors->first('password') : ' ' }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="PasswordField3" class="form-label">Confirm Password</label>
                                <div class="custom-group">
                                    <input type="password" name="password_confirmation" placeholder="Enter password again" class="form-control" id="PasswordField3" required>
                                    <i class="far fa-eye toggle-password" data-target="PasswordField3"></i>
                                    <span class="text-danger">{{ $errors->has('password') ? $errors->first('password') : ' ' }}</span>
                                </div>
                            </div>
                            <div class="mb-3 links">
                                <button type="submit" class="btn-signup">Sign Up</button>
                            </div>
                            <div class="divider custom-divider">
                                <span>or</span>
                            </div>

                            <div class="mb-3 social-links d-none">
                                <a href="#">
                                    <img src="{{ asset('frontend/assets/images/auth/icon-gmail.png') }}" class="img-fluid" alt="icon-gmail">
                                    <span class="text-black">Sign in with Google</span>
                                </a>
                                <a href="#">
                                    <img src="{{ asset('frontend/assets/images/auth/icon-facebook.png') }}" class="img-fluid" alt="icon-facebook">
                                    <span>Login with Facebook</span>
                                </a>
                            </div>

                            <p class="mb-0 text-center extra-text">Already have an account ? <a href="{{ route('student.login') }}">Log In</a></p>



                            <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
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