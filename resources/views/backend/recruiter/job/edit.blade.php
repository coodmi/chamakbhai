@extends('frontend.userPanel.recruiter.recruiterMaster')

@section('title')
    Job edit
@endsection

@section('userContent')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header pb-0">
                <strong>Job edit</strong>
                <span class="float-right"><a href="{{ route('recruiter.job.index') }}" class="btn btn-sm btn-success">Show data</a></span>
                <hr class="p-0"/>
            </div>
            <form action="{{ route('recruiter.job.update',[$job->id,$job->title]) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="mb-1">
                        <img src="{{ $job->logo }}" class="img-fluid" style="height: 110px;" alt="{{ $job->title }}">
                    </div>
                    <div class="mb-1">
                        <label for="logo">Picture</label>
                        <input class="form-control-file @error('logo') is-invalid @enderror"
                            id="logo" style="border: 1px dashed lightgray; border-radius: 5px; padding: 10px 15px; background-color: lightyellow;" type="file" name="logo" value="{{ old('logo',$job->logo) }}" accept="image/*" >
                        @error('logo')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="title">Title</label>
                        <input type="text" name="title" value="{{ old('title',$job->title) }}" class="form-control @error('title') is-invalid @enderror" id="title" placeholder="Enter job title here..." autocomplete="off" required >
                        @error('title')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="experience">Experience in year</label>
                        <input type="text" name="experience" value="{{ old('experience',$job->experience) }}" class="form-control @error('experience') is-invalid @enderror" id="experience" placeholder="Enter experience here..." autocomplete="off" required >
                        @error('experience')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="role">Role</label>
                        <select type="text" name="role_id" value="{{ old('role_id',$job->role_id) }}" class="form-control @error('role_id') is-invalid @enderror" id="role" autocomplete="off" required >
                            <option value="">Choose designated role...</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $job->role_id == $role->id ? 'selected' : '' }}>{{ $role->title }}</option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="salary">Salary</label>
                        <select type="text" name="salary_id" value="{{ old('salary_id',$job->salary_id) }}" class="form-control @error('salary_id') is-invalid @enderror" id="salary" autocomplete="off" required >
                            <option value="">Choose salary range...</option>
                            @foreach ($salaries as $salary)
                                <option value="{{ $salary->id }}" {{ $job->salary_id == $salary->id ? 'selected' : '' }}>{{ $salary->salary_range }}</option>
                            @endforeach
                        </select>
                        @error('salary_id')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="department">Department</label>
                        <select type="text" name="dept_id" value="{{ old('dept_id',$job->dept_id) }}" class="form-control @error('dept_id') is-invalid @enderror" id="department" autocomplete="off" required >
                            <option value="">Choose department...</option>
                            @foreach ($deparments as $department)
                                <option value="{{ $department->id }}" {{ $job->dept_id == $department->id ? 'selected' : '' }}>{{ $department->title }}</option>
                            @endforeach
                        </select>
                        @error('dept_id')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="company">Company</label>
                        <select type="text" name="company_id" value="{{ old('company_id',$job->company_id) }}" class="form-control @error('company_id') is-invalid @enderror" id="company" autocomplete="off" required >
                            <option value="">Choose company...</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ $job->company_id == $company->id ? 'selected' : '' }}>{{ $company->title }}</option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="location">Location</label>
                        <input type="text" name="location" value="{{ old('location',$job->location) }}" class="form-control @error('location') is-invalid @enderror" id="location" placeholder="Enter Location here..." autocomplete="off" required >
                        @error('location')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="description">Description</label>
                        <textarea name="descriptions" class="form-control @error('descriptions') is-invalid @enderror" id="description" rows="5" placeholder="Enter description here..." autocomplete="off" required >{{ old('descriptions',$job->descriptions) }}</textarea>
                        @error('descriptions')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                    <div>
                        <label for="job_description">Job Description</label>
                        <textarea name="job_descriptions" class="form-control @error('job_descriptions') is-invalid @enderror" id="job_description" rows="5" placeholder="Enter job description here..." autocomplete="off" required >{{ old('job_descriptions',$job->job_descriptions) }}</textarea>
                        @error('job_descriptions')
                            <span class="invalid-feedback" role="alert">
                                <strong><small>{{ $message }}</small></strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="card-header pb-0">
                    <strong>>>  assesments <small class="text-danger">(Optional)</small></strong>
                    <hr class="p-0"/>
                </div>
                <div class="card-body pt-0">
                    @if (!$assesments->isEmpty())
                        @foreach ($assesments as $assesment)
                            <div class="d-flex wrap-container align-items-center justify-content-center" style="gap: .4rem">
                                <div class="flex-grow-1 d-flex flex-wrap">
                                    <div class="col-md-6">
                                        <span><strong>Question:</strong></span>
                                        <input type="text" name="question[]" value="{{ $assesment->question }}" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <span><strong>Answer:</strong></span>
                                        <input type="text" name="answer[]" value="{{ $assesment->answer }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-text-nowrap text-center mt-2">
                                    <button type="button" class="btn btn-sm btn-primary append-btn"><i class="la la-plus"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger prepend-btn"><i class="la la-minus"></i></button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-center">
                            <span class="text-danger">No assesments required or not uploaded yet,</span>
                            <span class="text-success">Upload now!</span>
                        </p>
                        <div class="d-flex wrap-container align-items-center justify-content-center" style="gap: .4rem">
                            <div class="flex-grow-1 d-flex flex-wrap">
                                <div class="col-md-6">
                                    <span><strong>Question:</strong></span>
                                    <input type="text" name="question[]" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <span><strong>Answer:</strong></span>
                                    <input type="text" name="answer[]" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-text-nowrap text-center mt-2">
                                <button type="button" class="btn btn-sm btn-primary append-btn"><i class="la la-plus"></i></button>
                                <button type="button" class="btn btn-sm btn-danger prepend-btn"><i class="la la-minus"></i></button>
                            </div>
                        </div>
                    @endif
                    <div class="mt-2">
                        <button type="submit" class="btn btn-sm btn-info">Update job</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@push('userScript')
    <x-editor />
    <script>
        $(document).ready(function() {
            $(document).on('click', '.append-btn', function() {
                const $wrapContainer = $(this).closest('.wrap-container');
                const sectionId = $wrapContainer.find('input').first().attr('name');
                const newId = `${Date.now()}${Math.floor(Math.random() * 1000)}`;

                const newDiv = `
                    <div class="d-flex wrap-container align-items-center justify-content-center mt-2" style="gap: .4rem">
                        <div class="flex-grow-1 d-flex flex-wrap">
                            <div class="col-md-6">
                                <span><strong>Question:</strong></span>
                                <input type="text" name="question[]" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <span><strong>Answer:</strong></span>
                                <input type="text" name="answer[]" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-text-nowrap text-center mt-2">
                            <button type="button" class="btn btn-sm btn-primary append-btn"><i class="la la-plus"></i></button>
                            <button type="button" class="btn btn-sm btn-danger prepend-btn"><i class="la la-minus"></i></button>
                        </div>
                    </div>
                `;
                $wrapContainer.after(newDiv);
            });

            $(document).on('click', '.prepend-btn', function() {
                $(this).closest('.wrap-container').remove();
            });
        });
    </script>
@endpush
@endsection