@extends('backend.master')

@section('content')
    <div class="container overflow-auto pt-2">
        <div class="card">
            <div class="card-header">
                Update Job info
                <a href="{{ route('admin.job.index') }}" class="float-right btn btn-sm btn-primary">Manage Jobs</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.job.update', $job->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ $job->title ?? old('title') }}"
                            placeholder="Enter title" class="form-control @error('title') is-invalid @enderror"
                            id="title">
                        @error('title')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="experience">Experience <span class="text-danger">*</span></label>
                        <input type="text" name="experience" value="{{ $job->experience ?? old('experience') }}"
                            placeholder="Enter required experience"
                            class="form-control @error('experience') is-invalid @enderror" id="experience">
                        @error('experience')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="salary_id">Salary <span class="text-danger">*</span></label>
                        <select name="salary_id" id="salary_id"
                            class="form-control @error('salary_id') is-invalid @enderror">
                            <option value="">Select Salary</option>
                            @foreach ($salaries as $salary)
                                <option value="{{ $salary->id }}" {{ $job->salary_id == $salary->id ? 'selected' : '' }}>
                                    {{ $salary->salary_range }}
                                </option>
                            @endforeach
                        </select>
                        @error('salary_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="dept_id">Department <span class="text-danger">*</span></label>
                        <select name="dept_id" id="dept_id" class="form-control @error('dept_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ $job->dept_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('dept_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="company_id">Company Type <span class="text-danger">*</span></label>
                        <select name="company_id" id="company_id"
                            class="form-control @error('company_id') is-invalid @enderror">
                            <option value="">Select Company Type</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ $job->company_id == $company->id ? 'selected' : '' }}>
                                    {{ $company->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role_id">Role Category <span class="text-danger">*</span></label>
                        <select name="role_id" id="role_id" class="form-control @error('role_id') is-invalid @enderror">
                            <option value="">Select Role Category</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $job->role_id == $role->id ? 'selected' : '' }}>
                                    {{ $role->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="location">Location <span class="text-danger">*</span></label>
                        <input type="text" name="location" value="{{ $job->location ?? old('location') }}"
                            placeholder="Enter job location" class="form-control @error('location') is-invalid @enderror"
                            id="location">
                        @error('location')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="descriptions">Descriptions</label>
                        <input type="text" name="descriptions" value="{{ $job->descriptions ?? old('descriptions') }}"
                            placeholder="Enter job descriptions"
                            class="form-control @error('descriptions') is-invalid @enderror" id="descriptions">
                        @error('descriptions')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="job_descriptions">Job Descriptions <span class="text-danger">*</span></label>
                        <textarea name="job_descriptions" id="job_descriptions" rows="4"
                            class="form-control @error('job_descriptions') is-invalid @enderror" placeholder="Enter detailed job descriptions">{{ $job->job_descriptions ?? old('job_descriptions') }}</textarea>
                        @error('job_descriptions')
                            <span class="text-danger">
                                <small>{{ $message }}</small>
                            </span>
                        @enderror
                    </div>

                    <div>
                        <label for="logo">Logo <span class="text-danger">*</span></label>
                        <input type="file" name="logo" value="{{ old('logo') }}"
                            class="form-control @error('logo') is-invalid @enderror" id="logo"
                            accept=".png,.jpg,.jpeg,.webp,.svg">
                        <img class="mt-2" src="{{ asset($job->logo) }}" style="height: 50px"; width="50px" />
                        <div>
                            @error('logo')
                                <span class="text-danger">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-sm btn-primary mt-3">Update</button>
                        <a href="{{ route('admin.job.index') }}" class="btn btn-sm btn-danger mt-3">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
