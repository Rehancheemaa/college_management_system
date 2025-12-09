<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_id')->unique();
            $table->unsignedBigInteger('department_id')->nullable(); // will add foreign key later
            $table->string('qualification');
            $table->string('specialization')->nullable();
            $table->integer('experience_years')->default(0);
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('joining_date');
            $table->enum('status', ['active', 'inactive', 'retired'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
