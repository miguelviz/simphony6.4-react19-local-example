; php-ini.example.php
; Ejemplo de configuración mínima recomendada para este proyecto.
;
; Copia los bloques relevantes dentro de tu `php.ini` real o arranca PHP
; señalando a un archivo basado en éste, por ejemplo:
;
;   php -c php-ini.local.ini -S localhost:8000 -t public public/index.php
;
; Ajusta las rutas de extensiones y cualquier otro valor específico de tu máquina.

[PHP]
; Zona horaria por defecto (ajústala a tu zona real)
date.timezone = "America/Mexico_City"

; Límites de recursos pensados para desarrollo
memory_limit = 512M
max_execution_time = 60
post_max_size = 16M
upload_max_filesize = 16M

; Mostrar errores en desarrollo (no recomendable en producción)
display_errors = On
display_startup_errors = On
error_reporting = E_ALL

; No exponer la cabecera X-Powered-By en producción (puedes dejarlo On en local)
expose_php = On

[CLI Server]
; Colores en la salida del servidor embebido de PHP
cli_server.color = On

[Session]
; Recomendaciones básicas para cookies de sesión
session.cookie_httponly = 1
session.cookie_samesite = "Lax"

; --- Extensiones necesarias para este proyecto ---

; Ruta donde se encuentran las extensiones de PHP en tu máquina.
; En Windows suele ser algo similar a:
;   "C:\php\ext"
; o el path instalado por winget/XAMPP, etc.
; Sustituye esta ruta por la tuya.
extension_dir = "C:\path\to\php\ext"

; Extensiones usadas por Symfony / Doctrine / MySQL
extension=curl
extension=mysqli
extension=pdo_mysql
extension=openssl

; Opcionales pero recomendables para proyectos Symfony
;extension=mbstring
;extension=intl
;extension=fileinfo

[Date]
; Si lo prefieres, puedes repetir la zona horaria aquí explícitamente
date.timezone = "America/Mexico_City"
