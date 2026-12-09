
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_code_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('eligible_student_id')
                ->constrained('eligible_students')
                ->cascadeOnDelete();

            $table->foreignId('issued_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('action'); // generated or reissued

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment_code_logs');
    }
};
