<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Gestión - Distribuidora Andina</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success: #059669;
            --success-bg: #ecfdf5;
            --warning: #d97706;
            --warning-bg: #fffbeb;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
        }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 1.5rem; line-height: 1.45; }
        .container { max-width: 1120px; margin: 0 auto; }
        .topbar { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem; }
        h1 { margin: 0; font-size: 1.75rem; letter-spacing: -0.02em; }
        h2 { margin: 0 0 0.85rem 0; font-size: 1.15rem; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; }
        .subtitle { color: var(--muted); font-size: 0.92rem; margin-top: 0.2rem; }

        /* KPIs */
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.85rem; margin-bottom: 1.25rem; }
        .kpi { background: var(--card); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1rem 1.15rem; box-shadow: 0 1px 2px rgba(15,23,42,0.04); }
        .kpi-label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 600; }
        .kpi-value { font-size: 1.45rem; font-weight: 700; margin-top: 0.25rem; color: var(--text); }
        .kpi-sub { font-size: 0.78rem; color: var(--muted); margin-top: 0.2rem; overflow-wrap: anywhere; }
        .kpi-warn .kpi-value { color: var(--warning); }

        /* Cards & Alerts */
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 0.75rem; padding: 1.25rem 1.4rem; box-shadow: 0 1px 3px rgba(15,23,42,0.05); margin-bottom: 1.25rem; }
        .alert { border-radius: 0.65rem; padding: 0.95rem 1.2rem; margin-bottom: 1.1rem; border-left: 5px solid; font-size: 0.94rem; }
        .alert-ok { background: var(--success-bg); border-color: var(--success); color: #065f46; }
        .alert-error { background: var(--danger-bg); border-color: var(--danger); color: #991b1b; }
        .alert-info { background: #eff6ff; border-color: var(--primary); color: #1e40af; }
        .alert-warn { background: var(--warning-bg); border-color: var(--warning); color: #92400e; }
        .alert-title { font-weight: 700; margin-bottom: 0.2rem; }

        /* Filters & Forms */
        .filters { display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: flex-end; background: #f8fafc; border: 1px solid var(--border); border-radius: 0.6rem; padding: 0.85rem; margin-bottom: 1rem; }
        .field { display: flex; flex-direction: column; gap: 0.25rem; min-width: 140px; flex: 1; }
        .field-sm { max-width: 150px; flex: 0 1 150px; }
        .field-check { display: flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.2rem; font-size: 0.88rem; color: #334155; cursor: pointer; user-select: none; }
        label { font-size: 0.8rem; font-weight: 600; color: #334155; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 0.48rem 0.65rem; border: 1px solid #cbd5e1; border-radius: 0.45rem;
            font-size: 0.9rem; background: #fff; color: var(--text);
        }
        input:disabled, select:disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
        input[type="number"].qty { width: 76px; text-align: center; font-weight: 600; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.8rem; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; padding: 0.52rem 1rem; border: none; border-radius: 0.45rem; font-weight: 600; font-size: 0.88rem; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover:not(:disabled) { background: var(--primary-hover); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover:not(:disabled) { background: #047857; }
        .btn-ghost { background: #e2e8f0; color: #334155; }
        .btn-ghost:hover { background: #cbd5e1; }
        .btn-xs { padding: 0.3rem 0.6rem; font-size: 0.78rem; }

        /* Tables */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 0.72rem 0.8rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { background: #f8fafc; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.04em; color: #475569; white-space: nowrap; }
        tr.inactivo { background: #f8fafc; color: #94a3b8; }

        /* Badges */
        .badge { display: inline-block; padding: 0.18rem 0.55rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
        .b-sku { background: #dbeafe; color: #1e40af; }
        .b-ok { background: #d1fae5; color: #065f46; }
        .b-warn { background: #fef3c7; color: #92400e; }
        .b-danger { background: #fee2e2; color: #991b1b; }
        .b-muted { background: #e2e8f0; color: #475569; }
        .muted { color: var(--muted); font-style: italic; }

        /* Order summary bar */
        .order-bar {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
            background: #f8fafc; border: 1px solid var(--border); border-radius: 0.6rem; padding: 0.9rem 1.1rem; margin-top: 1rem;
        }
        .order-total { font-size: 1.05rem; font-weight: 700; color: var(--text); }
        .order-sub { font-size: 0.85rem; color: var(--muted); }

        details summary { cursor: pointer; font-weight: 600; color: var(--primary); font-size: 0.92rem; }
        details[open] summary { margin-bottom: 0.85rem; }

        /* Pagination */
        .pagination { display: flex; justify-content: flex-end; gap: 0.4rem; margin-top: 1rem; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 0.35rem 0.7rem; border: 1px solid var(--border); border-radius: 0.4rem; font-size: 0.84rem; text-decoration: none; color: var(--text); background: #fff; }
        .pagination .active { background: var(--primary); color: #fff; border-color: var(--primary); font-weight: 600; }
        .pagination .disabled { color: #94a3b8; background: #f8fafc; }

        .footer { text-align: center; color: var(--muted); font-size: 0.83rem; margin-top: 1.5rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h1>Distribuidora Andina</h1>
            <div class="subtitle">Panel de gestión de inventario, clientes y pedidos · Precios en COP y USD</div>
        </div>
        <div class="subtitle">Ficha ADSO 3478023 · Johan Smith Muñoz Castiblanco</div>
    </div>

    {{-- Mensajes flash --}}
    @if(session('exito'))
        <div class="alert alert-info">
            <strong>{{ session('exito') }}</strong>
        </div>
    @endif

    @if(session('error_negocio') || $errors->any())
        <div class="alert alert-error">
            <strong>{{ session('error_negocio') ?? $errors->first() }}</strong>
        </div>
    @endif

    {{-- Banner TRM (Reto 1: API Externa Datos Abiertos Colombia) --}}
    @if($trm)
        <div class="alert alert-ok">
            <div class="alert-title">Tasa Representativa del Mercado (TRM) del día</div>
            <div>
                1 USD = <strong>${{ number_format($trm['valor'], 2, ',', '.') }} COP</strong>
                @if(!empty($trm['vigencia']))
                    · Vigencia: {{ $trm['vigencia'] }}
                @endif
                · Fuente: Datos Abiertos de Colombia (datos.gov.co) · Caché 10 min
            </div>
        </div>
    @else
        <div class="alert alert-error">
            <div class="alert-title">Servicio externo de TRM no disponible</div>
            <div>No pudimos consultar la tasa del dólar en este momento. Puedes seguir operando normalmente en pesos colombianos (COP) e intentar más tarde.</div>
        </div>
    @endif

    {{-- Resumen KPIs --}}
    <div class="kpi-grid">
        <div class="kpi">
            <div class="kpi-label">Productos activos</div>
            <div class="kpi-value">{{ $kpis['productos_activos'] }}</div>
            <div class="kpi-sub">En catálogo disponible</div>
        </div>
        <div class="kpi {{ $kpis['stock_bajo'] > 0 ? 'kpi-warn' : '' }}">
            <div class="kpi-label">Stock bajo (≤ {{ \App\Models\Producto::UMBRAL_STOCK_BAJO }})</div>
            <div class="kpi-value">{{ $kpis['stock_bajo'] }}</div>
            <div class="kpi-sub">Requieren reposición</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Clientes registrados</div>
            <div class="kpi-value">{{ $kpis['clientes_total'] }}</div>
            <div class="kpi-sub">Tiendas de barrio</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Pedidos pendientes</div>
            <div class="kpi-value">{{ $kpis['pedidos_pendientes'] }}</div>
            <div class="kpi-sub">Por confirmar o despachar</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Ventas efectivas</div>
            <div class="kpi-value">${{ number_format($kpis['ventas_cop'], 0, ',', '.') }}</div>
            <div class="kpi-sub">
                @if($trm && $trm['valor'] > 0)
                    ≈ ${{ number_format($kpis['ventas_cop'] / $trm['valor'], 2, '.', ',') }} USD
                @else
                    Confirmados y despachados
                @endif
            </div>
        </div>
    </div>

    {{-- SECCIÓN 1: REGISTRO DE CLIENTES (HU-02 con API Colombia) --}}
    <div class="card">
        <h2>1. Registro de clientes (Tiendas de barrio)</h2>
        <details {{ $errors->has('nit_o_cedula') || $errors->has('departamento') ? 'open' : '' }}>
            <summary>Registrar un cliente nuevo (con selector de Departamento y Ciudad de Colombia)</summary>
            @if(!$departamentos)
                <div class="alert alert-warn" style="margin-bottom:0.85rem;">
                    No pudimos cargar la lista automática de departamentos desde API Colombia. Puedes digitar departamento y ciudad manualmente.
                </div>
            @endif
            <form method="POST" action="{{ route('catalogo.clientes.store') }}">
                @csrf
                <div class="grid-3">
                    <div class="field">
                        <label for="cli_nombre">Nombre o Tienda</label>
                        <input type="text" id="cli_nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Tienda Don Juan" required>
                    </div>
                    <div class="field">
                        <label for="cli_nit">Cédula o NIT</label>
                        <input type="text" id="cli_nit" name="nit_o_cedula" value="{{ old('nit_o_cedula') }}" placeholder="Ej. 1000123456" required>
                    </div>
                    <div class="field">
                        <label for="cli_tel">Teléfono</label>
                        <input type="text" id="cli_tel" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 3001234567" required>
                    </div>

                    @if($departamentos)
                        <div class="field">
                            <label for="departamento_select">Departamento (API Colombia)</label>
                            <select id="departamento_select" name="departamento" required>
                                <option value="">-- Selecciona un departamento --</option>
                                @foreach($departamentos as $dep)
                                    <option value="{{ $dep['nombre'] }}" data-id="{{ $dep['id'] }}">{{ $dep['nombre'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="ciudad_select">Ciudad / Municipio</label>
                            <select id="ciudad_select" name="ciudad" required disabled>
                                <option value="">-- Primero elige un departamento --</option>
                            </select>
                        </div>
                    @else
                        <div class="field">
                            <label for="cli_dep">Departamento</label>
                            <input type="text" id="cli_dep" name="departamento" value="{{ old('departamento') }}" placeholder="Ej. Cundinamarca" required>
                        </div>
                        <div class="field">
                            <label for="cli_ciu">Ciudad</label>
                            <input type="text" id="cli_ciu" name="ciudad" value="{{ old('ciudad') }}" placeholder="Ej. Bogotá D.C." required>
                        </div>
                    @endif

                    <div class="field">
                        <label for="cli_dir">Dirección</label>
                        <input type="text" id="cli_dir" name="direccion" value="{{ old('direccion') }}" placeholder="Ej. Calle 10 # 20-30" required>
                    </div>
                </div>
                <div style="margin-top: 0.9rem;">
                    <button type="submit" class="btn btn-success">Registrar Cliente</button>
                </div>
            </form>
        </details>
    </div>

    {{-- SECCIÓN 2: CATÁLOGO, FILTROS Y NUEVO PEDIDO --}}
    <div class="card">
        <h2>
            <span>2. Catálogo de productos y creación de pedido</span>
            <span class="subtitle">{{ $productos->count() }} producto(s) mostrado(s)</span>
        </h2>

        {{-- Administración rápida: agregar nuevo producto --}}
        <details style="margin-bottom: 1rem;" {{ $errors->has('sku') ? 'open' : '' }}>
            <summary>+ Agregar nuevo producto al inventario</summary>
            <form method="POST" action="{{ route('catalogo.productos.store') }}">
                @csrf
                <div class="grid-3">
                    <div class="field">
                        <label for="prod_nombre">Nombre del producto</label>
                        <input type="text" id="prod_nombre" name="nombre" placeholder="Ej. Jabón Líquido 1L" required>
                    </div>
                    <div class="field">
                        <label for="prod_sku">SKU (Código único)</label>
                        <input type="text" id="prod_sku" name="sku" placeholder="Ej. ASEO-010" required>
                    </div>
                    <div class="field">
                        <label for="prod_precio">Precio (COP)</label>
                        <input type="number" id="prod_precio" name="precio_cop" min="0" step="100" placeholder="12500" required>
                    </div>
                    <div class="field">
                        <label for="prod_stock">Stock inicial</label>
                        <input type="number" id="prod_stock" name="stock" min="0" value="20" required>
                    </div>
                </div>
                <div style="margin-top: 0.8rem;">
                    <button type="submit" class="btn btn-primary btn-xs">Guardar Producto</button>
                </div>
            </form>
        </details>

        {{-- Filtros lógicos de productos --}}
        <form method="GET" action="{{ route('catalogo.index') }}" class="filters">
            <input type="hidden" name="estado_pedido" value="{{ $filtrosPedidos['estado'] }}">
            <input type="hidden" name="cliente_filtro" value="{{ $filtrosPedidos['cliente_id'] }}">
            <div class="field">
                <label for="f_buscar">Buscar producto o SKU</label>
                <input type="text" id="f_buscar" name="buscar" value="{{ $filtrosProductos['buscar'] }}" placeholder="Ej. Café, ASEO-001...">
            </div>
            <div class="field field-sm">
                <label for="f_pmin">Precio mínimo</label>
                <input type="number" id="f_pmin" name="precio_min" min="0" value="{{ $filtrosProductos['precio_min'] }}" placeholder="0">
            </div>
            <div class="field field-sm">
                <label for="f_pmax">Precio máximo</label>
                <input type="number" id="f_pmax" name="precio_max" min="0" value="{{ $filtrosProductos['precio_max'] }}" placeholder="50000">
            </div>
            <div class="field field-sm">
                <label for="f_orden">Ordenar por</label>
                <select id="f_orden" name="orden">
                    <option value="nombre" @selected($filtrosProductos['orden'] === 'nombre')>Nombre (A-Z)</option>
                    <option value="precio_asc" @selected($filtrosProductos['orden'] === 'precio_asc')>Precio: menor a mayor</option>
                    <option value="precio_desc" @selected($filtrosProductos['orden'] === 'precio_desc')>Precio: mayor a menor</option>
                    <option value="stock_asc" @selected($filtrosProductos['orden'] === 'stock_asc')>Stock: menor a mayor</option>
                    <option value="stock_desc" @selected($filtrosProductos['orden'] === 'stock_desc')>Stock: mayor a menor</option>
                </select>
            </div>
            <label class="field-check">
                <input type="checkbox" name="solo_con_stock" value="1" @checked($filtrosProductos['solo_con_stock'])>
                Solo con stock
            </label>
            <label class="field-check">
                <input type="checkbox" name="mostrar_inactivos" value="1" @checked($filtrosProductos['mostrar_inactivos'])>
                Ver inactivos
            </label>
            <div style="display:flex; gap:0.4rem;">
                <button type="submit" class="btn btn-primary btn-xs">Filtrar</button>
                <a href="{{ route('catalogo.index') }}" class="btn btn-ghost btn-xs">Limpiar</a>
            </div>
        </form>

        {{-- Formularios independientes (fuera del form de pedido) para activar/desactivar productos --}}
        @foreach($productos as $producto)
            <form id="toggle-prod-{{ $producto->id }}" method="POST" action="{{ route('catalogo.productos.toggle', $producto) }}" style="display:none;">
                @csrf
                @method('PATCH')
            </form>
        @endforeach

        {{-- Formulario principal de creación de pedido --}}
        <form id="form-pedido" method="POST" action="{{ route('catalogo.pedidos.store') }}">
            @csrf
            <div style="margin-bottom: 0.9rem; max-width: 440px;">
                <label for="cliente_id">Cliente que realiza el pedido:</label>
                <select id="cliente_id" name="cliente_id" required>
                    @forelse($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected((session('cliente_seleccionado') ?? old('cliente_id')) == $cliente->id)>
                            {{ $cliente->nombre }} — {{ $cliente->ciudad }} ({{ $cliente->nit_o_cedula }})
                        </option>
                    @empty
                        <option value="">Registra primero un cliente arriba</option>
                    @endforelse
                </select>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Precio (COP)</th>
                            <th>Precio (USD)</th>
                            <th>Cantidad a pedir</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                            <tr class="{{ !$producto->activo ? 'inactivo' : '' }}">
                                <td><span class="badge b-sku">{{ $producto->sku }}</span></td>
                                <td><strong>{{ $producto->nombre }}</strong></td>
                                <td>
                                    @if($producto->stock === 0)
                                        <span class="badge b-danger">Sin stock</span>
                                    @elseif($producto->tieneStockBajo())
                                        <span class="badge b-warn">{{ $producto->stock }} uds (Bajo)</span>
                                    @else
                                        <span class="badge b-ok">{{ $producto->stock }} uds</span>
                                    @endif
                                </td>
                                <td>${{ number_format($producto->precio_cop, 0, ',', '.') }}</td>
                                <td>
                                    @if($trm && $trm['valor'] > 0)
                                        ${{ number_format($producto->precio_cop / $trm['valor'], 2, '.', ',') }} USD
                                    @else
                                        <span class="muted">No disponible</span>
                                    @endif
                                </td>
                                <td>
                                    @if($producto->disponibleParaPedido())
                                        <input
                                            class="qty"
                                            type="number"
                                            name="cantidades[{{ $producto->id }}]"
                                            min="0"
                                            max="{{ $producto->stock }}"
                                            value="{{ old("cantidades.{$producto->id}", 0) }}"
                                            data-precio="{{ $producto->precio_cop }}"
                                        >
                                    @else
                                        <span class="muted">No disponible</span>
                                    @endif
                                </td>
                                <td>
                                    <button
                                        type="submit"
                                        form="toggle-prod-{{ $producto->id }}"
                                        class="btn btn-ghost btn-xs"
                                        title="{{ $producto->activo ? 'Desactivar del catálogo' : 'Volver a activar' }}"
                                    >
                                        {{ $producto->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="muted">No se encontraron productos con los filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Barra de resumen en vivo del pedido --}}
            <div class="order-bar">
                <div>
                    <div class="order-total">
                        Total del pedido: <span id="resumen-cop">$0 COP</span>
                        @if($trm && $trm['valor'] > 0)
                            <span class="order-sub">(<span id="resumen-usd">$0.00 USD</span>)</span>
                        @endif
                    </div>
                    <div class="order-sub" id="resumen-items">Selecciona cantidades mayores a 0 para armar tu pedido.</div>
                </div>
                <button id="btn-confirmar-pedido" type="submit" class="btn btn-primary" disabled>
                    Confirmar Pedido
                </button>
            </div>
        </form>
    </div>

    {{-- SECCIÓN 3: GESTIÓN DE PEDIDOS CON FILTROS Y MÁQUINA DE ESTADOS --}}
    <div class="card">
        <h2>
            <span>3. Pedidos registrados y control de estados</span>
            <span class="subtitle">Mostrando {{ $pedidos->count() }} de {{ $pedidos->total() }} pedido(s)</span>
        </h2>

        <form method="GET" action="{{ route('catalogo.index') }}" class="filters">
            <input type="hidden" name="buscar" value="{{ $filtrosProductos['buscar'] }}">
            <input type="hidden" name="precio_min" value="{{ $filtrosProductos['precio_min'] }}">
            <input type="hidden" name="precio_max" value="{{ $filtrosProductos['precio_max'] }}">
            <input type="hidden" name="orden" value="{{ $filtrosProductos['orden'] }}">
            @if($filtrosProductos['solo_con_stock'])
                <input type="hidden" name="solo_con_stock" value="1">
            @endif
            @if($filtrosProductos['mostrar_inactivos'])
                <input type="hidden" name="mostrar_inactivos" value="1">
            @endif

            <div class="field field-sm">
                <label for="f_estado">Filtrar por estado</label>
                <select id="f_estado" name="estado_pedido">
                    <option value="">Todos los estados</option>
                    @foreach(\App\Models\Pedido::ESTADOS as $estado)
                        <option value="{{ $estado }}" @selected($filtrosPedidos['estado'] === $estado)>{{ ucfirst($estado) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="f_cliente">Filtrar por cliente</label>
                <select id="f_cliente" name="cliente_filtro">
                    <option value="">Todos los clientes</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected((string) $filtrosPedidos['cliente_id'] === (string) $cliente->id)>
                            {{ $cliente->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:0.4rem;">
                <button type="submit" class="btn btn-primary btn-xs">Filtrar pedidos</button>
                <a href="{{ route('catalogo.index') }}" class="btn btn-ghost btn-xs">Ver todos</a>
            </div>
        </form>

        @if($pedidos->isEmpty())
            <p class="muted">No hay pedidos registrados con los filtros actuales.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th># Pedido</th>
                            <th>Cliente</th>
                            <th>Productos</th>
                            <th>Estado actual</th>
                            <th>Cambiar estado</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidos as $pedido)
                            @php
                                $badgeClass = match($pedido->estado) {
                                    'pendiente' => 'b-warn',
                                    'confirmado' => 'b-sku',
                                    'despachado' => 'b-ok',
                                    'cancelado' => 'b-danger',
                                    default => 'b-muted',
                                };
                                $transiciones = $pedido->transicionesPermitidas();
                            @endphp
                            <tr>
                                <td>
                                    <strong>#{{ $pedido->id }}</strong><br>
                                    <span class="subtitle" style="font-size:0.75rem;">{{ $pedido->created_at?->format('Y-m-d H:i') }}</span>
                                </td>
                                <td>
                                    <strong>{{ $pedido->cliente?->nombre }}</strong><br>
                                    <span class="subtitle" style="font-size:0.78rem;">{{ $pedido->cliente?->ciudad }}</span>
                                </td>
                                <td>
                                    @foreach($pedido->detalles as $det)
                                        <div>{{ $det->cantidad }}x {{ $det->producto?->nombre }} <span class="muted">(${{ number_format($det->precio_unitario, 0, ',', '.') }})</span></div>
                                    @endforeach
                                </td>
                                <td><span class="badge {{ $badgeClass }}">{{ ucfirst($pedido->estado) }}</span></td>
                                <td>
                                    @if($pedido->esFinal())
                                        <span class="muted">Estado final</span>
                                    @else
                                        <form method="POST" action="{{ route('catalogo.pedidos.estado', $pedido) }}" style="display:flex; gap:0.4rem; align-items:center;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="estado" style="width:auto; padding:0.35rem 0.5rem;">
                                                @foreach($transiciones as $siguiente)
                                                    <option value="{{ $siguiente }}">{{ ucfirst($siguiente) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-success btn-xs">Aplicar</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    <strong>${{ number_format($pedido->total_cop, 0, ',', '.') }}</strong>
                                    @if($trm && $trm['valor'] > 0)
                                        <br><span class="subtitle" style="font-size:0.78rem;">${{ number_format($pedido->total_cop / $trm['valor'], 2, '.', ',') }} USD</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pedidos->hasPages())
                <div class="pagination">
                    @if($pedidos->onFirstPage())
                        <span class="disabled">Anterior</span>
                    @else
                        <a href="{{ $pedidos->previousPageUrl() }}">Anterior</a>
                    @endif

                    <span class="active">Página {{ $pedidos->currentPage() }} de {{ $pedidos->lastPage() }}</span>

                    @if($pedidos->hasMorePages())
                        <a href="{{ $pedidos->nextPageUrl() }}">Siguiente</a>
                    @else
                        <span class="disabled">Siguiente</span>
                    @endif
                </div>
            @endif
        @endif
    </div>

    <div class="footer">
        Taller Laravel ADSO · Integración de APIs (TRM + API Colombia + API REST Sanctum) · Ficha 3478023
    </div>
</div>

<script>
    // 1. Cálculo en vivo del total del pedido antes de enviarlo
    (function () {
        const trmValor = {{ $trm && $trm['valor'] > 0 ? $trm['valor'] : 'null' }};
        const inputs = document.querySelectorAll('input.qty');
        const elCop = document.getElementById('resumen-cop');
        const elUsd = document.getElementById('resumen-usd');
        const elItems = document.getElementById('resumen-items');
        const btnConfirmar = document.getElementById('btn-confirmar-pedido');
        const clienteSelect = document.getElementById('cliente_id');

        function recalcular() {
            let totalCop = 0;
            let totalUnidades = 0;
            let productosDistintos = 0;

            inputs.forEach((input) => {
                const max = parseInt(input.max || '0', 10);
                let val = parseInt(input.value || '0', 10);
                if (isNaN(val) || val < 0) val = 0;
                if (val > max) {
                    val = max;
                    input.value = max;
                }
                if (val > 0) {
                    const precio = parseFloat(input.dataset.precio || '0');
                    totalCop += val * precio;
                    totalUnidades += val;
                    productosDistintos += 1;
                }
            });

            elCop.textContent = '$' + totalCop.toLocaleString('es-CO') + ' COP';
            if (elUsd && trmValor) {
                elUsd.textContent = '$' + (totalCop / trmValor).toFixed(2) + ' USD';
            }

            if (totalUnidades > 0) {
                elItems.textContent = `${totalUnidades} unidad(es) en ${productosDistintos} producto(s) seleccionado(s).`;
            } else {
                elItems.textContent = 'Selecciona cantidades mayores a 0 para armar tu pedido.';
            }

            const tieneCliente = clienteSelect && clienteSelect.value !== '';
            btnConfirmar.disabled = !(totalUnidades > 0 && tieneCliente);
        }

        inputs.forEach((input) => input.addEventListener('input', recalcular));
        recalcular();
    })();

    // 2. Selector dinámico de ciudades desde API Colombia (/api/geo/departamentos/{id}/ciudades)
    (function () {
        const depSelect = document.getElementById('departamento_select');
        const ciuSelect = document.getElementById('ciudad_select');
        if (!depSelect || !ciuSelect) return;

        depSelect.addEventListener('change', async function () {
            const option = depSelect.options[depSelect.selectedIndex];
            const depId = option ? option.dataset.id : null;

            if (!depId) {
                ciuSelect.innerHTML = '<option value="">-- Primero elige un departamento --</option>';
                ciuSelect.disabled = true;
                return;
            }

            ciuSelect.innerHTML = '<option value="">Cargando ciudades...</option>';
            ciuSelect.disabled = true;

            try {
                const res = await fetch(`/api/geo/departamentos/${depId}/ciudades`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Error consultando ciudades');
                const json = await res.json();
                const ciudades = json.data || [];

                ciuSelect.innerHTML = '<option value="">-- Selecciona una ciudad --</option>';
                ciudades.forEach((c) => {
                    const opt = document.createElement('option');
                    opt.value = c.nombre;
                    opt.textContent = c.nombre;
                    ciuSelect.appendChild(opt);
                });
                ciuSelect.disabled = false;
            } catch (err) {
                // Si falla, reemplazar el select por un input de texto para nunca bloquear al usuario
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'ciudad';
                input.id = 'ciudad_select';
                input.placeholder = 'Escribe tu ciudad';
                input.required = true;
                ciuSelect.replaceWith(input);
            }
        });
    })();
</script>
</body>
</html>
