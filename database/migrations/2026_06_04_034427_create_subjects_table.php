<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // e.g. "Mathematics"
            $table->string('code', 20)->unique();       // e.g. "MATH-101"
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Pivot: a subject can be taught in many classes; a class has many subjects
        Schema::create('class_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')
                  ->constrained('classes')
                  ->onDelete('cascade');
            $table->foreignId('subject_id')
                  ->constrained('subjects')
                  ->onDelete('cascade');
            $table->unique(['class_id', 'subject_id']); // no duplicates
            $table->timestamps();
        });

        // Pivot: a subject can be taught by many teachers; a teacher teaches many subjects
        Schema::create('subject_teacher', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')
                  ->constrained('subjects')
                  ->onDelete('cascade');
            $table->foreignId('teacher_id')
                  ->constrained('teachers')
                  ->onDelete('cascade');
            $table->unique(['subject_id', 'teacher_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_teacher');
        Schema::dropIfExists('class_subject');
        Schema::dropIfExists('subjects');
    }
};
