<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Categorías propias de una tienda de zapatillas ----
        $categorias = ['Urbanas', 'Running', 'Casuales', 'Básquet'];
        $catIds = [];
        foreach ($categorias as $nombre) {
            $cat = Categoria::create([
                'nombre' => $nombre,
                'slug' => Str::slug($nombre),
                'activo' => true,
            ]);
            $catIds[$nombre] = $cat->id;
        }

        // ---- Catálogo de zapatillas reales (imágenes de libre uso) ----
        $productos = [
            ['sku' => 'SKU-00001', 'nombre' => "Nike Air Force 1 '07", 'marca' => 'Nike', 'categoria' => 'Urbanas',
             'descripcion' => 'El ícono urbano por excelencia. Cuero premium, amortiguación Air y un estilo limpio que combina con todo.',
             'precio' => 429.90, 'precio_oferta' => 379.90, 'destacado' => true, 'imagen' => 'productos/p01.jpg',
             'tallas' => ['38' => 25, '39' => 30, '40' => 28, '41' => 22, '42' => 15]],

            ['sku' => 'SKU-00002', 'nombre' => 'Adidas Forum Low', 'marca' => 'Adidas', 'categoria' => 'Casuales',
             'descripcion' => 'Estilo retro de básquet con su clásica correa al tobillo. Comodidad y actitud noventera.',
             'precio' => 379.00, 'precio_oferta' => null, 'destacado' => false, 'imagen' => 'productos/p02.jpg',
             'tallas' => ['39' => 20, '40' => 26, '41' => 18, '42' => 12]],

            ['sku' => 'SKU-00003', 'nombre' => 'Nike Air Max 90', 'marca' => 'Nike', 'categoria' => 'Running',
             'descripcion' => 'La unidad Air visible que hizo historia. Soporte y estilo para el día a día.',
             'precio' => 499.00, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p03.jpg',
             'tallas' => ['38' => 14, '39' => 22, '40' => 24, '41' => 20, '42' => 16, '43' => 8]],

            ['sku' => 'SKU-00004', 'nombre' => 'Adidas Ultraboost', 'marca' => 'Adidas', 'categoria' => 'Running',
             'descripcion' => 'Máximo retorno de energía con tecnología Boost. La favorita de los corredores.',
             'precio' => 599.00, 'precio_oferta' => 529.00, 'destacado' => true, 'imagen' => 'productos/p04.jpg',
             'tallas' => ['39' => 18, '40' => 20, '41' => 16, '42' => 10]],

            ['sku' => 'SKU-00005', 'nombre' => 'Converse Chuck Taylor All Star', 'marca' => 'Converse', 'categoria' => 'Casuales',
             'descripcion' => 'El clásico atemporal de lona. Versátil, ligero y perfecto para cualquier outfit.',
             'precio' => 249.90, 'precio_oferta' => null, 'destacado' => false, 'imagen' => 'productos/p11.jpg',
             'tallas' => ['36' => 18, '37' => 20, '38' => 24, '39' => 18, '40' => 12]],

            ['sku' => 'SKU-00006', 'nombre' => 'Vans Old Skool', 'marca' => 'Vans', 'categoria' => 'Casuales',
             'descripcion' => 'La icónica raya lateral. Skate, calle y estilo en un solo par.',
             'precio' => 299.00, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p14.jpg',
             'tallas' => ['37' => 16, '38' => 22, '39' => 20, '40' => 18, '41' => 14, '42' => 10]],

            ['sku' => 'SKU-00007', 'nombre' => 'Puma RS-X', 'marca' => 'Puma', 'categoria' => 'Urbanas',
             'descripcion' => 'Diseño chunky y colores audaces. Comodidad y presencia en cada paso.',
             'precio' => 389.00, 'precio_oferta' => 339.00, 'destacado' => false, 'imagen' => 'productos/p05.jpg',
             'tallas' => ['39' => 15, '40' => 18, '41' => 14, '42' => 9]],

            ['sku' => 'SKU-00008', 'nombre' => 'New Balance 550', 'marca' => 'New Balance', 'categoria' => 'Urbanas',
             'descripcion' => 'El regreso del básquet vintage. Líneas limpias y un calce premium.',
             'precio' => 459.00, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p06.jpg',
             'tallas' => ['39' => 16, '40' => 20, '41' => 18, '42' => 12, '43' => 6]],

            // --- Preventa VIP (Nivel 1+) ---
            ['sku' => 'SKU-00009', 'nombre' => 'Nike Dunk Low Retro', 'marca' => 'Nike', 'categoria' => 'Urbanas',
             'descripcion' => 'Acceso anticipado para miembros VIP. Reserva tu par antes del lanzamiento oficial.',
             'precio' => 459.90, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p08.jpg',
             'es_preventa' => true, 'vip_nivel_requerido' => 1,
             'tallas' => ['39' => 12, '40' => 16, '41' => 14, '42' => 8]],

            // --- Exclusivo VIP Nivel 3 ---
            ['sku' => 'SKU-00010', 'nombre' => 'Air Jordan 1 High Retro', 'marca' => 'Jordan', 'categoria' => 'Básquet',
             'descripcion' => 'Edición de colección numerada. Pieza reservada únicamente para clientes VIP Diamante.',
             'precio' => 899.00, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p07.jpg',
             'es_preventa' => true, 'es_exclusivo' => true, 'vip_nivel_requerido' => 3,
             'tallas' => ['40' => 5, '41' => 4, '42' => 3]],

            ['sku' => 'SKU-00011', 'nombre' => 'Nike Air Zoom BB', 'marca' => 'Nike', 'categoria' => 'Básquet',
             'descripcion' => 'Respuesta explosiva en cancha. Tracción y soporte para tu mejor juego.',
             'precio' => 699.00, 'precio_oferta' => null, 'destacado' => false, 'imagen' => 'productos/p09.jpg',
             'tallas' => ['40' => 12, '41' => 14, '42' => 10, '43' => 6]],

            ['sku' => 'SKU-00012', 'nombre' => 'Adidas Superstar', 'marca' => 'Adidas', 'categoria' => 'Casuales',
             'descripcion' => 'La puntera de concha más famosa del mundo. Un básico que nunca pasa de moda.',
             'precio' => 329.90, 'precio_oferta' => 289.90, 'destacado' => true, 'imagen' => 'productos/p13.jpg',
             'tallas' => ['38' => 20, '39' => 24, '40' => 22, '41' => 16, '42' => 10]],

            ['sku' => 'SKU-00013', 'nombre' => 'Puma Suede Classic', 'marca' => 'Puma', 'categoria' => 'Casuales',
             'descripcion' => 'Gamuza suave y silueta legendaria. Comodidad clásica con sello Puma.',
             'precio' => 279.00, 'precio_oferta' => null, 'destacado' => false, 'imagen' => 'productos/p15.jpg',
             'tallas' => ['38' => 14, '39' => 18, '40' => 16, '41' => 10]],

            // --- Preventa VIP (Nivel 2+) ---
            ['sku' => 'SKU-00014', 'nombre' => 'Air Jordan 4 Retro', 'marca' => 'Jordan', 'categoria' => 'Básquet',
             'descripcion' => 'Lanzamiento en preventa para miembros VIP Oro y Diamante. Diseño legendario de colección.',
             'precio' => 799.00, 'precio_oferta' => null, 'destacado' => true, 'imagen' => 'productos/p10.jpg',
             'es_preventa' => true, 'vip_nivel_requerido' => 2,
             'tallas' => ['40' => 8, '41' => 7, '42' => 5]],
        ];

        foreach ($productos as $p) {
            $producto = Producto::create([
                'categoria_id' => $catIds[$p['categoria']],
                'nombre' => $p['nombre'],
                'slug' => Str::slug($p['nombre']),
                'sku' => $p['sku'],
                'descripcion' => $p['descripcion'],
                'marca' => $p['marca'],
                'precio' => $p['precio'],
                'precio_oferta' => $p['precio_oferta'],
                'imagen' => $p['imagen'],
                'destacado' => $p['destacado'],
                'activo' => true,
                'es_preventa' => $p['es_preventa'] ?? false,
                'es_exclusivo' => $p['es_exclusivo'] ?? false,
                'vip_nivel_requerido' => $p['vip_nivel_requerido'] ?? 0,
            ]);

            foreach ($p['tallas'] as $talla => $stock) {
                $producto->tallas()->create(['talla' => (string) $talla, 'stock' => $stock]);
            }
        }
    }
}
