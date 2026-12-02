<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->string('final_result_file')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('result_approved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('result_approved_at');
        });

        Schema::table('productions', function (Blueprint $table) {
            $table->dropColumn('final_result_file');
        });
    }
};
