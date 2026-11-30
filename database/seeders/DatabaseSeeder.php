<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Inventario;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // usuarios de prueba
        Usuario::create([
            'nombre' => 'Administrador Panteon',
            'correo' => 'admin@panteon.com',
            'contrasena' => Hash::make('admin123'),
            'rol' => 'admin',
            'direccion' => 'Sede Principal Panteon'
        ]);

        Usuario::create([
            'nombre' => 'Johan Romero',
            'correo' => 'cliente@panteon.com',
            'contrasena' => Hash::make('cliente123'),
            'rol' => 'cliente',
            'direccion' => 'Calle 5 # 10-20'
        ]);

        // categorias
        $catCamisetas = Categoria::create([
            'nombre' => 'Camisetas',
            'descripcion' => 'Camisetas basicas y oversize de algodon'
        ]);

        $catBuzos = Categoria::create([
            'nombre' => 'Hoodies y Buzos',
            'descripcion' => 'Buzos con capota y sacos urbanos'
        ]);

        $catPantalones = Categoria::create([
            'nombre' => 'Pantalones',
            'descripcion' => 'Jeans, cargos y joggers'
        ]);

        $catChaquetas = Categoria::create([
            'nombre' => 'Chaquetas',
            'descripcion' => 'Chaquetas denim y rompevientos'
        ]);

        // productos iniciales
        $productos = [
            [
                'id_categoria' => $catCamisetas->id_categoria,
                'nombre' => 'Camiseta Oversize Olimpo Negra',
                'descripcion' => 'Algodon pesado 240g, corte amplio y estampado minimalista.',
                'precio' => 65000,
                'imagen' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80'
            ],
            [
                'id_categoria' => $catCamisetas->id_categoria,
                'nombre' => 'Camiseta Clasica Panteon Blanca',
                'descripcion' => 'Tela fresca 100% algodon ideal para uso diario.',
                'precio' => 55000,
                'imagen' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80'
            ],
            [
                'id_categoria' => $catBuzos->id_categoria,
                'nombre' => 'Hoodie Imperial Azul Marino',
                'descripcion' => 'Buzo perchado con capota doble y bolsillo canguro.',
                'precio' => 135000,
                'imagen' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&q=80'
            ],
            [
                'id_categoria' => $catPantalones->id_categoria,
                'nombre' => 'Pantalon Cargo Urbano Gris',
                'descripcion' => 'Bolsillos laterales amplios y ajuste comodo en cintura.',
                'precio' => 120000,
                'imagen' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&q=80'
            ],
            [
                'id_categoria' => $catChaquetas->id_categoria,
                'nombre' => 'Chaqueta Bomber Dorada / Negra',
                'descripcion' => 'Chaqueta liviana resistente al viento con cierres metalicos.',
                'precio' => 165000,
                'imagen' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80'
            ],
            [
                'id_categoria' => $catPantalones->id_categoria,
                'nombre' => 'Jean Recto Vintage Azul',
                'descripcion' => 'Denim resistente de corte recto clasico.',
                'precio' => 115000,
                'imagen' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80'
            ]
        ];

        $tallas = ['S', 'M', 'L', 'XL'];

        foreach ($productos as $datos) {
            $prod = Producto::create($datos);

            // se crea el stock inicial por cada talla
            foreach ($tallas as $talla) {
                Inventario::create([
                    'id_producto' => $prod->id_producto,
                    'talla' => $talla,
                    'stock' => rand(4, 15)
                ]);
            }
        }
    }
}