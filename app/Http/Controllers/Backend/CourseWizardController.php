<?php

namespace App\Http\Controllers\Backend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Trainer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CourseWizardController extends Controller
{
    protected $steps = [
        1 => 'basic-info',
        2 => 'configuration',
        3 => 'media',
        4 => 'modules',
        5 => 'lessons',
        6 => 'assignments',
        7 => 'quizzes',
        8 => 'review'
    ];

    protected $stepTitles = [
        1 => 'Basic Information',
        2 => 'Course Configuration',
        3 => 'Media & Resources',
        4 => 'Course Modules',
        5 => 'Lessons',
        6 => 'Assignments',
        7 => 'Quizzes',
        8 => 'Review & Finalize'
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Start the course creation wizard
     */
    public function start()
    {
        Log::info('CourseWizard: Starting wizard', [
            'user_id' => auth()->id(),
            'user_authenticated' => auth()->check(),
            'session_id' => session()->getId(),
            'request_ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        // Ensure user is authenticated
        if (!auth()->check()) {
            Log::error('CourseWizard: User not authenticated in start method');
            return redirect()->route('login')
                ->with('error', 'Please login to start the course creation wizard.');
        }
        
        // Clear any existing wizard session data
        Session::forget('course_wizard');
        
        // Regenerate session to prevent conflicts (but keep user logged in)
        session()->regenerate(false);
        
        Log::info('CourseWizard: Session regenerated', [
            'new_session_id' => session()->getId(),
            'user_still_authenticated' => auth()->check()
        ]);
        
        // Initialize wizard session
        $wizardData = [
            'current_step' => 1,
            'completed_steps' => [],
            'course_data' => [],
            'course_id' => null,
            'started_at' => now(),
            'user_id' => auth()->id(), // Store user ID as additional check
            'session_id' => session()->getId()
        ];
        
        Session::put('course_wizard', $wizardData);
        
        Log::info('CourseWizard: Wizard session initialized', [
            'wizard_data' => $wizardData
        ]);

        return redirect()->route('admin.course.wizard.step', ['step' => 1]);
    }

    /**
     * Display a specific wizard step
     */
    public function showStep($step)
    {
        $step = (int) $step;
        
        Log::info('CourseWizard: Showing step START', [
            'step' => $step,
            'user_id' => auth()->id(),
            'user_authenticated' => auth()->check(),
            'session_id' => session()->getId()
        ]);
        
        // Check authentication
        if (!auth()->check()) {
            Log::error('CourseWizard: User not authenticated in showStep', [
                'step' => $step,
                'session_id' => session()->getId()
            ]);
            return redirect()->route('login')
                ->with('error', 'Please login to access the course creation wizard.');
        }
        
        if (!$this->isValidStep($step)) {
            Log::warning('CourseWizard: Invalid step in showStep', ['step' => $step]);
            return redirect()->route('admin.course.wizard.step', ['step' => 1]);
        }

        $wizardData = Session::get('course_wizard', []);
        $currentStep = $wizardData['current_step'] ?? 1;
        
        Log::info('CourseWizard: Wizard session data', [
            'wizard_data' => $wizardData,
            'current_step' => $currentStep,
            'requested_step' => $step
        ]);

        // Ensure user can access this step
        if (!$this->canAccessStep($step, $wizardData)) {
            Log::warning('CourseWizard: Cannot access step, redirecting', [
                'requested_step' => $step,
                'current_step' => $currentStep,
                'completed_steps' => $wizardData['completed_steps'] ?? []
            ]);
            return redirect()->route('admin.course.wizard.step', ['step' => $currentStep]);
        }

        // Update current step
        $wizardData['current_step'] = $step;
        Session::put('course_wizard', $wizardData);
        
        Log::info('CourseWizard: Updated current step', ['new_current_step' => $step]);

        $stepMethod = 'show' . ucfirst(str_replace('-', '', $this->steps[$step])) . 'Step';
        
        Log::info('CourseWizard: Calling step method', ['method' => $stepMethod]);
        
        if (method_exists($this, $stepMethod)) {
            try {
                $result = $this->$stepMethod($wizardData);
                Log::info('CourseWizard: Step view rendered successfully', ['step' => $step]);
                return $result;
            } catch (\Exception $e) {
                Log::error('CourseWizard: Error rendering step', [
                    'step' => $step,
                    'method' => $stepMethod,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                return redirect()->route('admin.course.index')
                    ->with('error', 'Error loading wizard step: ' . $e->getMessage());
            }
        }

        Log::info('CourseWizard: Using generic step view');
        return $this->showGenericStep($step, $wizardData);
    }

    /**
     * Process a wizard step
     */
    public function processStep(Request $request, $step)
    {
        // Extensive debugging
        Log::info('CourseWizard: Processing step START', [
            'step' => $step,
            'user_id' => auth()->id(),
            'user_authenticated' => auth()->check(),
            'session_id' => session()->getId(),
            'request_method' => $request->method(),
            'request_url' => $request->fullUrl(),
            'request_data' => $request->except(['_token', '_method']),
            'headers' => $request->headers->all(),
            'session_data' => session()->all()
        ]);
        
        // Check authentication first
        if (!auth()->check()) {
            Log::error('CourseWizard: User not authenticated', [
                'step' => $step,
                'session_id' => session()->getId()
            ]);
            return redirect()->route('login')
                ->with('error', 'Please login to continue with the course creation wizard.');
        }
        
        $step = (int) $step;
        
        if (!$this->isValidStep($step)) {
            Log::warning('CourseWizard: Invalid step', ['step' => $step]);
            return redirect()->route('admin.course.wizard.step', ['step' => 1])
                ->with('error', 'Invalid step. Redirected to step 1.');
        }

        $wizardData = Session::get('course_wizard', []);
        
        // Debug session data
        Log::info('CourseWizard: Current wizard data', [
            'wizard_data' => $wizardData,
            'session_has_data' => !empty($wizardData),
            'session_all' => session()->all()
        ]);
        
        // Initialize wizard data if empty
        if (empty($wizardData)) {
            Log::warning('CourseWizard: No wizard data found, initializing');
            $wizardData = [
                'current_step' => 1,
                'completed_steps' => [],
                'course_data' => [],
                'course_id' => null,
                'started_at' => now(),
                'user_id' => auth()->id(),
                'session_id' => session()->getId()
            ];
            Session::put('course_wizard', $wizardData);
        } else {
            // Validate that the session belongs to the current user
            $sessionUserId = $wizardData['user_id'] ?? null;
            if ($sessionUserId && $sessionUserId !== auth()->id()) {
                Log::error('CourseWizard: Session user mismatch', [
                    'session_user_id' => $sessionUserId,
                    'current_user_id' => auth()->id()
                ]);
                
                // Clear invalid session and redirect to start
                Session::forget('course_wizard');
                return redirect()->route('admin.course.wizard.start')
                    ->with('error', 'Session mismatch detected. Please start the wizard again.');
            }
        }

        // Handle skip action
        if ($request->has('action') && $request->input('action') === 'skip') {
            Log::info('CourseWizard: Skipping step', ['step' => $step]);
            return $this->skipStep($step, $wizardData);
        }

        // Handle back action
        if ($request->has('action') && $request->input('action') === 'back') {
            Log::info('CourseWizard: Going back from step', ['step' => $step]);
            return $this->goBackStep($step, $wizardData);
        }

        // Process step data
        $stepMethod = 'process' . ucfirst(str_replace('-', '', $this->steps[$step])) . 'Step';
        
        Log::info('CourseWizard: Attempting to call method', ['method' => $stepMethod]);
        
        if (method_exists($this, $stepMethod)) {
            try {
                $result = $this->$stepMethod($request, $wizardData);
                Log::info('CourseWizard: Step processed successfully', [
                    'step' => $step,
                    'result_type' => get_class($result)
                ]);
                return $result;
            } catch (\Exception $e) {
                Log::error('CourseWizard: Error processing step', [
                    'step' => $step,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                return redirect()->back()
                    ->withErrors(['error' => 'An error occurred: ' . $e->getMessage()])
                    ->withInput($request->all());
            }
        }

        Log::info('CourseWizard: Using generic step processing');
        return $this->processGenericStep($request, $step, $wizardData);
    }

    /**
     * Show Step 1: Basic Information
     */
    protected function showBasicinfoStep($wizardData)
    {
        $trainers = Trainer::where('is_active', Constants::ISACTIVE)
            ->where('trainer_type', Constants::TRAINER)
            ->get();
        
        $supportTrainers = Trainer::where('is_active', Constants::ISACTIVE)
            ->where('trainer_type', Constants::SUPPORT_TRAINER)
            ->get();
        
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('backend.pages.course.wizard.step1-basic-info', compact(
            'wizardData', 'trainers', 'supportTrainers', 'categories'
        ))->with([
            'currentStep' => 1,
            'progressPercentage' => $this->getProgressPercentage($wizardData),
            'steps' => $this->steps
        ]);
    }

    /**
     * Process Step 1: Basic Information
     */
    protected function processBasicinfoStep(Request $request, $wizardData)
    {
        Log::info('CourseWizard: Processing Step 1 - ENTRY', [
            'timestamp' => now(),
            'user_id' => auth()->id(),
            'user_authenticated' => auth()->check(),
            'session_id' => session()->getId(),
            'request_method' => $request->method(),
            'request_url' => $request->fullUrl(),
            'request_data' => $request->except(['_token']),
            'request_headers' => [
                'User-Agent' => $request->header('User-Agent'),
                'Referer' => $request->header('Referer'),
                'X-Requested-With' => $request->header('X-Requested-With'),
            ],
            'wizard_data_before' => $wizardData
        ]);
        
        // Double-check authentication
        if (!auth()->check()) {
            Log::error('CourseWizard: Authentication lost during Step 1 processing');
            return redirect()->route('login')->with('error', 'Authentication required');
        }
        
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:course_categories,id',
            'trainer_id' => 'required|array|min:1',
            'trainer_id.*' => 'exists:trainers,id',
            'support_trainer_id' => 'nullable|array',
            'support_trainer_id.*' => 'exists:trainers,id',
            'about' => 'required|string'
        ];

        try {
            Log::info('CourseWizard: Starting validation for Step 1');
            
            $validatedData = $request->validate($rules);
            
            Log::info('CourseWizard: Step 1 validation passed', [
                'validated_data' => $validatedData
            ]);
            
            // Store step data
            $wizardData['course_data']['step1'] = $validatedData;

            // Mark step as completed
            $wizardData['completed_steps'][] = 1;
            $wizardData['completed_steps'] = array_unique($wizardData['completed_steps']);
            $wizardData['last_updated'] = now();

            Session::put('course_wizard', $wizardData);
            
            Log::info('CourseWizard: Step 1 data saved successfully', [
                'wizard_data_after' => $wizardData,
                'session_after_save' => session('course_wizard')
            ]);
            
            Log::info('CourseWizard: Redirecting to step 2');

            return redirect()->route('admin.course.wizard.step', ['step' => 2])
                ->with('success', 'Step 1 completed successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('CourseWizard: Step 1 validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput($request->all());
                
        } catch (\Exception $e) {
            Log::error('CourseWizard: Unexpected error in Step 1', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()])
                ->withInput($request->all());
        }
    }

    /**
     * Show Step 2: Configuration
     */
    protected function showConfigurationStep($wizardData)
    {
        return view('backend.pages.course.wizard.step2-configuration', compact('wizardData'))
            ->with([
                'currentStep' => 2,
                'progressPercentage' => $this->getProgressPercentage($wizardData),
                'steps' => $this->steps
            ]);
    }

    /**
     * Process Step 2: Configuration
     */
    protected function processConfigurationStep(Request $request, $wizardData)
    {
        $rules = [
            'type' => 'required|in:recorded,live',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'duration' => 'required|string|max:255',
            'total_module' => 'required|integer|min:1',
            'total_class' => 'required|integer|min:1',
        ];

        // Add conditional rules for live courses
        if ($request->input('type') === 'live') {
            $rules['start_date'] = 'required|date|after:today';
            $rules['batch_no'] = 'required|integer|min:1';
            $rules['schedule'] = 'required|string|max:255';
        }

        $request->validate($rules);

        // Store step data
        $wizardData['course_data']['step2'] = $request->only([
            'type', 'price', 'discount_price', 'duration', 
            'total_module', 'total_class', 'start_date', 
            'batch_no', 'schedule'
        ]);

        // Mark step as completed
        $wizardData['completed_steps'][] = 2;
        $wizardData['completed_steps'] = array_unique($wizardData['completed_steps']);

        Session::put('course_wizard', $wizardData);

        return redirect()->route('admin.course.wizard.step', ['step' => 3]);
    }

    /**
     * Skip a step
     */
    protected function skipStep($step, $wizardData)
    {
        // Mark step as skipped
        $wizardData['course_data']['step' . $step] = ['skipped' => true];
        $wizardData['completed_steps'][] = $step;
        $wizardData['completed_steps'] = array_unique($wizardData['completed_steps']);

        Session::put('course_wizard', $wizardData);

        // Go to next step
        $nextStep = $step + 1;
        if ($nextStep > count($this->steps)) {
            $nextStep = count($this->steps); // Go to final step
        }

        return redirect()->route('admin.course.wizard.step', ['step' => $nextStep]);
    }

    /**
     * Go back to previous step
     */
    protected function goBackStep($step, $wizardData)
    {
        $previousStep = $step - 1;
        if ($previousStep < 1) {
            $previousStep = 1;
        }

        return redirect()->route('admin.course.wizard.step', ['step' => $previousStep]);
    }

    /**
     * Check if step is valid
     */
    protected function isValidStep($step)
    {
        return isset($this->steps[$step]);
    }

    /**
     * Check if user can access this step
     */
    protected function canAccessStep($step, $wizardData)
    {
        // Always allow access to step 1
        if ($step == 1) {
            return true;
        }

        // For other steps, check if previous step is completed
        $completedSteps = $wizardData['completed_steps'] ?? [];
        return in_array($step - 1, $completedSteps) || in_array($step, $completedSteps);
    }

    /**
     * Calculate progress percentage
     */
    protected function getProgressPercentage($wizardData)
    {
        $completedSteps = $wizardData['completed_steps'] ?? [];
        $totalSteps = count($this->steps);
        
        if (empty($completedSteps)) {
            return 0;
        }
        
        return round((count($completedSteps) / $totalSteps) * 100);
    }

    /**
     * Show generic step (for steps without specific handlers)
     */
    protected function showGenericStep($step, $wizardData)
    {
        $stepName = $this->steps[$step];
        $viewName = 'backend.pages.course.wizard.step' . $step . '-' . $stepName;
        
        return view($viewName, compact('wizardData'))
            ->with([
                'currentStep' => $step,
                'progressPercentage' => $this->getProgressPercentage($wizardData),
                'steps' => $this->steps
            ]);
    }

    /**
     * Process generic step (for steps without specific handlers)
     */
    protected function processGenericStep(Request $request, $step, $wizardData)
    {
        // Store any submitted data
        $wizardData['course_data']['step' . $step] = $request->all();
        
        // Mark step as completed
        $wizardData['completed_steps'][] = $step;
        $wizardData['completed_steps'] = array_unique($wizardData['completed_steps']);
        
        Session::put('course_wizard', $wizardData);
        
        // Go to next step
        $nextStep = $step + 1;
        if ($nextStep > count($this->steps)) {
            return redirect()->route('admin.course.wizard.step', ['step' => count($this->steps)]);
        }
        
        return redirect()->route('admin.course.wizard.step', ['step' => $nextStep]);
    }

    /**
     * Complete the wizard and create the course
     */
    public function complete()
    {
        $wizardData = Session::get('course_wizard', []);
        
        if (empty($wizardData['course_data'])) {
            return redirect()->route('admin.course.wizard.start')
                ->with('error', 'No wizard data found. Please start over.');
        }

        // For now, just redirect to course index with success message
        Session::forget('course_wizard');
        
        return redirect()->route('admin.course.index')
            ->with('success', 'Course wizard completed! (Full creation functionality will be implemented next)');
    }

    /**
     * Cancel wizard and clear session
     */
    public function cancel()
    {
        Session::forget('course_wizard');
        
        return redirect()->route('admin.course.index')
            ->with('info', 'Course creation wizard cancelled.');
    }
    
    /**
     * Test page for debugging wizard issues
     */
    public function test()
    {
        // Comprehensive debugging information
        $debugInfo = [
            'authentication' => [
                'is_authenticated' => auth()->check(),
                'user_id' => auth()->id(),
                'user_name' => auth()->check() ? auth()->user()->name : null,
            ],
            'session' => [
                'session_id' => session()->getId(),
                'wizard_data' => session('course_wizard'),
                'all_session_data' => session()->all(),
            ],
            'request' => [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ],
            'application' => [
                'env' => app()->environment(),
                'debug' => config('app.debug'),
                'url' => config('app.url'),
            ],
            'routes' => [
                'wizard_start' => route('admin.course.wizard.start'),
                'wizard_step_1' => route('admin.course.wizard.step', ['step' => 1]),
                'wizard_process_1' => route('admin.course.wizard.process', ['step' => 1]),
                'course_index' => route('admin.course.index'),
            ]
        ];
        
        Log::info('CourseWizard: Test page accessed', $debugInfo);
        
        return view('backend.pages.course.wizard.test', compact('debugInfo'));
    }
    
    /**
     * Test form submission endpoint
     */
    public function testSubmit(Request $request)
    {
        Log::info('CourseWizard: Test submit accessed', [
            'user_id' => auth()->id(),
            'request_data' => $request->all(),
            'session_id' => session()->getId()
        ]);
        
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => route('login')
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Test submission successful!',
            'data' => [
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'submitted_data' => $request->all()
            ]
        ]);
    }
}