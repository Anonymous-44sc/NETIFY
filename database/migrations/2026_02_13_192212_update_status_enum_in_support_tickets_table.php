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
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->enum('status', ['open', 'answered', 'closed', 'pending', 'resolved'])->default('open')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
             // Revert to known previous state if possible, or just keep expanded
            $table->enum('status', ['open', 'pending', 'resolved', 'closed'])->default('open')->change();
        });
    }
};
