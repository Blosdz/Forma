<?php get_header(); ?>
<main class="flex-1 bg-light-surface">
  <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
    <?php
    get_template_part('template-parts/topbar', null, ['url' => home_url('/')]);
    get_template_part('template-parts/intro', null, ['antetitulo' => forma('video_antetitulo'), 'titulo' => forma('video_titulo'), 'texto' => forma('video_texto')]);
    ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
      <?php while (have_posts()) : the_post(); ?>
        <a href="<?php the_permalink(); ?>" data-preview class="media-card bg-light-surface-container-lowest rounded-lg p-gutter-md border border-light-outline-variant/40 flex flex-col gap-gutter-md hover:bg-light-surface-container transition-colors">
          <?php get_template_part('template-parts/video-thumb', null, ['post' => $post]); ?>
          <div class="flex flex-col gap-gutter-xs">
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
