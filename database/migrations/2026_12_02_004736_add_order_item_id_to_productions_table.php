<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Menambahkan relasi produksi dengan item pesanan.
     */
    public function up(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->foreignId('order_item_id')
                ->nullable()
                ->after('id')
                ->unique()
                ->constrained('order_items')
                ->nullOnDelete();
        });
    }

    /**
     * Menghapus relasi jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('productions', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
            $table->dropUnique(['order_item_id']);
            $table->dropColumn('order_item_id');
        });
    }
};
