(function () {
  var root = document.documentElement;

  // Theme toggle: light / dark, remembered, defaults to the system setting
  var toggle = document.querySelector('.theme-toggle');
  function isDark() {
    var t = root.getAttribute('data-theme');
    if (t) return t === 'dark';
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
  }
  if (toggle) {
    toggle.addEventListener('click', function () {
      var next = isDark() ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('theme', next); } catch (e) {}
    });
  }

  // Reading progress bar on posts
  var bar = document.querySelector('.read-progress');
  if (bar) {
    var article = document.querySelector('.post-content');
    var onScroll = function () {
      var rect = article.getBoundingClientRect();
      var total = rect.height - window.innerHeight * 0.6;
      var done = Math.min(Math.max(-rect.top + window.innerHeight * 0.2, 0) / Math.max(total, 1), 1);
      bar.style.transform = 'scaleX(' + done + ')';
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
})();
