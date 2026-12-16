(function () {
  var root = document.documentElement;

  function applyTheme(mode) {
    root.dataset.theme = mode;
    var btn = document.getElementById('theme');
    if (btn) {
      btn.textContent = mode === 'light' ? '☾' : '☀';
      // Teksty podpowiedzi przychodzą z szablonu (przetłumaczone po stronie serwera).
      btn.title = mode === 'light' ? btn.dataset.titleDark : btn.dataset.titleLight;
    }
  }

  // Ten sam klucz motywu co w wykresix.js, więc wybór działa na wszystkich stronach.
  var mode = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  try { mode = localStorage.getItem('wykresix.theme') || mode; } catch (e) {}
  root.dataset.theme = mode;

  document.addEventListener('DOMContentLoaded', function () {
    applyTheme(mode);

    var themeBtn = document.getElementById('theme');
    if (themeBtn) {
      themeBtn.addEventListener('click', function () {
        mode = root.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(mode);
        try { localStorage.setItem('wykresix.theme', mode); } catch (e) {}
      });
    }

    // WYK-22: przycisk "pokaż hasło" (etykiety z atrybutów data-*, tłumaczone w Twigu)
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.dataset.togglePassword);
        if (!input) { return; }
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(show));
        btn.setAttribute('aria-label', show ? btn.dataset.hideAria : btn.dataset.showAria);
        btn.textContent = show ? btn.dataset.hide : btn.dataset.show;
      });
    });
  });
})();
