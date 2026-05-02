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
        Schema::table('batches', function (Blueprint $table) {
            // Check and add columns only if they don't exist
            if (!Schema::hasColumn('batches', 'name')) {
                $table->string('name')->nullable()->after('batch_number');
            }

            if (!Schema::hasColumn('batches', 'description')) {
                $table->text('description')->nullable()->after('name');
            }

            if (!Schema::hasColumn('batches', 'is_template')) {
                $table->boolean('is_template')->default(false)->after('description')->comment('Whether this batch can be used as a template');
            }

            if (!Schema::hasColumn('batches', 'template_source_batch_id')) {
                $table->unsignedBigInteger('template_source_batch_id')->nullable()->after('is_template')->comment('Batch this was created from as template');
            }

            if (!Schema::hasColumn('batches', 'content_strategy')) {
                $table->enum('content_strategy', ['copy_previous', 'copy_template', 'start_fresh', 'inherit_course'])->nullable()->after('template_source_batch_id');
            }

            if (!Schema::hasColumn('batches', 'status')) {
                $table->enum('status', ['draft', 'active', 'completed', 'archived'])->default('draft')->after('content_strategy');
            }

            if (!Schema::hasColumn('batches', 'enrollment_starts_at')) {
                $table->timestamp('enrollment_starts_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('batches', 'enrollment_ends_at')) {
                $table->timestamp('enrollment_ends_at')->nullable()->after('enrollment_starts_at');
            }

            if (!Schema::hasColumn('batches', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('enrollment_ends_at');
            }
        });

        // Add foreign key constraints and indexes in a separate schema call
        Schema::table('batches', function (Blueprint $table) {
            // Add foreign key constraints only if columns exist and constraints don't exist
            $foreignKeys = Schema::getConnection()->getDoctrineSchemaManager()->listTableForeignKeys('batches');
            $existingForeignKeys = array_map(function($fk) { return $fk->getName(); }, $foreignKeys);

            if (Schema::hasColumn('batches', 'template_source_batch_id') &&
                !in_array('batches_template_source_batch_id_foreign', $existingForeignKeys)) {
                $table->foreign('template_source_batch_id')->references('id')->on('batches')->onDelete('set null');
            }

            if (Schema::hasColumn('batches', 'created_by') &&
                !in_array('batches_created_by_foreign', $existingForeignKeys)) {
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            }

            // Add indexes
            $indexes = Schema::getConnection()->getDoctrineSchemaManager()->listTableIndexes('batches');
            $existingIndexes = array_keys($indexes);

            if (!in_array('batches_course_id_status_index', $existingIndexes)) {
                $table->index(['course_id', 'status']);
            }

            if (!in_array('batches_is_template_index', $existingIndexes)) {
                $table->index(['is_template']);
            }

            if (!in_array('batches_template_source_batch_id_index', $existingIndexes)) {
                $table->index(['template_source_batch_id']);
            }

            if (!in_array('batches_created_by_index', $existingIndexes)) {
                $table->index(['created_by']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['template_source_batch_id']);
            $table->dropForeign(['created_by']);
            
            // Drop indexes
            $table->dropIndex(['course_id', 'status']);
            $table->dropIndex(['is_template']);
            $table->dropIndex(['template_source_batch_id']);
            $table->dropIndex(['created_by']);
            
            // Drop columns
            $table->dropColumn([
                'name',
                'description',
                'is_template',
                'template_source_batch_id',
                'content_strategy',
                'status',
                'enrollment_starts_at',
                'enrollment_ends_at',
                'created_by'
            ]);
        });
    }
};
