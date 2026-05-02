<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Certificate;

class FixCertificateData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'certificates:fix-data {--dry-run : Show what would be fixed without actually updating}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix certificates with missing issued_at dates or instructor information';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info('Scanning for certificates with missing data...');

        // Find certificates with missing issued_at or instructor_id
        $certificatesNeedingFix = Certificate::with(['student', 'course', 'instructor'])
            ->where(function($query) {
                $query->whereNull('issued_at')
                      ->orWhereNull('instructor_id');
            })
            ->get();

        if ($certificatesNeedingFix->isEmpty()) {
            $this->info('No certificates need fixing.');
            return 0;
        }

        $this->warn("Found {$certificatesNeedingFix->count()} certificates that need fixing:");

        foreach ($certificatesNeedingFix as $certificate) {
            $issues = [];

            if (!$certificate->issued_at) {
                $issues[] = "Missing issued_at date";
            }

            if (!$certificate->instructor_id) {
                $issues[] = "Missing instructor_id";
            }

            $this->line("- Certificate {$certificate->certificate_id}: " . implode(', ', $issues));
        }

        if ($dryRun) {
            $this->info("\nDry run mode - no certificates were updated.");
            $this->info("Run without --dry-run to actually fix these certificates.");
            return 0;
        }

        if (!$this->confirm('Do you want to fix these certificates?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $fixedCount = 0;
        foreach ($certificatesNeedingFix as $certificate) {
            try {
                $updates = [];

                // Fix missing issued_at date
                if (!$certificate->issued_at) {
                    $updates['issued_at'] = $certificate->created_at ?? now();
                    $this->line("Fixed issued_at for {$certificate->certificate_id}");
                }

                // Fix missing instructor_id
                if (!$certificate->instructor_id) {
                    $courseTrainer = $certificate->course->trainers()->with('trainer')->first();
                    if ($courseTrainer && $courseTrainer->trainer) {
                        $updates['instructor_id'] = $courseTrainer->trainer->id;
                        $this->line("Fixed instructor_id for {$certificate->certificate_id} (assigned: {$courseTrainer->trainer->first_name} {$courseTrainer->trainer->last_name})");
                    } else {
                        $this->warn("No trainer found for course {$certificate->course->title} - skipping instructor_id fix");
                    }
                }

                if (!empty($updates)) {
                    $certificate->update($updates);
                    $fixedCount++;
                }

            } catch (\Exception $e) {
                $this->error("Failed to fix certificate {$certificate->certificate_id}: {$e->getMessage()}");
            }
        }

        $this->info("\nFix completed. Updated {$fixedCount} certificates.");
        return 0;
    }
}
