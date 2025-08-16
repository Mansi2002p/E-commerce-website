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
        Schema::create('categories', function (Blueprint $table) {
            $table->id('cate_id'); // Use 'cate_id' as the primary key
            $table->string('name');
            $table->string('slug');
            $table->string('image')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->id('subcate_id');
            $table->string('name');
            $table->string('image');
            $table->string('status'); // It’s usually good to use 'integer' for status, but you can keep 'string' if required.
            $table->foreignId('cate_id')
                  ->constrained('categories', 'cate_id')  // This line will automatically reference 'cate_id' in 'categories'
                  ->onDelete('cascade'); // Delete subcategories when a category is deleted

            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subcategories'); // Make sure to drop subcategories first because of foreign key
        Schema::dropIfExists('categories');
    }
};
