# Guía de ambientación local

Este monorepo contiene dos proyectos:

- **Backend (Symfony)**: `symfony-rest-ws-demo`
- **Frontend (React + Vite)**: `symfony-otp-ui`

A continuación se describen los pasos para levantar el entorno local de desarrollo.

---

## 1. Backend – Symfony (`symfony-rest-ws-demo`)

### 1.1. Requisitos

- Docker y Docker Compose
- PHP 8.x (CLI) con extensiones necesarias para Symfony / Doctrine
- Composer instalado globalmente o `composer.phar` en el proyecto

### 1.2. Levantar la base de datos (Docker)

Desde PowerShell (en la raíz del monorepo):

```powershell
cd symfony-rest-ws-demo
docker compose up -d --build db
```

Esto construirá y levantará el contenedor `db` definido en `docker-compose.yml`.

### 1.3. Ejecutar migraciones de Doctrine

Con la base de datos levantada:

```powershell
cd symfony-rest-ws-demo
php bin/console doctrine:migrations:migrate
```

Confirma la ejecución cuando Symfony lo solicite. Esto creará el esquema necesario (incluyendo la tabla `user`).

### 1.4. Crear usuario de pruebas

Para las pruebas del flujo OTP se utiliza un usuario semilla. Un ejemplo rápido (ajusta según tu caso):

```powershell
cd symfony-rest-ws-demo
php bin/console doctrine:query:sql "
    INSERT INTO user (
        account_identifier,
        email,
        phone_number,
        otp_code,
        otp_expires_at,
        otp_attempts,
        otp_last_requested_at,
        roles,
        is_active,
        created_at,
        updated_at,
        last_login_at
    ) VALUES (
        'mike@example.com',
        'mike@example.com',
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '[]',
        1,
        NOW(),
        NOW(),
        NULL
    );
"
```

### 1.5. Levantar el servidor de desarrollo de Symfony

```powershell
cd symfony-rest-ws-demo
php -S localhost:8000 -t public public/index.php
```

La API quedará disponible en `http://localhost:8000`.

Rutas principales usadas por la UI:

- `GET /api/health`
- `POST /api/login/request-otp`
- `POST /api/login/verify-otp`
- `GET /api/me`

---

## 2. Frontend – React + Vite (`symfony-otp-ui`)

### 2.1. Requisitos

- Node.js 20.x (recomendado)
- npm (o pnpm/yarn si adaptas los comandos)

### 2.2. Variables de entorno

En `symfony-otp-ui/.env` debe existir al menos:

```dotenv
VITE_API_BASE_URL=http://localhost:8000
```

### 2.3. Instalación de dependencias

```powershell
cd symfony-otp-ui
npm install
```

### 2.4. Arrancar servidor de desarrollo

```powershell
cd symfony-otp-ui
npm run dev
```

Por defecto Vite expone la UI en `http://localhost:5173` (o el puerto que indique la consola).

La UI se comunica con el backend usando `VITE_API_BASE_URL` + los paths de la sección 1.5.

---

## 3. Notas sobre estructura del repositorio

Estructura esperada en la raíz del monorepo:

```text
/
├─ symfony-rest-ws-demo/   # Backend Symfony + Docker de DB
├─ symfony-otp-ui/         # Frontend React + Vite
├─ dev.md                  # Este archivo de documentación
├─ envexample.md           # Ejemplos de variables de entorno
└─ php-ini.example.php     # Ejemplo de configuración php.ini
```

Cada proyecto tiene su propio `.gitignore`, de forma que:

- El backend ignora `.env`, `/var`, `/vendor`, etc.
- El frontend ignora `node_modules`, `dist`, `.env`, etc.

En el repositorio remoto sólo se versionan los archivos fuente y la documentación.
