# Documento de tecnologías utilizadas - Invest Yucatán

## Introducción

Invest Yucatán es una plataforma web institucional orientada a presentar las ventajas competitivas del estado para la atracción de inversión. El proyecto combina un sitio público informativo con secciones de inicio, sectores, noticias, conectividad, incentivos, oferta industrial y contacto, además de un panel administrativo protegido para gestionar contenidos clave del portal.

La solución está construida sobre una arquitectura web moderna basada en Laravel, con vistas Blade renderizadas del lado del servidor, recursos front-end compilados con Vite y una capa de persistencia administrada mediante Eloquent ORM y migraciones de base de datos.

## Propósito

El propósito del proyecto es centralizar y administrar la información estratégica de Invest Yucatán en una plataforma digital clara, escalable y mantenible. A través del panel administrativo, el equipo puede actualizar contenido dinámico como banners, hero principal, indicadores, conectividad, beneficios, sectores, blog/noticias, empresas destacadas y usuarios internos, reduciendo la dependencia de cambios directos en código.

Asimismo, el sitio público busca comunicar de forma profesional los atributos económicos, logísticos, industriales y sectoriales de Yucatán, facilitando que inversionistas y visitantes consulten información relevante en un entorno visualmente consistente.

## 6. Tecnologías utilizadas

### Frameworks

- **Laravel 13**: framework principal del backend, utilizado para rutas, controladores, modelos, autenticación, notificaciones, migraciones, seeders y renderizado de vistas Blade.
- **Blade**: motor de plantillas de Laravel empleado para construir las páginas públicas y las pantallas del panel administrativo.
- **Vite**: herramienta de construcción y desarrollo para compilar los recursos front-end del proyecto.
- **Tailwind CSS 4**: framework CSS configurado dentro del flujo de Vite para estilos utilitarios.
- **Metronic**: plantilla administrativa utilizada como base visual del panel interno, incluyendo estilos, componentes y scripts del dashboard.

### Librerías

- **Laravel Socialite**: integración de autenticación con Google para usuarios existentes del panel administrativo.
- **Axios**: cliente HTTP disponible en JavaScript para solicitudes asíncronas.
- **SortableJS**: librería utilizada para funcionalidades de ordenamiento interactivo en el panel administrativo, por ejemplo en módulos editables.
- **TinyMCE**: editor WYSIWYG integrado en formularios administrativos para administrar contenido enriquecido.
- **D3.js**: librería utilizada en el sitio público para renderizar el globo/mapa interactivo de ubicación y conectividad.
- **TopoJSON Client**: soporte para procesar información geográfica del mapa interactivo.
- **Concurrently**: herramienta de desarrollo para ejecutar en paralelo servidor Laravel, cola, logs y Vite.
- **Laravel Pint, PHPUnit, Mockery, Faker y Collision**: herramientas de desarrollo y pruebas incluidas para calidad de código, testing y soporte en ambiente local.

### Base de datos

- **Eloquent ORM y migraciones de Laravel**: la estructura de datos se define mediante migraciones y se opera a través de modelos Eloquent.
- **SQLite como conexión predeterminada local**: el archivo de configuración y el `.env.example` establecen SQLite como base de datos por defecto para desarrollo.
- **Compatibilidad configurable con MySQL, MariaDB, PostgreSQL y SQL Server**: Laravel mantiene conexiones disponibles para adaptar el proyecto a otros motores según el entorno de despliegue.
- **Tablas principales del proyecto**: usuarios, sesiones, caché, trabajos en cola, hero de inicio, banners, conectividad marítima/aérea/carretera, indicadores, líneas de tiempo, bloques de contenido, beneficios, sectores, publicaciones de blog, ajustes del blog, ajustes del sitio y secciones/logos/slides de empresas en inicio.

### APIs externas

- **Google OAuth**: utilizado para iniciar sesión en el panel administrativo mediante Google, validando que el correo ya exista como usuario interno del sistema.
- **Google Translate Website Element**: incorporado en el sitio público para permitir traducción de contenido desde el navegador.
- **Servicios SMTP**: configuración preparada para envío de correos, incluyendo el código de doble factor del inicio de sesión administrativo.
- **D3, TopoJSON y World Atlas vía CDN**: recursos externos consumidos por el mapa interactivo cuando se carga la sección de ubicación/conectividad.

### Herramientas utilizadas

- **Composer**: gestor de dependencias PHP y scripts de instalación, desarrollo y pruebas.
- **NPM**: gestor de dependencias JavaScript y ejecución de tareas front-end.
- **Artisan CLI**: herramienta de línea de comandos de Laravel para migraciones, pruebas, servidor local, colas y tareas del framework.
- **Laravel Queue**: configuración de colas con driver de base de datos para procesos en segundo plano.
- **Laravel Mail / Notifications**: envío de notificaciones por correo, especialmente para códigos temporales de doble factor.
- **Sistema de archivos de Laravel**: manejo de imágenes y archivos almacenados en `storage`, con publicación hacia `public/storage` cuando corresponde.
- **Git**: control de versiones del proyecto.
