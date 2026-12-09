
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eligible_students', function (Blueprint $table) {
            $table->id();

            $table->string('student_id')->unique();
            $table->string('full_name');

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('course_id')
                ->nullable()
                ->constrained('courses')
                ->restrictOnDelete();

            $table->string('year_level')->nullable();

            // Hashed verification code
            $table->string('claim_code_hash');

            // Optional expiration date
            $table->timestamp('claim_code_expires_at')->nullable();

            // Prevents the same enrollment record from being claimed twice
            $table->timestamp('claimed_at')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eligible_students');
    }
};
