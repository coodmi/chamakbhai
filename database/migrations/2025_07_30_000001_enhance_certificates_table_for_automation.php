<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Add unique certificate identifier
            if (!Schema::hasColumn('certificates', 'certificate_id')) {
                $table->string('certificate_id', 50)->unique()->after('id')->comment('Unique certificate identifier for verification');
            }

            // Add generation type
            if (!Schema::hasColumn('certificates', 'generation_type')) {
                $table->enum('generation_type', ['auto', 'manual'])->default('manual')->after('image')->comment('How the certificate was generated');
            }

            // Add completion criteria metadata
            if (!Schema::hasColumn('certificates', 'completion_criteria')) {
                $table->json('completion_criteria')->nullable()->after('generation_type')->comment('Completion criteria met when certificate was generated');
            }

            // Add QR code data
            if (!Schema::hasColumn('certificates', 'qr_code_data')) {
                $table->text('qr_code_data')->nullable()->after('completion_criteria')->comment('QR code data for verification');
            }

            // Add verification fields
            if (!Schema::hasColumn('certificates', 'is_verified')) {
                $table->boolean('is_verified')->default(true)->after('qr_code_data')->comment('Certificate verification status');
            }
            if (!Schema::hasColumn('certificates', 'issued_at')) {
                $table->timestamp('issued_at')->nullable()->after('is_verified')->comment('When certificate was issued');
            }
            if (!Schema::hasColumn('certificates', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('issued_at')->comment('When certificate was last verified');
            }

            // Add instructor information
            if (!Schema::hasColumn('certificates', 'instructor_id')) {
                $table->unsignedBigInteger('instructor_id')->nullable()->after('verified_at')->comment('Instructor who issued/signed the certificate');
            }

            // Add certificate template version
            if (!Schema::hasColumn('certificates', 'template_version')) {
                $table->string('template_version', 10)->default('1.0')->after('instructor_id')->comment('Certificate template version used');
            }

            // Add PDF file path
            if (!Schema::hasColumn('certificates', 'pdf_path')) {
                $table->string('pdf_path')->nullable()->after('template_version')->comment('Path to generated PDF certificate');
            }
        });

        // Add foreign key constraints and indexes in a separate schema call
        Schema::table('certificates', function (Blueprint $table) {
            // Add foreign key constraints
            if (!$this->foreignKeyExists('certificates', 'certificates_instructor_id_foreign')) {
                $table->foreign('instructor_id')->references('id')->on('trainers')->onDelete('set null');
            }

            // Add indexes for better performance
            if (!$this->indexExists('certificates', 'certificates_student_id_course_id_index')) {
                $table->index(['student_id', 'course_id']);
            }
            if (!$this->indexExists('certificates', 'certificates_certificate_id_index')) {
                $table->index(['certificate_id']);
            }
            if (!$this->indexExists('certificates', 'certificates_generation_type_index')) {
                $table->index(['generation_type']);
            }
            if (!$this->indexExists('certificates', 'certificates_issued_at_index')) {
                $table->index(['issued_at']);
            }
        });
    }

    /**
     * Check if foreign key exists
     */
    private function foreignKeyExists($table, $name)
    {
        $keys = Schema::getConnection()->getDoctrineSchemaManager()->listTableForeignKeys($table);
        return collect($keys)->contains(function ($key) use ($name) {
            return $key->getName() === $name;
        });
    }

    /**
     * Check if index exists
     */
    private function indexExists($table, $name)
    {
        $indexes = Schema::getConnection()->getDoctrineSchemaManager()->listTableIndexes($table);
        return collect($indexes)->contains(function ($index) use ($name) {
            return $index->getName() === $name;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['instructor_id']);
            
            // Drop indexes
            $table->dropIndex(['student_id', 'course_id']);
            $table->dropIndex(['certificate_id']);
            $table->dropIndex(['generation_type']);
            $table->dropIndex(['issued_at']);
            
            // Drop columns
            $table->dropColumn([
                'certificate_id',
                'generation_type',
                'completion_criteria',
                'qr_code_data',
                'is_verified',
                'issued_at',
                'verified_at',
                'instructor_id',
                'template_version',
                'pdf_path'
            ]);
        });
    }
};
