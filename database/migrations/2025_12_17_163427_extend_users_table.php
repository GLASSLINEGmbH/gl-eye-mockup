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
        Schema::table('users', function (Blueprint $table) {
            // Profile Information
            $table->string('last_name')->nullable()->after('name');
            $table->string('avatar')->nullable()->after('email_verified_at');
            $table->string('position')->nullable()->after('avatar');
            $table->string('lang', 10)->default('de')->after('position');
            $table->string('status', 20)->default('active')->after('lang');

            // Contact Information
            $table->string('phone')->nullable()->after('status');
            $table->string('mobile')->nullable()->after('phone');
            $table->string('internal_extension')->nullable()->after('mobile');

            // Activity Tracking
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->unsignedInteger('login_count')->default(0)->after('last_login_ip');
            $table->timestamp('last_activity_at')->nullable()->after('login_count');

            // Preferences & Settings
            $table->boolean('receive_notifications')->default(true)->after('last_activity_at');
            $table->json('notification_preferences')->nullable()->after('receive_notifications');
            $table->json('preferences')->nullable()->after('notification_preferences');

            // Sales & ERP Integration
            $table->boolean('is_sales_representative')->default(false)->after('preferences');
            $table->string('erp_id')->nullable()->after('is_sales_representative');

            // Relationships
            $table->unsignedBigInteger('department_id')->nullable()->after('erp_id');

            // Metadata
            $table->ipAddress('created_ip')->nullable()->after('department_id');
            $table->timestamp('last_profile_update_at')->nullable()->after('created_ip');

            // Indexes
            $table->index('status');
            $table->index(['email', 'status']);
            $table->index('department_id');
            $table->index('last_login_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['last_login_at']);
            $table->dropIndex(['department_id']);
            $table->dropIndex(['email', 'status']);
            $table->dropIndex(['status']);

            $table->dropColumn([
                'last_name',
                'avatar',
                'position',
                'lang',
                'status',
                'phone',
                'mobile',
                'internal_extension',
                'last_login_at',
                'last_login_ip',
                'login_count',
                'last_activity_at',
                'receive_notifications',
                'notification_preferences',
                'preferences',
                'is_sales_representative',
                'erp_id',
                'department_id',
                'created_ip',
                'last_profile_update_at',
            ]);
        });
    }
};
