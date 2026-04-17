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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('users'); // Kaunse client/company ka project hai
            $table->foreignId('client_id')->constrained('users'); // Project post karne wala
            $table->foreignId('freelancer_id')->nullable()->constrained('users'); // Kaam karne wala
            $table->string('title');
            $table->text('description');
            $table->decimal('budget', 15, 2);
            $table->string('status')->default('open'); // open, in_progress, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
