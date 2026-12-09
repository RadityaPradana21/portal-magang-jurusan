<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_postings');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('cv_id')->constrained('cvs');
            $table->text('cover_note')->nullable();
            $table->enum('status', ['submitted', 'reviewed', 'shortlisted', 'interview', 'accepted', 'rejected', 'withdrawn'])->default('submitted');
            $table->foreignId('status_changed_by')->nullable()->constrained('users');
            $table->timestamp('status_changed_at')->nullable();
            $table->timestamps();

            $table->unique(['job_id', 'user_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
