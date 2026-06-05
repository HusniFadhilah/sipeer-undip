<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faculty_id');
            $table->unsignedBigInteger('source_faculty_id');
            $table->integer('year');
            $table->enum('peer_type', ['academic', 'employer']);
            $table->string('title', 50)->nullable();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('full_name');
            $table->string('job_title');
            $table->string('department')->nullable();
            $table->string('institution');
            $table->unsignedBigInteger('broad_subject_id');
            $table->unsignedBigInteger('specific_subject_id');
            $table->string('email')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('territory', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->enum('status', ['draft', 'submitted', 'need_revision', 'validated', 'locked'])->default('draft');
            $table->text('notes')->nullable();
            $table->text('revision_note')->nullable();
            $table->unsignedBigInteger('upload_batch_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index(['faculty_id', 'year', 'peer_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_records');
    }
};
