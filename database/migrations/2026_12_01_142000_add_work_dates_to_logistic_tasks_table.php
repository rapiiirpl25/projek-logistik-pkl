<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('logistic_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('logistic_tasks', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('task_date');
            }

            if (!Schema::hasColumn('logistic_tasks', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('started_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistic_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('logistic_tasks', 'started_at')) {
                $table->dropColumn('started_at');
            }

            if (Schema::hasColumn('logistic_tasks', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
        });
    }
};
