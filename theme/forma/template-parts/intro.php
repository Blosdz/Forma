<?php /* $args: antetitulo, titulo, texto */ ?>
<div class="flex flex-col gap-gutter-sm max-w-2xl">
  <?php if ($args['antetitulo']) : ?>
    <span class="font-label text-label-sm uppercase tracking-wider text-light-secondary"><?php echo esc_html($args['antetitulo']); ?></span>
  <?php endif; ?>
  <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance"><?php echo esc_html($args['titulo']); ?></h1>
  <?php if ($args['texto']) : ?>
    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty"><?php echo esc_html($args['texto']); ?></p>
  <?php endif; ?>
</div>
