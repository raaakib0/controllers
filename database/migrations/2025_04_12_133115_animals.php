<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('animals', function (Blueprint $table) {
        //     $table->string('name',30);
        //     $table->string('species',20);
        //     $table->integer('age');
        //     $table->string('color',10);
        //     $table->integer('weight',2);
        //     $table->string('emai;',30)->nullable()->unique();
        // });
        Schema::table('animals',function(Blueprint $table){
            $table->string('email',30)->unique()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
