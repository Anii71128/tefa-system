<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('quality_controls', function (Blueprint $table) {
            $table->foreignId('production_student_id')
                ->nullable()
                ->after('production_id')
                ->constrained('production_students')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quality_controls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('production_student_id');
        });
    }
};
