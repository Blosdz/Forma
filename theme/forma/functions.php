<?php
defined('ABSPATH') || exit;

/* ---------- Textos e imágenes de Apariencia → Personalizar ---------- */

/** sección => [título, [campo => [etiqueta, tipo, valor por defecto]]] */
function forma_fields(): array {
    return [
        'hero' => ['Portada', [
            'hero_img' => ['Imagen de portada', 'image', 'hero.jpg'],
        ]],
        'estudio' => ['Estudio', [
            'estudio_titulo' => ['Título', 'text', 'Dedicados a dar forma a tus ideas.'],
            'estudio_texto'  => ['Texto', 'textarea', 'En nuestro estudio diseñamos identidades, piezas audiovisuales y experiencias digitales con estructura clara y propósito editorial.'],
            'estudio_boton'  => ['Texto del botón', 'text', 'Sobre Nosotros'],
            'estudio_enlace' => ['Enlace del botón', 'url', '#servicios'],
            'estudio_img1'   => ['Foto izquierda', 'image', 'img1.jpg'],
            'estudio_img2'   => ['Foto derecha superior', 'image', 'img3.jpg'],
            'estudio_img3'   => ['Foto derecha inferior', 'image', 'img7.jpg'],
        ]],
        'servicios' => ['Servicios', [
            'servicios_titulo' => ['Título (las tarjetas se editan en el menú Servicios)', 'text', 'Capacidades pensadas para cada proyecto.'],
        ]],
        'banner' => ['Banner de videos', [
            'banner_img'   => ['Imagen', 'image', 'img5.jpg'],
            'banner_texto' => ['Texto del botón', 'text', 'Videos ↗'],
        ]],
        'proceso' => ['Proceso', [
            'proceso_titulo'   => ['Título', 'text', 'Cómo estructuramos cada proyecto'],
            'proceso_1_titulo' => ['Paso 1: título', 'text', 'Narrativa Clara'],
            'proceso_1_texto'  => ['Paso 1: texto', 'textarea', 'Definimos el mensaje central antes de pasar a la producción visual.'],
            'proceso_2_titulo' => ['Paso 2: título', 'text', 'Diseño & Arquitectura'],
            'proceso_2_texto'  => ['Paso 2: texto', 'textarea', 'Sistemas modulares, tipografía editorial y navegación limpia.'],
            'proceso_3_titulo' => ['Paso 3: título', 'text', 'Publicación Continua'],
            'proceso_3_texto'  => ['Paso 3: texto', 'textarea', 'Acompañamiento editorial en formatos de video, web y blog.'],
        ]],
        'testimonios' => ['Testimonios', [
            'testimonios_titulo' => ['Título', 'text', 'Voces de clientes y notas del estudio'],
            'testi_1_etiqueta'   => ['Izquierda: etiqueta', 'text', 'Blog'],
            'testi_1_nombre'     => ['Izquierda: nombre', 'text', 'Elena & Marcos'],
            'testi_1_detalle'    => ['Izquierda: detalle', 'text', 'Madrid · Estudio Norte'],
            'testi_2_img'        => ['Centro: foto', 'image', 'img8.jpg'],
            'testi_2_cita'       => ['Centro: cita', 'textarea', 'FORMA ordenó nuestra presencia digital y el canal de videos con una claridad que todo el equipo entendió desde el primer día.'],
            'testi_2_autor'      => ['Centro: autor', 'text', 'Sofía Navarro · Directora de Producto'],
            'testi_3_etiqueta'   => ['Derecha: etiqueta', 'text', 'Videos'],
            'testi_3_nombre'     => ['Derecha: nombre', 'text', 'Daniela Ruiz'],
            'testi_3_detalle'    => ['Derecha: detalle', 'text', 'Barcelona · Archivo Visual'],
        ]],
        'cabeceras' => ['Cabeceras de Fotos, Videos y Blog', [
            'foto_antetitulo'  => ['Fotos: antetítulo', 'text', 'Archivo Visual'],
            'foto_titulo'      => ['Fotos: título', 'text', 'Sección de Fotos'],
            'foto_texto'       => ['Fotos: texto', 'textarea', 'Selección de series fotográficas, dirección de arte y registros del estudio.'],
            'video_antetitulo' => ['Videos: antetítulo', 'text', 'Archivo Audiovisual'],
            'video_titulo'     => ['Videos: título', 'text', 'Sección de Videos'],
            'video_texto'      => ['Videos: texto', 'textarea', 'Showreels, cápsulas de dirección creativa y piezas detrás de cámaras.'],
            'blog_antetitulo'  => ['Blog: antetítulo', 'text', 'Cuaderno Editorial'],
            'blog_titulo'      => ['Blog: título', 'text', 'Blog del Estudio'],
            'blog_texto'       => ['Blog: texto', 'textarea', 'Notas, ensayos y guías prácticas sobre diseño editorial, video y sistemas digitales.'],
        ]],
        'contacto' => ['Contacto y pie de página', [
            'boletin_texto' => ['Texto del boletín', 'text', 'Suscríbete a nuestro boletín'],
            'correo'        => ['Correo de contacto', 'email', 'hola@formaestudio.com'],
            'copyright'     => ['Copyright', 'text', '© 2026 FORMA Estudio Creativo. Todos los derechos reservados.'],
        ]],
    ];
}

