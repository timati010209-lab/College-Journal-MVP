<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->unsignedTinyInteger('grade_value');
            $table->enum('type', ['daily', 'exam'])->default('daily');
            $table->date('date')->index();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'subject_id', 'date']);
            $table->index(['teacher_id', 'subject_id', 'date']);
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('alter table grades add constraint grades_grade_value_check check (grade_value between 1 and 5)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
