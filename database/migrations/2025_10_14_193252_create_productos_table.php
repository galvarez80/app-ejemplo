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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            //Relacion de muchos a uno
            $table->foreignId('categoria_id')
                  ->constrained('categorias') // Especifica la tabla 'categorias'
                  ->onDelete('cascade'); // Acción: Si la categoría se borra, los productos se borran.
            //Otros campos
            $table->string('nombre', 200);
            $table->mediumText('descripcion')->nullable();
            $table->boolean('iva')->default(1);
            $table->bigInteger('stock')->default(0);
            $table->decimal('precio', 9,3);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Al borrar la tabla, es una buena práctica eliminar primero la restricción de FK
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
        });

        Schema::dropIfExists('productos');
    }
};
