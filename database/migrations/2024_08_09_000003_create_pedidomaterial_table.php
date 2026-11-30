<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pedidomaterial', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';
            $table->integer('id', true);
            $table->string('nombreSucursal')->nullable();
            $table->string('nombreSupervisora', 100)->nullable();
            $table->string('mes', 25)->nullable();
            $table->string('firma', 50)->nullable();
            $table->date('fecha')->nullable();
            $table->timestamps();
            $table->integer('supervisora_id')->nullable();
            $table->string('estado', 20)->nullable();
            $table->string('pdf_respaldo', 100)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pedidomaterial');
    }
};
