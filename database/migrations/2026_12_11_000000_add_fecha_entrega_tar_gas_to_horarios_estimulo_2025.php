<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechaEntregaTarGasToHorariosEstimulo2025 extends Migration
{
    public function up()
    {
        Schema::table('horariosEstimulo2025', function (Blueprint $table) {
            $table->dateTime('fechaEntregaTarGas')->nullable();
        });
    }

    public function down()
    {
        Schema::table('horariosEstimulo2025', function (Blueprint $table) {
            $table->dropColumn('fechaEntregaTarGas');
        });
    }
}
