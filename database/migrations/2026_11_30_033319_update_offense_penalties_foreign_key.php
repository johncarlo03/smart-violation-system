
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offense_penalties', function (Blueprint $table) {
            $table->dropForeign('offense_penalties_offense_id_fkey');

            $table->foreign('offense_id')
                ->references('id')
                ->on('offenses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('offense_penalties', function (Blueprint $table) {
            $table->dropForeign('offense_penalties_offense_id_foreign');

            $table->foreign('offense_id')
                ->references('id')
                ->on('offenses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }
};
