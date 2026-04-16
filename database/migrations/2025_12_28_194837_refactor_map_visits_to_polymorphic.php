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
        Schema::table('map_visits', function (Blueprint $table) {
            $table->string('visitable_type')->nullable()->after('user_id');
            $table->unsignedBigInteger('visitable_id')->nullable()->after('visitable_type');
            $table->index(['visitable_type', 'visitable_id']);
        });

        // Migrate existing data
        DB::table('map_visits')->whereNotNull('customer_id')->update([
            'visitable_type' => 'Src\Domain\Customers\Entities\Customer',
            'visitable_id' => DB::raw('customer_id'),
        ]);

        DB::table('map_visits')->whereNotNull('lead_id')->update([
            'visitable_type' => 'Src\Domain\Leads\Entities\Lead',
            'visitable_id' => DB::raw('lead_id'),
        ]);

        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['lead_id']);
            $table->dropColumn(['customer_id', 'lead_id']);

            // Now make them non-nullable since they are the new primary way to link
            $table->string('visitable_type')->nullable(false)->change();
            $table->unsignedBigInteger('visitable_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('map_visits', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('lead_id')->nullable()->after('customer_id')->constrained('leads')->onDelete('cascade');
        });

        DB::table('map_visits')->where('visitable_type', 'Src\Domain\Customers\Entities\Customer')->update([
            'customer_id' => DB::raw('visitable_id'),
        ]);

        DB::table('map_visits')->where('visitable_type', 'Src\Domain\Leads\Entities\Lead')->update([
            'lead_id' => DB::raw('visitable_id'),
        ]);

        Schema::table('map_visits', function (Blueprint $table) {
            $table->dropColumn(['visitable_type', 'visitable_id']);
        });
    }
};
