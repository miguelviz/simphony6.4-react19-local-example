# Ejemplos de archivos de entorno

Este documento describe los valores mínimos recomendados para los archivos `.env`
de cada parte del proyecto (frontend y backend). **No** deben versionarse;
usa estos ejemplos como base para crear tus propios `.env` locales.

---

## 1. Frontend – `symfony-otp-ui/.env`

Ejemplo:

```dotenv
VITE_API_BASE_URL=http://localhost:8000
```

**Campos:**

- `VITE_API_BASE_URL`  
  URL base del backend Symfony al que la UI hará las peticiones
  (`/api/health`, `/api/login/request-otp`, `/api/login/verify-otp`, `/api/me`).

---

## 2. Backend – `symfony-rest-ws-demo/.env`

Ejemplo:

```dotenv
APP_ENV=dev
APP_SECRET=CHANGE_ME_LOCAL_SECRET

DATABASE_URL="mysql://APP_USER:APP_PSW@db:3306/APP_DB_NAME?serverVersion=8.0&charset=utf8mb4"

CORS_ALLOW_ORIGIN='^https?://(localhost|127\.0\.0\.1)(:[0-9]+)?$'
```

**Campos:**

- `APP_ENV`  
  Entorno de ejecución. Para desarrollo usar `dev`.

- `APP_SECRET`  
  Clave secreta de Symfony usada para firmar cookies, tokens, etc.
  Genera un valor robusto (por ejemplo con un generador aleatorio).

- `DATABASE_URL`  
  Cadena de conexión para Doctrine. Sustituye:

  - `APP_USER` / `APP_PSW`: credenciales del usuario de aplicación de MySQL.
  - `db`: nombre del servicio MySQL en `docker-compose.yml` (puedes cambiarlo si tu servicio se llama distinto).
  - `APP_DB_NAME`: nombre de la base de datos usada por el proyecto.

- `CORS_ALLOW_ORIGIN`  
  Expresión regular para permitir orígenes del frontend en local
  (`http://localhost:<port>` / `http://127.0.0.1:<port>`).

---

## 3. Backend – `symfony-rest-ws-demo/.env.docker.local`

Este archivo se usa para parametrizar el contenedor MySQL levantado con Docker Compose.

Ejemplo:

```dotenv
MYSQL_ROOT_PASSWORD=ROOT_PSW
MYSQL_DATABASE=APP_DB_NAME
MYSQL_USER=APP_USER
MYSQL_PASSWORD=APP_PSW
```

**Campos:**

- `MYSQL_ROOT_PASSWORD`: contraseña del usuario `root` de MySQL.
- `MYSQL_DATABASE`: base de datos que se creará automáticamente.
- `MYSQL_USER` / `MYSQL_PASSWORD`: usuario de aplicación que usará Doctrine.

Debe haber coherencia entre `MYSQL_DATABASE` y el nombre de base de datos
configurado en `DATABASE_URL`.
