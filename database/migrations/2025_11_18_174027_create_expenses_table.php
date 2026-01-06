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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete();
            $table->foreignId('category_id')
                    ->references('id')
                    ->on('categories')
                    ->cascadeOnDelete();
            $table->decimal('amount', 15 , 2);
            $table->longText('description');
            $table->date('date');

            $table->foreignId('payment_method_id')
                    ->references('id')
                    ->on('payments')
                    ->cascadeOnDelete();
            $table->string('location')->nullable();
            $table->decimal('latitude' , 10 , 7)->nullable();
            $table->decimal('longitude' , 10 , 7)->nullable();
            $table->string('receipt_image')->naullable();
            $table->string('tags')->nullable();
            $table->foreignId('recurring_instance_id')
                    ->constrained('recurring_expenses')
                    ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
