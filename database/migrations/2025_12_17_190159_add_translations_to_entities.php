<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Add JSON translations column to translatable tables.
     * This supports 10 languages without needing separate translation tables.
     */
    public function up(): void
    {
        // Countries table
        Schema::table('countries', function (Blueprint $table) {
            // Add JSON translations column
            if (! Schema::hasColumn('countries', 'translations')) {
                $table->json('translations')->nullable()->after('name');
            }

            // Using a virtual column for indexing is much more robust than functional indexes
            // it avoids syntax issues with character set introducers in index paths.
            if (! Schema::hasColumn('countries', 'name_de')) {
                $table->string('name_de', 255)
                    ->virtualAs("json_unquote(json_extract(translations, '$.de'))")
                    ->after('translations')
                    ->index('idx_country_trans_de');
            }
        });

        // Workspaces table
        Schema::table('workspaces', function (Blueprint $table) {
            // Add JSON translations column for name
            if (! Schema::hasColumn('workspaces', 'translations')) {
                $table->json('translations')->nullable()->after('name');
            }

            // Virtual column approach for better compatibility and utf8mb4 stability
            if (! Schema::hasColumn('workspaces', 'name_de')) {
                $table->string('name_de', 255)
                    ->virtualAs("json_unquote(json_extract(translations, '$.de'))")
                    ->after('translations')
                    ->index('idx_workspace_trans_de');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            if (Schema::hasColumn('countries', 'name_de')) {
                $table->dropColumn('name_de');
            }
            if (Schema::hasColumn('countries', 'translations')) {
                $table->dropColumn('translations');
            }
        });

        Schema::table('workspaces', function (Blueprint $table) {
            if (Schema::hasColumn('workspaces', 'name_de')) {
                $table->dropColumn('name_de');
            }
            if (Schema::hasColumn('workspaces', 'translations')) {
                $table->dropColumn('translations');
            }
        });
    }

    /**
     * Check if an index exists on a table.
     */
    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $database = $connection->getDatabaseName();
        $tableName = $connection->getTablePrefix().$table;

        $result = $connection->select(
            'SELECT COUNT(*) as count FROM information_schema.statistics 
             WHERE table_schema = ? AND table_name = ? AND index_name = ?',
            [$database, $tableName, $index]
        );

        return $result[0]->count > 0;
    }
};
