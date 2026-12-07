<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            $table->foreignId('idObjetivoNacional')
                ->nullable()
                ->constrained('objetivo_nacional')
                ->restrictOnDelete();

            $table->foreignId('idODS')
                ->nullable()
                ->constrained('ods')
                ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {

            $table->dropForeign(['idObjetivoNacional']);
            $table->dropForeign(['idODS']);

            $table->dropColumn([
                'idObjetivoNacional',
                'idODS'
            ]);

        });
    }
};