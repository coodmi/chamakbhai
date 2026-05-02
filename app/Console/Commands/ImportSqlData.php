<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSqlData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:sql-data {file=data_only.sql}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import SQL data from file containing only INSERT statements';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sqlFile = $this->argument('file');

        if (!file_exists($sqlFile)) {
            $this->error("SQL file not found: $sqlFile");
            return 1;
        }

        $this->info("Starting data import from: $sqlFile");

        $sql = file_get_contents($sqlFile);
        $statements = explode(';', $sql);

        $successCount = 0;
        $errorCount = 0;
        $duplicateCount = 0;
        $skippedCount = 0;

        $progressBar = $this->output->createProgressBar(count($statements));
        $progressBar->start();

        foreach ($statements as $index => $statement) {
            $statement = trim($statement);

            // Skip empty statements and comments
            if (empty($statement) ||
                strpos($statement, '--') === 0 ||
                strpos($statement, '/*') === 0 ||
                strpos($statement, 'SET ') === 0 ||
                strpos($statement, '/*!') === 0) {
                $skippedCount++;
                $progressBar->advance();
                continue;
            }

            try {
                DB::statement($statement);
                $successCount++;
            } catch (\Exception $e) {
                $errorMessage = $e->getMessage();

                if (strpos($errorMessage, 'Duplicate entry') !== false ||
                    strpos($errorMessage, 'duplicate key') !== false) {
                    $duplicateCount++;
                } else {
                    $errorCount++;
                    $this->error("Error in statement " . ($index + 1) . ": " . $errorMessage);
                }
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        $this->info("=== Import Summary ===");
        $this->info("Total statements: " . count($statements));
        $this->info("Successful imports: $successCount");
        $this->info("Duplicate entries skipped: $duplicateCount");
        $this->info("Errors: $errorCount");
        $this->info("Skipped: $skippedCount");

        if ($errorCount == 0) {
            $this->info("✅ Data import completed successfully!");
            return 0;
        } else {
            $this->warn("⚠️  Data import completed with $errorCount errors.");
            return 1;
        }
    }
}
