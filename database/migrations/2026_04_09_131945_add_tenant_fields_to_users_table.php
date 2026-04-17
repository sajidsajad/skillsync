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
            // tenant_id refers to the owner of the workspace (usually the Client)
            $table->foreignId('tenant_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->enum('role', ['client', 'freelancer', 'admin'])->default('freelancer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
