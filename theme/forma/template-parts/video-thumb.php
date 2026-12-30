<?php
$small = !empty($args['small']);
$duration = get_post_meta($args['post']->ID, 'forma_duracion', true);
?>
<div class="relative w-full rounded-md overflow-hidden bg-light-primary <?php echo $small ? 'h-36' : 'h-60'; ?>">
  <?php echo get_the_post_thumbnail($args['post'], 'large', ['class' => 'w-full h-full object-cover opacity-90']); ?>
  <?php echo forma_preview($args['post']->ID); ?>
  <span class="play-icon absolute inset-0 flex items-center justify-center">
    <span class="<?php echo $small ? 'w-10 h-10' : 'w-12 h-12'; ?> rounded-full bg-light-primary/90 text-light-on-primary flex items-center justify-center">
      <span class="material-symbols-outlined <?php echo $small ? 'text-title-md' : 'text-title-lg'; ?>" aria-hidden="true">play_arrow</span>
    </span>
  </span>
  <?php if ($duration) : ?>
    <span class="absolute <?php echo $small ? 'bottom-2 right-2' : 'bottom-3 right-3'; ?> px-gutter-sm py-gutter-xs rounded-sm bg-light-primary text-light-on-primary font-mono text-label-sm tabular-nums"><?php echo esc_html($duration); ?></span>
  <?php endif; ?>
</div>
