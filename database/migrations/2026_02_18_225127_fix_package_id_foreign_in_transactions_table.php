<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Drop the incorrect foreign key that references 'packages' table
            $table->dropForeign(['package_id']);

            // Re-add foreign key pointing to 'internet_packages' table
            $table->foreign('package_id')
                  ->references('id')
                  ->on('internet_packages')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->foreign('package_id')
                  ->references('id')
                  ->on('packages')
                  ->onDelete('set null');
        });
    }
};
