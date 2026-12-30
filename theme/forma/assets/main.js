(function () {
  var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Menú. <dialog> ya gestiona Escape y el foco; la animación está en el CSS. */
  var drawer = document.getElementById('menu-drawer');
  if (drawer) {
    document.getElementById('open-menu-btn').addEventListener('click', function () { drawer.showModal(); });
    document.getElementById('close-menu-btn').addEventListener('click', function () { drawer.close(); });
  }

  /* Carruseles: avanzan solos hasta que la persona los usa. */
  document.querySelectorAll('[data-carousel]').forEach(function (root) {
    var track = root.querySelector('[data-track]');
    var prev = root.querySelector('[data-prev]');
    var next = root.querySelector('[data-next]');
    if (!track.children.length) return;

    var visible = false;
    var atEnd = function () { return track.scrollLeft + track.clientWidth > track.scrollWidth - 2; };
    var move = function (dir) {
      var step = track.children[0].offsetWidth + parseFloat(getComputedStyle(track).columnGap);
      track.scrollBy({ left: dir * step, behavior: calm ? 'auto' : 'smooth' });
    };
    var update = function () {
      prev.disabled = track.scrollLeft < 2;
      next.disabled = atEnd();
    };
    prev.addEventListener('click', function () { move(-1); });
    next.addEventListener('click', function () { move(1); });
    track.addEventListener('scroll', update, { passive: true });
    new ResizeObserver(update).observe(track); // También salta al abrir el menú.

    if (calm) return;
    new IntersectionObserver(function (e) { visible = e[e.length - 1].isIntersecting; }, { threshold: 0.4 }).observe(track);
    var timer = setInterval(function () {
      if (!visible || document.hidden || root.matches(':hover') || track.matches(':focus, :focus-within')) return;
      if (atEnd()) track.scrollTo({ left: 0, behavior: 'smooth' });
      else move(1);
    }, 4000);
    ['pointerdown', 'wheel', 'keydown'].forEach(function (type) {
      root.addEventListener(type, function () { clearInterval(timer); }, { passive: true });
    });
  });

  /* Vista previa de videos: con ratón o teclado al señalar; en táctil, al verse en pantalla. */
  var saveData = navigator.connection && navigator.connection.saveData;
  if (calm || saveData) return;
  var hover = matchMedia('(hover: hover)').matches;
  document.querySelectorAll('[data-preview]').forEach(function (card) {
    var video = card.querySelector('.preview');
    if (!video) return;
    var play = function () { video.play().catch(function () {}); };
    var stop = function () {
      card.classList.remove('is-playing');
      video.pause();
      if (video.readyState) video.currentTime = 0;
    };
    video.addEventListener('playing', function () { card.classList.add('is-playing'); });
    if (hover) {
      card.addEventListener('mouseenter', play);
      card.addEventListener('mouseleave', stop);
      card.addEventListener('focusin', play);
      card.addEventListener('focusout', stop);
    } else {
      new IntersectionObserver(function (e) { e[e.length - 1].isIntersecting ? play() : stop(); }, { threshold: 0.7 }).observe(card);
    }
  });
})();
