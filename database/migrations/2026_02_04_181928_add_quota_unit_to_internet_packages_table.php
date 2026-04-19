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
        if (Schema::hasTable('internet_packages') && !Schema::hasColumn('internet_packages', 'quota_unit')) {
            Schema::table('internet_packages', function (Blueprint $table) {
                // Check if quota_gb exists before adding after it, otherwise just add it
                if (Schema::hasColumn('internet_packages', 'quota_gb')) {
                    $table->string('quota_unit', 5)->default('GB')->after('quota_gb');
                } else {
                    $table->string('quota_unit', 5)->default('GB');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internet_packages', function (Blueprint $table) {
            $table->dropColumn('quota_unit');
        });
    }
};
