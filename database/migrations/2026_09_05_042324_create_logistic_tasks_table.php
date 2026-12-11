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
        Schema::create('logistic_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_code')->unique(); // No SPK
            $table->string('title');               // Judul Tugas
            $table->text('description');           // Rincian / Instruksi Kerja
            $table->date('task_date');             // Tanggal Penugasan

            // Relasi ke User Operator (Penanggung Jawab Tugas)
            $table->foreignId('operator_id')->constrained('users')->onDelete('cascade');

            // Status Operasional
            $table->enum('status', [
                'pending',
                'in_progress',
                'waiting_approval',
                'approved',
                'need_revision'
            ])->default('pending');

            // Laporan & Kendala dari Operator
            $table->text('operator_report')->nullable();
            $table->text('issue_note')->nullable();

            // Catatan Revisi / Feedback dari Leader
            $table->text('admin_feedback')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logistic_tasks');
    }
};
