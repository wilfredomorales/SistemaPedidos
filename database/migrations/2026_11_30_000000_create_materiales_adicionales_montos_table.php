<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materiales_adicionales_montos', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->id();
            $table->unsignedInteger('material_adicional_id');
            $table->string('mes', 20);
            $table->unsignedSmallInteger('anio');
            $table->double('monto', 11, 4);
            $table->timestamps();

            $table->unique(
                ['material_adicional_id', 'anio', 'mes'],
                'material_adicional_montos_periodo_unique'
            );
        });
    }

    public function down()
    {
        Schema::dropIfExists('materiales_adicionales_montos');
    }
};
