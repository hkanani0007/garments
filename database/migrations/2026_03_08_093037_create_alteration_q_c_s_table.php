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
        Schema::create('alteration_q_c_s', function (Blueprint $table) {
            $table->id();
            $table->enum('process_type', ['thread', 'button', 'handwork', 'press']);
            $table->unsignedBigInteger('process_id');
            $table->string('kariger_name');
            $table->json('images')->nullable();
            $table->string('size');
            $table->integer('pieces');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alteration_q_c_s');
    }
};