function forma_default(string $id): string {
    static $defaults = null;
    if ($defaults === null) {
        $defaults = [];
        foreach (forma_fields() as [, $fields]) {
            foreach ($fields as $key => $field) $defaults[$key] = $field[2];
        }
    }
    return $defaults[$id];
}

/** Valor sin escapar: usar siempre con esc_*(). */
function forma(string $id): string {
    return (string) get_theme_mod($id, forma_default($id));
}

/** <img> de un campo de imagen; si no se eligió ninguna, la incluida en el tema. */
function forma_img(string $id, string $class): string {
    $html = wp_get_attachment_image((int) get_theme_mod($id), 'full', false, ['class' => $class]);
    return $html ?: sprintf('<img src="%s" alt="" class="%s">', esc_url(get_theme_file_uri('assets/img/' . forma_default($id))), esc_attr($class));
}

add_action('customize_register', function (WP_Customize_Manager $c) {
    $sanitize = [
        'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field',
        'image' => 'absint', 'email' => 'sanitize_email', 'url' => 'esc_url_raw',
    ];
    $c->add_panel('forma', ['title' => 'Contenido de FORMA', 'priority' => 1]);
    foreach (forma_fields() as $section => [$title, $fields]) {
        $c->add_section("forma_$section", ['title' => $title, 'panel' => 'forma']);
        foreach ($fields as $id => [$label, $type, $default]) {
            $c->add_setting($id, ['default' => $type === 'image' ? 0 : $default, 'sanitize_callback' => $sanitize[$type]]);
            $args = ['label' => $label, 'section' => "forma_$section"];
            if ($type === 'image') {
                $c->add_control(new WP_Customize_Media_Control($c, $id, $args + ['mime_type' => 'image']));
            } else {
                // "text" también para url: el campo admite anclas como #servicios.
                $c->add_control($id, $args + ['type' => $type === 'url' ? 'text' : $type]);
            }
        }
    }
});

/* ---------- Tema y tipos de contenido ---------- */

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['gallery', 'caption', 'style', 'script']);
    register_nav_menus(['explorar' => 'Pie de página: columna 1', 'recursos' => 'Pie de página: columna 2']);
});

