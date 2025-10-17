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
        Schema::create('multimedia_productos', function (Blueprint $table) {
            $table->id();
            $table->string('url_multimedia',250);
            $table->string('tipo_multimedia', 50);
            $table->bigInteger('producto_id')->unsigned();
            $table->tinyInteger('es_principal')->default(0);
            $table->foreign('producto_id')->references('id')->on('productos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('multimedia_productos');
    }
};
