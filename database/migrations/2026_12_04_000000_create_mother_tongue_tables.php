<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mother_tongues', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('student_mother_tongues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_ID')->unique()->constrained('students')->cascadeOnDelete();
            $table->foreignId('mother_tongue_id')->nullable()->constrained()->nullOnDelete();
            $table->string('other_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_mother_tongues');
        Schema::dropIfExists('mother_tongues');
    }
};
