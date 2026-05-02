@extends('backend.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-bug"></i> Course Wizard Debug Center</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Authentication Status -->
                    <div class="alert {{ auth()->check() ? 'alert-success' : 'alert-danger' }}">
                        <h5><i class="fas fa-shield-alt"></i> Authentication Status</h5>
                        <p><strong>Status:</strong> {{ auth()->check() ? '✅ Authenticated' : '❌ Not Authenticated' }}</p>
                        @if(auth()->check())
                            <p><strong>User:</strong> {{ auth()->user()->name }} (ID: {{ auth()->id() }})</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                        @endif
                        <p><strong>Session ID:</strong> {{ session()->getId() }}</p>
                    </div>

                    <!-- Debug Information -->
                    @if(isset($debugInfo))
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle"></i> Debug Information</h5>
                        </div>
                        <div class="card-body">
                            <pre class="bg-light p-3 rounded">{{ json_encode($debugInfo, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif

                    <!-- Session Data -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-database"></i> Session Data</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Wizard Session:</strong></p>
                            <pre class="bg-light p-3 rounded">{{ json_encode(session('course_wizard'), JSON_PRETTY_PRINT) ?? 'No wizard session data' }}</pre>
                            
                            <p><strong>All Session Data:</strong></p>
                            <div style="max-height: 300px; overflow-y: auto;">
                                <pre class="bg-light p-3 rounded">{{ json_encode(session()->all(), JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </div>

                    <!-- Form Test -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-vial"></i> Form Submission Test</h5>
                        </div>
                        <div class="card-body">
                            <form id="test-form" method="POST" action="{{ route('admin.course.wizard.test.submit') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="test_title" class="form-label">Test Title</label>
                                            <input type="text" class="form-control" id="test_title" name="title" value="Test Course Title" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="test_description" class="form-label">Test Description</label>
                                            <textarea class="form-control" id="test_description" name="description" required>Test course description</textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="fas fa-paper-plane"></i> Test Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="testAjaxSubmit()">
                                        <i class="fas fa-wifi"></i> Test AJAX Submit
                                    </button>
                                </div>
                            </form>
                            
                            <div id="test-result" class="mt-3"></div>
                        </div>
                    </div>

                    <!-- Quick Navigation -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-link"></i> Quick Navigation</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.course.wizard.start') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-play"></i> Start Wizard
                                </a>
                                <a href="{{ route('admin.course.wizard.step', ['step' => 1]) }}" class="btn btn-outline-info">
                                    <i class="fas fa-step-forward"></i> Step 1
                                </a>
                                <a href="{{ route('admin.course.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-list"></i> Course Index
                                </a>
                                <button onclick="clearWizardSession()" class="btn btn-outline-warning">
                                    <i class="fas fa-trash"></i> Clear Wizard Session
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Status Messages -->
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session()->has('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle"></i> Validation Errors:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// AJAX Test Function
function testAjaxSubmit() {
    const resultDiv = document.getElementById('test-result');
    const form = document.getElementById('test-form');
    const formData = new FormData(form);
    
    resultDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Testing AJAX submission...</div>';
    
    fetch('{{ route("admin.course.wizard.test.submit") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle"></i> AJAX Test Successful!</h6>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                </div>`;
        } else {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h6><i class="fas fa-times-circle"></i> AJAX Test Failed!</h6>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                </div>`;
        }
    })
    .catch(error => {
        console.error('AJAX Error:', error);
        resultDiv.innerHTML = `
            <div class="alert alert-danger">
                <h6><i class="fas fa-times-circle"></i> AJAX Request Failed!</h6>
                <p>Error: ${error.message}</p>
            </div>`;
    });
}

// Clear wizard session
function clearWizardSession() {
    if (confirm('Are you sure you want to clear the wizard session data?')) {
        fetch('{{ route("admin.course.wizard.cancel") }}', {
            method: 'GET'
        }).then(() => {
            location.reload();
        });
    }
}

// Form submission logging
document.getElementById('test-form').addEventListener('submit', function(e) {
    console.log('Form submission initiated');
    console.log('Form action:', this.action);
    console.log('Form method:', this.method);
    
    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
});
</script>
@endsection