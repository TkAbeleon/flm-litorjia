(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.amg-app').forEach(function (app) {

      /* ---------- Sidebar navigation (one section shown at a time) ---------- */
      var navItems = app.querySelectorAll('.amg-nav-item');
      var pages    = app.querySelectorAll('.amg-section-page');

      function showPage(id) {
        pages.forEach(function (p) {
          p.classList.toggle('amg-active', p.getAttribute('data-amg-page') === id);
        });
        navItems.forEach(function (n) {
          n.classList.toggle('amg-active', n.getAttribute('data-amg-target') === id);
        });
        var content = app.querySelector('.amg-content');
        if (content) { content.scrollTop = 0; }
        var sidebar = app.querySelector('.amg-sidebar');
        if (sidebar && window.innerWidth <= 720) { sidebar.classList.remove('amg-show'); }
      }

      navItems.forEach(function (item) {
        item.addEventListener('click', function () {
          showPage(item.getAttribute('data-amg-target'));
        });
      });

      // Affiche la première section par défaut.
      if (pages.length) {
        var already = app.querySelector('.amg-section-page.amg-active');
        if (!already) {
          showPage(pages[0].getAttribute('data-amg-page'));
        }
      }

      /* ---------- Mobile menu ---------- */
      var menuToggle = app.querySelector('.amg-menu-toggle');
      if (menuToggle) {
        menuToggle.addEventListener('click', function () {
          var sidebar = app.querySelector('.amg-sidebar');
          if (sidebar) { sidebar.classList.toggle('amg-show'); }
        });
      }

      /* ---------- Tabs (scoped per group, no ID collisions) ---------- */
      var groups = app.querySelectorAll('.amg-tab-group');

      function activateGroup(group, key) {
        var buttons = group.querySelectorAll(':scope > .amg-tab-nav > .amg-tab-btn');
        var panels  = group.querySelectorAll(':scope > .amg-tab-panel');
        buttons.forEach(function (b) {
          b.classList.toggle('amg-active', b.getAttribute('data-tab') === key);
        });
        panels.forEach(function (p) {
          p.classList.toggle('amg-active', p.getAttribute('data-tab') === key);
        });
      }

      groups.forEach(function (group) {
        var buttons = group.querySelectorAll(':scope > .amg-tab-nav > .amg-tab-btn');
        buttons.forEach(function (b) {
          b.addEventListener('click', function () {
            activateGroup(group, b.getAttribute('data-tab'));
          });
        });
        var defaultKey = group.getAttribute('data-default') ||
          (buttons[0] && buttons[0].getAttribute('data-tab'));
        activateGroup(group, defaultKey);
      });

      /* ---------- Reset-all-tabs button ---------- */
      var resetBtn = app.querySelector('[data-amg-reset-tabs]');
      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          groups.forEach(function (group) {
            var buttons = group.querySelectorAll(':scope > .amg-tab-nav > .amg-tab-btn');
            var defaultKey = group.getAttribute('data-default') ||
              (buttons[0] && buttons[0].getAttribute('data-tab'));
            activateGroup(group, defaultKey);
          });
          if (pages.length) {
            showPage(pages[0].getAttribute('data-amg-page'));
          }
        });
      }
    });
  });
})();
