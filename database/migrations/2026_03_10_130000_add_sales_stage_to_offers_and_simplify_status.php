<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->enum('sales_stage', [
                'budget_price_indication',
                'offer_created_no_sales_context',
                'general_contractor_has_order',
                'executing_company_has_order_no_competition_info',
                'executing_company_has_order_in_competition',
                'verbal_order_commitment',
                'written_order_received',
            ])->nullable()->after('status');

            $table->index(['workspace_id', 'sales_stage']);
            $table->index(['user_id', 'sales_stage']);
            $table->index(['customer_id', 'sales_stage']);
        });

        DB::table('offers')
            ->where('status', '!=', 'draft')
            ->update(['status' => 'sent']);

        DB::statement("ALTER TABLE offers MODIFY status ENUM('draft', 'sent') NOT NULL DEFAULT 'draft'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE offers MODIFY status ENUM('draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired') NOT NULL DEFAULT 'draft'");

        Schema::table('offers', function (Blueprint $table) {
            $table->dropIndex(['workspace_id', 'sales_stage']);
            $table->dropIndex(['user_id', 'sales_stage']);
            $table->dropIndex(['customer_id', 'sales_stage']);
            $table->dropColumn('sales_stage');
        });
    }
};
