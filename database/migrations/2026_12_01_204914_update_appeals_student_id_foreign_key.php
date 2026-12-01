<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $constraints = DB::select("
            SELECT conname
            FROM pg_constraint
            WHERE conrelid = 'appeals'::regclass
              AND contype = 'f'
              AND conkey = ARRAY[(
                  SELECT attnum
                  FROM pg_attribute
                  WHERE attrelid = 'appeals'::regclass
                    AND attname = 'student_id'
              )]
        ");

        foreach ($constraints as $constraint) {
            DB::statement("ALTER TABLE appeals DROP CONSTRAINT \"{$constraint->conname}\"");
        }

        Schema::table('appeals', function (Blueprint $table) {
            $table->foreign('student_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appeals', function (Blueprint $table) {
            $table->dropForeign(['student_id']);

            $table->foreign('student_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }
};