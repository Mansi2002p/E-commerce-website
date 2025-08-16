<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('prod_id');
            $table->string('name');
            $table->foreignId('cate_id')->constrained('categories', 'cate_id')->onDelete('cascade');
            $table->foreignId('subcate_id')->constrained('subcategories','subcate_id')->onDelete('cascade');
            $table->string('price');
            $table->string('discount');
            $table->string('description');
            $table->string('features');
            $table->string('stock');
            $table->string('image');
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
