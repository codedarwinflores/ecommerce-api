# 🛒 E-commerce API Segura con Swagger Completo

API RESTful para un e-commerce básico construida con **Laravel 12**, autenticación **JWT**, pagos con **Stripe** y documentación **Swagger/OpenAPI**.

Permite: registro y autenticación de clientes, gestión del catálogo de productos (CRUD protegido), creación de órdenes de compra, procesamiento de pagos con Stripe y consulta del historial de compras por usuario.

---

## 🧱 Stack técnico

| Componente        | Tecnología                          |
|-------------------|--------------------------------------|
| Framework         | Laravel 12 / PHP 8.2+                |
| Base de datos     | MySQL 8                              |
| Autenticación     | JWT (`tymon/jwt-auth`)               |
| Pagos             | Stripe (`stripe/stripe-php`)         |
| Documentación API | Swagger / OpenAPI (`darkaonline/l5-swagger`) |
| Validación        | Form Requests de Laravel             |

---

## 📂 Estructura relevante del proyecto

```
app/
  Http/
    Controllers/Api/     -> AuthController, ProductController, OrderController, PaymentController
    Requests/             -> Validaciones (Register, Login, StoreProduct, UpdateProduct, StoreOrder, ConfirmPayment)
    Resources/            -> Transformadores JSON (User, Product, Order, OrderItem, Payment)
  Models/                 -> User, Product, Order, OrderItem, Payment
  Services/StripeService.php -> Lógica de integración con Stripe
database/
  migrations/             -> users, products, orders, order_items, payments
  seeders/                -> DatabaseSeeder, ProductSeeder
  factories/              -> UserFactory, ProductFactory
routes/api.php            -> Definición de todos los endpoints
config/l5-swagger.php     -> Configuración de Swagger UI
config/jwt.php            -> Configuración de JWT
tests/Feature/            -> Tests de Auth, Productos y Órdenes
```

---

## ⚙️ Instalación y configuración

### 1. Requisitos previos

- PHP >= 8.2 con extensiones `pdo_mysql`, `mbstring`, `openssl`, `bcmath`
- Composer 2.x
- MySQL >= 8.0
- Cuenta de Stripe (modo test) → https://dashboard.stripe.com/register

### 2. Clonar el repositorio

```bash
git clone https://github.com/<tu-usuario>/<tu-repo>.git
cd <tu-repo>
```

### 3. Instalar dependencias

```bash
composer install
```

### 4. Configurar variables de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Editar `.env` y configurar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_api
DB_USERNAME=root
DB_PASSWORD=tu_password

STRIPE_KEY=pk_test_xxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxx
```

> Las llaves de prueba de Stripe se obtienen en el [Dashboard de Stripe](https://dashboard.stripe.com/test/apikeys).

### 5. Generar el secreto JWT

```bash
php artisan jwt:secret
```

Esto añade automáticamente `JWT_SECRET` a tu `.env`.

### 6. Crear la base de datos y ejecutar migraciones + seeders

```bash
# Crear la base de datos "ecommerce_api" en MySQL manualmente o vía:
mysql -u root -p -e "CREATE DATABASE ecommerce_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate --seed
```

Esto crea:
- Un usuario de prueba: `cliente@demo.com` / `password123`
- 10 productos curados + 15 productos aleatorios de ejemplo

### 7. Generar la documentación Swagger

```bash
php artisan l5-swagger:generate
```

### 8. Levantar el servidor

```bash
php artisan serve
```

La API estará disponible en `http://localhost:8000/api` y la documentación Swagger en:

📄 **http://localhost:8000/api/documentation**

---

## 🔑 Flujo de uso de la API

