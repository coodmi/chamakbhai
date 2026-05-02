<?php

namespace App\Listeners;

use App\Events\CourseCompletionEvent;
use App\Services\CertificateGenerationService;
use App\Services\CertificateCompletionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CheckCertificateEligibilityListener implements ShouldQueue
{
    use InteractsWithQueue;

    protected $generationService;
    protected $completionService;

    /**
     * Create the event listener.
     */
    public function __construct(
        CertificateGenerationService $generationService,
        CertificateCompletionService $completionService
    ) {
        $this->generationService = $generationService;
        $this->completionService = $completionService;
    }

    /**
     * Handle the event.
     */
    public function handle(CourseCompletionEvent $event): void
    {
        try {
            // Check if student is eligible for certificate
            if ($this->completionService->isEligibleForCertificate($event->student, $event->course)) {
                // Generate certificate automatically
                $certificate = $this->generationService->generateCertificateIfEligible($event->student, $event->course);
                
                if ($certificate) {
                    Log::info('Certificate automatically generated', [
                        'certificate_id' => $certificate->certificate_id,
                        'student_id' => $event->student->id,
                        'student_name' => $event->student->name,
                        'course_id' => $event->course->id,
                        'course_title' => $event->course->title,
                        'completion_type' => $event->completionType
                    ]);

                    // Optionally send notification to student
                    // You can implement notification logic here
                    // $this->sendCertificateNotification($event->student, $certificate);
                }
            }
        } catch (\Exception $e) {
            Log::error('Certificate eligibility check failed', [
                'student_id' => $event->student->id,
                'course_id' => $event->course->id,
                'completion_type' => $event->completionType,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(CourseCompletionEvent $event, \Throwable $exception): void
    {
        Log::error('Certificate eligibility listener failed', [
            'student_id' => $event->student->id,
            'course_id' => $event->course->id,
            'completion_type' => $event->completionType,
            'error' => $exception->getMessage()
        ]);
    }

    /**
     * Send certificate notification to student (optional implementation)
     */
    protected function sendCertificateNotification($student, $certificate)
    {
        // Implement notification logic here
        // This could be email, SMS, in-app notification, etc.
        // Example:
        // Mail::to($student->email)->send(new CertificateGeneratedMail($certificate));
    }
}
