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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            // Project se link
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            // Freelancer (User) se link
            $table->foreignId('freelancer_id')->constrained('users');
            
            $table->text('content'); // Submission details
            $table->string('link')->nullable(); // GitHub/Drive links
            $table->string('file_path')->nullable(); // Local or S3 path
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
