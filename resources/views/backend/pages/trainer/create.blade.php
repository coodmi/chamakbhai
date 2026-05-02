@extends('backend.master')

@section('content')
    <div class="container overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Create Trainer
                <a href="{{ route('admin.trainer.index') }}" class="float-right btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.trainer.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label for="first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                            placeholder="Enter first name" class="form-control @error('first_name') is-invalid @enderror"
                            id="first_name">
                        @error('first_name')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                            placeholder="Enter last name" class="form-control @error('last_name') is-invalid @enderror"
                            id="last_name">
                        @error('last_name')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="trainer_type">Trainer type <span class="text-danger"></span></label>
                        <select class="form-control" name="trainer_type" id="trainer_type">
                            <option value="" selected>Select Trainer type</option>
                            <option value="1">Trainer</option>
                            <option value="0">Support Trainer</option>
                        </select>
                        @error('trainer_type')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="gender">Gender</label>
                        <select name="gender" class="form-control @error('gender') is-invalid @enderror" id="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        @error('gender')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="Enter email" class="form-control @error('email') is-invalid @enderror"
                            id="email">
                        @error('email')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="password">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" value="{{ old('password') }}"
                            placeholder="Enter password" class="form-control @error('password') is-invalid @enderror"
                            id="password">
                        @error('password')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="phone">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            placeholder="Enter phone number" class="form-control @error('phone') is-invalid @enderror"
                            id="phone">
                        @error('phone')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="address">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address"
                            placeholder="Enter address">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="qualification">Qualification</label>
                        <input type="text" name="qualification"
                            value="{{ old('qualification') }}" placeholder="Enter qualification"
                            class="form-control @error('qualification') is-invalid @enderror" id="qualification">
                        @error('qualification')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="country">Country</label>
                        <input type="text" name="country" value="{{ old('country') }}"
                            placeholder="Enter country" class="form-control @error('country') is-invalid @enderror"
                            id="country">
                        @error('country')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="avatar">Avatar</label>
                        <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                            id="avatar">
                        
                        @error('avatar')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <label for="is_active">Status</label>
                        <select name="is_active" class="form-control @error('is_active') is-invalid @enderror"
                            id="is_active">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('is_active')
                            <span class="text-danger"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                        <a href="{{ route('admin.trainer.index') }}" class="btn btn-sm btn-danger">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
