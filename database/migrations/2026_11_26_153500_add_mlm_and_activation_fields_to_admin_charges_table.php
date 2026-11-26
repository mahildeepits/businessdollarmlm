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
        Schema::table('admin_charges', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_charges', 'direct_income_left')) {
                $table->decimal('direct_income_left', 15, 2)->default(0)->after('direct_amount');
            }
            if (!Schema::hasColumn('admin_charges', 'direct_income_right')) {
                $table->decimal('direct_income_right', 15, 2)->default(0)->after('direct_income_left');
            }
            if (!Schema::hasColumn('admin_charges', 'activation_amount')) {
                $table->decimal('activation_amount', 15, 2)->default(50.00)->after('capping_of_pair');
            }
            if (!Schema::hasColumn('admin_charges', 'daily_roi_amount')) {
                $table->decimal('daily_roi_amount', 15, 2)->default(1.00)->after('activation_amount');
            }
            if (!Schema::hasColumn('admin_charges', 'company_bep20_address')) {
                $table->string('company_bep20_address')->nullable()->after('daily_roi_amount');
            }
            if (!Schema::hasColumn('admin_charges', 'company_qr_image')) {
                $table->string('company_qr_image')->nullable()->after('company_bep20_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_charges', function (Blueprint $table) {
            $table->dropColumn([
                'direct_income_left',
                'direct_income_right',
                'activation_amount',
                'daily_roi_amount',
                'company_bep20_address',
                'company_qr_image',
            ]);
        });
    }
};
