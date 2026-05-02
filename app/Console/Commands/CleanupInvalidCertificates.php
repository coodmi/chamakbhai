<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CleanupInvalidCertificates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'certificates:cleanup {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up certificates with missing student or course data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info('Scanning for certificates with invalid data...');

        // Find certificates with missing student or course data
        $invalidCertificates = Certificate::with(['student', 'course'])
            ->get()
            ->filter(function ($certificate) {
                return !$certificate->student ||
                       !$certificate->course ||
                       empty($certificate->student->name) ||
                       empty($certificate->course->title);
            });

        if ($invalidCertificates->isEmpty()) {
            $this->info('No invalid certificates found.');
            return 0;
        }

        $this->warn("Found {$invalidCertificates->count()} invalid certificates:");

        foreach ($invalidCertificates as $certificate) {
            $issues = [];

            if (!$certificate->student) {
                $issues[] = "Missing student (ID: {$certificate->student_id})";
            } elseif (empty($certificate->student->name)) {
                $issues[] = "Student has empty name";
            }

            if (!$certificate->course) {
                $issues[] = "Missing course (ID: {$certificate->course_id})";
            } elseif (empty($certificate->course->title)) {
                $issues[] = "Course has empty title";
            }

            $this->line("- Certificate {$certificate->certificate_id}: " . implode(', ', $issues));
        }

        if ($dryRun) {
            $this->info("\nDry run mode - no certificates were deleted.");
            $this->info("Run without --dry-run to actually delete these certificates.");
            return 0;
        }

        if (!$this->confirm('Do you want to delete these invalid certificates?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $deletedCount = 0;
        foreach ($invalidCertificates as $certificate) {
            try {
                // Delete associated PDF file if it exists
                if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
                    Storage::disk('public')->delete($certificate->pdf_path);
                    $this->line("Deleted PDF: {$certificate->pdf_path}");
                }

                // Delete certificate record
                $certificate->delete();
                $deletedCount++;
                $this->line("Deleted certificate: {$certificate->certificate_id}");

            } catch (\Exception $e) {
                $this->error("Failed to delete certificate {$certificate->certificate_id}: {$e->getMessage()}");
            }
        }

        $this->info("\nCleanup completed. Deleted {$deletedCount} invalid certificates.");
        return 0;
    }
}
