<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'vendedor@andina.co'],
            [
                'name' => 'Johan Smith Muñoz',
                'password' => Hash::make('password123'),
            ]
        );

        $productos = [
            ['nombre' => 'Detergente Líquido 1L', 'sku' => 'ASEO-001', 'precio_cop' => 14500, 'stock' => 50, 'activo' => true],
            ['nombre' => 'Cloro Desinfectante 2L', 'sku' => 'ASEO-002', 'precio_cop' => 8900, 'stock' => 80, 'activo' => true],
            ['nombre' => 'Jabón en Barra x3', 'sku' => 'ASEO-003', 'precio_cop' => 11200, 'stock' => 40, 'activo' => true],
            ['nombre' => 'Café Molido Tradicional 500g', 'sku' => 'CAFE-001', 'precio_cop' => 22000, 'stock' => 35, 'activo' => true],
            ['nombre' => 'Azúcar Morena 1Kg', 'sku' => 'CAFE-002', 'precio_cop' => 6500, 'stock' => 100, 'activo' => true],
            ['nombre' => 'Vasos Desechables x50', 'sku' => 'CAFE-003', 'precio_cop' => 7800, 'stock' => 60, 'activo' => true],
        ];

        foreach ($productos as $producto) {
            Producto::updateOrCreate(['sku' => $producto['sku']], $producto);
        }

        $clientes = [
            [
                'nombre' => 'Tienda La Esquina',
                'nit_o_cedula' => '900123456-1',
                'telefono' => '3105551234',
                'departamento' => 'Cundinamarca',
                'ciudad' => 'Bogotá D.C.',
                'direccion' => 'Calle 45 # 12-30',
            ],
            [
                'nombre' => 'Minimercado El Progreso',
                'nit_o_cedula' => '800987654-2',
                'telefono' => '3204445678',
                'departamento' => 'Antioquia',
                'ciudad' => 'Medellín',
                'direccion' => 'Carrera 70 # 32-15',
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::updateOrCreate(['nit_o_cedula' => $cliente['nit_o_cedula']], $cliente);
        }
    }
}
