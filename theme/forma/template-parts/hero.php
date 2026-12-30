<section id="inicio" class="relative w-full overflow-hidden bg-light-primary">
  <?php echo forma_img('hero_img', 'w-full h-[540px] md:h-[640px] object-cover object-center opacity-80'); ?>
  <div class="absolute inset-0 bg-gradient-to-b from-light-primary/70 via-light-primary/20 to-light-primary/85"></div>

  <header class="absolute top-0 left-0 right-0 z-20 max-w-6xl mx-auto px-gutter-lg py-gutter-lg flex items-center justify-between">
    <a href="#inicio" class="font-display text-title-lg text-light-on-primary tracking-wide"><?php bloginfo('name'); ?></a>
    <button id="open-menu-btn" type="button" aria-haspopup="dialog" aria-controls="menu-drawer" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary/80 border border-light-on-primary/30 text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-on-primary">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
      <span>Menu</span>
    </button>
  </header>

  <div class="absolute bottom-14 md:bottom-16 left-0 right-0 z-10 max-w-6xl mx-auto px-gutter-lg text-center">
    <h1 class="font-display text-display-xl-mobile md:text-display-xl text-light-on-primary tracking-tight uppercase"><?php bloginfo('name'); ?></h1>
  </div>

  <div class="absolute bottom-0 left-0 right-0 z-10 pointer-events-none">
    <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-10 md:h-16 block" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 72C360 0 1080 0 1440 72H0Z" fill="#FDF9F4"></path>
    </svg>
  </div>
</section>
