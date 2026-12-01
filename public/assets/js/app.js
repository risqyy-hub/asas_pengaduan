document.addEventListener('DOMContentLoaded', () => {
  const passToggle = document.querySelector('.password-toggle');
  if (passToggle) passToggle.addEventListener('click', () => {
    const input = document.querySelector('#password');
    const shown = input.type === 'text';
    input.type = shown ? 'password' : 'text';
    passToggle.innerHTML = `<i class="bi bi-eye${shown ? '' : '-slash'}"></i>`;
    passToggle.setAttribute('aria-label', shown ? 'Tampilkan password' : 'Sembunyikan password');
  });
  const sidebar = document.querySelector('#sidebar');
  const overlay = document.querySelector('#sidebarOverlay');
  const toggle = document.querySelector('#menuToggle');
  const close = () => { sidebar?.classList.remove('open'); overlay?.classList.remove('visible'); document.body.classList.remove('menu-open'); };
  toggle?.addEventListener('click', () => { sidebar?.classList.toggle('open'); overlay?.classList.toggle('visible'); document.body.classList.toggle('menu-open'); });
  overlay?.addEventListener('click', close);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  document.querySelectorAll('.alert').forEach(alert => setTimeout(() => { if (alert.isConnected) { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 250); } }, 6500));
});