1. **Registro** → `POST /api/auth/register` (o `POST /api/auth/login` si ya tienes cuenta) → devuelve un `access_token` JWT.
2. **Ver catálogo** → `GET /api/products` (público, no requiere token).
3. **Crear una orden** → `POST /api/orders` con los productos y cantidades deseadas (requiere token).
4. **Crear el PaymentIntent en Stripe** → `POST /api/orders/{id}/pay/intent` (requiere token).
5. **Confirmar el pago** → `POST /api/orders/{id}/pay/confirm` con un `payment_method` de prueba de Stripe, p. ej. `pm_card_visa` (ver [tarjetas de prueba de Stripe](https://stripe.com/docs/testing)).
6. **Ver historial de compras** → `GET /api/orders` (requiere token).

En todos los endpoints protegidos, enviar el header:

```
Authorization: Bearer <access_token>
```

---

## 🖥️ Entorno gráfico (Bootstrap 5)

El proyecto incluye una tienda web funcional construida con **Bootstrap 5.3** que consume la API directamente desde el navegador (JavaScript + `fetch`, sin frameworks adicionales), servida por el propio Laravel:

| Ruta                | Página                                                         |
|----------------------|----------------------------------------------------------------|
| `/`                  | Catálogo de productos (búsqueda, paginación, agregar al carrito) |
| `/checkout`          | Resumen del pedido + pago con **Stripe Elements** (tarjeta real de prueba) |
| `/mis-compras`       | Historial de compras del usuario autenticado                   |
| `/admin/productos`   | CRUD de productos (crear, editar, eliminar) — requiere sesión   |
| `/api/documentation` | Swagger UI                                                      |

Características:
- Login / registro mediante modales (usa `POST /api/auth/login` y `/register`, guarda el JWT en `localStorage`).
- Carrito de compras persistente en el navegador (offcanvas de Bootstrap), independiente de la sesión.
- Checkout real con **Stripe.js** (`Stripe Elements`) → crea la orden, genera el `PaymentIntent` y confirma el pago contra la API.
- Panel de administración de catálogo protegido: solo visible/operable con un token JWT válido.
- Diseño propio sobre Bootstrap 5 (paleta indigo/marino, tipografía Sora + Inter) en `public/css/app.css`.

No requiere build step (sin Node/Vite): Bootstrap, Bootstrap Icons y Stripe.js se cargan por CDN, y el JS de la tienda vive en `public/js/`. Solo necesitas `php artisan serve` y abrir `http://localhost:8000`.

> Asegúrate de definir `STRIPE_KEY` (llave **pública** `pk_test_...`) en tu `.env` para que el formulario de pago funcione — es la misma variable usada por el backend.

---



| Método | Ruta                              | Auth | Descripción                              |
|--------|------------------------------------|------|-------------------------------------------|
| POST   | `/api/auth/register`               | No   | Registrar un nuevo cliente                |
| POST   | `/api/auth/login`                  | No   | Iniciar sesión y obtener token JWT        |
| GET    | `/api/auth/me`                     | Sí   | Perfil del usuario autenticado            |
| POST   | `/api/auth/logout`                 | Sí   | Cerrar sesión (invalida el token)         |
| POST   | `/api/auth/refresh`                | Sí   | Refrescar el token JWT                    |
| GET    | `/api/products`                    | No   | Listado público del catálogo              |
| GET    | `/api/products/{id}`               | No   | Detalle de un producto                    |
| POST   | `/api/products`                    | Sí   | Crear producto                            |
| PUT    | `/api/products/{id}`               | Sí   | Actualizar producto                       |
| DELETE | `/api/products/{id}`               | Sí   | Eliminar producto                         |
| GET    | `/api/orders`                      | Sí   | Historial de compras del usuario          |
| POST   | `/api/orders`                      | Sí   | Crear una orden de compra                 |
| GET    | `/api/orders/{id}`                 | Sí   | Detalle de una orden propia               |
| POST   | `/api/orders/{id}/pay/intent`      | Sí   | Crear PaymentIntent de Stripe             |
| POST   | `/api/orders/{id}/pay/confirm`     | Sí   | Confirmar el pago de una orden            |

La documentación interactiva completa (parámetros, esquemas de request/response, códigos de error) está en Swagger UI: `/api/documentation`.

---

## ❗ Manejo de errores

Todas las respuestas de error siguen un formato JSON consistente:

```json
{
  "success": false,
  "message": "Los datos proporcionados no son válidos.",
  "errors": {
    "email": ["El correo electrónico ya está registrado."]
  }
}
```

Códigos utilizados: `401` (no autenticado), `403` (sin permisos), `404` (no encontrado), `409` (conflicto de estado), `422` (validación), `502` (error de Stripe), `500` (error interno).

---

## 🧪 Ejecutar pruebas

El proyecto incluye tests de Feature (usando SQLite en memoria) para autenticación, productos y órdenes:

```bash
php artisan test
```

---

## 🃏 Tarjetas de prueba de Stripe

| Número              | Resultado          |
|---------------------|--------------------|
| 4242 4242 4242 4242 | Pago exitoso       |
| 4000 0000 0000 0002 | Pago rechazado     |
| 4000 0025 0000 3155 | Requiere 3D Secure |

Al usar Stripe Elements/Checkout en el frontend, estas tarjetas generan un `payment_method` (`pm_...`) que se envía a `/api/orders/{id}/pay/confirm`. Para pruebas rápidas vía Postman/cURL sin frontend, Stripe ofrece métodos de pago de prueba predefinidos como `pm_card_visa`.

---

## 👤 Autor

Desarrollado por **Darwin**.
