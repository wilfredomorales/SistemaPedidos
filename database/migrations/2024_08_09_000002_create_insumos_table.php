<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('insumos', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->integer('id', true);
            $table->string('articulo', 100)->nullable();
            $table->string('cantidad', 10)->nullable();
            $table->string('unidad', 10)->nullable();
            $table->string('pedido', 10)->nullable();
            $table->timestamps();
            $table->string('pedidoextra', 10)->nullable();
            $table->integer('monto')->nullable();
            $table->string('observacion')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('insumos');
    }
};
