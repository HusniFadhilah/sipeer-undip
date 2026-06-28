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
            $table->unsignedBigInteger('faculty_id')->nullable();
            $table->unsignedBigInteger('source_faculty_id')->nullable();
            $table->integer('year');
            $table->enum('peer_type', ['academic', 'employer']);
            $table->string('title', 50)->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('position', 255)->nullable();
            $table->string('position_other', 255)->nullable();
            $table->string('full_name')->nullable();
            $table->string('job_title')->nullable();
            $table->string('job_title_other', 255)->nullable();
            $table->string('department')->nullable();
            $table->string('institution')->nullable();
            $table->string('company', 255)->nullable();
            $table->string('industry', 255)->nullable();
            $table->string('industry_other', 255)->nullable();
            $table->unsignedBigInteger('broad_subject_id')->nullable();
            $table->string('broad_subject_other')->nullable();
            $table->unsignedBigInteger('specific_subject_id')->nullable();
            $table->string('specific_subject_other')->nullable();
            $table->string('email')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('territory', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->enum('status', ['draft', 'submitted', 'need_revision', 'validated', 'locked'])->default('draft');
            $table->text('notes')->nullable();
            $table->string('faculty_contact_person')->nullable();
            $table->string('submitter_name')->nullable();
            $table->string('submitter_email')->nullable();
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
