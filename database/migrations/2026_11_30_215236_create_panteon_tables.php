<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // categorias de la ropa
        Schema::create('categoria', function (Blueprint $table) {
            $table->id('id_categoria');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // productos de la tienda
        Schema::create('producto', function (Blueprint $table) {
            $table->id('id_producto');
            $table->foreignId('id_categoria')->constrained('categoria', 'id_categoria')->onDelete('cascade');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->string('imagen')->nullable();
            $table->timestamps();
        });

        // stock por talla de cada prenda
        Schema::create('inventario', function (Blueprint $table) {
            $table->id('id_inventario');
            $table->foreignId('id_producto')->constrained('producto', 'id_producto')->onDelete('cascade');
            $table->string('talla', 10);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        // clientes y administradores
        Schema::create('usuario', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 120);
            $table->string('correo', 150)->unique();
            $table->string('contrasena');
            $table->string('rol', 20)->default('cliente');
            $table->string('direccion')->nullable();
            $table->timestamps();
        });

        // carrito de cada usuario
        Schema::create('carrito', function (Blueprint $table) {
            $table->id('id_carrito');
            $table->foreignId('id_usuario')->constrained('usuario', 'id_usuario')->onDelete('cascade');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamps();
        });

        // prendas agregadas al carrito
        Schema::create('detalle_carrito', function (Blueprint $table) {
            $table->id('id_detalle_carrito');
            $table->foreignId('id_carrito')->constrained('carrito', 'id_carrito')->onDelete('cascade');
            $table->foreignId('id_inventario')->constrained('inventario', 'id_inventario')->onDelete('cascade');
            $table->integer('cantidad')->default(1);
            $table->timestamps();
        });

        // pedidos confirmados
        Schema::create('pedido', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_usuario')->constrained('usuario', 'id_usuario')->onDelete('cascade');
            $table->timestamp('fecha')->useCurrent();
            $table->string('estado', 30)->default('pendiente');
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        // detalle de prendas por pedido
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->id('id_detalle_pedido');
            $table->foreignId('id_pedido')->constrained('pedido', 'id_pedido')->onDelete('cascade');
            $table->foreignId('id_inventario')->constrained('inventario', 'id_inventario')->onDelete('cascade');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->timestamps();
        });

        // registro de pagos
        Schema::create('pago', function (Blueprint $table) {
            $table->id('id_pago');
            $table->foreignId('id_pedido')->constrained('pedido', 'id_pedido')->onDelete('cascade');
            $table->string('metodo', 50);
            $table->decimal('monto', 10, 2);
            $table->string('estado', 30)->default('pagado');
            $table->timestamp('fecha')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pago');
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedido');
        Schema::dropIfExists('detalle_carrito');
        Schema::dropIfExists('carrito');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('inventario');
        Schema::dropIfExists('producto');
        Schema::dropIfExists('categoria');
    }
};