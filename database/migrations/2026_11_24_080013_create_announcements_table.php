
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 200);
            $table->string('slug', 220)->unique();

            $table->longText('content');

            $table->string('audience', 20)->default('all');

            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(
                ['audience', 'is_published'],
                'announcement_audience_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
