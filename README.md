# Invest Yucatán - Instalación de la aplicación

Invest Yucatán es una aplicación web desarrollada en Laravel para administrar y publicar contenido institucional relacionado con inversión, sectores estratégicos, noticias, conectividad, beneficios y usuarios administrativos.

Este README describe los requisitos y pasos necesarios para instalar la aplicación en un entorno local o servidor.

---

## 1. Requisitos del servidor

Para ejecutar la aplicación se requiere un servidor compatible con Laravel:

- Servidor web: Apache, Nginx, Laragon, XAMPP, Valet, Sail u otro entorno compatible con PHP.
- Sistema operativo: Linux, macOS o Windows.
- Acceso a terminal para ejecutar comandos de Composer, NPM y Artisan.
- Permisos de escritura en los directorios `storage/` y `bootstrap/cache/`.
- Certificado HTTPS recomendado para producción, especialmente por el uso de autenticación, sesiones y Google OAuth.

### Extensiones PHP recomendadas

- BCMath
- Ctype
- cURL
- DOM / XML
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- SQLite, MySQL o MariaDB según la base de datos utilizada

---

## 2. Versión de PHP

El proyecto requiere:

```bash
PHP >= 8.3
```

La versión está definida en `composer.json` mediante la restricción `"php": "^8.3"`.

---

## 3. Base de datos requerida

La aplicación usa Eloquent ORM y migraciones de Laravel.

### Opciones soportadas

- **SQLite**: configuración predeterminada en `.env.example`, útil para desarrollo local rápido.
- **MySQL o MariaDB**: recomendado para ambientes de servidor o producción.
- Laravel también mantiene configuración para PostgreSQL y SQL Server, aunque el proyecto normalmente se instala con SQLite en local o MySQL/MariaDB en servidor.

### Configuración local con SQLite

```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/al/proyecto/database/database.sqlite
```

Si el archivo no existe:

```bash
mkdir -p database
touch database/database.sqlite
```

### Configuración con MySQL o MariaDB

Crear una base de datos vacía, por ejemplo `invest_yucatan`, y configurar el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=invest_yucatan
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

---

## 4. Dependencias

### Dependencias PHP principales

- Laravel Framework 13
- Laravel Socialite
- Laravel Tinker

### Dependencias PHP de desarrollo

- Laravel Pint
- PHPUnit
- Mockery
- Faker
- Collision
- Laravel Pail

### Dependencias JavaScript / Front-end

- Vite
- Laravel Vite Plugin
- Tailwind CSS
- Axios
- SortableJS
- Concurrently

---

## 5. Pasos de instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/sts19813/invest.git
cd invest
```

> Si ya se cuenta con el código fuente, entrar directamente a la carpeta del proyecto.

### 2. Instalar dependencias PHP

```bash
composer install
```

Para producción se recomienda:

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Instalar dependencias de Node.js

```bash
npm install
```

### 4. Crear el archivo de entorno

```bash
cp .env.example .env
```

Actualizar como mínimo las siguientes variables:

```env
APP_NAME="Invest Yucatán"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
# o DB_CONNECTION=mysql para MySQL/MariaDB
```

En producción usar:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com
```

### 5. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 6. Configurar la base de datos

Para SQLite:

```bash
touch database/database.sqlite

Windows powershell
New-Item database/database.sqlite -ItemType File
```

Para MySQL/MariaDB, crear previamente la base de datos y confirmar las credenciales en `.env`.

