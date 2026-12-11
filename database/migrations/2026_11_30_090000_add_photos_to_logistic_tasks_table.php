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
            if (!Schema::hasColumn('logistic_tasks', 'report_photo')) {
                $table->string('report_photo')->nullable()->after('operator_report');
            }

            if (!Schema::hasColumn('logistic_tasks', 'issue_photo')) {
                $table->string('issue_photo')->nullable()->after('issue_note');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistic_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('logistic_tasks', 'report_photo')) {
                $table->dropColumn('report_photo');
            }

            if (Schema::hasColumn('logistic_tasks', 'issue_photo')) {
                $table->dropColumn('issue_photo');
            }
        });
    }
};
