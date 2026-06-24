<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Venta #{{ str_pad($venta->id, 8, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; color: #333; margin: 0; padding: 20px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0056FF; padding-bottom: 20px; margin-bottom: 20px; }
        .logo { font-size: 28px; font-weight: bold; color: #0056FF; text-decoration: none; }
        .invoice-info { text-align: right; }
        .details { margin-bottom: 40px; display: flex; justify-content: space-between; }
        .details div { width: 48%; }
        table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        table th { background: #f8f9fa; border-bottom: 1px solid #ddd; padding: 10px; }
        table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total { text-align: right; margin-top: 30px; }
        .total h3 { color: #0056FF; font-size: 22px; margin: 5px 0; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
        @media print {
            .no-print { display: none; }
            .invoice-box { border: none; box-shadow: none; }
        }
        .btn-print { background: #0056FF; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button class="btn-print" onclick="window.print()">Imprimir Boleta / PDF</button>
        <a href="{{ route('profile') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Volver al Perfil</a>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div class="logo">TRUX-UP</div>
            <div class="invoice-info">
                <h2 style="margin: 0;">BOLETA ELECTRÓNICA</h2>
                <p style="margin: 5px 0;">Nº #{{ str_pad($venta->id, 8, '0', STR_PAD_LEFT) }}</p>
                <p style="margin: 0;">Fecha: {{ $venta->fecha_venta->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="details">
            <div>
                <h4 style="border-bottom: 1px solid #eee; padding-bottom: 5px;">EMISOR</h4>
                <strong>TRUX-UP S.A.C.</strong><br>
                RUC: 20600000000<br>
                Av. Tecnológica 456, Lima<br>
                contacto@truxup.com
            </div>
            <div>
                <h4 style="border-bottom: 1px solid #eee; padding-bottom: 5px;">CLIENTE</h4>
                <strong>{{ $venta->user->name }}</strong><br>
                DNI: {{ $venta->user->dni ?? '—' }}<br>
                Email: {{ $venta->user->email }}<br>
                Envío: {{ $venta->direccion->direccion ?? 'Recojo en tienda' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th style="text-align: center;">Cant.</th>
                    <th style="text-align: right;">P. Unitario</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalleVenta as $item)
                <tr>
                    <td>{{ $item->producto->nombre ?? 'Producto no disponible' }}</td>
                    <td style="text-align: center;">{{ $item->cantidad }}</td>
                    <td style="text-align: right;">S/. {{ number_format($item->precio_unitario, 2) }}</td>
                    <td style="text-align: right;">S/. {{ number_format($item->precio_unitario * $item->cantidad, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <p style="margin-bottom: 5px;">Subtotal: S/. {{ number_format($venta->total, 2) }}</p>
            <p style="margin-bottom: 5px;">Envío: S/. {{ number_format($venta->costo_envio, 2) }}</p>
            <h3>TOTAL: S/. {{ number_format($venta->total + $venta->costo_envio, 2) }}</h3>
            <p style="font-size: 12px; color: #666; font-style: italic;">Representación impresa de la boleta de venta electrónica.</p>
        </div>

        <div class="footer">
            ¡Gracias por su compra en Trux-up!<br>
            Cualquier consulta sobre su pedido puede realizarla a través de nuestro centro de atención al cliente.
        </div>
    </div>
</body>
</html>
