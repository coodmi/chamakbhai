<!-- BEGIN: Vendor JS-->
<script src="{{ asset('userPanel/assets/js/vendors.min.js') }}"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
<script src="{{ asset('userPanel/assets/js/chart.min.js') }}"></script>
<script src="{{ asset('userPanel/assets/js/apexcharts.min.js') }}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{ asset('userPanel/assets/js/app-menu.js') }}"></script>
<script src="{{ asset('userPanel/assets/js/app.js') }}"></script>
<!-- END: Theme JS-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
    });
</script>
<script>
    $(document).ready(function() {
        let maxEducationFields = 3; // Maximum allowed education sections
        let educationCount = 1; // Initial count

        // Add Another Education Button Click
        $('#add-education-btn').on('click', function() {
            if (educationCount < maxEducationFields) {
                educationCount++;

                // Clone the first education section
                let newEducation = $('.education-info:first').clone();
                newEducation.find('input').val(''); // Clear input values
                newEducation.find('.present-checkbox').prop('checked', false); // Uncheck the checkbox
                newEducation.find('.end-date-field').show(); // Show the end date field by default

                // Append the new education section
                $('#education-container').append(newEducation);
            } else {
                alert('You can add up to 3 education entries only.');
            }
        });

        // Toggle End Date Field Based on Present Checkbox
        $('#education-container').on('change', '.present-checkbox', function() {
            let parentRow = $(this).closest('.education-info');
            if ($(this).is(':checked')) {
                parentRow.find('.end-date-field').hide(); // Hide the end date field
                parentRow.find('input[name="end[]"]').val(''); // Clear the end date value
            } else {
                parentRow.find('.end-date-field').show(); // Show the end date field
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        let maxWorkFields = 3; // Maximum number of work experience sections
        let workExperienceCount = 1; // Initial count

        // Add Another Work Experience
        $('#add-work-btn').on('click', function() {
            if (workExperienceCount < maxWorkFields) {
                workExperienceCount++;

                // Clone the first work experience section
                let newWorkExperience = $('.work-experience-entry:first').clone();
                newWorkExperience.find('input, textarea').val(''); // Clear input and textarea values
                newWorkExperience.find('.work-present-checkbox').prop('checked',
                    false); // Reset checkbox
                newWorkExperience.find('.end-date-field').show(); // Show the end date field

                // Append to container
                $('#work-experience-container').append(newWorkExperience);
            } else {
                alert('You can add up to 3 work experience entries only.');
            }
        });

        // Toggle End Date Field Based on Currently Working Checkbox
        $('#work-experience-container').on('change', '.work-present-checkbox', function() {
            let parentGroup = $(this).closest('.work-experience-group');
            if ($(this).is(':checked')) {
                parentGroup.find('.end-date-field').hide(); // Hide the end date field
                parentGroup.find('input[name="work_end[]"]').val(''); // Clear end date value
            } else {
                parentGroup.find('.end-date-field').show(); // Show the end date field
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        let maxProjectFields = 4; // Maximum number of project fields
        let projectCount = 1; // Initial project count

        // Add Another Project
        $('#add-project-btn').on('click', function() {
            if (projectCount < maxProjectFields) {
                projectCount++;

                // Clone the first project-group
                let newProject = $('.project-group:first').clone();
                newProject.find('input, textarea').val(''); // Clear input and textarea values

                // Append to the projects container
                $('#projects-container').append(newProject);
            } else {
                alert('You can add up to 4 projects only.');
            }
        });
    });
</script>
<script>
    document.getElementById('add-language').addEventListener('click', function() {
        const languageContainer = document.getElementById('language-container');
        const languageGroups = document.querySelectorAll('.language-group');

        // Limit to a maximum of 3 language fields
        if (languageGroups.length < 3) {
            const languageGroup = document.createElement('div');
            languageGroup.className = 'row language-group align-items-end mt-2';
            languageGroup.innerHTML = `
            <div class="col-md-6">
                <label for="language" class="form-label">Name of Language <span class="text-danger">*</span></label>
                <input type="text" class="form-control mb-2" name="language[]" placeholder="Enter language" required>
            </div>
            <div class="col-md-6">
                <label for="fluency" class="form-label">Fluency</label>
                <select class="form-control mb-2" name="fluency[]">
                    <option value="Fluent">Fluent</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Beginner">Beginner</option>
                </select>
            </div>
        `;
            languageContainer.appendChild(languageGroup);
        } else {
            alert('You can only add up to 3 languages.');
        }
    });
</script>
