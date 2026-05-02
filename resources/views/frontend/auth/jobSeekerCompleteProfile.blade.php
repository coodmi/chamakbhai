@extends('frontend.master')

@section('content')
    <div class="container">
        <div class="row">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"
                        aria-label="Close"></button>
                </div>
            @endif
            <div class="col-xl-8 offset-md-2">
                <div class="loginarea__wraper">
                    <div class="login__heading">
                        <h5 class="login__title">Please complete your profile</h5>
                    </div>

                    <form action="{{ route('jobSeekerProfile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="First_name">First Name</label>
                                    <input class="common__login__input" id="First_name" type="text"
                                        value="{{ $jobSeeker->first_name }}" readonly />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="Last_name">Last Name</label>
                                    <input class="common__login__input" id="Last_name" type="text"
                                        value="{{ $jobSeeker->last_name }}" readonly />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="Email">Email</label>
                                    <input class="common__login__input" id="Email" type="email"
                                        value="{{ $jobSeeker->email }}" readonly />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="Phone">Phone</label>
                                    <input class="common__login__input" id="Phone" type="phone"
                                        value="{{ $jobSeeker->phone }}" readonly />
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="gender">Gender</label>
                                    <select class="common__login__input @error('gender') is-invalid @enderror"
                                        id="gender" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                                            Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                                            Female</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="address">Address</label>
                                    <textarea class="common__login__input @error('address') is-invalid @enderror" id="address" name="address"
                                        rows="4" placeholder="Enter your address" autocomplete="address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="qualification">Qualification</label>
                                    <input class="common__login__input @error('qualification') is-invalid @enderror"
                                        id="qualification" type="text" name="qualification"
                                        placeholder="Last educational qualification only" autocomplete="off"
                                        value="{{ old('qualification') }}" />
                                    @error('qualification')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="login__form">
                                    <label class="form__label" for="country">Country</label>
                                    <input class="common__login__input @error('country') is-invalid @enderror"
                                        id="country" type="text" name="country" placeholder="Enter your country"
                                        autocomplete="off" value="{{ old('country') }}" />
                                    @error('country')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label" for="skills">Skills</label>
                                    <select class="common__login__input @error('skills') is-invalid @enderror"
                                        id="skills" name="skills[]" multiple="multiple">
                                        @foreach ($skills as $skill)
                                            <option value="{{ $skill->id }}"
                                                {{ in_array($skill->id, old('skills', [])) ? 'selected' : '' }}>
                                                {{ $skill->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('skills')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="login__form">
                                    <label class="form__label" for="avatar">Avatar</label>
                                    <input class="common__login__input @error('avatar') is-invalid @enderror"
                                        id="avatar" type="file" name="avatar" accept="image/*" />
                                    @error('avatar')
                                        <span class="invalid-feedback" role="alert">
                                            <strong><small>{{ $message }}</small></strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <input type="hidden" name="id" value="{{ $jobSeeker->id }}">
                        </div>
                        <div class="login__button">
                            <button class="default__button">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
