@extends('frontend.userPanel.jobseeker.jobseekerMaster')

@section('title')
    Job seeker - Profile Edit
@endsection

@section('userContent')
    <div class="container">
        <div class="card">
            <div class="card-header pb-0">
                Update information
            </div>
            <div class="card-body">
                <form action="{{ route('job.seeker.profile.update',$jobseeker->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                        <div class="text-center">
                            <img src="{{ $jobseeker->avatar }}" class="img-thumbnail" style="width: 110px; height: 110px; border-radius: 50%" alt="{{ $jobseeker->first_name }} {{ $jobseeker->first_name }}">
                            <h5 class="mt-1">{{ $jobseeker->email }}</h5>
                        </div>
                        <div  class="mt-1">
                            <label for="avatar">Picture</label>
                            <input class="form-control-file @error('avatar') is-invalid @enderror"
                                id="avatar" style="border: 1px dashed lightgray; border-radius: 5px; padding: 10px 15px; background-color: lightyellow;" type="file" name="avatar" accept="image/*" />
                            @error('avatar')
                                <span class="invalid-feedback" role="alert">
                                    <strong><small>{{ $message }}</small></strong>
                                </span>
                            @enderror
                        </div>
                        <div  class="mt-1">
                            <label for="First_name">First Name</label>
                            <input class="form-control" id="First_name" name="first_name" type="text" value="{{ $jobseeker->first_name }}" autocomplete="name"/>
                        </div>
                        <div  class="mt-1">
                            <label for="Last_name">Last Name</label>
                            <input class="form-control" id="Last_name" name="last_name" type="text" value="{{ $jobseeker->last_name }}" autocomplete="additional-name"/>
                        </div>
                        <div  class="mt-1">
                            <label for="Phone">Phone</label>
                            <input class="form-control" id="Phone" name="phone" type="phone" value="{{ $jobseeker->phone }}" autocomplete="tel"/>
                        </div>
                        <div  class="mt-1">
                            <label for="gender">Gender</label>
                            <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
                                <option value="">Select Gender...</option>
                                <option value="male" {{ (old('gender') == 'male' || $jobseeker->gender == 'male') ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ (old('gender') == 'female' || $jobseeker->gender == 'female') ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        
                        <div  class="mt-1">
                            <label for="address">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                                rows="4" placeholder="Enter your address" autocomplete="address">{{ old('address',$jobseeker->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div  class="mt-1">
                            <label for="qualification">Qualification</label>
                            <input class="form-control @error('qualification') is-invalid @enderror" id="qualification" type="text" name="qualification" placeholder="Last educational qualification only" autocomplete="off" value="{{ old('qualification',$jobseeker->qualification) }}" />
                            @error('qualification')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div  class="mt-1">
                            <label for="country">Country</label>
                            <input class="form-control @error('country') is-invalid @enderror" id="country" type="text" name="country" placeholder="Enter your country" autocomplete="country-name" value="{{ old('country',$jobseeker->country) }}" />
                            @error('country')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        
                        <div class="mt-1">
                            <button class="btn btn-sm btn-info" type="submit">Update</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card">
                <div class="card-header pb-0">
                    Update password
                </div>
                <div class="card-body">
                    <form action="{{ route('job.seeker.profile.update.password',$jobseeker->id) }}" method="POST">
                        @csrf
                            <div  class="mt-1">
                                <label for="current_password">Current password</label>
                                <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" type="text" name="current_password" placeholder="Enter current password..." autocomplete="off" value="{{ old('current_password') }}" />
                                @error('current_password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div  class="mt-1">
                                <label for="password">New password</label>
                                <input class="form-control @error('password') is-invalid @enderror" id="password" type="text" name="password" placeholder="Enter new password..." autocomplete="off" value="{{ old('password') }}" />
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div  class="mt-1">
                                <label for="retype_password">Confirm password</label>
                                <input class="form-control @error('retype_password') is-invalid @enderror" id="retype_password" type="text" name="retype_password" placeholder="Re-enter new password..." autocomplete="off" value="{{ old('retype_password') }}" />
                                @error('retype_password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div style="font-size: small">
                                <div id="password-message" class="text-danger mt-2"></div>
                                <ul id="password-requirements" class="text-danger" style="list-style: none; padding: 0;"></ul>
                            </div>
                            
                            <div class="mt-1">
                                <button class="btn btn-sm btn-info" type="submit">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const passwordInput = document.getElementById('password');
        const rePasswordInput = document.getElementById('retype_password');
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
                icon.className = 'la la-check';
                li.appendChild(icon);

                li.appendChild(document.createTextNode(' ' + req));
                requirementsList.appendChild(li);
            });
        }

        function validatePasswordsMatch() {
            const password = passwordInput.value;
            const rePassword = rePasswordInput.value;

            if (!password) {
                messageDiv.textContent = 'Please fill new-password field first.';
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
@endsection