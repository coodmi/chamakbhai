<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BatchMigrationService;

class MigrateToBatchSystem extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'batch:migrate 
                           {--validate : Only validate the current state without making changes}
                           {--rollback : Rollback the migration (for testing)}
                           {--force : Force migration without confirmation}';

    /**
     * The console command description.
     */
    protected $description = 'Migrate existing student enrollments to the new batch system';

    protected $migrationService;

    /**
     * Create a new command instance.
     */
    public function __construct(BatchMigrationService $migrationService)
    {
        parent::__construct();
        $this->migrationService = $migrationService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Batch System Migration Tool');
        $this->info('================================');

        if ($this->option('validate')) {
            return $this->validateMigration();
        }

        if ($this->option('rollback')) {
            return $this->rollbackMigration();
        }

        return $this->runMigration();
    }

    /**
     * Run the migration process.
     */
    protected function runMigration()
    {
        $this->info('Starting batch system migration...');

        // Show current state
        $this->showCurrentState();

        // Confirm before proceeding
        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to proceed with the migration?')) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        // Run migration
        $this->info('Running migration...');
        $progressBar = $this->output->createProgressBar();
        $progressBar->start();

        $results = $this->migrationService->migrateExistingEnrollments();

        $progressBar->finish();
        $this->newLine(2);

        // Show results
        $this->displayResults($results);

        // Validate after migration
        $this->info('Validating migration results...');
        $validation = $this->migrationService->validateMigration();
        $this->displayValidationResults($validation);

        if (empty($results['errors'])) {
            $this->info('✅ Migration completed successfully!');
            return 0;
        } else {
            $this->error('⚠️  Migration completed with errors. Please review the error log.');
            return 1;
        }
    }

    /**
     * Validate current migration state.
     */
    protected function validateMigration()
    {
        $this->info('Validating current batch system state...');
        
        $validation = $this->migrationService->validateMigration();
        $this->displayValidationResults($validation);

        return 0;
    }

    /**
     * Rollback migration.
     */
    protected function rollbackMigration()
    {
        $this->warn('This will rollback the batch system migration.');
        $this->warn('All batch assignments will be removed!');

        if (!$this->confirm('Are you sure you want to rollback?')) {
            $this->info('Rollback cancelled.');
            return 0;
        }

        $this->info('Rolling back migration...');
        $results = $this->migrationService->rollbackMigration();

        $this->displayResults($results);

        if (empty($results['errors'])) {
            $this->info('✅ Rollback completed successfully!');
            return 0;
        } else {
            $this->error('⚠️  Rollback completed with errors.');
            return 1;
        }
    }

    /**
     * Show current system state.
     */
    protected function showCurrentState()
    {
        $validation = $this->migrationService->validateMigration();

        $this->table(['Metric', 'Count'], [
            ['Total Enrollments', $validation['total_enrollments']],
            ['Enrollments with Batch', $validation['enrollments_with_batch']],
            ['Enrollments without Batch', $validation['enrollments_without_batch']],
            ['Total Batches', $validation['total_batches']],
            ['Batches with Content', $validation['batches_with_content']],
            ['Batches without Content', $validation['batches_without_content']],
        ]);

        if (!empty($validation['orphaned_batch_content'])) {
            $this->warn('Orphaned batch content found:');
            foreach ($validation['orphaned_batch_content'] as $orphan) {
                $this->line("  - {$orphan}");
            }
        }
    }

    /**
     * Display migration results.
     */
    protected function displayResults(array $results)
    {
        $this->info('Migration Results:');
        $this->table(['Metric', 'Count'], [
            ['Enrollments Migrated', $results['enrollments_migrated'] ?? 0],
            ['Batches Created', $results['batches_created'] ?? 0],
            ['Content Associations Created', $results['content_associations_created'] ?? 0],
            ['Enrollments Reset', $results['enrollments_reset'] ?? 0],
            ['Batch Content Removed', $results['batch_content_removed'] ?? 0],
            ['Errors', count($results['errors'] ?? [])],
        ]);

        if (!empty($results['errors'])) {
            $this->error('Errors encountered:');
            foreach ($results['errors'] as $error) {
                $this->line("  - {$error}");
            }
        }
    }

    /**
     * Display validation results.
     */
    protected function displayValidationResults(array $validation)
    {
        $this->info('Validation Results:');
        
        $this->table(['Metric', 'Count'], [
            ['Total Enrollments', $validation['total_enrollments']],
            ['Enrollments with Batch', $validation['enrollments_with_batch']],
            ['Enrollments without Batch', $validation['enrollments_without_batch']],
            ['Total Batches', $validation['total_batches']],
            ['Batches with Content', $validation['batches_with_content']],
            ['Batches without Content', $validation['batches_without_content']],
        ]);

        // Check for issues
        $issues = [];
        
        if ($validation['enrollments_without_batch'] > 0) {
            $issues[] = "{$validation['enrollments_without_batch']} enrollments are not assigned to any batch";
        }
        
        if ($validation['batches_without_content'] > 0) {
            $issues[] = "{$validation['batches_without_content']} batches have no content assigned";
        }
        
        if (!empty($validation['orphaned_batch_content'])) {
            $issues[] = "Orphaned batch content found: " . implode(', ', $validation['orphaned_batch_content']);
        }

        if (empty($issues)) {
            $this->info('✅ No issues found. Batch system is properly configured.');
        } else {
            $this->warn('⚠️  Issues found:');
            foreach ($issues as $issue) {
                $this->line("  - {$issue}");
            }
        }
    }
}
