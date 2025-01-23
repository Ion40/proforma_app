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
        Schema::create('detalleordencompra', function (Blueprint $table) {
            $table->id();
            $table->integer('id_orden_compra');
            $table->string('cod_item');
            $table->longText('descripcion');
            $table->text('um');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('iva', 10, 2);
            $table->decimal('descuento', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalleordencompra');
    }
};
