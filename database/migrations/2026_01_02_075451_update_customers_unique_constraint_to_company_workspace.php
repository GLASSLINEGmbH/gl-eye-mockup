<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Drop old email+workspace unique constraint if it exists
            if (Schema::hasIndex('customers', 'customers_email_workspace_id_unique')) {
                $table->dropUnique('customers_email_workspace_id_unique');
            }

            // Drop company+workspace unique constraint if it exists (in case of partial migration)
            if (Schema::hasIndex('customers', 'customers_company_workspace_id_unique')) {
                $table->dropUnique('customers_company_workspace_id_unique');
            }

            // Add company+workspace unique constraint
            $table->unique(['company', 'workspace_id'], 'customers_company_workspace_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Drop company+workspace unique constraint
            if (Schema::hasIndex('customers', 'customers_company_workspace_id_unique')) {
                $table->dropUnique('customers_company_workspace_id_unique');
            }

            // Re-add email+workspace unique constraint
            if (! Schema::hasIndex('customers', 'customers_email_workspace_id_unique')) {
                $table->unique(['email', 'workspace_id'], 'customers_email_workspace_id_unique');
            }
        });
    }
};
