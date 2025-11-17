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
        Schema::create('vacine', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vac_id');
            $table->foreign('vac_id')
                ->references('id')
                ->on('animals')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('rabies');
            $table->date('vac_date')->nullable();
            $table->boolean('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacine');
    }
};
