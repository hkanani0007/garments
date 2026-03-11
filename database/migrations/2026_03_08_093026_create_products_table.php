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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code');
            $table->string('fabric_content');
            $table->date('date');
            $table->integer('per_color_pieces');
            $table->string('d_number')->unique();
            $table->string('fabric_gsm');
            $table->string('category');
            $table->string('fabric_name');
            $table->integer('total_pieces');
            $table->string('matte_size')->nullable();
            $table->json('sizes');
            $table->json('fabric_colors');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
