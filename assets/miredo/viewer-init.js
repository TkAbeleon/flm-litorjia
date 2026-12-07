import { mount } from './src/viewer/index.js';

const instances = new WeakMap();

function initializeMireDoPartitions(root = document) {
  root.querySelectorAll('[data-fktlm-miredo-partition]').forEach((container) => {
    if (instances.has(container)) return;

    const source = container.getAttribute('data-mrd-source');
    if (!source) {
      container.textContent = 'Tsy hita ny rakitra hira.';
      return;
    }

    const viewer = mount(container, {
      source,
      options: {
        showVoiceNames: false,
        showVoiceNamesToggle: true,
        showBrace: true,
        showPlayback: true,
        showTempo: true,
        showVolume: true,
        showVoiceControls: true,
        showProgress: true,
        showLyricPassSelector: true
      }
    });

    instances.set(container, viewer);
    viewer.ready.then((result) => {
      if (!result.ok && !result.aborted) {
        container.setAttribute('data-mrd-load-error', 'true');
      }
    });
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initializeMireDoPartitions(), { once: true });
} else {
  initializeMireDoPartitions();
}
