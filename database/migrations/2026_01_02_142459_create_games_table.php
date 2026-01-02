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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            
            // Foreign keys for one-to-many relationships
            $table->foreignId('genre_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            
            // Game details
            $table->decimal('price', 8, 2); // 999999.99 max
            $table->integer('release_year');
            $table->string('developer');
            $table->string('publisher')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0); // 0.0 to 10.0
            $table->integer('stock_quantity')->default(0);
            
            // Flags for special features
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_on_sale')->default(false);
            $table->decimal('sale_price', 8, 2)->nullable();
            
            // Metadata
            $table->integer('views')->default(0);
            
            $table->timestamps();
            
            // Indexes for performance (filtering/sorting)
            $table->index(['price', 'rating']);
            $table->index('release_year');
            $table->index(['genre_id', 'platform_id']);
            $table->index(['is_featured', 'is_on_sale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};