add_action('init', function () {
    $labels = fn($plural, $singular) => [
        'name' => $plural, 'singular_name' => $singular, 'add_new_item' => "Añadir: $singular",
        'edit_item' => "Editar: $singular", 'all_items' => $plural,
    ];
    $media = ['public' => true, 'show_in_rest' => true, 'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes']];
    register_post_type('foto', $media + ['labels' => $labels('Fotos', 'Foto'), 'has_archive' => 'fotos', 'rewrite' => ['slug' => 'fotos'], 'menu_icon' => 'dashicons-format-gallery', 'menu_position' => 5]);
    register_post_type('video', $media + ['labels' => $labels('Videos', 'Video'), 'has_archive' => 'videos', 'rewrite' => ['slug' => 'videos'], 'menu_icon' => 'dashicons-video-alt3', 'menu_position' => 6]);
    register_post_type('servicio', [
        'labels' => $labels('Servicios', 'Servicio'), 'public' => false, 'show_ui' => true,
        'supports' => ['title', 'excerpt', 'thumbnail', 'page-attributes'], 'menu_icon' => 'dashicons-star-filled', 'menu_position' => 7,
    ]);
    // Datos personales: solo administradores, sin alta manual.
    register_post_type('suscriptor', [
        'labels' => $labels('Suscriptores', 'Suscriptor'), 'public' => false, 'show_ui' => true,
        'supports' => ['title'], 'menu_icon' => 'dashicons-email', 'map_meta_cap' => true,
        'capabilities' => ['create_posts' => 'do_not_allow'] + array_fill_keys([
            'edit_posts', 'edit_others_posts', 'edit_private_posts', 'edit_published_posts', 'publish_posts', 'read_private_posts',
            'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts',
        ], 'manage_options'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('forma-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=Raleway:wght@400;500;600&family=Spline+Sans+Mono&display=swap', [], null);
    wp_enqueue_style('forma-icons', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block', [], null);
    foreach (['css' => 'wp_enqueue_style', 'js' => 'wp_enqueue_script'] as $ext => $enqueue) {
        $enqueue('forma', get_theme_file_uri("assets/main.$ext"), [], (string) filemtime(get_theme_file_path("assets/main.$ext")), $ext === 'js' ? true : 'all');
    }
});

/** Primero el campo "Orden"; a igual orden, lo más reciente. */
const FORMA_ORDER = ['menu_order' => 'ASC', 'date' => 'DESC'];

add_action('pre_get_posts', function (WP_Query $q) {
    if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive(['foto', 'video'])) {
        $q->set('orderby', FORMA_ORDER);
        $q->set('posts_per_page', 12);
    }
});

function forma_latest(string $type, int $n = 3): array {
    return get_posts(['post_type' => $type, 'numberposts' => $n, 'orderby' => $type === 'post' ? 'date' : FORMA_ORDER]);
}

function forma_blog_url(): string {
    return get_permalink((int) get_option('page_for_posts')) ?: home_url('/');
}

function forma_minutes($post = null): int {
    $words = preg_split('/\s+/u', trim(wp_strip_all_tags(get_post_field('post_content', $post))), -1, PREG_SPLIT_NO_EMPTY);
    return max(1, (int) ceil(count($words) / 200));
}

function forma_category($post = null): string {
    return get_the_category($post ? $post->ID : false)[0]->name ?? '';
}

add_filter('nav_menu_link_attributes', function (array $atts, $item, $args) {
    if (in_array($args->theme_location, ['explorar', 'recursos'], true)) {
        $atts['class'] = 'font-body text-body-md text-light-on-surface-variant hover:text-light-on-surface';
    }
    return $atts;
}, 10, 3);

/* ---------- Datos extra de fotos y videos ---------- */

function forma_meta_fields(string $type): array {
    return [
        'foto'  => ['forma_etiqueta' => 'Etiqueta (ej. Serie Editorial)'],
        'video' => ['forma_url' => 'URL del video (YouTube, Vimeo o archivo de Medios)', 'forma_duracion' => 'Duración (ej. 02:34)'],
    ][$type] ?? [];
}

add_action('add_meta_boxes', function (string $type) {
    if (!forma_meta_fields($type)) return;
    add_meta_box('forma_meta', 'Datos', function (WP_Post $post) {
        wp_nonce_field('forma_meta', 'forma_meta_nonce');
        foreach (forma_meta_fields($post->post_type) as $key => $label) {
            printf('<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%1$s" value="%3$s"></p>',
                esc_attr($key), esc_html($label), esc_attr(get_post_meta($post->ID, $key, true)));
        }
    }, $type, 'side', 'high');
});

add_action('save_post', function (int $id, WP_Post $post) {
    if (!wp_verify_nonce(sanitize_key($_POST['forma_meta_nonce'] ?? ''), 'forma_meta') || !current_user_can('edit_post', $id)) return;
    foreach (forma_meta_fields($post->post_type) as $key => $label) {
        if (!isset($_POST[$key]) || !is_string($_POST[$key])) continue;
        $value = wp_unslash($_POST[$key]);
        update_post_meta($id, $key, wp_slash($key === 'forma_url' ? esc_url_raw(trim($value)) : sanitize_text_field($value)));
    }
}, 10, 2);

function forma_is_video_file(string $url): bool {
    return in_array(wp_check_filetype((string) strtok($url, '?'))['ext'], wp_get_video_extensions(), true);
}

/** Vista previa muda para tarjetas; solo con archivos propios (YouTube y Vimeo no la permiten). main.js la activa. */
function forma_preview(int $id): string {
    $url = (string) get_post_meta($id, 'forma_url', true);
    if (!forma_is_video_file($url)) return '';
    return sprintf('<video class="preview" src="%s" muted loop playsinline preload="none" tabindex="-1" aria-hidden="true"></video>', esc_url($url));
}

/** Reproductor del video, o cadena vacía si no hay URL válida. */
function forma_player(int $id): string {
    $url = get_post_meta($id, 'forma_url', true);
    if (!$url) return '';
    if (forma_is_video_file($url)) {
        return sprintf('<video controls playsinline preload="metadata" src="%s" poster="%s"></video>', esc_url($url), esc_url(get_the_post_thumbnail_url($id, 'large') ?: ''));
    }
    // WP_Embed guarda en caché la respuesta de oEmbed.
    global $wp_embed;
    return $wp_embed->shortcode([], $url);
}

/* ---------- Boletín ---------- */

// ponytail: sin límite de envíos por IP; añadir captcha o límite si llega spam.
function forma_subscribe(): void {
    check_admin_referer('forma_boletin');
    $email = is_string($_POST['email'] ?? null) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $result = 'error';
    if (!empty($_POST['web'])) {
        $result = 'ok'; // Campo trampa: el bot cree que funcionó.
    } elseif (is_email($email)) {
        $email = strtolower($email);
        $exists = get_posts(['post_type' => 'suscriptor', 'title' => $email, 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1]);
        // Mismo mensaje si ya existe, para no revelar quién está suscrito.
        $result = $exists || wp_insert_post(['post_type' => 'suscriptor', 'post_title' => $email, 'post_status' => 'private']) ? 'ok' : 'error';
    }
    wp_safe_redirect(add_query_arg('boletin', $result, wp_get_referer() ?: home_url('/')) . '#contacto');
    exit;
}
add_action('admin_post_forma_boletin', 'forma_subscribe');
add_action('admin_post_nopriv_forma_boletin', 'forma_subscribe');
