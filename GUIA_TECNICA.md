# Guía Técnica — Joselyn Lesan (Tienda de Zapatillas)

> Documentación para desarrolladores. Si llegas nuevo al proyecto, **lee esto primero**.
> Manual de usuario/cliente: `Documentacion_Joselyn_Lesan.docx`.

---

## 1. Stack

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 8.5 · **Laravel 13** |
| Frontend | **Inertia.js v2 + Vue 3** (SPA sin API REST manual) · Tailwind CSS 3 |
| Auth/scaffolding | **Laravel Breeze** (stack Vue) |
| Rutas en JS | **Ziggy** (`route()` disponible en Vue) |
| BD | MySQL / MariaDB (XAMPP) — base `tienda_calzado` |
| Build | Vite 8 |
| Tests | PHPUnit (`tests/Feature/TiendaTest.php`) |

No hay API REST: el backend responde con `Inertia::render('Pagina', [props])` y Vue las recibe como `props`.

---

## 2. Cómo levantarlo

```bash
# 1. MySQL (XAMPP) encendido. Crear BD tienda_calzado si no existe.
# 2. Dependencias (solo la primera vez)
composer install
npm install
# 3. .env -> copiar de .env.example, configurar DB y APP_KEY
php artisan key:generate
# 4. Migraciones + datos de ejemplo
php artisan migrate --seed
php artisan storage:link            # para servir imágenes subidas
# 5. Compilar front y servir
npm run build                       # o: npm run dev (HMR en desarrollo)
php artisan serve --port=8090
```

URL: http://localhost:8090 · Admin: http://localhost:8090/admin

**Pedidos de ejemplo** (no van en el seed normal, para no afectar tests):
```bash
php artisan db:seed --class=DemoPedidosSeeder
```

### Comandos del día a día
```bash
php artisan test                    # correr las 43 pruebas
php artisan route:list              # ver rutas
php artisan migrate:fresh --seed    # ⚠️ BORRA todos los datos y re-siembra
php artisan config:clear            # tras tocar .env / config
```

---

## 3. Estructura del proyecto

```
app/
 ├─ Http/Controllers/
 │   ├─ TiendaController.php      # catálogo, home, detalle, preventas
 │   ├─ CarritoController.php     # carrito (sesión) + reglas VIP al agregar
 │   ├─ CheckoutController.php    # checkout, cupón, pago, crea el pedido
 │   ├─ CuentaController.php      # mis pedidos, cancelar, comprobante, reclamos
 │   ├─ MembresiaController.php   # planes VIP y compra de membresía
 │   ├─ ReclamoController.php     # registro de reclamo (cliente)
 │   └─ Admin/                    # panel: Dashboard, Producto, Categoria,
 │                                #        Pedido, Reclamo, Cupon, Reporte, Cliente
 ├─ Http/Requests/               # FormRequests (validación): Checkout, StoreProducto, etc.
 ├─ Http/Middleware/
 │   ├─ EnsureIsAdmin.php         # alias 'admin'  -> es_admin
 │   ├─ EnsureRol.php             # alias 'rol:...' -> roles internos
 │   └─ HandleInertiaRequests.php # props compartidos (auth, flash, carrito, culqi)
 ├─ Models/                       # Categoria, Producto, ProductoTalla, ProductoImagen,
 │                                # Pedido, PedidoItem, Reclamo, Cupon, User
 ├─ Services/                     # CulqiService, PayPalService, MercadoPagoService
 ├─ Support/Carrito.php           # helper del carrito en sesión
 └─ Mail/PedidoConfirmado.php     # correo de confirmación

resources/js/
 ├─ app.js                        # bootstrap de Inertia + Vue + Ziggy
 ├─ helpers.js                    # money(), imagenUrl(), labels de estados, seguimiento, couriers
 ├─ Components/                   # ProductoCard, SeguimientoPedido
 └─ Pages/
     ├─ TiendaLayout.vue          # layout público (header, footer)
     ├─ AdminLayout.vue           # layout del panel (sidebar por rol)
     ├─ Tienda/                   # Home, Catalogo, Producto, Carrito, Checkout, Confirmacion, Preventas
     ├─ Cuenta/                   # Pedidos, Reclamos, Membresias
     └─ Admin/                    # Dashboard + carpetas por módulo

database/
 ├─ migrations/                   # esquema
 └─ seeders/                      # CatalogoSeeder, UsuariosSeeder, CuponSeeder, DemoPedidosSeeder

lang/es/validation.php            # traducciones de validación al español
routes/web.php                    # todas las rutas (+ routes/auth.php de Breeze)
```

