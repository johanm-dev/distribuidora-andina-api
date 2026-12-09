# Distribuidora Andina — API REST & Consumo de APIs Externas

Proyecto desarrollado para el **Taller Laravel: Integración de API para el proyecto ADSO (SENA)**.

- **Aprendiz:** Johan Smith Muñoz Castiblanco
- **Ficha:** 3478023
- **Programa:** Análisis y Desarrollo de Software (ADSO)

## Descripción

Sistema backend y panel web en Laravel para la gestión de inventario, clientes y pedidos de **Distribuidora Andina** (venta de productos de aseo y cafetería a tiendas de barrio):

1. **Consumo de APIs externas (Reto 1 + HU-02 y HU-04):**
   - **TRM oficial (`datos.gov.co`)** mediante `TrmService` con `Http::timeout(10)`, caché de 10 minutos y manejo de errores amigable en Blade (`/catalogo`).
   - **Departamentos y ciudades de Colombia (`api-colombia.com`)** mediante `ColombiaGeoService` con caché de 24 horas y respaldo automático a texto libre si la API externa falla.
2. **API REST propia y Lógica de Negocio (Reto 2):**
   - `PedidoService` centraliza la creación de pedidos y la máquina de estados tanto para la API como para el panel web (sin duplicación de código).
   - Transacciones atómicas (`DB::transaction` + `lockForUpdate`), consolidación de ítems duplicados, bloqueo de productos inactivos y **devolución automática de stock** al cancelar un pedido.
   - Máquina de estados estricta: `pendiente → confirmado → despachado` (o `cancelado` desde `pendiente`/`confirmado`).
   - Protección contra borrado de productos con historial de pedidos (`422` controlado en vez de error `500`).
3. **Seguridad y extras (Reto 3 + Nivel Superior):**
   - Autenticación por tokens con **Laravel Sanctum**, verificación de pertenencia de pedido por vendedor (`403`), rutas versionadas `/api/v1`, límite de 60 peticiones/minuto (`throttle:60,1`) con mensaje claro, filtros lógicos completos y 14 pruebas automáticas Feature.

## Instalación

1. Clonar el repositorio y entrar a la carpeta:
   ```bash
   git clone https://github.com/johanm-dev/distribuidora-andina-api.git
   cd distribuidora-andina-api
   ```
2. Instalar dependencias:
   ```bash
   composer install
   ```
3. Copiar el archivo de entorno y generar la llave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Verificar las variables de APIs externas en `.env`:
   ```env
   API_TRM_URL=https://www.datos.gov.co/resource/mcec-87by.json
   API_COLOMBIA_URL=https://api-colombia.com/api/v1
   ```
5. Ejecutar migraciones y datos de prueba:
   ```bash
   php artisan migrate --seed
   ```
6. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```
7. Abrir el panel web en el navegador: `http://127.0.0.1:8000/catalogo`

### Usuario de prueba para la API
- **Email:** `vendedor@andina.co`
- **Contraseña:** `password123`

## Tabla de Endpoints de la API

| Método | Ruta | Qué hace | Protegida (Sanctum) |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/estado` | Verifica que la API esté activa y devuelve la fecha actual | No |
| `POST` | `/api/login` | Autentica al vendedor y entrega el token de acceso | No |
| `GET` | `/api/geo/departamentos` | Lista departamentos de Colombia (API Colombia) | No |
| `GET` | `/api/geo/departamentos/{id}/ciudades` | Lista ciudades de un departamento (API Colombia) | No |
| `POST` | `/api/v1/logout` | Revoca el token actual del vendedor | Sí |
| `GET` | `/api/v1/productos` | Lista productos paginados; filtros `?buscar=`, `?precio_min=`, `?precio_max=`, `?solo_con_stock=1`, `?orden=` | Sí |
| `GET` | `/api/v1/productos/{id}` | Muestra el detalle de un producto | Sí |
| `POST` | `/api/v1/productos` | Crea un nuevo producto (valida campos y devuelve `201`) | Sí |
| `PUT/PATCH` | `/api/v1/productos/{id}` | Actualiza los datos de un producto | Sí |
| `DELETE` | `/api/v1/productos/{id}` | Elimina un producto (`204`) o devuelve `422` si tiene pedidos asociados | Sí |
| `GET` | `/api/v1/clientes` | Lista clientes paginados; filtros `?buscar=`, `?departamento=` | Sí |
| `POST` | `/api/v1/clientes` | Registra un cliente nuevo (`201`) | Sí |
| `GET` | `/api/v1/clientes/{id}` | Muestra el detalle de un cliente | Sí |
| `GET` | `/api/v1/pedidos` | Lista los pedidos del vendedor; filtros `?estado=`, `?cliente_id=` | Sí |
| `POST` | `/api/v1/pedidos` | Crea un pedido con varios productos y descuenta stock (`201`) | Sí |
| `PATCH` | `/api/v1/pedidos/{id}/estado` | Cambia el estado siguiendo la máquina de estados; al cancelar devuelve el stock | Sí |

## Pruebas automáticas

```bash
php artisan test
```
