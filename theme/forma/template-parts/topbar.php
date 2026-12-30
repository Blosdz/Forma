<?php /* $args: url (destino de "Atrás") */ ?>
<div class="flex items-center justify-between border-b border-light-outline-variant/50 pb-gutter-md">
  <a href="<?php echo esc_url($args['url']); ?>" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span>Atrás</span>
  </a>
  <a href="<?php echo esc_url(home_url('/')); ?>" class="font-display text-title-lg text-light-on-surface"><?php bloginfo('name'); ?></a>
</div>
