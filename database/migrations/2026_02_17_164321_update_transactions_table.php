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
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('transactions', 'package_id')) {
                $table->foreignId('package_id')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('transactions', 'transaction_code')) {
                $table->string('transaction_code')->unique()->nullable();
            }
            if (!Schema::hasColumn('transactions', 'amount')) {
                $table->decimal('amount', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('transactions', 'payment_method')) {
                $table->string('payment_method')->nullable(); 
            }
            if (!Schema::hasColumn('transactions', 'status')) {
                $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            }
            if (!Schema::hasColumn('transactions', 'transaction_date')) {
                $table->timestamp('transaction_date')->useCurrent();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Drop columns if needed, but be careful in production
             $table->dropForeign(['user_id']);
             $table->dropForeign(['package_id']);
             $table->dropColumn(['user_id', 'package_id', 'transaction_code', 'amount', 'payment_method', 'status', 'transaction_date']);
        });
    }
};
