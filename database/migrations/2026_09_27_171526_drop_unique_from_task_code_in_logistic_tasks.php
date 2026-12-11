<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('logistic_tasks', function (Blueprint $table) {
            // Menghapus index unique berdasarkan nama otomatis dari Laravel
            $table->dropUnique('logistic_tasks_task_code_unique');
        });
    }

    public function down()
    {
        Schema::table('logistic_tasks', function (Blueprint $table) {
            // Mengembalikan aturan unique jika migration di-rollback
            $table->unique('task_code');
        });
    }
};