---

## 4. Modelos y relaciones

```
Categoria 1───* Producto 1───* ProductoTalla   (talla + stock)
                       1───* ProductoImagen
User (cliente) 1───* Pedido 1───* PedidoItem
User           1───* Reclamo *───1 Pedido
Cupon (se referencia por código en Pedido.cupon_codigo)
```

Notas de modelos clave:
- **User**: usa atributos PHP `#[Fillable([...])]` (estilo Laravel 13). Campos extra: `telefono`, `es_admin`, `rol`, `vip_level`. Helpers: `esVip()`, `tieneRol([...])`.
- **Producto**: `getRouteKeyName() => 'slug'` (⚠️ ver Gotchas). `appends`: `precio_final`, `stock_total`. Scope `accesiblePara($user)` filtra por `vip_nivel_requerido`. Método `accesiblePor($user)`.
- **Pedido**: `getRouteKeyName() => 'numero'`. Helpers `puedeCancelarse()`, `requiereComprobante()`.
- **Reclamo**: `getRouteKeyName() => 'numero'`.
- **Cupon**: tabla `cupones` (`$table` explícito). Métodos `esValido($subtotal)`, `calcularDescuento($subtotal)`.

---

## 5. Rutas (mapa rápido)

**Público:** `/` (home), `/productos` (catálogo), `/producto/{slug}`, `/carrito`, `/checkout`, `/membresias-vip`, `/preventas-vip`.
**Cliente (auth):** `/mi-cuenta/pedidos`, `/mi-cuenta/reclamos`, cancelar, comprobante, `reclamos.store`, `membresias.comprar`.
**Admin** (`/admin`, middleware `auth` + `admin`, y `rol:` por sección):
- `rol:inventario` → productos, categorías
- `rol:ventas` → pedidos (estado, confirmar-pago), clientes (vip), cupones, reportes (+exportar)
- `rol:atencion` → reclamos
- `admin` (rol === 'admin') pasa por todas

Auth (login/registro/perfil/recuperar contraseña): de Breeze, en `routes/auth.php`.

---

## 6. Configuración (.env)

```ini
APP_NAME="Joselyn Lesan"
DB_DATABASE=tienda_calzado            # root sin contraseña en XAMPP por defecto

# ---- PAGOS ----
PAYMENTS_FAKE=true                    # true = simula pagos (sin llaves reales). false = cobra de verdad
ENVIO_COSTO=10.00
CULQI_PUBLIC_KEY=pk_test_xxx          # tarjeta (https://culqi.com)
CULQI_SECRET_KEY=sk_test_xxx
PAYPAL_CLIENT_ID=                     # PayPal (https://developer.paypal.com)
PAYPAL_SECRET=
MERCADOPAGO_ACCESS_TOKEN=             # Mercado Pago

# ---- Datos de pago manual (los muestra al cliente) ----
PAGO_YAPE_NUMERO="999 888 777"
PAGO_PLIN_NUMERO="999 888 777"
PAGO_BANCO_BCP="BCP · Cta: ..."
PAGO_BANCO_BBVA="BBVA · Cta: ..."
```

Para **activar cobros reales**: pon las llaves de la pasarela y `PAYMENTS_FAKE=false`.

---

## 7. Flujos clave (cómo funciona por dentro)

### Carrito
Vive en **sesión** (`App\Support\Carrito`), no en BD. Clave de cada ítem: `"productoId-talla"`. El contador se comparte a todo el front en `HandleInertiaRequests::share()` → `$page.props.carrito.cantidad`.

### Checkout (`CheckoutController::store`)
1. Valida con `CheckoutRequest` (incluye `tipo_entrega`, `metodo_pago`, cupón).
2. Calcula subtotal − descuento(cupón) + envío (0 si recojo).
3. Según `metodo_pago`:
   - `tarjeta`/`paypal`/`mercadopago` → cobra vía Service (en modo fake se aprueba solo) → estado `pagado`.
   - `yape`/`plin`/`transferencia`/`contraentrega` → estado `pendiente_pago`.
4. `crearPedido()` en `DB::transaction`: crea pedido + ítems y **descuenta stock** (`lockForUpdate`).
5. Envía correo `PedidoConfirmado` (MAIL_MAILER=log por defecto).

