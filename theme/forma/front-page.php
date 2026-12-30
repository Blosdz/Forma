<?php
get_header();
$h2 = 'font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance';
?>
<main id="landing-main" class="flex-1">

  <section id="estudio" class="max-w-5xl mx-auto px-gutter-lg py-section">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
      <div class="md:col-span-3 flex justify-center md:justify-start">
        <?php echo forma_img('estudio_img1', 'w-40 h-52 object-cover rounded-lg shadow-sm'); ?>
      </div>
      <div class="md:col-span-5 flex flex-col items-start gap-gutter-md">
        <h2 class="<?php echo esc_attr($h2); ?>"><?php echo esc_html(forma('estudio_titulo')); ?></h2>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose"><?php echo nl2br(esc_html(forma('estudio_texto'))); ?></p>
        <?php if (forma('estudio_boton')) : ?>
          <a href="<?php echo esc_url(forma('estudio_enlace')); ?>" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded-sm bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container"><?php echo esc_html(forma('estudio_boton')); ?></a>
        <?php endif; ?>
      </div>
      <div class="md:col-span-4 flex flex-col items-end gap-gutter-md">
        <?php
        echo forma_img('estudio_img2', 'w-48 h-32 object-cover rounded-lg shadow-sm');
        echo forma_img('estudio_img3', 'w-40 h-44 object-cover rounded-lg shadow-sm -mt-4 mr-4');
        ?>
      </div>
    </div>
  </section>

  <section id="servicios" data-carousel class="max-w-6xl mx-auto px-gutter-lg py-section">
    <div class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-xl">
      <h2 class="<?php echo esc_attr($h2); ?> max-w-md"><?php echo esc_html(forma('servicios_titulo')); ?></h2>
      <div class="flex items-center gap-gutter-sm">
        <button data-prev type="button" aria-label="Servicio anterior" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors hover:bg-light-surface-container disabled:opacity-40">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        </button>
        <button data-next type="button" aria-label="Siguiente servicio" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-primary text-light-on-primary transition-colors hover:bg-light-primary-container disabled:opacity-40">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </button>
      </div>
    </div>
    <div data-track tabindex="0" role="region" aria-label="Servicios" class="flex gap-gutter-lg overflow-x-auto snap-x snap-mandatory">
      <?php foreach (forma_latest('servicio', -1) as $p) : ?>
        <article class="media-card flex flex-col gap-gutter-md w-full md:w-[calc((100%-48px)/3)] shrink-0 snap-start">
          <?php echo '<div class="h-80 overflow-hidden rounded-lg">' . get_the_post_thumbnail($p, 'large', ['class' => 'w-full h-full object-cover']) . '</div>'; ?>
          <div class="flex flex-col gap-gutter-xs">
            <h3 class="font-title text-title-md text-light-on-surface"><?php echo esc_html(get_the_title($p)); ?></h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html($p->post_excerpt); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="videos" class="max-w-6xl mx-auto px-gutter-lg py-gutter-lg">
    <div data-preview class="relative w-full rounded-xl overflow-hidden bg-light-primary">
      <?php echo forma_img('banner_img', 'w-full h-80 md:h-[440px] object-cover opacity-90'); ?>
      <?php foreach (forma_latest('video', 1) as $p) echo forma_preview($p->ID); ?>
      <div class="absolute inset-0 bg-light-primary/25 flex items-center justify-center">
        <a href="<?php echo esc_url(get_post_type_archive_link('video')); ?>" class="w-28 h-28 rounded-full bg-light-primary text-light-on-primary flex flex-col items-center justify-center gap-gutter-xs text-center p-gutter-sm shadow-lg transition-transform duration-state-change hover:scale-105">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">play_arrow</span>
          <span class="font-label text-label-sm uppercase tracking-wider"><?php echo esc_html(forma('banner_texto')); ?></span>
        </a>
      </div>
    </div>
  </section>

  <section id="proceso" class="max-w-6xl mx-auto px-gutter-lg py-section">
    <h2 class="<?php echo esc_attr($h2); ?> text-center max-w-xl mx-auto mb-gutter-xl"><?php echo esc_html(forma('proceso_titulo')); ?></h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
      <?php foreach ([1, 2, 3] as $i) : ?>
        <article class="h-full bg-light-surface-container-lowest rounded-lg p-gutter-lg border border-light-outline-variant/40 flex flex-col justify-between gap-gutter-xl">
          <header class="flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-lg text-light-on-surface"><?php echo esc_html(forma("proceso_{$i}_titulo")); ?></h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty"><?php echo esc_html(forma("proceso_{$i}_texto")); ?></p>
          </header>
          <div class="flex justify-end">
            <span class="font-headline text-display-lg text-light-primary/60 tabular-nums">0<?php echo (int) $i; ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php
  $side = function (int $i, string $bg, string $icon) { ?>
    <article class="lg:col-span-3 <?php echo esc_attr($bg); ?> text-light-on-primary rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-lg min-h-[220px]">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-sm uppercase tracking-wider text-light-on-primary-container"><?php echo esc_html(forma("testi_{$i}_etiqueta")); ?></span>
        <span class="material-symbols-outlined text-title-md text-light-on-primary" aria-hidden="true"><?php echo esc_html($icon); ?></span>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <h3 class="font-title text-title-md text-light-on-primary"><?php echo esc_html(forma("testi_{$i}_nombre")); ?></h3>
        <p class="font-body text-body-md text-light-on-primary-container"><?php echo esc_html(forma("testi_{$i}_detalle")); ?></p>
      </div>
    </article>
  <?php }; ?>
  <section id="blog" class="max-w-6xl mx-auto px-gutter-lg py-section">
    <h2 class="<?php echo esc_attr($h2); ?> text-center max-w-xl mx-auto mb-gutter-xl"><?php echo esc_html(forma('testimonios_titulo')); ?></h2>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
      <?php $side(1, 'bg-light-primary', 'article'); ?>
      <article class="lg:col-span-6 bg-light-surface-container-lowest rounded-lg p-gutter-lg border border-light-outline-variant/40 grid grid-cols-1 sm:grid-cols-12 gap-gutter-md items-center">
        <div class="sm:col-span-5"><?php echo forma_img('testi_2_img', 'w-full h-48 object-cover rounded-md'); ?></div>
        <div class="sm:col-span-7 flex flex-col gap-gutter-sm">
          <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">format_quote</span>
          <p class="font-body text-body-lg text-light-on-surface text-pretty"><?php echo esc_html(forma('testi_2_cita')); ?></p>
          <span class="font-label text-label-sm text-light-on-surface-variant"><?php echo esc_html(forma('testi_2_autor')); ?></span>
        </div>
      </article>
      <?php $side(3, 'bg-light-primary-container', 'play_circle'); ?>
    </div>
  </section>

</main>
<?php get_footer();
