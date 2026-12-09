<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Distribuidora Andina</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f3f4f6; color: #1f2937; margin: 0; padding: 2rem; }
        .container { max-width: 960px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
        h1 { margin: 0; font-size: 1.75rem; color: #111827; }
        .subtitle { color: #6b7280; margin-top: 0.25rem; font-size: 0.95rem; }
        .card { background: #ffffff; border-radius: 0.75rem; padding: 1.25rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .trm-ok { border-left: 5px solid #10b981; background: #ecfdf5; color: #065f46; }
        .trm-error { border-left: 5px solid #ef4444; background: #fef2f2; color: #991b1b; }
        .trm-title { font-weight: 700; font-size: 1rem; margin-bottom: 0.25rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.85rem 1rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-size: 0.85rem; text-transform: uppercase; color: #4b5563; letter-spacing: 0.03em; }
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 600; background: #dbeafe; color: #1e40af; }
        .muted { color: #9ca3af; font-style: italic; }
        .footer { text-align: center; color: #6b7280; font-size: 0.85rem; margin-top: 1.5rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Distribuidora Andina</h1>
            <div class="subtitle">Catálogo de productos de aseo y cafetería (Precios en COP y USD)</div>
        </div>
    </div>

    @if($trm)
        <div class="card trm-ok">
            <div class="trm-title">Tasa Representativa del Mercado (TRM) del día</div>
            <div>
                1 USD = <strong>${{ number_format($trm['valor'], 2, ',', '.') }} COP</strong>
                @if(!empty($trm['vigencia']))
                    · Vigencia: {{ $trm['vigencia'] }}
                @endif
                · Fuente: Datos Abiertos de Colombia (datos.gov.co)
            </div>
        </div>
    @else
        <div class="card trm-error">
            <div class="trm-title">Servicio externo de TRM no disponible</div>
            <div>No pudimos consultar la tasa del dólar en este momento. Puedes seguir viendo los precios en pesos colombianos (COP) e intentar más tarde.</div>
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Stock</th>
                    <th>Precio (COP)</th>
                    <th>Precio estimado (USD)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td><span class="badge">{{ $producto->sku }}</span></td>
                        <td><strong>{{ $producto->nombre }}</strong></td>
                        <td>{{ $producto->stock }} uds</td>
                        <td>${{ number_format($producto->precio_cop, 0, ',', '.') }}</td>
                        <td>
                            @if($trm && $trm['valor'] > 0)
                                ${{ number_format($producto->precio_cop / $trm['valor'], 2, '.', ',') }} USD
                            @else
                                <span class="muted">No disponible</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay productos activos en el catálogo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Taller Laravel ADSO · Ficha 3478023 · Johan Smith Muñoz Castiblanco
    </div>
</div>
</body>
</html>
