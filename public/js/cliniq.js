(function () {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const icons = () => window.lucide && window.lucide.createIcons();
  /* Dialogs and delete confirmation */
  document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-open]'), close = e.target.closest('[data-close]'), del = e.target.closest('[data-delete]');
    if (open) { e.preventDefault(); document.getElementById(open.dataset.open).showModal(); }
    if (close && close.closest('dialog')) { e.preventDefault(); close.closest('dialog').close(); }
    if (del) {
      $('#delete-form').action = del.dataset.delete;
      $('#delete-label').textContent = del.dataset.label;
      $('#delete-modal').showModal();
    }
    if (e.target.closest('[data-menu]')) $('.sidebar').classList.toggle('open');
  });
  $$('dialog[data-autoopen]').forEach((d) => d.showModal());

  const time = $('.chip-time span');
  if (time) { const tick = () => { time.textContent = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }); }; tick(); setInterval(tick, 15000); }
  setTimeout(() => $$('.toast-success').forEach((t) => t.remove()), 5000);
  icons();
})();
