
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('teacher_subject_id')
                ->constrained('teacher_subjects')
                ->cascadeOnDelete();

            // 1 = Senin, 2 = Selasa, ..., 7 = Minggu
            $table->unsignedTinyInteger('day_of_week');

            $table->time('start_time');
            $table->time('end_time');

            $table->string('room', 50)->nullable();
            $table->text('notes')->nullable();

            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['day_of_week', 'start_time'],
                'schedule_day_time_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
