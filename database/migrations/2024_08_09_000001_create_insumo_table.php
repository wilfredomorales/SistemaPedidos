<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('insumo', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->integer('id', true);
            $table->string('nombre')->nullable();
            $table->string('unidad')->nullable();
            $table->timestamps();
            $table->integer('monto')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('insumo');
    }
};
