<?php
// Contenido de ejemplo. Lo ejecuta setup.sh una sola vez (opción forma_seeded).
if (get_option('forma_seeded')) { WP_CLI::log('Contenido ya cargado: no se toca nada.'); return; }
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$must = function ($r) { if (is_wp_error($r)) WP_CLI::error($r->get_error_message()); return $r; };

// Importa un archivo del tema o de demo/ a la biblioteca de medios.
$image = function (string $file, string $alt) use ($must): int {
    $found = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_forma_seed', 'meta_value' => $file, 'fields' => 'ids', 'numberposts' => 1]);
    if ($found) return $found[0];
    $path = is_file("/demo/$file") ? "/demo/$file" : get_theme_file_path("assets/img/$file");
    $up = wp_upload_bits($file, null, file_get_contents($path));
    if ($up['error']) WP_CLI::error($up['error']);
    $id = $must(wp_insert_attachment(['post_title' => $alt, 'post_mime_type' => wp_check_filetype($file)['type'], 'post_status' => 'inherit'], $up['file'], 0, true));
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $up['file']));
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    update_post_meta($id, '_forma_seed', $file);
    return $id;
};

$post = function (string $type, string $title, array $extra = [], int $img = 0) use ($must): int {
    $old = get_page_by_path(sanitize_title($title), OBJECT, $type);
    if ($old && $old->post_type === $type) return $old->ID; // También devuelve adjuntos con el mismo slug.
    $id = $must(wp_insert_post(wp_slash(['post_type' => $type, 'post_title' => $title, 'post_status' => 'publish'] + $extra), true));
    if ($img) set_post_thumbnail($id, $img);
    return $id;
};

// Contenido por defecto de WordPress.
foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $slug => $type) {
    if ($p = get_page_by_path($slug, OBJECT, $type)) wp_delete_post($p->ID, true);
}

$img = [];
foreach ([
    'Interior de estudio creativo con iluminación cálida', 'Mesa junto a un ventanal con luz natural', 'Cámara sobre trípode en un estudio',
    'Rotuladores sobre papeles de colores', 'Cámara de cine antigua', 'Operador de cámara durante un rodaje', 'Escritorio con ordenador y plantas',
    'Pila de revistas con unas gafas encima', 'Retrato de una mujer en su oficina', 'Portátil y cuaderno junto a una ventana',
    'Cuaderno y taza sobre una mesa de madera', 'Cámara réflex en primer plano', 'Rotuladores ordenados por color', 'Sala de reuniones con ventanales',
    'Escritorio blanco minimalista', 'Equipo reunido en torno a una mesa', 'Mujer con tableta en una reunión', 'Detalle de un objetivo fotográfico',
] as $i => $alt) {
    $img[$i] = $image($i ? "img$i.jpg" : 'hero.jpg', $alt);
}
foreach (['showreel' => 'Sesión de moda en un estudio fotográfico', 'proceso' => 'Diseñador trabajando en su estudio', 'recorrido' => 'Oficina abierta vista desde arriba', 'camaras' => 'Rodaje de un anuncio visto desde la mesa de control'] as $v => $alt) {
    $img[$v] = $image("$v.jpg", $alt);
}

$paragraphs = fn(string $text): string => implode("\n\n", array_map(
    fn($t) => str_starts_with($t, '## ')
        ? '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html(substr($t, 3)) . '</h2><!-- /wp:heading -->'
        : '<!-- wp:paragraph --><p>' . esc_html($t) . '</p><!-- /wp:paragraph -->',
    preg_split('/\n\s*\n/', trim($text))
));
$gallery = function (array $ids): string {
    $out = '';
    foreach ($ids as $id) {
        $out .= sprintf('<!-- wp:image {"id":%1$d,"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="%2$s" alt="%3$s" class="wp-image-%1$d"/></figure><!-- /wp:image -->',
            $id, esc_url(wp_get_attachment_image_url($id, 'large')), esc_attr(get_post_meta($id, '_wp_attachment_image_alt', true)));
    }
    return '<!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $out . '</figure><!-- /wp:gallery -->';
};

foreach (['hero_img' => 0, 'estudio_img1' => 1, 'estudio_img2' => 3, 'estudio_img3' => 7, 'banner_img' => 'showreel', 'testi_2_img' => 8] as $mod => $i) {
    if (!get_theme_mod($mod)) set_theme_mod($mod, $img[$i]);
}

