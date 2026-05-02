@extends('frontend.master')

@section('content')
    <!-- login__section__start -->
    <div class="login-section" id="app">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-md-8 offset-md-2" data-aos="fade-up">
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
                                    <h5 class="login__title">Login as Trainer</h5>
                                    <p class="login__description">Don't have an account yet? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Sign up for free</a></p>
                                </div>

                                <form action="{{ route('trainerLoginSubmit') }}" method="post">
                                    @csrf
                                    <div class="login__form">
                                        <label class="form__label" for="login_Email">Email</label>
                                        <input class="common__login__input @error('login_email') is-invalid @enderror"
                                            id="login_Email" type="email" name="login_email" placeholder="Your email"
                                            autocomplete="email" />
                                    </div>
                                    <div class="login__form">
                                        <label class="form__label" for="login_Password">Password</label>
                                        <input class="common__login__input @error('login_password') is-invalid @enderror"
                                            id="login_Password" type="password" name="login_password" placeholder="Password"
                                            autocomplete="current-password" />
                                    </div>
                                    <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                        <div class="form__check">
                                            <input id="forgot" type="checkbox" />
                                            <label for="forgot"> Remember me</label>
                                        </div>
                                        <div class="text-end login__form__link">
                                            <a href="{{ route('trainer.forgot.password') }}">Forgot your password?</a>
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
                                    <h5 class="login__title">Sign Up as Trainer</h5>
                                    <p class="login__description">Already have an account? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Log In</a></p>
                                </div>

                                <trainer-register></trainer-register>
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
