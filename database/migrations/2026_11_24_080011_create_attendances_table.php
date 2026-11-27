
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->cascadeOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('attendance_date');

            $table->string('status', 20);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['student_id', 'schedule_id', 'attendance_date'],
                'student_schedule_attendance_unique'
            );

            $table->index(
                ['attendance_date', 'status'],
                'attendance_date_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
