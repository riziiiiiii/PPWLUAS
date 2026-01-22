<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('laboratory_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->text('specifications')->nullable();
            $table->string('image')->nullable();
            $table->integer('stock')->default(1);
            $table->integer('max_loan_days')->default(7);
            $table->enum('status', ['available', 'borrowed', 'maintenance', 'reserved'])->default('available');
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('daily_rate', 10, 2)->nullable();
            $table->boolean('requires_training')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('total_loans')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};