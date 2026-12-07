(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.fktlm-wrap').forEach(function (wrap) {

      if (wrap.classList.contains('fktlm-standalone')) {
        return; // Pas de switcher à gérer pour un embed autonome.
      }

      var buttons = wrap.querySelectorAll(':scope > .fktlm-module-nav > .fktlm-module-btn');
      var panels  = wrap.querySelectorAll(':scope > .fktlm-module-panel');

      function activate(key) {
        buttons.forEach(function (b) {
          var isActive = b.getAttribute('data-fktlm-module') === key;
          b.classList.toggle('fktlm-active', isActive);
          b.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          p.classList.toggle('fktlm-active', p.getAttribute('data-fktlm-module') === key);
        });
      }

      buttons.forEach(function (b) {
        b.addEventListener('click', function () {
          activate(b.getAttribute('data-fktlm-module'));
          wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      });
    });
  });
})();
