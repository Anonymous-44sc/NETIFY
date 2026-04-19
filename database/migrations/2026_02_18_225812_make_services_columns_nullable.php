<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Make all optional columns nullable
            $table->string('ip_address')->nullable()->default(null)->change();
            $table->string('router_id')->nullable()->default(null)->change();
            $table->text('installation_address')->nullable()->default(null)->change();
            $table->date('installation_date')->nullable()->default(null)->change();
            $table->date('start_date')->nullable()->default(null)->change();
            $table->date('end_date')->nullable()->default(null)->change();
            $table->text('notes')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        // No rollback
    }
};
