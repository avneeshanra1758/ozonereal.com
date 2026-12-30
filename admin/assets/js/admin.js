(() => {
  const side = document.getElementById('saSidebar');
  const backdrop = document.getElementById('saBackdrop');
  const menuBtn = document.getElementById('saMenuBtn');
  const setSaNav = (open) => {
    side?.classList.toggle('open', open);
    document.body.classList.toggle('sa-lock', open);
    if (backdrop) {
      backdrop.classList.toggle('show', open);
      if (open) backdrop.removeAttribute('hidden');
      else backdrop.setAttribute('hidden', '');
    }
  };
  menuBtn?.addEventListener('click', () => setSaNav(!side?.classList.contains('open')));
  backdrop?.addEventListener('click', () => setSaNav(false));
  side?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setSaNav(false)));

  document.querySelectorAll('[data-bulk]').forEach((root) => {
    const master = root.querySelector('[data-bulk-master]');
    const boxes = () => [...root.querySelectorAll('[data-bulk-item]')];
    const bar = root.querySelector('[data-bulk-bar]');
    const countEl = root.querySelector('[data-bulk-count]');
    const form = root.querySelector('[data-bulk-form]');

    const sync = () => {
      const items = boxes();
      const checked = items.filter((b) => b.checked);
      if (master) {
        master.checked = items.length > 0 && checked.length === items.length;
        master.indeterminate = checked.length > 0 && checked.length < items.length;
      }
      if (bar) bar.classList.toggle('show', checked.length > 0);
      if (countEl) countEl.textContent = String(checked.length);
      items.forEach((b) => {
        const row = b.closest('tr');
        if (row) row.classList.toggle('is-selected', b.checked);
      });
      root.querySelectorAll('[data-bulk-id-slot]').forEach((slot) => {
        slot.innerHTML = '';
        checked.forEach((b) => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'ids[]';
          input.value = b.value;
          slot.appendChild(input);
        });
      });
    };

    master?.addEventListener('change', () => {
      boxes().forEach((b) => { b.checked = master.checked; });
      sync();
    });

    root.addEventListener('change', (e) => {
      if (e.target && e.target.matches('[data-bulk-item]')) sync();
    });

    root.querySelectorAll('[data-bulk-confirm]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        const msg = btn.getAttribute('data-bulk-confirm');
        if (msg && !confirm(msg)) e.preventDefault();
      });
    });

    sync();
  });
})();
