<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->dropUniqueIfExists('payment_term_types', 'payment_term_types_code_unique');
        $this->dropUniqueIfExists('delivery_term_types', 'delivery_term_types_code_unique');
        $this->dropUniqueIfExists('shipping_method_types', 'shipping_method_types_code_unique');
        $this->dropUniqueIfExists('shipping_method_description_types', 'shipping_method_description_types_code_unique');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->restoreUniqueIfMissing('payment_term_types', 'payment_term_types_code_unique', ['code']);
        $this->restoreUniqueIfMissing('delivery_term_types', 'delivery_term_types_code_unique', ['code']);
        $this->restoreUniqueIfMissing('shipping_method_types', 'shipping_method_types_code_unique', ['code']);
        $this->restoreUniqueIfMissing('shipping_method_description_types', 'shipping_method_description_types_code_unique', ['code']);
    }

    private function dropUniqueIfExists(string $table, string $indexName): void
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

        if (count($indexes) > 0) {
            Schema::table($table, function (Blueprint $table) use ($indexName) {
                $table->dropUnique($indexName);
            });
        }
    }

    private function restoreUniqueIfMissing(string $table, string $indexName, array $columns): void
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

        if (count($indexes) === 0) {
            Schema::table($table, function (Blueprint $table) use ($columns, $indexName) {
                $table->unique($columns, $indexName);
            });
        }
    }
};
