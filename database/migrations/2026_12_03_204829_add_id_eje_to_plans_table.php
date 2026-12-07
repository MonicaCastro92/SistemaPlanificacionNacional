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
        Schema::table('plans', function (Blueprint $table) {
            $table->unsignedBigInteger('idEje')
                ->nullable()
                ->after('idUsuarioExterno');

            $table->foreign('idEje')
                ->references('id')
                ->on('ejes')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropForeign(['idEje']);
            $table->dropColumn('idEje');
        });
    }
};
