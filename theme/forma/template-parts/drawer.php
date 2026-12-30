<?php
$drawer_head = function (string $icon, string $title, string $url, bool $arrows = false) { ?>
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true"><?php echo esc_html($icon); ?></span>
      <h2 class="font-headline text-headline-md text-light-on-surface"><?php echo esc_html($title); ?></h2>
    </div>
    <div class="flex items-center gap-gutter-sm">
    <?php if ($arrows) : ?>
      <button type="button" data-prev aria-label="Anterior" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors hover:bg-light-surface-container disabled:opacity-40"><span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span></button>
      <button type="button" data-next aria-label="Siguiente" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors hover:bg-light-surface-container disabled:opacity-40"><span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span></button>
    <?php endif; ?>
    <a href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr("Ver más: $title"); ?>" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-sm bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
      <span>Ver más</span>
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
    </a>
    </div>
  </div>
<?php };
$card = 'media-card flex-none w-full sm:w-[calc((100%-32px)/3)] snap-start bg-light-surface-container-lowest rounded-lg p-gutter-sm border border-light-outline-variant/40 flex flex-col gap-gutter-sm hover:bg-light-surface-container transition-colors';
?>
<dialog id="menu-drawer" aria-label="Menú principal con carrete de fotos, videos y blog" class="fixed inset-0 m-0 p-0 border-0 w-full h-full max-w-none max-h-none overflow-y-auto bg-light-surface">
  <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-lg flex flex-col gap-gutter-xl min-h-screen">
    <div class="flex items-center justify-between border-b border-light-outline-variant/50 pb-gutter-md">
      <span class="font-display text-title-lg text-light-on-surface"><?php bloginfo('name'); ?></span>
      <button id="close-menu-btn" type="button" aria-label="Cerrar menú" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <section data-carousel aria-label="Carrete de Fotos" class="bg-light-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
      <?php $drawer_head('photo_library', 'Carrete de Fotos', get_post_type_archive_link('foto'), true); ?>
      <div data-track class="flex gap-gutter-md overflow-x-auto snap-x snap-mandatory">
        <?php foreach (forma_latest('foto', 8) as $p) : ?>
          <a href="<?php echo esc_url(get_permalink($p)); ?>" class="<?php echo esc_attr($card); ?>">
            <?php echo '<div class="h-36 overflow-hidden rounded-md">' . get_the_post_thumbnail($p, 'medium_large', ['class' => 'w-full h-full object-cover']) . '</div>'; ?>
            <div class="px-gutter-xs pb-gutter-xs">
              <h3 class="font-title text-title-md text-light-on-surface"><?php echo esc_html(get_the_title($p)); ?></h3>
              <p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html(get_post_meta($p->ID, 'forma_etiqueta', true)); ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section data-carousel aria-label="Carrete de Videos" class="bg-light-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
      <?php $drawer_head('play_circle', 'Carrete de Videos', get_post_type_archive_link('video'), true); ?>
      <div data-track class="flex gap-gutter-md overflow-x-auto snap-x snap-mandatory">
        <?php foreach (forma_latest('video', 8) as $p) : ?>
          <a href="<?php echo esc_url(get_permalink($p)); ?>" data-preview class="<?php echo esc_attr($card); ?>">
            <?php get_template_part('template-parts/video-thumb', null, ['post' => $p, 'small' => true]); ?>
            <div class="px-gutter-xs pb-gutter-xs">
              <h3 class="font-title text-title-md text-light-on-surface"><?php echo esc_html(get_the_title($p)); ?></h3>
              <p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html(wp_trim_words(get_the_excerpt($p), 8)); ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section aria-label="Espacio de Blog" class="flex flex-col gap-gutter-md pb-gutter-lg">
      <?php $drawer_head('article', forma('blog_titulo'), forma_blog_url()); ?>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
        <?php foreach (forma_latest('post') as $p) : ?>
          <a href="<?php echo esc_url(get_permalink($p)); ?>" class="h-full bg-light-surface-container-lowest rounded-lg p-gutter-lg border border-light-outline-variant/50 flex flex-col justify-between gap-gutter-md hover:bg-light-surface-container transition-colors">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider"><?php echo esc_html(forma_category($p)); ?></span>
              <h3 class="font-title text-title-md text-light-on-surface"><?php echo esc_html(get_the_title($p)); ?></h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html(wp_trim_words(get_the_excerpt($p), 14)); ?></p>
            </div>
            <span class="font-label text-label-sm text-light-primary">Leer artículo · <?php echo (int) forma_minutes($p); ?> min</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</dialog>
