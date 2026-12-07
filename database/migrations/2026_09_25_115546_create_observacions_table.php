<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('observacions', function (Blueprint $table) {
            $table->id();

            $table->text('descripcion');

            $table->dateTime('fechaRegistro');

            $table->unsignedBigInteger('idAutoridadValidante');

            $table->foreign('idAutoridadValidante')
                ->references('idAutoridadValidante')
                ->on('autoridad_validantes')
                ->onDelete('cascade');

            $table->foreignId('id_plan')
                ->constrained('plans')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observacions');
    }
};