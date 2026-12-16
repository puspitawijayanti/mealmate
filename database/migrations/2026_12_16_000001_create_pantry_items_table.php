<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pantry_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->decimal('quantity', 10, 2);

            $table->string('unit', 20);

            $table->decimal('minimum_stock', 10, 2)
                ->default(0);

            $table->date('expiry_date')->nullable();

            $table->string('location', 60)->nullable();

            $table->string('notes', 255)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'expiry_date']);

            $table->index(['user_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pantry_items');
    }
};