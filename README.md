# Leasein — Parte 1: Gestión y Validación de Equipos (Laravel + Vue 3 + PostgreSQL)

Aplicación fullstack para consultar el inventario de equipos tecnológicos de alquiler, filtrarlos por subcadena en cada columna y validar lotes de códigos pegados desde Excel contra PostgreSQL.

## Enlaces del proyecto

- **Frontend desplegado (Vercel):** https://parte1-leasein-equipos.vercel.app
- **API desplegada (Render):** https://leasein-equipos-api.onrender.com

---

## Stack tecnológico

- **Backend:** PHP 8.4, Laravel 13, PostgreSQL 16 (PDO `pgsql` + `ILIKE`)
- **Frontend:** Vue 3 (Composition API), Vite 6, PrimeVue 4 (`DataTable`, `Tag`, `Message`, `Textarea`), Axios
- **Pruebas:** PHPUnit 12 (tests de integración sobre endpoints API)
- **Contenedores:** Docker & Docker Compose

---

## Endpoints API

### `GET /api/equipos`
Devuelve todos los registros de la tabla `equipos` ordenados por `id`.

```json
[
  {
    "id": 1,
    "codigo": "EQ001",
    "tipo": "Laptop",
    "cliente": "Banco Andino",
    "estado": "Alquilado",
    "fecha_entrega": "2025-11-10"
  }
]
```

### `POST /api/validar-equipos`
Valida una lista de códigos (limpiando espacios, líneas vacías y duplicados) mediante coincidencia por subcadena case-insensitive (`ILIKE` en PostgreSQL).

**Request:**
```json
{
  "codigos": ["EQ001", "EQ-A", "EQ999"]
}
```

**Response (`200 OK`):**
```json
{
  "encontrados": ["EQ001", "EQ-A"],
  "no_encontrados": ["EQ999"]
}
```

**Prueba rápida con `curl`:**
```bash
curl -s http://localhost:8000/api/equipos
curl -s -X POST http://localhost:8000/api/validar-equipos \
  -H "Content-Type: application/json" \
  -d '{"codigos":["EQ001","EQ002","EQ999"]}'
```

---

## Levantar el proyecto con Docker (Recomendado)

1. Clona el repositorio y entra en la carpeta raíz:
   ```bash
   git clone https://github.com/Lowz26/parte1-leasein-equipos.git
   cd parte1-leasein-equipos
   ```
2. Levanta PostgreSQL, Laravel API y Vue 3:
   ```bash
   docker compose up --build
   ```
   Al iniciar, el contenedor `backend` ejecuta automáticamente `php artisan migrate --force` y `php artisan db:seed --class=EquipoSeeder --force` (25 equipos de ejemplo incluyendo `EQ001`, `EQ002` y `EQ-A12`).
3. Abre en el navegador:
   - **Frontend (Vue 3 + PrimeVue):** http://localhost:5173
   - **Backend (Laravel API):** http://localhost:8000/api/equipos

### Ejecutar tests automatizados (PHPUnit)

```bash
docker compose exec backend php artisan test
```

---

## Levantar manualmente (sin Docker)

### 1. Backend Laravel + PostgreSQL
Requisitos: PHP 8.4+, Composer, PostgreSQL 15+.
```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
# Configura DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME y DB_PASSWORD en .env
php artisan migrate --seed
php artisan serve --port=8000
```

### 2. Frontend Vue 3
Requisitos: Node.js 20+ y npm.
```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

---

## Guía de despliegue en la nube (Neon + Render + Vercel)

### 1. Base de datos PostgreSQL en Neon
1. Crea un proyecto gratuito en [Neon](https://neon.tech).
2. Copia los datos de conexión (`PGHOST`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`, puerto `5432`).

### 2. Backend Laravel en Render (Web Service con Docker)
1. Crea un **Web Service** conectado a este repositorio.
2. Configura **Root Directory**: `backend` y **Language/Runtime**: `Docker`.
3. Agrega las siguientes variables de entorno:

| Variable | Valor recomendado |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Generar con `php artisan key:generate --show` |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | Host de Neon |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | Nombre de BD en Neon |
| `DB_USERNAME` | Usuario de Neon |
| `DB_PASSWORD` | Contraseña de Neon |
| `DB_SSLMODE` | `require` |
| `CORS_ALLOWED_ORIGINS` | URL de tu frontend en Vercel (ej. `https://tu-app.vercel.app`) |
| `AUTO_SEED` | `true` |

### 3. Frontend Vue 3 en Vercel
1. Importa el repositorio en [Vercel](https://vercel.com) con **Root Directory**: `frontend`.
2. Configura la variable de entorno:
   - `VITE_API_BASE_URL` = URL pública del servicio en Render (sin barra final, ej. `https://leasein-api.onrender.com`).
3. Despliega y actualiza `CORS_ALLOWED_ORIGINS` en Render con el dominio final de Vercel.
