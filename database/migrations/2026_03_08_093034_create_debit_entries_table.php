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
        Schema::create('debit_entries', function (Blueprint $table) {
            $table->id();
            $table->string('kariger_name');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('alteration_id')->constrained('alterations')->onDelete('cascade');
            $table->integer('pieces');
            $table->decimal('debit_price', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debit_entries');
    }
};
