<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            // Eliminar la relación anterior con users
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // Relación con UsuarioExterno
            $table->unsignedBigInteger('idUsuarioExterno');

            $table->foreign('idUsuarioExterno')
                ->references('idUsuarioExterno')
                ->on('usuario_externos')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            $table->dropForeign(['idUsuarioExterno']);
            $table->dropColumn('idUsuarioExterno');

            $table->foreignId('user_id')
                ->constrained('users');
        });
    }
};