foreach ([
    ['Estudio & Luz Natural', 'Serie Editorial', 'Arquitectura interior y mesas de trabajo.', 1, [9, 10], 'Una serie sobre cómo cambia un espacio de trabajo a lo largo del día. Sin focos: solo la luz que entra por la ventana.'],
    ['Composición en Set', 'Dirección de Arte', 'Estilismo, materiales y textura.', 2, [11, 5], 'Preparar el set es decidir qué queda fuera del encuadre. Estas imágenes recogen el montaje antes del primer disparo.'],
    ['Detalles de Producción', 'Archivo Visual', 'Catálogo y pruebas de color.', 3, [12, 17], 'Pruebas de paleta, contraste y materiales que normalmente no salen del estudio.'],
    ['Sistemas Editoriales', 'Identidad', 'Impresos, papelería y maquetas.', 7, [10, 9], 'Referencias impresas y mesas de maquetación: el punto de partida de muchos sistemas de identidad.'],
    ['Atmósfera FORMA', 'Espacio', 'Estudio abierto y sesiones.', 6, [13, 14], 'Los lugares donde se piensa, se discute y se termina cada proyecto.'],
    ['Equipo & Colaboradores', 'Retratos', 'Retratos editoriales con luz de ventana.', 8, [15, 16], 'Retratos en el entorno de trabajo, con luz suave y sin poses forzadas.'],
] as $n => [$t, $label, $text, $i, $more, $body]) {
    $post('foto', $t, [
        'post_excerpt' => $text, 'menu_order' => $n + 1, 'meta_input' => ['forma_etiqueta' => $label],
        'post_content' => $paragraphs($body) . "\n\n" . $gallery(array_map(fn($k) => $img[$k], $more)),
    ], $img[$i]);
}

foreach ([
    ['Showreel 2026', 'showreel', '00:14', 'Compilado anual de dirección de arte, identidad y producción digital.', 'Una sesión de moda en estudio: fondo continuo, luz principal suave y un único color protagonista.'],
    ['Proceso de Dirección', 'proceso', '00:12', 'Cómo planificamos rodajes de marca y secuencias editoriales.', 'Antes de rodar hay muchas horas de mesa: bocetos, referencias y un plan que todo el equipo pueda seguir.'],
    ['Recorrido por el Estudio', 'recorrido', '00:21', 'Un vistazo al espacio de trabajo, equipo y rutinas creativas.', 'Un espacio abierto y con luz natural, pensado para que las conversaciones ocurran sin convocar reuniones.'],
    ['Detrás de Cámaras', 'camaras', '00:13', 'Pruebas de iluminación, montaje y colorización en estudio.', 'Ajustes de luz de color y encuadre en directo, con el material a la vista en el monitor.'],
] as $n => [$t, $file, $time, $text, $body]) {
    $url = wp_get_attachment_url($image("$file.mp4", $t));
    $post('video', $t, [
        'post_excerpt' => $text, 'menu_order' => $n + 1, 'post_content' => $paragraphs($body),
        'meta_input' => ['forma_duracion' => $time, 'forma_url' => $url],
    ], $img[$file]);
}

foreach ([
    ['Dirección Creativa', 'Definimos el lenguaje visual y conceptual que diferencia a cada marca.', 2],
    ['Producción Audiovisual', 'Capturamos piezas en video, cápsulas documentales y campañas visuales.', 5],
    ['Diseño & Estrategia', 'Construimos sistemas digitales escalables desde la arquitectura inicial.', 6],
] as $n => [$t, $text, $i]) {
    $post('servicio', $t, ['post_excerpt' => $text, 'menu_order' => $n + 1], $img[$i]);
}

