<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('teachers', function (Blueprint $table) {
        $table->enum('designation', [
            'professor',
            'associate_professor',
            'assistant_professor',
            'lecturer',
            'visiting_faculty'
        ])->after('joining_date');
    });
}

public function down()
{
    Schema::table('teachers', function (Blueprint $table) {
        $table->dropColumn('designation');
    });
}
};
