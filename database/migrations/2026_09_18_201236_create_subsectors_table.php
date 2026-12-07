<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subsectors', function (Blueprint $table) {
            $table->id('idSubsector');
            $table->string('codigo');
            $table->string('nombre');
            $table->string('macrosector');
            $table->string('sector');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subsectors');
    }
};