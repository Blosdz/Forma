<?php
$status = is_string($_GET['boletin'] ?? null) ? $_GET['boletin'] : '';
$messages = ['ok' => '¡Gracias! Te has suscrito.', 'error' => 'Revisa el correo e inténtalo de nuevo.'];
?>
<footer id="contacto" class="bg-light-surface-container-lowest border-t border-light-outline-variant/50">
  <div class="max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg flex flex-col gap-gutter-xl">
    <div>
      <span class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface uppercase"><?php bloginfo('name'); ?></span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl border-t border-light-outline-variant/40 pt-gutter-xl">
      <div class="md:col-span-5 flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <label for="newsletter-email" class="font-label text-label-sm text-light-on-surface-variant"><?php echo esc_html(forma('boletin_texto')); ?></label>
          <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="flex items-center gap-gutter-sm max-w-sm">
            <input type="hidden" name="action" value="forma_boletin">
            <?php wp_nonce_field('forma_boletin'); ?>
            <input type="text" name="web" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
            <input id="newsletter-email" name="email" type="email" required autocomplete="email" placeholder="Tu correo electrónico" class="flex-1 min-w-0 rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-0">
            <button type="submit" aria-label="Enviar suscripción" class="w-10 h-10 shrink-0 rounded-sm bg-light-primary text-light-on-primary inline-flex items-center justify-center hover:bg-light-primary-container">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>
          </form>
          <?php if (isset($messages[$status])) : ?>
            <p role="status" class="font-body text-body-md <?php echo $status === 'ok' ? 'text-light-on-surface' : 'text-light-error'; ?>"><?php echo esc_html($messages[$status]); ?></p>
          <?php endif; ?>
        </div>

        <?php if (forma('correo')) : ?>
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-on-surface-variant">Contacto</span>
            <a href="<?php echo esc_url('mailto:' . forma('correo')); ?>" class="font-body text-body-md text-light-on-surface hover:underline"><?php echo esc_html(forma('correo')); ?></a>
          </div>
        <?php endif; ?>
      </div>

      <?php foreach (['explorar' => 'md:col-span-3 md:col-start-7', 'recursos' => 'md:col-span-3'] as $location => $class) :
          if (!has_nav_menu($location)) continue; ?>
        <nav aria-labelledby="menu-<?php echo esc_attr($location); ?>" class="<?php echo esc_attr($class); ?> flex flex-col gap-gutter-sm">
          <h3 id="menu-<?php echo esc_attr($location); ?>" class="font-title text-title-md text-light-on-surface"><?php echo esc_html(wp_get_nav_menu_name($location)); ?></h3>
          <?php wp_nav_menu(['theme_location' => $location, 'container' => false, 'menu_class' => 'flex flex-col gap-gutter-xs', 'depth' => 1]); ?>
        </nav>
      <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant/40 pt-gutter-md">
      <span class="font-label text-label-sm text-light-on-surface-variant"><?php echo esc_html(forma('copyright')); ?></span>
      <a href="#" class="font-label text-label-sm text-light-on-surface hover:underline">Volver arriba</a>
    </div>
  </div>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
