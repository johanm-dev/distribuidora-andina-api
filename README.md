# Distribuidora Andina — API REST & Consumo de API Externa

Proyecto desarrollado para el **Taller Laravel: Integración de API para el proyecto ADSO (SENA)**.

- **Aprendiz:** Johan Smith Muñoz Castiblanco
- **Ficha:** 3478023
- **Programa:** Análisis y Desarrollo de Software (ADSO)

## Descripción

Sistema backend en Laravel para la gestión de catálogo, clientes y pedidos de **Distribuidora Andina** (venta de productos de aseo y cafetería a tiendas de barrio):

1. **Consumo de API externa (Reto 1):** Consulta la Tasa Representativa del Mercado (**TRM**) oficial desde Datos Abiertos de Colombia (`datos.gov.co`) mediante `TrmService`, con `Http::timeout(10)`, caché de 10 minutos (`Cache::put`) y manejo de errores amigable en la vista Blade (`/catalogo`).
2. **API REST propia (Reto 2):** CRUD completo de productos, registro de clientes y creación de pedidos con múltiples ítems dentro de una transacción (`DB::transaction`) que valida y descuenta el stock automáticamente.
3. **Seguridad y extras (Reto 3 + Retos Progresivos):** Autenticación por tokens con **Laravel Sanctum**, rutas versionadas bajo `/api/v1`, límite de 60 peticiones por minuto (`throttle:60,1`) con mensaje personalizado, filtros por query string (`?buscar=` y `?precio_max=`), endpoint de estado (`/api/estado`) y pruebas automáticas Feature.

## Instalación

1. Clonar el repositorio y entrar a la carpeta:
   ```bash
   git clone <URL_DEL_REPOSITORIO>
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
4. Configurar la variable de la API externa en `.env`:
   ```env
   API_TRM_URL=https://www.datos.gov.co/resource/mcec-87by.json
   ```
5. Ejecutar migraciones y datos de prueba (crea el usuario vendedor y productos iniciales):
   ```bash
   php artisan migrate --seed
   ```
6. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```
7. Abrir el catálogo web en el navegador: `http://127.0.0.1:8000/catalogo`

### Usuario de prueba para la API
- **Email:** `vendedor@andina.co`
- **Contraseña:** `password123`

## Tabla de Endpoints de la API

| Método | Ruta | Qué hace | Protegida (Sanctum) |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/estado` | Verifica que la API esté activa y devuelve la fecha actual | No |
| `POST` | `/api/login` | Autentica al vendedor y entrega el token de acceso | No |
| `POST` | `/api/v1/logout` | Revoca el token actual del vendedor | Sí |
| `GET` | `/api/v1/productos` | Lista productos paginados; acepta `?buscar=` y `?precio_max=` | Sí |
| `GET` | `/api/v1/productos/{id}` | Muestra el detalle de un producto | Sí |
| `POST` | `/api/v1/productos` | Crea un nuevo producto (valida campos y devuelve `201`) | Sí |
| `PUT/PATCH` | `/api/v1/productos/{id}` | Actualiza los datos de un producto | Sí |
| `DELETE` | `/api/v1/productos/{id}` | Elimina un producto (`204`) | Sí |
| `GET` | `/api/v1/clientes` | Lista clientes paginados | Sí |
| `POST` | `/api/v1/clientes` | Registra un cliente nuevo (`201`) | Sí |
| `GET` | `/api/v1/clientes/{id}` | Muestra el detalle de un cliente | Sí |
| `GET` | `/api/v1/pedidos` | Lista los pedidos del vendedor autenticado | Sí |
| `POST` | `/api/v1/pedidos` | Crea un pedido con varios productos y descuenta stock (`201`) | Sí |
| `PATCH` | `/api/v1/pedidos/{id}/estado` | Cambia el estado (`pendiente`, `confirmado`, `despachado`, `cancelado`) | Sí |

## Pruebas automáticas

```bash
php artisan test
```
