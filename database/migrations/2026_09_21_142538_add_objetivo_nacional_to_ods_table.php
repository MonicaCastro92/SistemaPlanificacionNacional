<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ods', function (Blueprint $table) {

            $table->unsignedBigInteger('idObjetivoNacional');

            $table->foreign('idObjetivoNacional')
                  ->references('id')
                  ->on('objetivo_nacional');

        });
    }

    public function down(): void
    {
        Schema::table('ods', function (Blueprint $table) {

            $table->dropForeign(['idObjetivoNacional']);
            $table->dropColumn('idObjetivoNacional');

        });
    }
};