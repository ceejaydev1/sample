(function () {
  var btn = document.getElementById('sidebarToggle');
  var overlay = document.getElementById('sidebarOverlay');
  var isMobile = function () { return window.matchMedia('(max-width: 720px)').matches; };

  btn.addEventListener('click', function () {
    if (isMobile()) {
      document.body.classList.toggle('sb-open');          // slide-in menu on phones
    } else {
      var collapsed = document.documentElement.classList.toggle('sb-collapsed');
      try { localStorage.setItem('sb', collapsed ? '1' : '0'); } catch (e) {}
    }
  });

  overlay.addEventListener('click', function () {
    document.body.classList.remove('sb-open');
  });
})();