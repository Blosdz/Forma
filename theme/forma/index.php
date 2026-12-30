<?php
/* Blog, categorías, búsqueda y 404. */
get_header();
if (is_home()) {
    $intro = ['antetitulo' => forma('blog_antetitulo'), 'titulo' => forma('blog_titulo'), 'texto' => forma('blog_texto')];
} else {
    $title = is_404() ? 'Página no encontrada' : (is_search() ? 'Resultados: ' . get_search_query(false) : wp_strip_all_tags(get_the_archive_title()));
    $intro = ['antetitulo' => '', 'titulo' => $title, 'texto' => have_posts() ? '' : 'No hay nada por aquí.'];
}
?>
<main class="flex-1 bg-light-surface">
  <div class="max-w-5xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
    <?php
    get_template_part('template-parts/topbar', null, ['url' => home_url('/')]);
    get_template_part('template-parts/intro', null, $intro);
    ?>
    <div class="flex flex-col gap-gutter-md">
      <?php while (have_posts()) : the_post(); ?>
        <a href="<?php the_permalink(); ?>" class="bg-light-surface-container-lowest rounded-lg p-gutter-lg border border-light-outline-variant/40 flex flex-col md:flex-row md:items-center justify-between gap-gutter-md hover:bg-light-surface-container transition-colors">
          <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider"><?php echo esc_html(implode(' · ', array_filter([forma_category(), forma_minutes() . ' min de lectura']))); ?></span>
            <h2 class="font-display text-title-lg text-light-on-surface"><?php the_title(); ?></h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html(get_the_excerpt()); ?></p>
          </div>
          <span class="font-label text-label-sm text-light-primary shrink-0"><?php echo esc_html(get_the_date('d M Y')); ?></span>
        </a>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  </div>
</main>
<?php get_footer();
