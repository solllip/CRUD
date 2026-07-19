# Documento de módulos desarrollados - Invest Yucatán

## Introducción

El proyecto Invest Yucatán se organiza en módulos públicos y administrativos que permiten presentar información estratégica del estado y gestionar el contenido editable desde un panel interno. Los módulos desarrollados combinan páginas informativas, contenido dinámico administrable, autenticación segura y funcionalidades de soporte para la operación del sitio.

## 7. Módulos desarrollados

### Home

Módulo principal del sitio público. Presenta la propuesta de valor de Yucatán mediante hero principal, banners, ubicación geográfica, conectividad, indicadores, beneficios, talento, empresas destacadas y secciones informativas administrables. Parte de su contenido se obtiene desde modelos como `HeroInicio`, `BannerInicio`, `Conectividad`, `Indicador`, `Bloque`, `Beneficio` y secciones de empresas de inicio.

### Sectores

Módulo público y administrativo para mostrar los sectores estratégicos de inversión. Permite listar sectores, consultar el detalle mediante `slug` y administrar información textual, imágenes, tarjetas, carruseles y contenido por sección desde el panel. Incluye sectores como aeroespacial y agroindustrias, además de una estructura flexible para agregar o editar contenido sectorial.

### Inversiones

Módulo orientado a comunicar información relevante para inversionistas. Integra páginas públicas como incentivos, oferta industrial y contenido relacionado con las ventajas competitivas del estado. Su objetivo es explicar beneficios, oportunidades, infraestructura, conectividad y condiciones que facilitan la toma de decisiones de inversión en Yucatán.

### Noticias

Módulo de blog/noticias con vista pública y administración interna. Permite publicar artículos, definir `slug`, imágenes, contenido enriquecido, estado de publicación y fecha de publicación. También incluye ajustes generales del blog para mantener una sección informativa actualizada y alineada con la comunicación institucional.

### Contacto

Módulo público destinado a facilitar la comunicación con visitantes, prospectos e inversionistas. Presenta una página de contacto con estructura visual propia, integrada al layout general del sitio y orientada a canalizar solicitudes de información.

### Administrador

Módulo interno ubicado bajo el prefijo `/admin0426`. Incluye autenticación tradicional, acceso con Google para usuarios existentes, verificación de doble factor por correo y cierre de sesión. Desde este panel se administran los contenidos principales del sitio: home, banners, conectividad, indicadores, bloques, beneficios, empresas de inicio, sectores, noticias, ajustes de idiomas, perfil y usuarios.

### Usuarios y seguridad

Módulo administrativo para gestionar usuarios internos. Permite crear, editar, listar y eliminar usuarios, además de actualizar el perfil propio. Incluye campos y flujo de seguridad para Google OAuth, avatar de Google, verificación de correo y códigos temporales de doble factor.

### Conectividad

Módulo administrable que gestiona información de conectividad marítima, aérea, ferroviaria y carretera. Permite editar datos, imágenes y orden de elementos para mostrar en el home la infraestructura logística y enlaces estratégicos de Yucatán.

### Indicadores y beneficios

Módulos de administración para actualizar indicadores, líneas de tiempo, beneficios y bloques informativos. Estos contenidos alimentan secciones públicas del home y permiten mantener actualizada la información de competitividad, desarrollo económico, talento, infraestructura y ventajas del estado.

### Ajustes del sitio e idiomas

Módulo administrativo para configurar opciones generales del sitio, especialmente idiomas habilitados para la experiencia pública. Se complementa con la integración de Google Translate Website Element en el layout público.

### Búsqueda administrativa

Módulo de búsqueda interna para el panel administrativo. Permite consultar accesos o secciones relacionadas con términos clave y facilita la navegación del usuario administrador dentro del sistema.
