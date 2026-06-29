<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <div style="max-width:560px;margin:0 auto;padding:24px;">
    <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed);border-radius:16px 16px 0 0;padding:28px;text-align:center;color:#fff;">
      <p style="margin:0;font-size:22px;font-weight:800;">👟 Joselyn Lesan</p>
      <p style="margin:6px 0 0;font-size:14px;opacity:.9;">¡Gracias por tu compra!</p>
    </div>
    <div style="background:#fff;border-radius:0 0 16px 16px;padding:28px;">
      <p style="font-size:16px;">Hola <strong>{{ $pedido->nombre_cliente }}</strong>,</p>
      <p style="color:#4b5563;">Hemos recibido tu pedido <strong>{{ $pedido->numero }}</strong>.
        @if($pedido->estado === 'pagado') Tu pago fue confirmado y lo estamos preparando. @else Está pendiente de pago; completa el pago para procesarlo. @endif
      </p>

      <table style="width:100%;border-collapse:collapse;margin:18px 0;">
        <thead>
          <tr style="text-align:left;color:#9ca3af;font-size:12px;text-transform:uppercase;">
            <th style="padding:8px 0;">Producto</th><th>Talla</th><th>Cant.</th><th style="text-align:right;">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pedido->items as $item)
          <tr style="border-top:1px solid #f3f4f6;font-size:14px;">
            <td style="padding:8px 0;">{{ $item->nombre_producto }}</td>
            <td>{{ $item->talla }}</td>
            <td>{{ $item->cantidad }}</td>
            <td style="text-align:right;">S/ {{ number_format($item->subtotal, 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div style="border-top:1px solid #e5e7eb;padding-top:12px;font-size:14px;">
        <p style="margin:4px 0;display:flex;justify-content:space-between;">Subtotal <span style="float:right;">S/ {{ number_format($pedido->subtotal, 2) }}</span></p>
        @if($pedido->descuento > 0)<p style="margin:4px 0;color:#16a34a;">Descuento ({{ $pedido->cupon_codigo }}) <span style="float:right;">- S/ {{ number_format($pedido->descuento, 2) }}</span></p>@endif
        <p style="margin:4px 0;">Envío <span style="float:right;">S/ {{ number_format($pedido->envio, 2) }}</span></p>
        <p style="margin:8px 0 0;font-size:16px;font-weight:800;color:#4f46e5;">Total <span style="float:right;">S/ {{ number_format($pedido->total, 2) }}</span></p>
      </div>

      <p style="margin-top:18px;color:#4b5563;font-size:14px;">
        {{ $pedido->tipo_entrega === 'recojo' ? '🏬 Recojo en tienda (Trujillo)' : '🚚 Envío a: '.$pedido->direccion_envio.', '.$pedido->ciudad }}
      </p>

      <p style="margin-top:24px;color:#9ca3af;font-size:12px;text-align:center;">Joselyn Lesan · Calzado premium · Trujillo, Perú</p>
    </div>
  </div>
</body>
</html>
