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
                                    <h5 class="login__title">Enter the OTP</h5>
                                    <p class="login__description">Don't have an account yet? <a href="#"
                                            data-bs-toggle="modal" data-bs-target="#registerModal">Sign up for free</a></p>
                                </div>

                                <form action="{{ route('recruiter.check.otp') }}" method="post">
                                    @csrf
                                    <div class="login__form">
                                        <label class="form__label">OTP</label>
                                        <input class="common__login__input @error('otp') is-invalid @enderror"
                                            id="otp" type="number" name="otp" placeholder="Your OTP"
                                            autocomplete="otp" />
                                        @error('otp')
                                            <span class="invalid-feedback" role="alert">
                                                <strong><small>{{ $message }}</small></strong>
                                            </span>
                                        @enderror
                                        <input type="hidden" name="recruiter_slug" value="{{ $recruiter->slug }}">
                                    </div>
                                    <div class="login__button">
                                        <button class="default__button">Submit OTP</button>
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
@endsection
