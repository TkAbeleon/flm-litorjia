(function () {
  'use strict';

  function escapeHtml(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  var EMPTY_DESC_COMMENT = '<!-- ity ritoaly ity mbola tsy misy votoaty -->';

  // Turn plain description text into styled paragraphs: italicize stage
  // directions, badge the Pastora / Fiangonana speaker lines, add a lead letter.
  function renderBody(text, addLead) {
    if (!text || !text.trim()) {
      return EMPTY_DESC_COMMENT;
    }
    var paragraphs = text.split(/\n\s*\n/).map(function (p) { return p.trim(); }).filter(Boolean);
    return paragraphs.map(function (p, i) {
      var esc = escapeHtml(p);
      esc = esc.replace(/\(([^)]{3,240})\)/g, '(<span class="rty-rubric">$1</span>)');
      esc = esc.replace(/^Ny\s+Pastora\s*:\s*/gim, '<span class="rty-speaker-tag rty-speaker-pastora">Pastora</span>');
      esc = esc.replace(/^Ny\s+[Ff]iangonana\s*:\s*/gm, '<span class="rty-speaker-tag rty-speaker-fiangonana">Fiangonana</span>');
      esc = esc.replace(/^Pastora\s*:?\s*$/gim, '<span class="rty-speaker-tag rty-speaker-pastora">Pastora</span>');
      esc = esc.replace(/^Ny\s+Pastora\s*:?\s*$/gim, '<span class="rty-speaker-tag rty-speaker-pastora">Pastora</span>');
      esc = esc.replace(/^(Ny\s+Mpitarika|Mpampianatra\s+S\.?A\.?|Mpampiantra\s+S\.?A\.?|Ny\s+Atokana[^:\n]*)\s*:?\s*$/gim, '<span class="rty-speaker-tag rty-speaker-fiangonana">$1</span>');
      esc = esc.replace(/\n/g, '<br>');
      var cls = (addLead && i === 0) ? ' class="rty-lead"' : '';
      return '<p' + cls + '>' + esc + '</p>';
    }).join('');
  }

  function buildTree(data) {
    var roots = [];

    var rit = data.RITOALY;
    if (rit && rit.sections) {
      rit.sections.forEach(function (sec) {
        var node = { id: sec.id, badge: sec.id, titre: sec.titre, description: sec.description || '', children: [] };
        (sec.sous_sections || []).forEach(function (ss) {
          var child = { id: ss.id, badge: ss.id, titre: ss.titre, description: ss.description || '', children: [] };
          (ss.sous_sections || []).forEach(function (sss) {
            child.children.push({ id: sss.id, badge: sss.id, titre: sss.titre, description: sss.description || '', children: [] });
          });
          node.children.push(child);
        });
        roots.push(node);
      });
    }

    if (data.litorjia) {
      Object.keys(data.litorjia).forEach(function (key) {
        var lit = data.litorjia[key];
        var chapterLetter = String.fromCharCode(65 + roots.length);
        var node = {
          id: 'LIT-' + key, badge: chapterLetter, titre: key.replace(/_/g, ' '), description: lit.description || '',
          children: [],
          steps: (lit.sections || []).map(function (s) {
            return { numero: s.numero, titre: s.titre, description: s.description || '' };
          })
        };
        roots.push(node);
      });
    }

    return roots;
  }

  function initRitoaly(app) {
    var dataEl = app.querySelector('script.rty-data');
    if (!dataEl) { return; }

    var DATA;
    try {
      DATA = JSON.parse(dataEl.textContent);
    } catch (e) {
      return;
    }

    var TREE = buildTree(DATA);
    var treeEl = app.querySelector('.rty-tree');
    var pageEl = app.querySelector('.rty-page');

    function findNode(id, nodes) {
      nodes = nodes || TREE;
      for (var i = 0; i < nodes.length; i++) {
        var n = nodes[i];
        if (n.id === id) { return n; }
        if (n.children && n.children.length) {
          var found = findNode(id, n.children);
          if (found) { return found; }
        }
      }
      return null;
    }

    function pathTo(id, nodes, trail) {
      nodes = nodes || TREE; trail = trail || [];
      for (var i = 0; i < nodes.length; i++) {
        var n = nodes[i];
        var nextTrail = trail.concat([n]);
        if (n.id === id) { return nextTrail; }
        if (n.children && n.children.length) {
          var found = pathTo(id, n.children, nextTrail);
          if (found) { return found; }
        }
      }
      return null;
    }

    function showNode(id) {
      var node = findNode(id);
      if (!node) { return; }
      var trail = pathTo(id);
      var crumbLabels = trail.slice(0, -1).map(function (n) { return n.titre; });

      var html = '<div class="rty-page-hero">';
      html += '<div class="rty-crumbs">' + (crumbLabels.length ? crumbLabels.map(escapeHtml).join(' <span class="rty-sep">&rsaquo;</span> ') : 'Ritoaly &middot; FKTLM') + '</div>';
      html += '<div class="rty-doc-title">' + escapeHtml(node.titre) + '</div>';
      html += '<span class="rty-doc-id">' + escapeHtml(node.badge) + '</span>';
      html += '</div>';

      if (node.steps && node.steps.length) {
        var leadGiven = false;
        node.steps.forEach(function (step) {
          var hasText = step.description && step.description.trim();
          html += '<div class="rty-section">';
          html += '<div class="rty-section-title' + (hasText ? '' : ' rty-no-border') + '"><span class="rty-section-number">' + step.numero + '</span><span class="rty-section-name">' + escapeHtml(step.titre) + '</span></div>';
          if (hasText) {
            html += '<div class="rty-section-content rty-body-text">' + renderBody(step.description, !leadGiven) + '</div>';
            leadGiven = true;
          } else {
            html += EMPTY_DESC_COMMENT;
          }
          html += '</div>';
        });
      } else if (node.children && node.children.length && (!node.description || !node.description.trim())) {
        html += '<div class="rty-section"><div class="rty-toc-index">' + node.children.map(function (c) { return '<span>' + escapeHtml(c.titre) + '</span>'; }).join('') + '</div></div>';
      } else {
        html += '<div class="rty-section"><div class="rty-body-text">' + renderBody(node.description, true) + '</div></div>';
      }

      pageEl.innerHTML = html;
      app.querySelector('.rty-content').scrollTop = 0;

      app.querySelectorAll('.rty-leaf, .rty-tome-head').forEach(function (el) {
        el.classList.toggle('rty-active', el.getAttribute('data-id') === id);
      });

      if (window.innerWidth <= 720) {
        app.querySelector('.rty-sidebar').classList.remove('rty-show');
      }
    }

    function renderLeaf(node, depth) {
      var li = document.createElement('div');
      li.className = 'rty-leaf' + (depth > 1 ? ' rty-sub' : '');
      li.setAttribute('data-id', node.id);
      li.setAttribute('data-title', node.titre.toLowerCase());
      li.innerHTML = '<span class="rty-id-tag">' + escapeHtml(node.badge) + '</span><span>' + escapeHtml(node.titre) + '</span>';
      li.addEventListener('click', function (e) { e.stopPropagation(); showNode(node.id); });
      return li;
    }

    function renderBranch(node, depth) {
      var wrap = document.createElement('div');
      wrap.className = 'rty-branch';

      var head = document.createElement('div');
      head.className = 'rty-branch-head' + (depth > 1 ? ' rty-sub' : '');
      head.setAttribute('data-title', node.titre.toLowerCase());
      head.innerHTML = '<span class="rty-id-tag">' + escapeHtml(node.badge) + '</span>' +
                        '<span class="rty-branch-label">' + escapeHtml(node.titre) + '</span>' +
                        '<span class="rty-chev">&#10148;</span>';
      head.addEventListener('click', function (e) {
        e.stopPropagation();
        var willOpen = !wrap.classList.contains('rty-open');
        Array.prototype.forEach.call(wrap.parentElement.querySelectorAll(':scope > .rty-branch.rty-open'), function (b) {
          if (b !== wrap) { b.classList.remove('rty-open'); }
        });
        wrap.classList.toggle('rty-open', willOpen);
      });
      wrap.appendChild(head);

      var kids = document.createElement('div');
      kids.className = 'rty-branch-kids';
      node.children.forEach(function (child) { kids.appendChild(renderChild(child, depth + 1)); });
      wrap.appendChild(kids);
      return wrap;
    }

    function renderChild(node, depth) {
      return (node.children && node.children.length) ? renderBranch(node, depth) : renderLeaf(node, depth);
    }

    function renderTome(node) {
      var wrap = document.createElement('div');
      wrap.className = 'rty-tome';
      var hasChildren = !!(node.children && node.children.length);

      var head = document.createElement('div');
      head.className = 'rty-tome-head';
      head.setAttribute('data-id', node.id);
      head.innerHTML = '<span class="rty-letter">' + escapeHtml(node.badge) + '</span>' +
                        '<span class="rty-label">' + escapeHtml(node.titre) + '</span>' +
                        (hasChildren ? '<span class="rty-chev">&#10148;</span>' : '');
      head.addEventListener('click', function () {
        if (hasChildren) {
          var willOpen = !wrap.classList.contains('rty-open');
          Array.prototype.forEach.call(treeEl.querySelectorAll(':scope > .rty-tome.rty-open'), function (t) {
            if (t !== wrap) { t.classList.remove('rty-open'); }
          });
          wrap.classList.toggle('rty-open', willOpen);
        } else {
          showNode(node.id);
        }
      });
      wrap.appendChild(head);

      if (hasChildren) {
        var ul = document.createElement('div');
        ul.className = 'rty-leaves';
        node.children.forEach(function (child) { ul.appendChild(renderChild(child, 1)); });
        wrap.appendChild(ul);
      }
      return wrap;
    }

    TREE.forEach(function (node) { treeEl.appendChild(renderTome(node)); });

    // ---------- Search filter ----------
    var searchBox = app.querySelector('.rty-search-box');
    if (searchBox) {
      searchBox.addEventListener('input', function (e) {
        var q = e.target.value.trim().toLowerCase();
        app.querySelectorAll('.rty-tome').forEach(function (tome) {
          var anyMatch = false;
          tome.querySelectorAll('.rty-leaf').forEach(function (leaf) {
            var match = !q || leaf.getAttribute('data-title').indexOf(q) !== -1;
            leaf.classList.toggle('rty-hidden', !match);
            if (match) { anyMatch = true; }
          });
          tome.querySelectorAll('.rty-branch').forEach(function (branch) {
            var branchLabel = branch.querySelector(':scope > .rty-branch-head .rty-branch-label').textContent.toLowerCase();
            var hasVisibleLeaf = !!branch.querySelector('.rty-leaf:not(.rty-hidden)');
            var branchMatch = !q || branchLabel.indexOf(q) !== -1 || hasVisibleLeaf;
            branch.classList.toggle('rty-hidden', !branchMatch);
            if (branchMatch) { anyMatch = true; }
            if (q && branchMatch) { branch.classList.add('rty-open'); }
            if (!q) { branch.classList.remove('rty-open'); }
          });
          var headLabel = tome.querySelector('.rty-tome-head .rty-label').textContent.toLowerCase();
          var headMatch = !q || headLabel.indexOf(q) !== -1;
          tome.classList.toggle('rty-hidden', !(anyMatch || headMatch));
          if (q && (anyMatch || headMatch)) { tome.classList.add('rty-open'); }
          if (!q) { tome.classList.remove('rty-open'); }
        });
      });
    }

    // ---------- Mobile menu ----------
    var menuToggle = app.querySelector('.rty-menu-toggle');
    if (menuToggle) {
      menuToggle.addEventListener('click', function () {
        app.querySelector('.rty-sidebar').classList.toggle('rty-show');
      });
    }

    // ---------- Text size controls ----------
    (function () {
      var MIN = 0.8, MAX = 1.6, STEP = 0.1;
      var scale = 1;
      function apply() { app.style.setProperty('--rty-text-scale', scale.toFixed(2)); }
      var inc = app.querySelector('.rty-increase');
      var dec = app.querySelector('.rty-decrease');
      if (inc) { inc.addEventListener('click', function () { scale = Math.min(MAX, +(scale + STEP).toFixed(2)); apply(); }); }
      if (dec) { dec.addEventListener('click', function () { scale = Math.max(MIN, +(scale - STEP).toFixed(2)); apply(); }); }
    })();
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.rty-app').forEach(initRitoaly);
  });
})();
