<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo y Pedidos - Distribuidora Andina</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f3f4f6; color: #1f2937; margin: 0; padding: 2rem; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
        h1 { margin: 0; font-size: 1.75rem; color: #111827; }
        h2 { margin-top: 0; font-size: 1.2rem; color: #111827; }
        .subtitle { color: #6b7280; margin-top: 0.25rem; font-size: 0.95rem; }
        .card { background: #ffffff; border-radius: 0.75rem; padding: 1.25rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .trm-ok { border-left: 5px solid #10b981; background: #ecfdf5; color: #065f46; }
        .trm-error { border-left: 5px solid #ef4444; background: #fef2f2; color: #991b1b; }
        .alert-success { border-left: 5px solid #2563eb; background: #eff6ff; color: #1e40af; }
        .trm-title { font-weight: 700; font-size: 1rem; margin-bottom: 0.25rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.75rem 0.9rem; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-size: 0.82rem; text-transform: uppercase; color: #4b5563; letter-spacing: 0.03em; }
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.78rem; font-weight: 600; background: #dbeafe; color: #1e40af; }
        .badge-estado { background: #fef3c7; color: #92400e; }
        .muted { color: #9ca3af; font-style: italic; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.85rem; }
        label { display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.3rem; }
        input[type="text"], input[type="number"], select { width: 100%; box-sizing: border-box; padding: 0.5rem 0.65rem; border: 1px solid #d1d5db; border-radius: 0.45rem; font-size: 0.92rem; }
        input[type="number"].qty { width: 80px; text-align: center; }
        .btn { display: inline-block; padding: 0.65rem 1.2rem; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 0.95rem; }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #10b981; color: #ffffff; }
        .btn-secondary:hover { background: #059669; }
        details summary { cursor: pointer; font-weight: 600; color: #2563eb; margin-bottom: 0.75rem; }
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

    @if(session('exito'))
        <div class="card alert-success">
            <strong>{{ session('exito') }}</strong>
        </div>
    @endif

    @if(session('error_pedido') || $errors->any())
        <div class="card trm-error">
            <strong>{{ session('error_pedido') ?? $errors->first() }}</strong>
        </div>
    @endif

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
        <h2>1. Regístrate como cliente (si eres cliente nuevo)</h2>
        <details>
            <summary>Haz clic aquí para abrir el formulario de registro de cliente</summary>
            <form method="POST" action="{{ route('catalogo.clientes.store') }}">
                @csrf
                <div class="grid-2">
                    <div>
                        <label for="nombre">Nombre o Tienda</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Tienda Don Juan" required>
                    </div>
                    <div>
                        <label for="nit_o_cedula">Cédula o NIT</label>
                        <input type="text" id="nit_o_cedula" name="nit_o_cedula" placeholder="Ej. 1000123456" required>
                    </div>
                    <div>
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" placeholder="Ej. 3001234567" required>
                    </div>
                    <div>
                        <label for="departamento">Departamento</label>
                        <input type="text" id="departamento" name="departamento" placeholder="Ej. Cundinamarca" required>
                    </div>
                    <div>
                        <label for="ciudad">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" placeholder="Ej. Bogotá D.C." required>
                    </div>
                    <div>
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" placeholder="Ej. Calle 10 # 20-30" required>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <button type="submit" class="btn btn-secondary">Registrar Cliente</button>
                </div>
            </form>
        </details>
    </div>

    <div class="card">
        <h2>2. Catálogo y creación de pedido</h2>
        <form method="POST" action="{{ route('catalogo.pedidos.store') }}">
            @csrf
            <div style="margin-bottom: 1rem; max-width: 420px;">
                <label for="cliente_id">Selecciona tu nombre de cliente:</label>
                <select id="cliente_id" name="cliente_id" required>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected(session('cliente_seleccionado') == $cliente->id)>
                            {{ $cliente->nombre }} ({{ $cliente->ciudad }})
                        </option>
                    @endforeach
                </select>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Producto</th>
                        <th>Stock</th>
                        <th>Precio (COP)</th>
                        <th>Precio estimado (USD)</th>
                        <th>Cantidad a pedir</th>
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
                            <td>
                                <input class="qty" type="number" name="cantidades[{{ $producto->id }}]" min="0" max="{{ $producto->stock }}" value="0">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">No hay productos activos en el catálogo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top: 1.25rem; text-align: right;">
                <button type="submit" class="btn btn-primary">Confirmar Pedido</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>3. Últimos pedidos registrados</h2>
        @if($pedidos->isEmpty())
            <p class="muted">Todavía no hay pedidos registrados.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th># Pedido</th>
                        <th>Cliente</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th>Total (COP)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                        <tr>
                            <td><strong>#{{ $pedido->id }}</strong></td>
                            <td>{{ $pedido->cliente?->nombre }}</td>
                            <td>
                                @foreach($pedido->detalles as $det)
                                    {{ $det->cantidad }}x {{ $det->producto?->nombre }}@if(!$loop->last), @endif
                                @endforeach
                            </td>
                            <td>
                                <form method="POST" action="{{ route('catalogo.pedidos.estado', $pedido) }}" style="display:flex; gap:0.4rem; align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="estado" style="width:auto; padding:0.35rem 0.5rem;">
                                        @foreach(\App\Models\Pedido::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($pedido->estado === $estado)>{{ ucfirst($estado) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.7rem; font-size:0.82rem;">Guardar</button>
                                </form>
                            </td>
                            <td><strong>${{ number_format($pedido->total_cop, 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="footer">
        Taller Laravel ADSO · Ficha 3478023 · Johan Smith Muñoz Castiblanco
    </div>
</div>
</body>
</html>
