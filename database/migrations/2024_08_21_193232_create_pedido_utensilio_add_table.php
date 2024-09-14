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
        Schema::create('pedido_utensilio_add', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_material_id')->constrained()->onDelete('cascade');
            $table->foreignId('utensilio_id')->constrained('utensilios')->onDelete('cascade');
            $table->integer('cantidad');
            $table->string('unidad');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedido_utensilio_add');
    }
};
