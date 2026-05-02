@extends('frontend.userPanel.jobSeeker.jobSeekerMaster')

@section('title')
    Upload Resume
@endsection

@section('userContent')
    <div class="container my-5">
        <h2 class="text-center mb-4">Create Your Resume</h2>

        <!-- Card to hold the form -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('jobSeeker.upload.resume') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <!-- Profile Picture Upload -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="profile_picture" class="form-label">Profile Picture <span
                                    class="text-danger">*</span></label>

                            <!-- If there's an existing profile picture, display it -->
                            @if (isset($resume->profile_picture) && !empty($resume->profile_picture))
                                <div class="mb-2">
                                    <img src="{{ $resume->profile_picture }}" alt="Profile Picture" class="img-thumbnail"
                                        style="width: 150px; height: 150px;">
                                </div>
                            @endif

                            <!-- File input to upload a new profile picture -->
                            <input type="file" class="form-control" id="profile_picture" name="profile_picture"
                                accept="image/*">

                            @error('profile_picture')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <!-- Profile Section -->
                    <div class="mb-3">
                        <h3>Profile Section <span class="text-danger">*</span></h3>
                        <textarea class="form-control" name="profile" rows="4" placeholder="Write a brief profile or summary of yourself">{{ old('profile', $resume->profile ?? '') }}</textarea>
                        @error('profile')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Contact Information Section -->
                    <div class="mb-3">
                        <h3>Contact Information</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="phone" class="form-control mb-2" id="phone" name="phone"
                                    placeholder="+8801***" value="{{ old('phone', $resume->phone ?? '') }}" required>
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control mb-2" id="email" name="email"
                                    placeholder="example@gmail.com" value="{{ old('email', $resume->email ?? '') }}"
                                    required>
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address" name="address"
                                    placeholder="1234 Main St, City, Country"
                                    value="{{ old('address', $resume->address ?? '') }}" required>
                                @error('address')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="website" class="form-label">Website</label>
                                <input type="text" class="form-control" id="website" name="website"
                                    placeholder="www.mywebsite.com" value="{{ old('website', $resume->website ?? '') }}">
                                @error('website')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Education Information Section -->
                    <div class="mb-3">
                        <h3>Education Information</h3>
                        <div id="education-container">
                            @if (isset($resume->education))
                                @php
                                    $educationData = json_decode($resume->education, true);
                                @endphp
                                @foreach ($educationData['degree'] as $index => $degree)
                                    <div class="education-info row">
                                        <div class="col-md-6">
                                            <label for="degree" class="form-label">Name of Degree <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control mb-2" name="degree[]"
                                                placeholder="BSC" value="{{ old('degree.' . $index, $degree) }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="institute" class="form-label">Name of Institute <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control mb-2" name="institute[]"
                                                placeholder="University of Technology"
                                                value="{{ old('institute.' . $index, $educationData['institute'][$index] ?? '') }}"
                                                required>
                                        </div>

                                        <div class="col-md-5">
                                            <label for="start" class="form-label">Start <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" class="form-control mb-2" name="start[]"
                                                value="{{ old('start.' . $index, $educationData['start'][$index] ?? '') }}"
                                                required>
                                        </div>

                                        <div class="col-md-2 mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input present-checkbox" type="checkbox"
                                                    name="present[]" value="1"
                                                    {{ $educationData['end'][$index] ? '' : 'checked' }}>
                                                <label class="form-check-label">Currently studying (Present)</label>
                                            </div>
                                        </div>

                                        <div class="col-md-5 end-date-field">
                                            <label for="end" class="form-label">End Date</label>
                                            <input type="date" class="form-control mb-2" name="end[]"
                                                value="{{ old('end.' . $index, $educationData['end'][$index] ?? '') }}">
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default Education Info Template for New Entries -->
                                <div class="education-info row">
                                    <div class="col-md-6">
                                        <label for="degree" class="form-label">Name of Degree <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control mb-2" name="degree[]"
                                            placeholder="BSC" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="institute" class="form-label">Name of Institute <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control mb-2" name="institute[]"
                                            placeholder="University of Technology" required>
                                    </div>

                                    <div class="col-md-5">
                                        <label for="start" class="form-label">Start <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control mb-2" name="start[]" required>
                                    </div>

                                    <div class="col-md-2 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input present-checkbox" type="checkbox"
                                                name="present[]" value="1">
                                            <label class="form-check-label">Currently studying (Present)</label>
                                        </div>
                                    </div>

                                    <div class="col-md-5 end-date-field">
                                        <label for="end" class="form-label">End Date</label>
                                        <input type="date" class="form-control mb-2" name="end[]">
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" id="add-education-btn" class="btn btn-primary mt-3">Add Another
                            Education</button>
                    </div>


                    <!-- Work Experience Section -->
                    <div class="mb-3">
                        <h3>Work Experience</h3>
                        <div id="work-experience-container">
                            @if (isset($resume->work_experience))
                                @php
                                    $workExperienceData = json_decode($resume->work_experience, true);
                                @endphp
                                @foreach ($workExperienceData['position'] as $index => $position)
                                    <div class="work-experience-entry">
                                        <div class="row work-experience-group">
                                            <div class="col-md-4">
                                                <label for="position" class="form-label">Position</label>
                                                <input type="text" class="form-control" name="position[]"
                                                    placeholder="Position"
                                                    value="{{ old('position.' . $index, $position) }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="company" class="form-label">Company Name</label>
                                                <input type="text" class="form-control" name="company[]"
                                                    placeholder="Company Name"
                                                    value="{{ old('company.' . $index, $workExperienceData['company'][$index] ?? '') }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="start" class="form-label">Start Date</label>
                                                <input type="date" class="form-control" name="work_start[]"
                                                    value="{{ old('work_start.' . $index, $workExperienceData['work_start'][$index] ?? '') }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2 end-date-field">
                                                <label for="end" class="form-label">End Date</label>
                                                <input type="date" class="form-control" name="work_end[]"
                                                    value="{{ old('work_end.' . $index, $workExperienceData['work_end'][$index] ?? '') }}">
                                            </div>
                                            <div class="col-md-2 mt-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input work-present-checkbox"
                                                        name="work_present[]" value="1"
                                                        {{ $workExperienceData['work_end'][$index] ? '' : 'checked' }}>
                                                    <label class="form-check-label">Currently working</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Job Description Points -->
                                        <div class="row job-description-group mt-3">
                                            <div class="col-md-4">
                                                <label for="job_point_1" class="form-label">Job Description Point
                                                    1</label>
                                                <textarea class="form-control" name="job_point_1[]" rows="2"
                                                    placeholder="Describe the first key responsibility" required>{{ old('job_point_1.' . $index, $workExperienceData['job_point_1'][$index] ?? '') }}</textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="job_point_2" class="form-label">Job Description Point
                                                    2</label>
                                                <textarea class="form-control" name="job_point_2[]" rows="2"
                                                    placeholder="Describe the second key responsibility" required>{{ old('job_point_2.' . $index, $workExperienceData['job_point_2'][$index] ?? '') }}</textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="job_point_3" class="form-label">Job Description Point
                                                    3</label>
                                                <textarea class="form-control" name="job_point_3[]" rows="2"
                                                    placeholder="Describe the third key responsibility" required>{{ old('job_point_3.' . $index, $workExperienceData['job_point_3'][$index] ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default Work Experience Template for New Entries -->
                                <div class="work-experience-entry">
                                    <div class="row work-experience-group">
                                        <div class="col-md-4">
                                            <label for="position" class="form-label">Position</label>
                                            <input type="text" class="form-control" name="position[]"
                                                placeholder="Position" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="company" class="form-label">Company Name</label>
                                            <input type="text" class="form-control" name="company[]"
                                                placeholder="Company Name" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="start" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" name="work_start[]" required>
                                        </div>
                                        <div class="col-md-2 end-date-field">
                                            <label for="end" class="form-label">End Date</label>
                                            <input type="date" class="form-control" name="work_end[]">
                                        </div>
                                        <div class="col-md-2 mt-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input work-present-checkbox"
                                                    name="work_present[]">
                                                <label class="form-check-label">Currently working</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Job Description Points -->
                                    <div class="row job-description-group mt-3">
                                        <div class="col-md-4">
                                            <label for="job_point_1" class="form-label">Job Description Point 1</label>
                                            <textarea class="form-control" name="job_point_1[]" rows="2"
                                                placeholder="Describe the first key responsibility" required></textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="job_point_2" class="form-label">Job Description Point 2</label>
                                            <textarea class="form-control" name="job_point_2[]" rows="2"
                                                placeholder="Describe the second key responsibility" required></textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="job_point_3" class="form-label">Job Description Point 3</label>
                                            <textarea class="form-control" name="job_point_3[]" rows="2"
                                                placeholder="Describe the third key responsibility" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" id="add-work-btn" class="btn btn-primary mt-3">Add Another Work
                            Experience</button>
                    </div>

                    <!-- Projects Section -->
                    <div class="mb-3">
                        <h3>Projects</h3>
                        <div id="projects-container">
                            @if (isset($resume->project))
                                @php
                                    $projectsData = json_decode($resume->project, true);
                                @endphp
                                @foreach ($projectsData['name'] as $index => $projectName)
                                    <div class="row project-group">
                                        <div class="col-md-6">
                                            <label for="project_name" class="form-label">Project Name</label>
                                            <input type="text" class="form-control" name="project_name[]"
                                                placeholder="Project Title"
                                                value="{{ old('project_name.' . $index, $projectName) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="project_description" class="form-label">Project
                                                Description</label>
                                            <textarea class="form-control" name="project_description[]" rows="3"
                                                placeholder="Brief description of the project" required>{{ old('project_description.' . $index, $projectsData['description'][$index] ?? '') }}</textarea>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default Project Template for New Entries -->
                                <div class="row project-group">
                                    <div class="col-md-6">
                                        <label for="project_name" class="form-label">Project Name</label>
                                        <input type="text" class="form-control" name="project_name[]"
                                            placeholder="Project Title" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="project_description" class="form-label">Project Description</label>
                                        <textarea class="form-control" name="project_description[]" rows="3"
                                            placeholder="Brief description of the project" required></textarea>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" id="add-project-btn" class="btn btn-primary mt-3">Add Another
                            Project</button>
                    </div>


                    <!-- Skill Section-->
                    <div class="mb-3">
                        <label for="skills" class="form-label">Add Skills</label>
                        <select class="js-example-basic-multiple form-control" name="skills[]" multiple="multiple">
                            @foreach ($skills as $skill)
                                <option value="{{ $skill->name }}" @if (in_array($skill->name, json_decode($resume->skills ?? '[]'))) selected @endif>
                                    {{ $skill->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <!-- Language Section -->
                    <div class="mb-3">
                        <h3>Language Information</h3>
                        <div id="language-container">
                            <!-- Loop through each language entry -->
                            @foreach (json_decode($resume->languages ?? '{}')->language ?? [] as $index => $language)
                                <div class="row language-group align-items-end mt-2">
                                    <div class="col-md-6">
                                        <label for="language" class="form-label">Name of Language <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control mb-2" name="language[]"
                                            placeholder="Enter language" value="{{ $language }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="fluency" class="form-label">Fluency</label>
                                        <select class="form-control mb-2" name="fluency[]">
                                            <option value="Fluent" @if (json_decode($resume->languages ?? '{}')->fluency[$index] == 'Fluent') selected @endif>Fluent
                                            </option>
                                            <option value="Intermediate" @if (json_decode($resume->languages ?? '{}')->fluency[$index] == 'Intermediate') selected @endif>
                                                Intermediate</option>
                                            <option value="Beginner" @if (json_decode($resume->languages ?? '{}')->fluency[$index] == 'Beginner') selected @endif>
                                                Beginner</option>
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Add Button -->
                        <button type="button" id="add-language" class="btn btn-primary mt-2">Add More Language</button>
                    </div>


                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success mt-4">Create Resume</button>
                </form>
            </div>
        </div>
    </div>
@endsection
