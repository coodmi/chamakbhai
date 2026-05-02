@extends('frontend.master')

@section('content')
    <!-- login__section__start -->
    <div class="login-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-md-8 offset-md-2" data-aos="fade-up">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ session('error') }}
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <ul class="nav tab__button__wrap text-center" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#login"
                                type="button">Login</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#signUp"
                                type="button">Sign up</button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">
                    <div class="tab-pane fade active show" id="login" role="tabpanel" aria-labelledby="login">
                        <div class="col-xl-8 col-md-8 offset-md-2">
                            <div class="loginarea__wraper">
                                <div class="login__heading">
                                    <h5 class="login__title">Login as Job Seeker</h5>
                                    <p class="login__description">Don't have an account yet? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Sign up for free</a></p>
                                </div>

                                <form action="{{ route('jobSeekerLoginSubmit') }}" method="post">
                                    @csrf
                                    <div class="login__form">
                                        <label class="form__label" for="login_Email">Email</label>
                                        <input class="common__login__input @error('login_email') is-invalid @enderror"
                                            id="login_Email" type="email" name="login_email" placeholder="Your email"
                                            autocomplete="email" />
                                        @error('login_email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong><small>{{ $message }}</small></strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="login__form">
                                        <label class="form__label" for="login_Password">Password</label>
                                        <input class="common__login__input @error('login_password') is-invalid @enderror"
                                            id="login_Password" type="password" name="login_password" placeholder="Password"
                                            autocomplete="current-password" />
                                        @error('login_password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong><small>{{ $message }}</small></strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                        <div class="form__check">
                                            <input id="forgot" type="checkbox" />
                                            <label for="forgot"> Remember me</label>
                                        </div>
                                        <div class="text-end login__form__link">
                                            <a href="{{ route('jobSeeker.forgot.password') }}">Forgot your password?</a>
                                        </div>
                                    </div>
                                    <div class="login__button">
                                        <button class="default__button">Log In</button>
                                    </div>
                                </form>

                                <div class="login__social__option d-none">
                                    <p>or Log-in with</p>

                                    <ul class="login__social__btn">
                                        <li>
                                            <a class="default__button login__button__1" href="#"><i
                                                    class="icofont-facebook"></i> Facebook</a>
                                        </li>
                                        <li>
                                            <a class="default__button" href="#"><i class="icofont-google-plus"></i>
                                                Google</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="signUp" role="tabpanel" aria-labelledby="signUp">
                        <div class="col-xl-8 offset-md-2">
                            <div class="loginarea__wraper">
                                <div class="login__heading">
                                    <h5 class="login__title">Sign Up as Job Seeker</h5>
                                    <p class="login__description">Already have an account? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Log In</a></p>
                                </div>

                                <form action="{{ route('jobSeekerRegister') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="First_name">First Name</label>
                                                <input
                                                    class="common__login__input @error('first_name') is-invalid @enderror"
                                                    id="First_name" type="text" name="first_name"
                                                    placeholder="First Name" autocomplete="name" />
                                                @error('first_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="Last_name">Last Name</label>
                                                <input
                                                    class="common__login__input @error('last_name') is-invalid @enderror"
                                                    id="Last_name" type="text" name="last_name"
                                                    placeholder="Last Name" autocomplete="additional-name" />
                                                @error('last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="Email">Email</label>
                                                <input class="common__login__input @error('email') is-invalid @enderror"
                                                    id="Email" type="email" name="email"
                                                    placeholder="Your Email" autocomplete="email" />
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="Phone">Phone</label>
                                                <input class="common__login__input @error('phone') is-invalid @enderror"
                                                    id="Phone" type="phone" name="phone" placeholder="Phone"
                                                    autocomplete="tel" />
                                                @error('phone')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="Password">Password</label>
                                                <input class="common__login__input @error('password') is-invalid @enderror"
                                                    id="Password" type="password" name="password"
                                                    placeholder="Password" />
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label" for="Re_password">Re-Enter Password</label>
                                                <input
                                                    class="common__login__input @error('retype_password') is-invalid @enderror"
                                                    id="Re_password" type="password" name="retype_password"
                                                    placeholder="Re-Enter Password" />
                                                @error('retype_password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong><small>{{ $message }}</small></strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div style="font-size: small">
                                            <div id="password-message" class="text-danger mt-2"></div>
                                            <ul id="password-requirements" class="text-danger"></ul>
                                        </div>
                                    </div>

                                    <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                        <div class="form__check"><input id="accept_pp" type="checkbox" /> <label
                                                for="accept_pp">Accept the Terms and Privacy Policy</label></div>
                                    </div>
                                    <div class="login__button">
                                        <button class="default__button"> Sign Up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- login__section__end -->
    @push('script')
        <script>
            const passwordInput = document.getElementById('Password');
            const rePasswordInput = document.getElementById('Re_password');
            const messageDiv = document.getElementById('password-message');
            const requirementsList = document.getElementById('password-requirements');

            function checkPasswordRequirements() {
                const password = passwordInput.value;
                requirementsList.innerHTML = '';

                const requirements = [];
                if (password.length < 8) {
                    requirements.push('At least 8 characters long.');
                }
                if (!/(?=.*[A-Z])(?=.*[a-z])/.test(password)) {
                    requirements.push('At least one uppercase and one lowercase letter.');
                }
                if (!/(?=.*[0-9])(?=.*[!@#$%^&*(),.?":{}|<>])/.test(password)) {
                    requirements.push('At least one number and one special character.');
                }

                requirements.forEach(req => {
                    const li = document.createElement('li');
                    const icon = document.createElement('i');
                    icon.className = 'fas fa-check';
                    li.appendChild(icon);

                    li.appendChild(document.createTextNode(' ' + req));
                    requirementsList.appendChild(li);
                });
            }

            function validatePasswordsMatch() {
                const password = passwordInput.value;
                const rePassword = rePasswordInput.value;

                if (!password) {
                    messageDiv.textContent = 'Please fill in the password field first.';
                    messageDiv.style.color = 'red';
                    return;
                }

                if (password !== rePassword) {
                    messageDiv.textContent = 'Passwords do not match.';
                    messageDiv.style.color = 'red';
                } else {
                    messageDiv.textContent = '';
                }
            }

            passwordInput.addEventListener('input', checkPasswordRequirements);
            rePasswordInput.addEventListener('input', validatePasswordsMatch);
        </script>
    @endpush
@endsection
