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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_cliente');
            $table->longText('nombre_actual');
            $table->longText('nombre_comercial')->nullable();
            $table->integer('vendedor_asignado');
            $table->string('estatus')->default('ACTIVO');
            $table->decimal('credito_maximo_aprobado', 10, 2)->default(0.00);
            $table->integer('dias_maximo_credito')->nullable();
            $table->text('tipo_cliente')->nullable();
            $table->integer('id_departamento');
            $table->integer('id_municipio');
            $table->longText('direccion')->nullable();
            $table->longText('sector1')->nullable();
            $table->longText('sector2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