### Pagos manuales + comprobante
Yape/Plin/transferencia → pedido `pendiente_pago`. El cliente sube su voucher (`cuenta.pedidos.comprobante`) y el admin lo confirma (`admin.pedidos.confirmar-pago` → estado `pagado`). El número de pedido se usa como referencia para identificar el pago.

### Seguimiento del pedido
Estados: `pendiente_pago → pagado → preparando → enviado | listo_retiro → entregado` (+ `cancelado`). El componente `SeguimientoPedido.vue` + `helpers.pasosSeguimiento()` dibujan la línea de tiempo. El admin asigna `courier` + `numero_seguimiento` al enviar.

### Sistema VIP
`users.vip_level` (0–3). Productos con `es_preventa`, `es_exclusivo`, `vip_nivel_requerido`. El catálogo y el detalle filtran con `Producto::accesiblePara()/accesiblePor()` (admin = nivel 99, ve todo). Reglas: preventa solo VIP; VIP1 máx 1 par en preventa (`CarritoController::paresPreventaEnCarrito`); exclusivos según nivel.

### Roles internos
`users.rol` + middleware `rol:ventas|atencion|inventario`. `User::tieneRol([...])` deja pasar si `rol === 'admin'` o está en la lista. El sidebar (`AdminLayout.vue`) oculta lo que el rol no puede ver.

---

## 8. ⚠️ Gotchas (cosas no obvias que te harán tropezar)

1. **Producto se enruta por `slug`, no por `id`** (`getRouteKeyName`). En el admin, los botones editar/eliminar/actualizar deben pasar `producto.slug`, no `.id` (si no → **404**). Igual `Pedido` y `Reclamo` se enrutan por `numero`.
2. **Laravel convierte `''` (string vacío) en `null`** (middleware `ConvertEmptyStringsToNull`). Por eso campos opcionales que el form siempre envía (ej. `culqi_token`, `paypal_order_id`) llevan `nullable` en el Request; si no, fallan la regla `string`.
3. **`migrate:fresh` BORRA todos los datos** (incluidos pedidos de prueba). En este proyecto, varios cambios de esquema se hicieron editando la migración original `create_pedidos_table` (porque en dev se usa `migrate:fresh`). Para no perder datos, usa **migraciones aditivas** nuevas.
4. **Imágenes**: las subidas van a `storage/app/public/...` y se sirven vía `php artisan storage:link` → URL `/storage/...`. El helper `imagenUrl()` arma esa URL.
5. **Locale `es`**: `APP_LOCALE=es` sin archivos de idioma muestra claves crudas (`validation.string`). Por eso existe `lang/es/validation.php`. Si agregas reglas nuevas, revisa que tengan traducción.
6. **Tailwind es v3** (lo trajo Breeze). El paquete `@tailwindcss/vite` v4 está en `devDependencies` pero **no se usa**. El alias `@` → `resources/js` está en `vite.config.js`.
7. **Inertia + archivos (upload)**: para editar con archivo se usa `form.transform(d => ({...d, _method:'put'})).post(...)` (no `form.put`, porque PUT no envía multipart).

---

## 9. Pruebas

`tests/Feature/TiendaTest.php` cubre los flujos críticos (43 tests). Corren sobre **SQLite en memoria** (`RefreshDatabase` + `$this->seed()`), no tocan la BD real.

```bash
php artisan test                          # todo
php artisan test --filter=TiendaTest      # solo la tienda
```

Cubre: home/catálogo, compra completa + descuento de stock, pagos manuales, recojo, cupón, cancelar (restituye stock), VIP (exclusivo oculto, preventas, comprar membresía), reclamo, comprobante + confirmar pago, seguimiento/courier, y control de acceso por rol.

> Nota: al cambiar reglas de validación o rutas, corre los tests. Algunos verifican invariantes de datos sembrados (ej. `SKU-00001` tiene talla 38).

---

## 10. Pendientes / extensiones futuras

- Pasarela de pago **real** (poner llaves + `PAYMENTS_FAKE=false`; idealmente webhooks para confirmar automático).
- Reseñas/estrellas, lista de favoritos, filtro por talla/marca.
- Notificaciones por WhatsApp del estado del pedido.
- Multi-sede + proveedores + reposición de stock; facturación electrónica (SUNAT).
- Correo SMTP real (hoy `MAIL_MAILER=log`).
