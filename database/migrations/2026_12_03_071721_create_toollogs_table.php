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
        Schema::create('toollogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained();
            $table->string('ip');
            $table->string('country');
            $table->date('date');
            $table->string('time'); //h:i:s a format
            $table->string('timestamp');//timestamp format
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('toollogs');
    }
};
