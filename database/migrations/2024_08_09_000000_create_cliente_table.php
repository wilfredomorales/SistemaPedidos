<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cliente', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->integer('id', true);
            $table->string('nombre', 250);
            $table->string('direccion', 250)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('nit', 20)->nullable();
            $table->string('fachada', 250)->nullable();
            $table->timestamps();
            $table->string('responsable')->nullable();
            $table->integer('idsupervisora')->nullable();
            $table->integer('montoP')->nullable();
            $table->index('idsupervisora', 'idsupervisora');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cliente');
    }
};
