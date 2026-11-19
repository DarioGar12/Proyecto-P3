<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            ['Laptop Lenovo', 2500, 'Laptop para trabajo y estudio.', 'Disponible'],
            ['Mouse Logitech', 80, 'Mouse inalámbrico.', 'Disponible'],
            ['Teclado Mecánico', 150, 'Teclado con iluminación.', 'Agotado'],
        ];

        foreach ($productos as [$nombre, $precio, $descripcion, $estado]) {
            Producto::firstOrCreate(
                ['nombre' => $nombre],
                [
                    'precio' => $precio,
                    'descripcion' => $descripcion,
                    'estado' => $estado,
                ],
            );
        }
    }
}
