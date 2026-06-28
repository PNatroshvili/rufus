(function () {
  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  ready(function () {
    var toggle = document.querySelector('.menu-toggle');
    var links  = document.querySelector('.nav-links');
    if (!toggle || !links) return;

    function open() {
      toggle.classList.add('active');
      links.classList.add('active');
      document.body.classList.add('rufus-menu-open');
      toggle.setAttribute('aria-expanded', 'true');
    }
    function close() {
      toggle.classList.remove('active');
      links.classList.remove('active');
      document.body.classList.remove('rufus-menu-open');
      toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      links.classList.contains('active') ? close() : open();
    });

    links.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', close); });

    document.addEventListener('click', function (e) {
      if (!links.classList.contains('active')) return;
      if (!links.contains(e.target) && !toggle.contains(e.target)) close();
    });

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    window.addEventListener('resize', function () { if (window.innerWidth >= 992) close(); });
  });
})();
