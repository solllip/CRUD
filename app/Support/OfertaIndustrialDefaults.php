<?php

namespace App\Support;

class OfertaIndustrialDefaults
{
    public static function sections(): array
    {
        return [
            'hero' => [
                'titulo' => 'Infraestructura industrial lista para crecer',
                'descripcion' => 'Yucatán ofrece una red competitiva de parques, naves, suelo industrial y conectividad estratégica para empresas que buscan instalarse, expandirse o relocalizar operaciones en el sureste de México.',
                'imagen' => 'assets/img/oferta/hero.jpg',
                'boton_primario_texto' => 'Explorar oferta industrial',
                'boton_primario_url' => '#oferta-industrial',
                'boton_secundario_texto' => 'Contactar al equipo de inversión',
                'boton_secundario_url' => '/contacto',
                'orden' => 10,
            ],
            'red_industrial' => [
                'titulo' => 'Una red industrial',
                'titulo_resaltado' => 'conectada',
                'subtitulo' => 'Desde manufactura y logística hasta agroindustria, energía, tecnología y proveeduría especializada.',
                'descripcion' => 'Yucatán combina ubicación estratégica, estabilidad, conectividad logística y disponibilidad de espacios industriales para impulsar proyectos de manufactura, logística, agroindustria, energía, tecnología y proveeduría especializada.',
                'orden' => 20,
                'items' => [
                    ['valor' => '+12', 'titulo' => 'Parques industriales', 'descripcion' => 'Espacios preparados para manufactura, logística, almacenamiento y operaciones productivas.', 'orden' => 10],
                    ['valor' => '+10', 'titulo' => 'Polos del bienestar', 'descripcion' => 'Zonas con potencial para detonar desarrollo económico, empleo e inversión regional.', 'orden' => 20],
                    ['valor' => '+1,200 m²', 'titulo' => 'Espacios industriales disponibles', 'descripcion' => 'Lotes, naves y reservas territoriales con vocación productiva.', 'orden' => 30],
                    ['valor' => '+1,200 m²', 'titulo' => 'Municipios estratégicos', 'descripcion' => 'Ubicaciones con conectividad, servicios y potencial para nuevos proyectos.', 'orden' => 40],
                ],
            ],
            'ubicaciones' => [
                'titulo' => 'Ubicaciones estratégicas',
                'titulo_resaltado' => 'para invertir',
                'subtitulo' => 'Explora la distribución de parques industriales, polos de desarrollo, naves, reservas territoriales y puntos logísticos clave en Yucatán.',
                'descripcion' => 'El mapa permite identificar oportunidades de ubicación según vocación productiva, conectividad, disponibilidad y cercanía con infraestructura logística.',
                'imagen' => 'assets/img/oferta/map.jpg',
                'orden' => 30,
                'items' => [
                    ['titulo' => 'Todos', 'categoria' => 'todos', 'orden' => 10],
                    ['titulo' => 'Parques Ind', 'categoria' => 'parques', 'orden' => 20],
                    ['titulo' => 'Polos', 'categoria' => 'polos', 'orden' => 30],
                    ['titulo' => 'Naves', 'categoria' => 'naves', 'orden' => 40],
                    ['titulo' => 'Reservas', 'categoria' => 'reservas', 'orden' => 50],
                    ['titulo' => 'Logística', 'categoria' => 'logistica', 'orden' => 60],
                    ['titulo' => 'Puertos', 'categoria' => 'puertos', 'orden' => 70],
                ],
            ],
            'espacios' => [
                'titulo' => '¿Qué tipo de espacio necesitas?',
                'orden' => 40,
                'items' => [
                    ['titulo' => 'Parques industriales', 'descripcion' => 'Espacios diseñados para recibir operaciones productivas, logísticas y de proveeduría, con acceso a servicios e infraestructura para la expansión empresarial.', 'icono' => 'building', 'boton_texto' => 'Ver parques disponibles', 'boton_url' => '#ubicaciones-industriales', 'columnas' => 1, 'orden' => 10],
                    ['titulo' => 'Naves industriales', 'descripcion' => 'Alternativas para empresas que buscan iniciar operaciones con mayor rapidez, reducir tiempos de instalación y acceder a ubicaciones funcionales.', 'icono' => 'warehouse', 'boton_texto' => 'Ver naves disponibles', 'boton_url' => '#ubicaciones-industriales', 'columnas' => 1, 'orden' => 20],
                    ['titulo' => 'Reservas territoriales', 'descripcion' => 'Suelo con vocación industrial para proyectos de mayor escala, expansión futura o desarrollos especializados.', 'icono' => 'map', 'boton_texto' => 'Consultar disponibilidad', 'boton_url' => '/contacto', 'columnas' => 1, 'orden' => 30],
                    ['titulo' => 'Polos de desarrollo', 'descripcion' => 'Ubicaciones con potencial para detonar inversión, empleo y crecimiento regional bajo una visión de desarrollo ordenado.', 'icono' => 'network', 'boton_texto' => 'Más información', 'boton_url' => '/contacto', 'columnas' => 1, 'orden' => 40],
                    ['titulo' => 'Espacios logísticos', 'descripcion' => 'Zonas conectadas a infraestructura carretera, portuaria y aeroportuaria para facilitar distribución, almacenamiento y movimiento de mercancías.', 'icono' => 'truck', 'boton_texto' => 'Explorar opciones', 'boton_url' => '#ubicaciones-industriales', 'columnas' => 2, 'orden' => 50],
                ],
            ],
            'conectividad' => [
                'titulo' => 'Conectividad para competir',
                'titulo_resaltado' => 'desde el sureste de México',
                'subtitulo' => 'Yucatán conecta a las empresas con mercados nacionales e internacionales a través de infraestructura carretera, portuaria, aeroportuaria y ferroviaria en expansión.',
                'descripcion' => 'Su ubicación en la Península de Yucatán fortalece el acceso a rutas comerciales, cadenas de suministro regionales y oportunidades vinculadas al nearshoring.',
                'orden' => 50,
                'items' => [
                    ['titulo' => 'Puerto Progreso', 'descripcion' => 'Conexión marítima para comercio, carga y operaciones logísticas. A [X km] al norte de Mérida', 'icono' => 'port', 'columnas' => 1, 'orden' => 10],
                    ['titulo' => 'Aeropuerto Intl. de Mérida', 'descripcion' => 'Conectividad aérea para negocios, talento y movilidad empresarial.', 'icono' => 'plane', 'columnas' => 1, 'orden' => 20],
                    ['titulo' => 'Red carretera regional', 'descripcion' => 'Vinculación con Mérida, Progreso, Valladolid, Cancún, Campeche y el sureste.', 'icono' => 'road', 'columnas' => 1, 'orden' => 30],
                    ['titulo' => 'Proyectos estratégicos', 'descripcion' => 'Infraestructura del Renacimiento Maya para fortalecer movilidad, logística y desarrollo productivo.', 'icono' => 'plane', 'columnas' => 1, 'orden' => 40],
                    ['titulo' => 'T-MEC / USMCA', 'descripcion' => 'Acceso preferencial a mercados de EE.UU. y Canadá.', 'icono' => 'plane', 'columnas' => 1, 'orden' => 50],
                ],
            ],
            'cta' => [
                'titulo' => 'Encuentra la ubicación ideal para tu próximo proyecto',
                'descripcion' => 'Nuestro equipo puede ayudarte a identificar espacios industriales, opciones de instalación y oportunidades de expansión de acuerdo con las necesidades de tu empresa.',
                'imagen' => 'assets/img/home/Section 13.png',
                'boton_primario_texto' => 'Solicitar información',
                'boton_primario_url' => '/contacto',
                'boton_secundario_texto' => 'Agendar una reunión',
                'boton_secundario_url' => '/contacto',
                'orden' => 60,
            ],
        ];
    }
}
