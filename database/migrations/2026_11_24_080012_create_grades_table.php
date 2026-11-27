
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('teacher_subject_id')
                ->constrained('teacher_subjects')
                ->cascadeOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semesters')
                ->cascadeOnDelete();

            $table->foreignId('entered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('assessment_type', 50);
            $table->string('assessment_name', 100);

            $table->decimal('score', 5, 2);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['student_id', 'semester_id'],
                'grade_student_semester_index'
            );

            $table->index(
                ['teacher_subject_id', 'assessment_type'],
                'grade_assignment_type_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
