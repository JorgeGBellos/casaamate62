# Casa Amate 62

Sitio web bilingüe (español e inglés) del hotel boutique Casa Amate 62 en Mérida, Yucatán, con panel de administración para editar el contenido.

## Tecnologías

- PHP 8.2+
- Laravel 12
- Filament 5 y Livewire 4 (panel de administración)
- Tailwind CSS 4, Alpine.js y Vite
- SQLite

## Instalación local

```bash
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
npm install
```

Para trabajar, levanta el servidor y Vite:

```bash
php artisan serve
npm run dev
```

- Sitio: http://127.0.0.1:8000
- Panel: http://127.0.0.1:8000/admin
- Usuario local: `admin@casaamate62.com` / `password`

El usuario inicial se configura con `ADMIN_EMAIL` y `ADMIN_PASSWORD`. Volver a ejecutar `php artisan db:seed` no sobrescribe la contraseña ni el contenido existente.

## Estructura

| Ruta | Contenido |
| --- | --- |
| `app/Filament/Pages` | Pantallas del panel para cada página, SEO, textos del sitio y opciones generales |
| `app/Filament/Resources` | Leads de contacto y voluntariado |
| `app/Support/PageContentDefaults.php` | Contenido inicial del CMS (textos, listas, imágenes y videos) |
| `app/Support/PageContentResolver.php` | Lectura del contenido del CMS en el sitio público |
| `app/Support/SiteSettings.php` | Datos generales: teléfono, dirección, horario, redes y mapa |
| `app/helpers.php` | Funciones `page_text`, `page_image`, `page_list`, `site_copy`, `cloudbeds_url`, etc. |
| `lang/es`, `lang/en` | Textos por defecto |
| `resources/views` | Vistas del sitio público y del panel |
| `config/site.php` | Navegación, marcas del footer y Cloudbeds |
| `config/seo.php` | Configuración SEO |

## Cómo funciona el CMS

Cada sección se guarda como JSON en la tabla `page_contents` (`texts`, `images`, `videos`, `lists`, `flags`). La primera vez que se abre una sección, se llena con los valores de `PageContentDefaults`. Si un campo queda vacío, el sitio usa el texto por defecto de `lang/`.

Las imágenes originales viven en `public/images` y `public/videos`. Las que se suben desde el panel se guardan en el disco `public` y se sirven en `/storage`.

Los formularios de contacto y voluntariado guardan el lead y envían un correo a la dirección configurada en Opciones generales.

## Pruebas

```bash
php artisan test
```

## Despliegue en hosting compartido

Producción está en GoDaddy (cPanel) con esta estructura:

```text
/home/USUARIO/casaamate62/                 aplicación Laravel
/home/USUARIO/public_html/casaamate.com/   contenido de public/
```

1. Genera los assets con `npm run build` e instala dependencias con `composer install --no-dev --optimize-autoloader`.
2. Sube la aplicación a `casaamate62/` y el contenido de `public/` a `public_html/casaamate.com/`. No subas `public/hot`.
3. En `public_html/casaamate.com/index.php`, apunta las rutas a la carpeta de la aplicación:

   ```php
   $laravel = __DIR__.'/../../casaamate62';
   ```

4. Configura el `.env` de producción:

   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://casaamate.com
   PUBLIC_PATH=../public_html/casaamate.com
   DB_CONNECTION=sqlite
   DB_DATABASE=/home/USUARIO/casaamate62/database/database.sqlite
   MAIL_MAILER=smtp
   ```

Cuando `PUBLIC_PATH` apunta fuera de la aplicación, `AppServiceProvider` guarda las subidas del panel directamente en la carpeta `storage` de la raíz web, sin enlace simbólico.

La base de datos SQLite no se versiona. Haz respaldos de `database/database.sqlite` y no la reemplaces al desplegar cambios de código.
