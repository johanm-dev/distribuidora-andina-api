<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Pedido;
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

    private function crearClienteEjemplo(string $nit = '900123456-1'): Cliente
    {
        return Cliente::create([
            'nombre' => 'Tienda La Esquina',
            'nit_o_cedula' => $nit,
            'telefono' => '3105551234',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá D.C.',
            'direccion' => 'Calle 45 # 12-30',
        ]);
    }

    public function test_endpoint_estado_responde_ok(): void
    {
        $this->getJson('/api/estado')
            ->assertStatus(200)
            ->assertJsonStructure(['ok', 'fecha'])
            ->assertJson(['ok' => true]);
    }

    public function test_productos_requiere_autenticacion(): void
    {
        $this->getJson('/api/v1/productos')->assertStatus(401);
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

        $this->postJson('/api/login', [
            'email' => 'vendedor@andina.co',
            'password' => 'password123',
        ])->assertStatus(200)
            ->assertJsonStructure(['token', 'usuario' => ['id', 'nombre', 'email']]);
    }

    public function test_filtros_logicos_de_productos(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Producto::create(['nombre' => 'Café Molido 500g', 'sku' => 'CAFE-001', 'precio_cop' => 22000, 'stock' => 20, 'activo' => true]);
        Producto::create(['nombre' => 'Café Agotado', 'sku' => 'CAFE-002', 'precio_cop' => 18000, 'stock' => 0, 'activo' => true]);
        Producto::create(['nombre' => 'Cloro 2L', 'sku' => 'ASEO-002', 'precio_cop' => 8900, 'stock' => 50, 'activo' => true]);

        $this->getJson('/api/v1/productos?buscar=Café&solo_con_stock=1&precio_min=15000&precio_max=30000')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAFE-001');

        $this->getJson('/api/v1/productos?orden=precio_asc')
            ->assertStatus(200)
            ->assertJsonPath('data.0.sku', 'ASEO-002');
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

    public function test_crear_pedido_consolida_items_duplicados_y_descuenta_stock(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $cliente = $this->crearClienteEjemplo();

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
                ['producto_id' => $producto->id, 'cantidad' => 2],
                ['producto_id' => $producto->id, 'cantidad' => 3],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.total_cop', 32500)
            ->assertJsonPath('data.estado', 'pendiente')
            ->assertJsonCount(1, 'data.detalles')
            ->assertJsonPath('data.detalles.0.cantidad', 5);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 5,
        ]);
    }

    public function test_no_permite_pedir_producto_inactivo_ni_eliminar_producto_con_pedidos(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $cliente = $this->crearClienteEjemplo();

        $inactivo = Producto::create([
            'nombre' => 'Producto Descontinuado',
            'sku' => 'OLD-001',
            'precio_cop' => 5000,
            'stock' => 10,
            'activo' => false,
        ]);

        $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [['producto_id' => $inactivo->id, 'cantidad' => 1]],
        ])->assertStatus(422);

        $activo = Producto::create([
            'nombre' => 'Detergente 1L',
            'sku' => 'ASEO-001',
            'precio_cop' => 14000,
            'stock' => 10,
            'activo' => true,
        ]);

        $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [['producto_id' => $activo->id, 'cantidad' => 2]],
        ])->assertStatus(201);

        // No debe dar error 500 por llave foránea, debe dar 422 controlado
        $this->deleteJson("/api/v1/productos/{$activo->id}")
            ->assertStatus(422)
            ->assertJsonStructure(['mensaje']);
    }

    public function test_maquina_de_estados_y_devolucion_de_stock_al_cancelar(): void
    {
        $vendedor = User::factory()->create();
        Sanctum::actingAs($vendedor);
        $cliente = $this->crearClienteEjemplo();

        $producto = Producto::create([
            'nombre' => 'Cloro 2L',
            'sku' => 'ASEO-002',
            'precio_cop' => 9000,
            'stock' => 20,
            'activo' => true,
        ]);

        // 1. Crear pedido de 4 unidades -> stock pasa de 20 a 16
        $pedidoId = $this->postJson('/api/v1/pedidos', [
            'cliente_id' => $cliente->id,
            'items' => [['producto_id' => $producto->id, 'cantidad' => 4]],
        ])->assertStatus(201)->json('data.id');

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 16]);

        // 2. No puede pasar directo de pendiente -> despachado (422)
        $this->patchJson("/api/v1/pedidos/{$pedidoId}/estado", ['estado' => 'despachado'])
            ->assertStatus(422);

        // 3. Cancelar pedido -> debe devolver las 4 unidades al stock (vuelve a 20)
        $this->patchJson("/api/v1/pedidos/{$pedidoId}/estado", ['estado' => 'cancelado'])
            ->assertStatus(200)
            ->assertJsonPath('data.estado', 'cancelado');

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 20]);

        // 4. Pedido cancelado es estado final -> no se puede reactivar (422)
        $this->patchJson("/api/v1/pedidos/{$pedidoId}/estado", ['estado' => 'confirmado'])
            ->assertStatus(422);
    }

    public function test_otro_vendedor_no_puede_modificar_pedido_ajeno(): void
    {
        $vendedor1 = User::factory()->create();
        $vendedor2 = User::factory()->create();
        $cliente = $this->crearClienteEjemplo();

        $pedido = Pedido::create([
            'cliente_id' => $cliente->id,
            'user_id' => $vendedor1->id,
            'estado' => 'pendiente',
            'total_cop' => 10000,
        ]);

        Sanctum::actingAs($vendedor2);

        $this->patchJson("/api/v1/pedidos/{$pedido->id}/estado", ['estado' => 'confirmado'])
            ->assertStatus(403);
    }

    public function test_api_geo_colombia_departamentos_y_fallo_controlado(): void
    {
        Cache::flush();
        config(['services.colombia.url' => 'https://geo-ok.test/api/v1']);

        Http::fake([
            'geo-ok.test/*' => Http::response([
                ['id' => 5, 'name' => 'Antioquia'],
                ['id' => 11, 'name' => 'Bogotá'],
            ], 200),
        ]);

        $this->getJson('/api/geo/departamentos')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.nombre', 'Antioquia');

        Cache::flush();
        config(['services.colombia.url' => 'https://geo-caido.test/api/v1']);

        Http::fake([
            'geo-caido.test/*' => Http::response([], 500),
        ]);

        $this->getJson('/api/geo/departamentos')
            ->assertStatus(503);
    }

    public function test_catalogo_muestra_trm_exitosa(): void
    {
        Cache::flush();
        config([
            'services.trm.url' => 'https://ejemplo.test/trm',
            'services.colombia.url' => 'https://geo-ok2.test/api/v1',
        ]);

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
            'geo-ok2.test/*' => Http::response([
                ['id' => 1, 'name' => 'Cundinamarca'],
            ], 200),
        ]);

        $this->get('/catalogo')
            ->assertStatus(200)
            ->assertSee('4.000,00 COP')
            ->assertSee('3.50 USD')
            ->assertSee('Cundinamarca');
    }

    public function test_catalogo_maneja_fallo_api_externa(): void
    {
        Cache::flush();
        config([
            'services.trm.url' => 'https://ejemplo-caido.test/trm',
            'services.colombia.url' => 'https://geo-caido2.test/api/v1',
        ]);

        Producto::create([
            'nombre' => 'Detergente 1L',
            'sku' => 'ASEO-001',
            'precio_cop' => 14000,
            'stock' => 15,
            'activo' => true,
        ]);

        Http::fake([
            'ejemplo-caido.test/*' => Http::response([], 500),
            'geo-caido2.test/*' => Http::response([], 500),
        ]);

        $this->get('/catalogo')
            ->assertStatus(200)
            ->assertSee('Servicio externo de TRM no disponible')
            ->assertSee('No pudimos cargar la lista automática de departamentos');
    }
}
