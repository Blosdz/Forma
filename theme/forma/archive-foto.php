<?php
get_header();
$n = (max(1, (int) get_query_var('paged')) - 1) * (int) get_query_var('posts_per_page');
?>
<main class="flex-1 bg-light-surface">
  <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
    <?php
    get_template_part('template-parts/topbar', null, ['url' => home_url('/')]);
    get_template_part('template-parts/intro', null, ['antetitulo' => forma('foto_antetitulo'), 'titulo' => forma('foto_titulo'), 'texto' => forma('foto_texto')]);
    ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
      <?php while (have_posts()) : the_post(); $n++; ?>
        <a href="<?php the_permalink(); ?>" class="media-card bg-light-surface-container-lowest rounded-lg p-gutter-sm border border-light-outline-variant/40 flex flex-col gap-gutter-sm hover:bg-light-surface-container transition-colors">
          <?php echo '<div class="h-64 overflow-hidden rounded-md">' . get_the_post_thumbnail(null, 'large', ['class' => 'w-full h-full object-cover']) . '</div>'; ?>
          <div class="p-gutter-xs flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-secondary"><?php echo esc_html(implode(' · ', array_filter([sprintf('%02d', $n), get_post_meta(get_the_ID(), 'forma_etiqueta', true)]))); ?></span>
            <h2 class="font-title text-title-md text-light-on-surface"><?php the_title(); ?></h2>
            <p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html(get_the_excerpt()); ?></p>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  </div>
</main>
<?php get_footer();
