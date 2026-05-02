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
                </div>

                <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">
                    <div class="tab-pane fade active show" id="login" role="tabpanel" aria-labelledby="login">
                        <div class="col-xl-8 col-md-8 offset-md-2">
                            <div class="loginarea__wraper">
                                <div class="login__heading">
                                    <h5 class="login__title">Reset Password</h5>
                                    <p class="login__description">Don't have an account yet? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Sign up for free</a></p>
                                </div>

                                <form action="{{ route('jobSeeker.reset.password') }}" method="post">
                                    @csrf
                                    <div class="col-xl-12">
                                        <div class="login__form">
                                            <label class="form__label" for="Password">New Password</label>
                                            <input class="common__login__input @error('password') is-invalid @enderror"
                                                id="Password" type="password" name="password" placeholder="Password" />
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong><small>{{ $message }}</small></strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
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
                                    <div id="password-message" class="mb-2"></div> <!-- Message for password matching -->
                                    <ul id="password-requirements" class="text-danger"></ul>
                                    <!-- List for password requirements -->

                                    <input type="hidden" name="jobSeeker_slug" value="{{ $jobSeeker->slug }}">
                                    <div class="login__button">
                                        <button class="default__button">Update Password</button>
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
                    li.textContent = req; // Add the requirement text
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
