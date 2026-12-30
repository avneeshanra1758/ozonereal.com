</div>
  </div>
</div>

<nav class="ud-tabbar" id="appTabbar" aria-label="Primary">
  <div class="tabbar-shell">
    <a href="<?= APP_URL ?>/index.php" class="tab-item">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11.2L12 4.5l8 6.7"/><path d="M7 10.2V19h10v-8.8"/><path d="M10 19v-5h4v5"/></svg>
      </span>
      <span class="tab-label">Home</span>
    </a>
    <a href="<?= APP_URL ?>/properties.php" class="tab-item">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="M20 20l-3.5-3.5"/></svg>
      </span>
      <span class="tab-label">Search</span>
    </a>
    <a href="<?= APP_URL ?>/dashboard/property-form.php" class="tab-item tab-list <?= ($dashPage ?? '') === 'add' ? 'active' : '' ?>" aria-label="List property">
      <span class="tab-list-btn">
        <span class="tab-list-mark">Oz</span>
        <span class="tab-list-plus">+</span>
      </span>
      <span class="tab-label">List</span>
    </a>
    <a href="<?= APP_URL ?>/packages.php" class="tab-item">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/></svg>
      </span>
      <span class="tab-label">Plans</span>
    </a>
    <a href="<?= APP_URL ?>/dashboard/" class="tab-item <?= in_array($dashPage ?? '', ['overview','properties','inquiries','profile'], true) ? 'active' : '' ?>">
      <span class="tab-ico" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 19.2a6.5 6.5 0 0113 0"/></svg>
      </span>
      <span class="tab-label">Account</span>
    </a>
  </div>
</nav>

<script>
(() => {
  const side = document.getElementById('dashSide');
  const backdrop = document.getElementById('dashBackdrop');
  const openBtn = document.getElementById('dashMenuBtn');
  const setOpen = (open) => {
    side?.classList.toggle('open', open);
    openBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('sa-lock', open);
    if (backdrop) {
      backdrop.classList.toggle('show', open);
      if (open) backdrop.removeAttribute('hidden');
      else backdrop.setAttribute('hidden', '');
    }
  };
  openBtn?.addEventListener('click', () => setOpen(!side?.classList.contains('open')));
  backdrop?.addEventListener('click', () => setOpen(false));
  side?.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
})();
</script>
</body>
</html>
