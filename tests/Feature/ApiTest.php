<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_estado_responde_ok(): void
    {
        $response = $this->getJson('/api/estado');

        $response->assertStatus(200)
            ->assertJsonStructure(['ok', 'fecha'])
            ->assertJson(['ok' => true]);
    }

    public function test_productos_requiere_autenticacion(): void
    {
        $this->getJson('/api/v1/productos')
            ->assertStatus(401);
    }

    public function test_login_devuelve_token_y_rechaza_credenciales_invalidas(): void
    {
        User::factory()->create([
            'email' => 'vendedor@andina.co',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'vendedor@andina.co',
            'password' => 'incorrecta',
        ])->assertStatus(401);

        $response = $this->postJson('/api/login', [
            'email' => 'vendedor@andina.co',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'usuario' => ['id', 'nombre', 'email']]);
    }

    public function test_listar_y_filtrar_productos_autenticado(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Producto::create([
            'nombre' => 'Café Molido 500g',
            'sku' => 'CAFE-001',
            'precio_cop' => 22000,
            'stock' => 20,
            'activo' => true,
        ]);

        Producto::create([
            'nombre' => 'Cloro 2L',
            'sku' => 'ASEO-002',
            'precio_cop' => 8900,
            'stock' => 50,
            'activo' => true,
        ]);

        $response = $this->getJson('/api/v1/productos?buscar=Café&precio_max=30000');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAFE-001');
    }

    public function test_crear_producto_valido_e_invalido(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/productos', [
            'nombre' => '',
            'precio_cop' => -10,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['nombre', 'sku', 'precio_cop', 'stock']);

        $this->postJson('/api/v1/productos', [
            'nombre' => 'Jabón Líquido 1L',
            'sku' => 'ASEO-099',
            'precio_cop' => 15000,
            'stock' => 25,
            'activo' => true,
        ])->assertStatus(201)
            ->assertJsonPath('data.sku', 'ASEO-099');
    }

    public function test_crear_pedido_descuenta_stock_y_calcula_total(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $cliente = Cliente::create([
            'nombre' => 'Tienda La Esquina',
            'nit_o_cedula' => '900123456-1',
            'telefono' => '3105551234',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá D.C.',
            'direccion' => 'Calle 45 # 12-30',
        ]);

        $producto = Producto::create([
            'nombre' => 'Azúcar 1Kg',
            'sku' => 'CAFE-002',
            'precio_cop' => 6500,
            'stock' => 10,
            'activo' => true,
        ]);

        $response = $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['producto_id' => $producto->id, 'cantidad' => 3],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.total_cop', 19500)
            ->assertJsonPath('data.estado', 'pendiente');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 7,
        ]);
    }

    public function test_catalogo_muestra_trm_exitosa(): void
    {
        Cache::flush();
        config(['services.trm.url' => 'https://ejemplo.test/trm']);

        Producto::create([
            'nombre' => 'Detergente 1L',
            'sku' => 'ASEO-001',
            'precio_cop' => 14000,
            'stock' => 15,
            'activo' => true,
        ]);

        Http::fake([
            'ejemplo.test/*' => Http::response([
                ['valor' => '4000.00', 'vigenciahasta' => '2026-12-09T00:00:00.000'],
            ], 200),
        ]);

        $this->get('/catalogo')
            ->assertStatus(200)
            ->assertSee('4.000,00 COP')
            ->assertSee('3.50 USD');
    }

    public function test_catalogo_maneja_fallo_api_externa(): void
    {
        Cache::flush();
        config(['services.trm.url' => 'https://ejemplo-caido.test/trm']);

        Producto::create([
            'nombre' => 'Detergente 1L',
            'sku' => 'ASEO-001',
            'precio_cop' => 14000,
            'stock' => 15,
            'activo' => true,
        ]);

        Http::fake([
            'ejemplo-caido.test/*' => Http::response([], 500),
        ]);

        $this->get('/catalogo')
            ->assertStatus(200)
            ->assertSee('Servicio externo de TRM no disponible');
    }
}
