-- docker/mysql/initdb/01_app_db_setup.sql
-- =========================================================
-- 1. Crear base de datos de la aplicación (si no existe)
-- =========================================================
CREATE DATABASE IF NOT EXISTS sf_rest_ws_demo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- =========================================================
-- 2. Crear usuario de aplicación (si no existe)
--    Estas credenciales deben coincidir con tu DATABASE_URL
-- =========================================================
CREATE USER IF NOT EXISTS 'sf_user'@'%'
  IDENTIFIED BY 'sf_user_123';

-- =========================================================
-- 3. Conceder privilegios sobre la BD de la app
-- =========================================================
GRANT ALL PRIVILEGES
  ON sf_rest_ws_demo.*
  TO 'sf_user'@'%';

FLUSH PRIVILEGES;
