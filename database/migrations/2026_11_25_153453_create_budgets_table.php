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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('amount', 10,2);
            $table->enum('type', ['general', 'goal'])->default('geneal');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Eliminacion en cascada
            $table->timestamps();
            $table->softDeletes(); // Registro de eliminacion
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
