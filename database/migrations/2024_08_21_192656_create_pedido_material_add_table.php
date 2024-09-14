<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedido_material_add', function (Blueprint $table) {
             $table->id();
        $table->unsignedBigInteger('pedido_material_id');
        $table->unsignedBigInteger('material_adicional_id');
        $table->integer('cantidad');
        $table->string('unidad');
        $table->timestamps();

        // Corrigiendo el nombre de la tabla a 'pedidomaterial'
        $table->foreign('pedido_material_id')
              ->references('id')->on('pedidomaterial')
              ->onDelete('cascade');
        
        $table->foreign('material_adicional_id')
              ->references('id')->on('materiales_adicionales')
              ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedido_material_add');
    }
};
