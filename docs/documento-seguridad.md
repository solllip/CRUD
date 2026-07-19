# Documento de seguridad - Invest Yucatán

## Introducción

El proyecto Invest Yucatán incorpora controles de seguridad propios de Laravel y medidas específicas para proteger el panel administrativo, los formularios de gestión de contenido y el manejo de usuarios internos. La seguridad se apoya principalmente en validación del lado servidor, protección CSRF, autenticación con sesión, doble factor por correo y uso de mecanismos nativos del framework.

## 8. Seguridad implementada

### Validación de formularios

Los formularios administrativos validan la información en los controladores antes de guardar datos en la base de datos. Se utilizan reglas de Laravel como campos requeridos, formato de correo, URLs válidas, límites de longitud, confirmación de contraseña, unicidad de registros, validación de arreglos, validación de imágenes y tamaños máximos de archivo.

Esta validación está presente en módulos como login, verificación de doble factor, usuarios, hero, banners, conectividad, indicadores, bloques, beneficios, sectores, blog, empresas de inicio y ajustes de idiomas. Con esto se reduce el riesgo de datos incompletos, inválidos o con formato inesperado.

### Protección CSRF

Los formularios del panel administrativo y formularios públicos que envían datos incluyen el token CSRF mediante `@csrf`. Laravel valida estos tokens en solicitudes `POST`, `PUT` y `DELETE`, evitando que terceros ejecuten acciones no autorizadas desde otro sitio en nombre de un usuario autenticado.

Además, los layouts administrativos exponen el token CSRF en una meta etiqueta para que las solicitudes JavaScript internas puedan enviarlo de forma controlada cuando sea necesario.

### Sanitización y salida segura de datos

El proyecto usa Blade como motor de plantillas, que escapa automáticamente las variables impresas con la sintaxis estándar `{{ }}`. En contenidos de texto multilínea del sitio público se usa el patrón `nl2br(e(...))`, lo que conserva saltos de línea y evita la inyección directa de HTML no deseado.

Los datos recibidos también se restringen mediante validación de tipo y formato antes de persistirse. Para contenido enriquecido administrado con editor WYSIWYG, el acceso queda limitado al panel autenticado; si en el futuro se permite edición por usuarios no confiables, se recomienda incorporar una sanitización HTML estricta del lado servidor.

### Manejo de sesiones

El panel administrativo utiliza autenticación por sesiones de Laravel. Al iniciar el flujo de acceso, la sesión se regenera para disminuir el riesgo de fijación de sesión. El cierre de sesión invalida la sesión activa y regenera el token CSRF.

El proyecto configura el driver de sesión en base de datos, permitiendo registrar datos como usuario asociado, dirección IP, agente de usuario, última actividad y payload de sesión. Esto facilita una gestión persistente de sesiones según el entorno de despliegue.

### Roles y permisos

Actualmente el proyecto no implementa un sistema granular de roles o permisos. La autorización principal se basa en que el usuario exista en el módulo interno de usuarios y esté autenticado para acceder a las rutas del panel administrativo protegidas por middleware `auth`.

El alta de usuarios se realiza únicamente desde el panel administrativo; no existe registro público. Como medida adicional, el sistema impide que un usuario elimine su propia cuenta desde el módulo de usuarios.

### Autenticación y doble factor

El acceso administrativo cuenta con login por correo y contraseña, validación de credenciales y un segundo paso de verificación por código temporal enviado por correo. El código de doble factor se guarda hasheado, tiene una vigencia de 10 minutos y se elimina después de una verificación exitosa.

También existe autenticación con Google mediante Laravel Socialite, pero solo para correos que ya estén registrados como usuarios internos. Esto evita que una cuenta de Google no autorizada cree acceso automáticamente al panel.

### Contraseñas y datos sensibles

Las contraseñas se almacenan utilizando hashing mediante Laravel. En el modelo de usuario, los campos sensibles como `password` y `remember_token` se ocultan en serializaciones. Las credenciales externas, como Google OAuth, correo SMTP y servicios cloud, se configuran mediante variables de entorno y no deben colocarse directamente en el código fuente.

### Medidas para evitar vulnerabilidades

- **Control de acceso**: las rutas administrativas se agrupan bajo middleware `auth`.
- **CSRF**: todos los formularios sensibles usan token CSRF.
- **XSS**: las salidas Blade se escapan por defecto y los textos públicos relevantes usan `e()`.
- **Mass assignment**: los modelos definen campos asignables para limitar qué atributos pueden guardarse masivamente.
- **Subida de archivos**: los controladores validan imágenes y tamaño máximo antes de almacenar archivos.
- **Sesiones seguras**: se regenera la sesión al iniciar autenticación y se invalida al cerrar sesión.
- **2FA**: los códigos temporales se almacenan hasheados, expiran y se limpian después de usarse.
- **OAuth controlado**: Google login no registra usuarios nuevos; solo vincula usuarios existentes.
- **Protección de usuarios**: se evita la eliminación de la cuenta autenticada por el propio usuario.

## Recomendaciones de mejora

- Incorporar roles y permisos granulares si se requiere diferenciar administradores, editores y usuarios de solo lectura.
- Agregar sanitización HTML del lado servidor para todo contenido enriquecido si el editor WYSIWYG queda disponible para usuarios con distintos niveles de confianza.
- Configurar cookies seguras (`secure`, `http_only`, `same_site`) de acuerdo con el entorno productivo y uso obligatorio de HTTPS.
- Añadir límites de intentos o rate limiting específico al login y al reenvío de códigos 2FA.
