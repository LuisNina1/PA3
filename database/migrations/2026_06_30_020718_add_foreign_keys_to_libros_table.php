<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->foreignId('editorial_id')
                  ->nullable()
                  ->constrained('editoriales')
                  ->onDelete('cascade');
            $table->foreignId('categoria_id')
                  ->nullable()
                  ->constrained('categorias')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropForeign(['editorial_id']);
            $table->dropForeign(['categoria_id']);
            $table->dropColumn(['editorial_id', 'categoria_id']);
        });
    }
};