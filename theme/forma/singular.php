<?php
/* Entrada, foto, video o página individual. */
get_header();
the_post();
$type = get_post_type();
$back = ['post' => forma_blog_url(), 'foto' => get_post_type_archive_link('foto'), 'video' => get_post_type_archive_link('video')][$type] ?? home_url('/');
$over = [
    'post'  => implode(' · ', array_filter([forma_category(), get_the_date('d M Y'), forma_minutes() . ' min de lectura'])),
    'foto'  => get_post_meta(get_the_ID(), 'forma_etiqueta', true),
    'video' => get_post_meta(get_the_ID(), 'forma_duracion', true),
][$type] ?? '';
$player = $type === 'video' ? forma_player(get_the_ID()) : '';
?>
<main class="flex-1 bg-light-surface">
  <article class="max-w-5xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
    <?php
    get_template_part('template-parts/topbar', null, ['url' => $back]);
    get_template_part('template-parts/intro', null, ['antetitulo' => $over, 'titulo' => get_the_title(), 'texto' => has_excerpt() ? get_the_excerpt() : '']);
    if ($player) {
        echo '<div class="video-frame rounded-lg overflow-hidden bg-light-primary">' . $player . '</div>'; // HTML generado por WordPress.
    } else {
        the_post_thumbnail('full', ['class' => 'w-full h-auto rounded-lg']);
        if ($type === 'video' && current_user_can('edit_post', get_the_ID())) {
            echo '<p class="font-body text-body-md text-light-error">Falta la URL del video. Añádela en «Datos» al editar. (Solo lo ves tú.)</p>';
        }
    }
    ?>
    <div class="entry font-body text-body-lg text-light-on-surface"><?php the_content(); ?></div>
  </article>
</main>
<?php get_footer();
