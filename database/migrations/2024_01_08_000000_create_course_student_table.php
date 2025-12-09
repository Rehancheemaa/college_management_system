<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('semester');
            $table->integer('academic_year');
            $table->enum('status', ['enrolled', 'completed', 'dropped', 'failed'])->default('enrolled');
            $table->timestamps();
            
            $table->unique(['course_id', 'student_id', 'semester', 'academic_year'], 'course_student_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_student');
    }
};
