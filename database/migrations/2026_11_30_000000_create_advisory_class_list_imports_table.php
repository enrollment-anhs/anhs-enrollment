<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advisory_class_list_imports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_ID');
            $table->unsignedBigInteger('requested_by');
            $table->json('audit_actor')->nullable();
            $table->string('original_filename');
            $table->longText('file_contents')->nullable();
            $table->string('status', 20)->default('queued');
            $table->unsignedInteger('total_students')->default(0);
            $table->unsignedInteger('processed_students')->default(0);
            $table->json('result')->nullable();
            $table->text('failure_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['section_ID', 'requested_by']);
            $table->index('status');
            $table->foreign('section_ID')->references('section_ID')->on('sections')->cascadeOnDelete();
            $table->foreign('requested_by')->references('staff_id')->on('staffs')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advisory_class_list_imports');
    }
};
