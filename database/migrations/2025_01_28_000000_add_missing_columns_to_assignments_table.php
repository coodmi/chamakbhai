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
        Schema::table('assignments', function (Blueprint $table) {
            // Add title column
            if (!Schema::hasColumn('assignments', 'title')) {
                $table->string('title')->after('course_id')->comment('Assignment title');
            }
            
            // Add description column
            if (!Schema::hasColumn('assignments', 'description')) {
                $table->text('description')->nullable()->after('title')->comment('Assignment description');
            }
            
            // Add is_active column
            if (!Schema::hasColumn('assignments', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('mark')->comment('Assignment active status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $columnsToRemove = [];
            
            if (Schema::hasColumn('assignments', 'title')) {
                $columnsToRemove[] = 'title';
            }
            
            if (Schema::hasColumn('assignments', 'description')) {
                $columnsToRemove[] = 'description';
            }
            
            if (Schema::hasColumn('assignments', 'is_active')) {
                $columnsToRemove[] = 'is_active';
            }

            if (!empty($columnsToRemove)) {
                $table->dropColumn($columnsToRemove);
            }
        });
    }
};
