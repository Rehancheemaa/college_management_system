<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            $table->decimal('midterm_marks', 5, 2)->nullable();
            $table->decimal('final_marks', 5, 2)->nullable();
            $table->decimal('assignment_marks', 5, 2)->nullable();
            $table->decimal('quiz_marks', 5, 2)->nullable();
            $table->decimal('total_marks', 5, 2);
            $table->decimal('gpa', 3, 2);
            $table->string('grade');
            $table->enum('status', ['pass', 'fail', 'incomplete'])->default('pass');
            $table->text('remarks')->nullable();
            $table->string('semester');
            $table->integer('academic_year');
            $table->timestamps();
            
            $table->unique(['student_id', 'course_id', 'semester', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