foreach ([
    ['Sistemas Visuales Editoriales', 'Sistemas', '2026-12-18', 'Cómo estructurar retículas, jerarquías tipográficas y ritmo visual sin perder flexibilidad entre pantallas.', 7, 'Un sistema visual no es una plantilla. Una plantilla resuelve una página; un sistema explica cómo resolver las que todavía no existen.

## Empieza por la retícula

La retícula decide el ritmo antes que el color o la tipografía. Conviene definir pocas columnas, un margen generoso y una única unidad de espacio de la que salgan todas las demás. Si cada separación es múltiplo de esa unidad, las piezas encajan aunque las diseñen personas distintas.

## Tres niveles bastan

La mayoría de los contenidos se ordena con un título, un texto y una nota. Cuando aparece un cuarto o un quinto nivel, suele ser señal de que el contenido necesita edición, no más estilos.

## Deja reglas, no ejemplos

Documenta el porqué de cada decisión: cuándo se rompe la columna, qué imagen puede ocupar todo el ancho, qué nunca se centra. Con esas reglas el sistema sobrevive al cambio de pantalla, de formato y de equipo.

Una buena prueba es entregar el sistema a alguien que no participó en crearlo. Si su primera página parece de la misma familia, funciona.'],
    ['Ritmo Audiovisual en Marca', 'Producción', '2026-12-10', 'Claves para conectar fotografía fija, dirección de arte y cápsulas en video dentro de una misma narrativa.', 4, 'Una marca que publica fotografías por un lado y videos por otro acaba contando dos historias. El ritmo es lo que las une.

## Una sola preproducción

Planificar foto y video en la misma jornada ahorra tiempo, pero sobre todo garantiza que compartan luz, paleta y localización. Basta con una lista de planos común y una columna que indique qué se necesita en cada formato.

## Piensa en secuencias

Una fotografía fija puede ser el primer plano de una cápsula, y un fotograma puede abrir un artículo. Diseñar esas conexiones desde el principio evita forzarlas en el montaje.

## El silencio también cuenta

No todas las piezas necesitan un corte cada dos segundos. Alternar planos largos con detalles breves da respiro y hace que lo importante se note.

Antes de publicar, coloca todas las piezas juntas en una misma pantalla. Si alguna parece de otra marca, es la que hay que revisar.'],
    ['Guía de Dirección Creativa', 'Proceso', '2026-12-02', 'De los primeros bocetos de estructura al lanzamiento digital completo con documentación clara.', 10, 'Dirigir un proyecto creativo consiste en tomar decisiones a tiempo y dejarlas por escrito. Este es el recorrido que seguimos.

## 1. Entender

Reunimos objetivos, público y límites en una sola página. Si no cabe, todavía no está claro. Esa página se aprueba antes de abrir ningún programa de diseño.

## 2. Bocetar

Exploramos la estructura a mano y sin color. En esta fase interesa equivocarse rápido: es más barato descartar diez dibujos que una maqueta terminada.

## 3. Elegir

Presentamos una dirección recomendada y explicamos qué sacrifica. Enseñar cinco opciones equivalentes traslada al cliente una decisión que es nuestra.

## 4. Producir y documentar

Durante la producción anotamos cada decisión que afecte a futuras piezas. Al terminar, esas notas ya son la guía del proyecto.

El lanzamiento no es el final. Reservamos una revisión a las pocas semanas para corregir lo que solo se ve cuando la gente empieza a usarlo.'],
    ['Escala y Contraste en Lectura', 'Tipografía', '2026-11-24', 'Por qué combinar serif editorial y sans geométrica mejora la legibilidad en interfaces limpias.', 9, 'Leer en pantalla exige más que leer en papel. La tipografía puede compensarlo si escala y contraste trabajan juntos.

## Dos familias, dos tareas

Una serif con carácter funciona bien en titulares, donde hay espacio para apreciar sus detalles. Para el texto corrido y los botones, una sans de formas abiertas se mantiene clara en tamaños pequeños.

## Una escala con saltos visibles

Si dos tamaños se parecen demasiado, el lector no percibe jerarquía, solo desorden. Es preferible usar pocos tamaños y que la diferencia entre ellos sea evidente.

## Contraste suficiente

El gris claro sobre blanco resulta elegante en la maqueta y agotador en el móvil a pleno sol. Las pautas de accesibilidad WCAG piden una relación mínima de 4,5 a 1 para el texto normal, y conviene comprobarla siempre.

Por último, cuida el ancho de línea. Entre 50 y 75 caracteres, el ojo encuentra sin esfuerzo el comienzo de la línea siguiente.'],
] as [$t, $cat, $date, $text, $i, $body]) {
    $term = term_exists($cat, 'category') ?: $must(wp_insert_term($cat, 'category'));
    $post('post', $t, [
        'post_excerpt' => $text, 'post_date' => "$date 10:00:00", 'post_category' => [(int) $term['term_id']],
        'post_content' => $paragraphs($body),
    ], $img[$i]);
}

update_option('page_on_front', $post('page', 'Inicio'));
update_option('page_for_posts', $post('page', 'Blog'));
update_option('show_on_front', 'page');

$locations = get_theme_mod('nav_menu_locations', []);
foreach ([
    'explorar' => ['Explorar', ['Inicio' => '', 'Estudio' => '#estudio', 'Servicios' => '#servicios', 'Videos' => '#videos', 'Blog' => '#blog']],
    'recursos' => ['Recursos', ['Metodología' => '#proceso', 'Showreel' => '#videos', 'Guía de Estilo' => '#blog', 'Privacidad' => '#contacto']],
] as $loc => [$name, $items]) {
    if (wp_get_nav_menu_object($name)) continue;
    $menu = $must(wp_create_nav_menu($name));
    foreach ($items as $label => $hash) {
        $must(wp_update_nav_menu_item($menu, 0, ['menu-item-title' => $label, 'menu-item-url' => home_url("/$hash"), 'menu-item-status' => 'publish']));
    }
    $locations[$loc] = $menu;
}
set_theme_mod('nav_menu_locations', $locations);

update_option('forma_seeded', 1);
WP_CLI::success('Contenido de ejemplo cargado.');
