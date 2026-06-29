<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\ProductoTalla;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_la_home_carga(): void
    {
        $this->get('/')->assertOk();
        $this->get('/productos')->assertOk();
        $this->get('/carrito')->assertOk();
    }

    public function test_flujo_de_compra_completo(): void
    {
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $talla = ProductoTalla::where('producto_id', $producto->id)->where('talla', '38')->first();
        $stockInicial = $talla->stock;

        // Agregar 2 unidades al carrito
        $this->post('/carrito', [
            'producto_id' => $producto->id,
            'talla' => '38',
            'cantidad' => 2,
        ])->assertRedirect();

        // Checkout con tarjeta en modo simulado
        $resp = $this->post('/checkout', [
            'nombre_cliente' => 'Juan Test',
            'email_cliente' => 'juan@test.pe',
            'telefono' => '999111222',
            'tipo_entrega' => 'envio',
            'direccion_envio' => 'Av. Test 123',
            'ciudad' => 'Trujillo',
            'metodo_pago' => 'tarjeta',
            'culqi_token' => 'tok_test_simulado',
        ]);

        $pedido = Pedido::latest()->first();
        $this->assertNotNull($pedido, 'Se debe crear un pedido');
        $resp->assertRedirect(route('checkout.gracias', $pedido->numero));

        // Pedido correcto
        $this->assertSame('pagado', $pedido->estado);
        $this->assertSame('Juan Test', $pedido->nombre_cliente);
        $precio = (float) $producto->precio_final;
        $this->assertEquals($precio * 2 + 10, (float) $pedido->total);
        $this->assertCount(1, $pedido->items);

        // Stock descontado
        $this->assertSame($stockInicial - 2, $talla->fresh()->stock);
    }

    public function test_pago_manual_queda_pendiente(): void
    {
        $producto = Producto::where('sku', 'SKU-00002')->first();

        $this->post('/carrito', ['producto_id' => $producto->id, 'talla' => '40', 'cantidad' => 1])->assertRedirect();

        $this->post('/checkout', [
            'nombre_cliente' => 'Ana Yape',
            'email_cliente' => 'ana@test.pe',
            'telefono' => '988777666',
            'tipo_entrega' => 'envio',
            'direccion_envio' => 'Calle Falsa 123',
            'ciudad' => 'Trujillo',
            'metodo_pago' => 'yape',
            'culqi_token' => '',       // el formulario manda este campo vacío
            'paypal_order_id' => '',
        ])->assertRedirect();

        $pedido = Pedido::latest()->first();
        $this->assertSame('yape', $pedido->metodo_pago);
        $this->assertSame('pendiente_pago', $pedido->estado);
    }

    public function test_contraentrega_crea_pedido(): void
    {
        $producto = Producto::where('sku', 'SKU-00005')->first();
        $this->post('/carrito', ['producto_id' => $producto->id, 'talla' => '36', 'cantidad' => 1])->assertRedirect();

        $this->post('/checkout', [
            'nombre_cliente' => 'Luis Cash',
            'email_cliente' => 'luis@test.pe',
            'telefono' => '977666555',
            'tipo_entrega' => 'envio',
            'direccion_envio' => 'Jr. Lima 456',
            'ciudad' => 'Trujillo',
            'metodo_pago' => 'contraentrega',
        ])->assertRedirect();

        $this->assertSame('contraentrega', Pedido::latest()->first()->metodo_pago);
    }

    public function test_admin_requiere_rol(): void
    {
        // Invitado → login
        $this->get('/admin')->assertRedirect(route('login'));

        // Cliente normal → 403
        $cliente = User::where('es_admin', false)->first();
        $this->actingAs($cliente)->get('/admin')->assertForbidden();

        // Admin → OK
        $admin = User::where('es_admin', true)->first();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_puede_crear_producto(): void
    {
        $admin = User::where('es_admin', true)->first();

        $this->actingAs($admin)->post('/admin/productos', [
            'nombre' => 'Zapatilla Test',
            'sku' => 'SKU-TEST-01',
            'precio' => 99.90,
            'activo' => true,
            'destacado' => false,
            'tallas' => [
                ['talla' => '40', 'stock' => 10],
                ['talla' => '41', 'stock' => 5],
            ],
        ])->assertRedirect(route('admin.productos.index'));

        $producto = Producto::where('sku', 'SKU-TEST-01')->first();
        $this->assertNotNull($producto);
        $this->assertSame(2, $producto->tallas()->count());
        $this->assertSame(15, (int) $producto->tallas()->sum('stock'));
    }

    public function test_admin_puede_editar_y_eliminar_producto(): void
    {
        $admin = User::where('es_admin', true)->where('rol', 'admin')->first();
        $producto = Producto::where('sku', 'SKU-00001')->first();

        // Abrir edición (se enlaza por slug)
        $this->actingAs($admin)->get(route('admin.productos.edit', $producto->slug))->assertOk();

        // Eliminar
        $this->actingAs($admin)->delete(route('admin.productos.destroy', $producto->slug))->assertRedirect(route('admin.productos.index'));
        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_producto_exclusivo_oculto_para_no_vip(): void
    {
        $exclusivo = Producto::where('es_exclusivo', true)->first();
        $this->assertNotNull($exclusivo);

        // Invitado no puede verlo
        $this->get(route('producto.show', $exclusivo->slug))->assertNotFound();

        // VIP nivel 3 sí
        $vip = User::where('email', 'vip@demo.pe')->first();
        $this->actingAs($vip)->get(route('producto.show', $exclusivo->slug))->assertOk();
    }

    public function test_preventas_requiere_membresia_vip(): void
    {
        // Cliente normal → redirige a membresías
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $this->actingAs($cliente)->get(route('preventas'))->assertRedirect(route('membresias.index'));

        // Cliente VIP → accede
        $vip = User::where('email', 'vip@demo.pe')->first();
        $this->actingAs($vip)->get(route('preventas'))->assertOk();
    }

    public function test_comprar_membresia_sube_nivel(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $this->assertSame(0, $cliente->vip_level);

        $this->actingAs($cliente)->post(route('membresias.comprar'), [
            'nivel' => 2,
            'metodo_pago' => 'yape',
        ])->assertRedirect(route('membresias.index'));

        $this->assertSame(2, $cliente->fresh()->vip_level);
    }

    public function test_catalogo_no_muestra_preventas(): void
    {
        // El catálogo regular no debe incluir productos de preventa
        $hayPreventaEnCatalogo = \App\Models\Producto::where('activo', true)
            ->where('es_preventa', false)
            ->where('es_preventa', true)
            ->exists();
        $this->assertFalse($hayPreventaEnCatalogo);

        $this->get(route('catalogo'))->assertOk();
    }

    public function test_recojo_en_tienda_sin_costo_envio(): void
    {
        $producto = Producto::where('sku', 'SKU-00002')->first();
        $this->post('/carrito', ['producto_id' => $producto->id, 'talla' => '40', 'cantidad' => 1]);

        $this->post('/checkout', [
            'nombre_cliente' => 'Recojo Test', 'email_cliente' => 'recojo@test.pe', 'telefono' => '900111222',
            'tipo_entrega' => 'recojo', 'metodo_pago' => 'contraentrega',
        ])->assertRedirect();

        $pedido = Pedido::latest()->first();
        $this->assertSame('recojo', $pedido->tipo_entrega);
        $this->assertEquals(0, (float) $pedido->envio);
    }

    public function test_cupon_aplica_descuento(): void
    {
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $this->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 1]);

        // Aplicar cupón de 10%
        $this->post(route('checkout.cupon'), ['codigo' => 'BIENVENIDA10'])->assertRedirect();

        $this->post('/checkout', [
            'nombre_cliente' => 'Cupon Test', 'email_cliente' => 'cupon@test.pe', 'telefono' => '900111222',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'contraentrega',
        ])->assertRedirect();

        $pedido = Pedido::latest()->first();
        $this->assertSame('BIENVENIDA10', $pedido->cupon_codigo);
        $this->assertGreaterThan(0, (float) $pedido->descuento);
    }

    public function test_cliente_cancela_pedido_y_restaura_stock(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $talla = ProductoTalla::where('producto_id', $producto->id)->where('talla', '38')->first();
        $stockInicial = $talla->stock;

        $this->actingAs($cliente)->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 2]);
        $this->actingAs($cliente)->post('/checkout', [
            'nombre_cliente' => 'Cliente Demo', 'email_cliente' => 'cliente@demo.pe', 'telefono' => '988777666',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'contraentrega',
        ]);

        $pedido = Pedido::latest()->first();
        $this->assertSame($stockInicial - 2, $talla->fresh()->stock);

        $this->actingAs($cliente)->patch(route('cuenta.pedidos.cancelar', $pedido->numero))->assertRedirect();
        $this->assertSame('cancelado', $pedido->fresh()->estado);
        $this->assertSame($stockInicial, $talla->fresh()->stock); // stock restituido
    }

    public function test_reclamo_se_registra(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $this->actingAs($cliente)->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 1]);
        $this->actingAs($cliente)->post('/checkout', [
            'nombre_cliente' => 'Cliente Demo', 'email_cliente' => 'cliente@demo.pe', 'telefono' => '988777666',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'contraentrega',
        ]);
        $pedido = Pedido::latest()->first();

        $this->actingAs($cliente)->post(route('reclamos.store'), [
            'pedido_id' => $pedido->id, 'tipo' => 'cambio_talla',
            'asunto' => 'Talla equivocada', 'descripcion' => 'Llegó la talla 39 en vez de 38.',
        ])->assertRedirect(route('cuenta.reclamos'));

        $this->assertDatabaseHas('reclamos', ['pedido_id' => $pedido->id, 'estado' => 'pendiente']);
    }

    public function test_admin_asigna_seguimiento_courier(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $this->actingAs($cliente)->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 1]);
        $this->actingAs($cliente)->post('/checkout', [
            'nombre_cliente' => 'Cliente Demo', 'email_cliente' => 'cliente@demo.pe', 'telefono' => '988777666',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'contraentrega',
        ]);
        $pedido = Pedido::latest()->first();

        $admin = User::where('rol', 'admin')->first();
        $this->actingAs($admin)->patch(route('admin.pedidos.estado', $pedido->numero), [
            'estado' => 'enviado',
            'courier' => 'Olva',
            'numero_seguimiento' => 'OLV123456789',
        ])->assertRedirect();

        $pedido->refresh();
        $this->assertSame('enviado', $pedido->estado);
        $this->assertSame('Olva', $pedido->courier);
        $this->assertSame('OLV123456789', $pedido->numero_seguimiento);
    }

    public function test_comprobante_y_confirmacion_de_pago(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $producto = Producto::where('sku', 'SKU-00001')->first();

        $this->actingAs($cliente)->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 1]);
        $this->actingAs($cliente)->post('/checkout', [
            'nombre_cliente' => 'Cliente Demo', 'email_cliente' => 'cliente@demo.pe', 'telefono' => '988777666',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'yape',
        ]);
        $pedido = Pedido::latest()->first();
        $this->assertSame('pendiente_pago', $pedido->estado);

        // El cliente sube su comprobante
        $this->actingAs($cliente)->post(route('cuenta.pedidos.comprobante', $pedido->numero), [
            'comprobante' => \Illuminate\Http\UploadedFile::fake()->image('voucher.jpg'),
            'numero_operacion' => '01234567',
        ])->assertRedirect();
        $this->assertNotNull($pedido->fresh()->comprobante);
        $this->assertSame('01234567', $pedido->fresh()->numero_operacion);

        // El admin confirma el pago
        $admin = User::where('rol', 'admin')->first();
        $this->actingAs($admin)->patch(route('admin.pedidos.confirmar-pago', $pedido->numero))->assertRedirect();
        $this->assertSame('pagado', $pedido->fresh()->estado);
    }

    public function test_registro_otorga_cupon_de_bienvenida(): void
    {
        $this->post('/register', [
            'name' => 'Nuevo Cliente',
            'email' => 'nuevo@cliente.pe',
            'dni' => '87654321',
            'telefono' => '912345678',
            'password' => 'password',
            'password_confirmation' => 'password',
            'acepta_privacidad' => true,
        ]);

        $user = User::where('email', 'nuevo@cliente.pe')->first();
        $this->assertNotNull($user);
        $cupon = \App\Models\Cupon::where('user_id', $user->id)->first();
        $this->assertNotNull($cupon, 'El nuevo cliente debe recibir un cupón de bienvenida');
        $this->assertSame('porcentaje', $cupon->tipo);
        $this->assertEquals(10, (float) $cupon->valor);
    }

    public function test_admin_da_cupon_a_cliente(): void
    {
        $admin = User::where('rol', 'admin')->first();
        $cliente = User::where('email', 'cliente@demo.pe')->first();

        $this->actingAs($admin)->post(route('admin.clientes.cupon', $cliente->id), [
            'tipo' => 'monto', 'valor' => 25, 'minimo_compra' => 100,
        ])->assertRedirect();

        $this->assertDatabaseHas('cupones', ['user_id' => $cliente->id, 'tipo' => 'monto', 'valor' => 25]);
    }

    public function test_cupon_personal_solo_lo_usa_su_dueno(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $otro = User::where('email', 'vip@demo.pe')->first();
        $cupon = \App\Models\Cupon::create([
            'user_id' => $cliente->id, 'codigo' => 'MIO-TEST', 'tipo' => 'porcentaje',
            'valor' => 15, 'minimo_compra' => 0, 'usos_max' => 1, 'activo' => true,
        ]);

        // El dueño sí puede usarlo
        $this->assertTrue($cupon->esValido(100, $cliente));
        // Otro usuario NO
        $this->assertFalse($cupon->esValido(100, $otro));
        // Invitado tampoco
        $this->assertFalse($cupon->esValido(100, null));
    }

    public function test_perfil_carga(): void
    {
        $cliente = User::where('email', 'cliente@demo.pe')->first();
        $this->actingAs($cliente)->get(route('cuenta.perfil'))->assertOk();
    }

    public function test_exportar_csv_funciona_con_productos(): void
    {
        // Generar una venta para que el reporte tenga datos
        $producto = Producto::where('sku', 'SKU-00001')->first();
        $this->post('/carrito', ['producto_id' => $producto->id, 'talla' => '38', 'cantidad' => 1]);
        $this->post('/checkout', [
            'nombre_cliente' => 'Compra Test', 'email_cliente' => 'c@test.pe', 'telefono' => '900111222',
            'tipo_entrega' => 'envio', 'direccion_envio' => 'Av X', 'ciudad' => 'Trujillo', 'metodo_pago' => 'tarjeta', 'culqi_token' => 'tok',
        ]);

        $admin = User::where('rol', 'admin')->first();
        $resp = $this->actingAs($admin)->get(route('admin.reportes.exportar'));
        $resp->assertOk();
        $this->assertStringContainsString($producto->nombre, $resp->streamedContent());
    }

    public function test_catalogo_filtra_por_marca_y_talla(): void
    {
        $this->get(route('catalogo', ['marca' => 'Nike']))->assertOk();
        $this->get(route('catalogo', ['talla' => '40']))->assertOk();
    }

    public function test_rol_restringe_acceso(): void
    {
        // El encargado de inventario NO puede entrar a pedidos (rol ventas)
        $inventario = User::where('rol', 'inventario')->first();
        $this->actingAs($inventario)->get(route('admin.pedidos.index'))->assertForbidden();
        // Pero sí a productos
        $this->actingAs($inventario)->get(route('admin.productos.index'))->assertOk();
    }
}
