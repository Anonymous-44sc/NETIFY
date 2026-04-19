<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('services', 'package_id')) {
                $table->foreignId('package_id')->nullable()->constrained('internet_packages')->onDelete('set null');
            }
            if (!Schema::hasColumn('services', 'status')) {
                $table->string('status')->default('pending');
            }
            if (!Schema::hasColumn('services', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (!Schema::hasColumn('services', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (!Schema::hasColumn('services', 'ip_address')) {
                $table->string('ip_address')->nullable();
            }
            if (!Schema::hasColumn('services', 'router_id')) {
                $table->string('router_id')->nullable();
            }
            if (!Schema::hasColumn('services', 'bandwidth_usage')) {
                $table->decimal('bandwidth_usage', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('services', 'data_limit')) {
                $table->decimal('data_limit', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('services', 'installation_address')) {
                $table->text('installation_address')->nullable();
            }
            if (!Schema::hasColumn('services', 'installation_date')) {
                $table->date('installation_date')->nullable();
            }
            if (!Schema::hasColumn('services', 'monthly_fee')) {
                $table->decimal('monthly_fee', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('services', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        // No rollback
    }
};
