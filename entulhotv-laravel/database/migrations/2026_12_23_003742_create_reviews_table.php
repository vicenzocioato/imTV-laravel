<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('usuarios')
                  ->cascadeOnDelete();
            $table->string('filme_id', 100)->index();
            $table->unsignedTinyInteger('estrelas');
            $table->text('texto')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'filme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};