### 7. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed
```

Si se desea reiniciar completamente la base de datos en desarrollo:

```bash
php artisan migrate:fresh --seed
```

### 8. Crear enlace público de almacenamiento

La aplicación administra imágenes y archivos desde `storage`, por lo que se recomienda crear el enlace simbólico:

```bash
php artisan storage:link
```

### 9. Compilar assets front-end

Para desarrollo:

```bash
npm run dev
```

Para producción:

```bash
npm run build
```

### 10. Levantar la aplicación en local

Opción simple con Artisan:

```bash
php artisan serve
```

Luego abrir:

```text
http://127.0.0.1:8000
```

También se puede usar el script de desarrollo configurado en Composer:

```bash
composer run dev
```

Este comando ejecuta en paralelo el servidor Laravel, la cola, logs y Vite.

---

## 6. Configuración de correo y doble factor

El panel administrativo utiliza códigos de verificación por correo para completar el inicio de sesión. Configurar SMTP en `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=correo@dominio.com
MAIL_PASSWORD=contraseña_o_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=correo@dominio.com
MAIL_FROM_NAME="Invest Yucatán"
```

En desarrollo se puede usar `MAIL_MAILER=log` para revisar los correos en los logs de Laravel.

---

## 7. Configuración de Google OAuth

El sistema permite inicio de sesión con Google para usuarios previamente registrados. Para activarlo, configurar:

```env
GOOGLE_CLIENT_ID=tu_client_id
GOOGLE_CLIENT_SECRET=tu_client_secret
GOOGLE_REDIRECT_URI="${APP_URL}/adminSETY/auth/google/callback"
```
http://127.0.0.1:8000/adminSETY/auth/google/callback

Si no se configura Google OAuth, el acceso tradicional con correo, contraseña y código 2FA sigue siendo el flujo principal.

---

## 8. Acceso al panel administrativo

URL del panel:

```text
/adminSETY/login
```

Con los seeders incluidos se crean usuarios administrativos de prueba:

```text
Correo: david@locker.com.mx
Contraseña: locker07$
```

```text
Correo: luisf@locker.com.mx
Contraseña: locker07$
```

> Por seguridad, cambiar estas credenciales después de instalar en un entorno real.

---

## 9. Comandos útiles

Ejecutar pruebas:

```bash
composer test
```

Limpiar cachés:

```bash
php artisan optimize:clear
```

Optimizar para producción:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Ejecutar cola de trabajos:

```bash
php artisan queue:work
```

---

## 10. Notas para producción

- Apuntar el servidor web al directorio `public/`.
- Configurar `APP_ENV=production` y `APP_DEBUG=false`.
- Usar HTTPS.
- Configurar correctamente permisos de `storage/` y `bootstrap/cache/`.
- Ejecutar `npm run build` antes de desplegar.
- Ejecutar migraciones con respaldo previo de base de datos.
- Cambiar usuarios y contraseñas de prueba.
- Configurar un proceso permanente para `php artisan queue:work` si se usan colas.

## Verificar datos con tinker
- php artisan tinker
- $user = User::all();
- user::all();
- user::count();


php artisan db:show

## Uso de UserFactory con tinker

User::factory()->count(5)->create();

## Eliminar datos generados de UserFactory User::truncate(); (!!OJO¡¡ ELIMINA TODOS LOS DATOS DE LA TABLA users, no solo los datos generados de UserFactory )


User::find(1)->delete(); Borra un usuario en especifico mediante su primary key.
User::truncate(); Borra todo el contenido de la tabla User
User::latest()->take(10)->delete(); Esto borra los 10 registros más recientes.
User::withTrashed()->find(1)->forceDelete();// Borrar definitivamente un usuario marcado como eliminado


delete() se usa para borrar registros individuales o varios registros de forma normal. Si hay como soft deletes lo marca como eliminado. 

truncate() Se usa para borrar todo el contenido de una tabla de una vez, limpia rápido y suele reiniciar IDs

forceDelete() Borra el registro de forma definitiva incluso si estaba marcando como eliminado. Se usa cuando el modelo tiene soft deletes activados y quieres eliminarlo de verdad, no solo marcarlo.



### TINKER (consola interactiva de laravel)
Es la consola interactiva de Laravel. Y se usa para probar código directamente en el proyecto.
Es muy útil para:

-Probar consultas .
-Crear datos.
-Revisar Resultados.
-Experimentar sin usar una vista o controlador.


### SAIL (Entorno de desarrollo)
Sail es el entorno de desarrollo basado en Docker que Laravel trae integrado por defecto.
Se usa para levantar tu proyecto en un contenedor por ejemplo , ./vendor/bin/sail up 
Una vez dentro de sail puedes ejecutar comandos dentro del contenedor por ejemplo, ./vendor/bin/sail artisan tinker, ./vendor/bin sail artisan migrate (Hacer uso de comandos artisan dentro del contenedor).


#### HERRAMIENTAS INTEGRADAS DE LARAVEL

Las herramientas más conocidas que trae Laravel integrado o muy bien integradas son:
{
Artisan
Tinker
Sail
PHPUnit
Queue worker
Scheduler
Telescope
Horizon
}#   P r o j e c t o I n v e s t  
 