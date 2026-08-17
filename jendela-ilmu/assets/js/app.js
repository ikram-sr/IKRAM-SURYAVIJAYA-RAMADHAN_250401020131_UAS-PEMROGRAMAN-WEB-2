(() => {
  const body = document.body;
  const toggle = document.querySelector('[data-menu-toggle]');
  const sidebar = document.getElementById('sidebar');
  if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('open'));

  document.querySelectorAll('[data-password-toggle]').forEach(btn => btn.addEventListener('click', () => {
    const input = document.getElementById('password');
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password' ? 'lihat' : 'sembunyikan';
  }));

  const toastSource = document.querySelector('[data-toast]');
  if (toastSource) {
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + toastSource.dataset.toast;
    toast.textContent = toastSource.textContent.trim();
    document.body.appendChild(toast);
    toastSource.remove();
    setTimeout(() => toast.classList.add('show'), 80);
    setTimeout(() => toast.classList.remove('show'), 3600);
    setTimeout(() => toast.remove(), 4100);
  }

  const modal = document.querySelector('[data-delete-modal]');
  let pendingForm = null;
  if (modal) {
    const copy = modal.querySelector('[data-delete-copy]');
    document.querySelectorAll('[data-delete-form]').forEach(form => form.addEventListener('submit', e => {
      e.preventDefault(); pendingForm = form;
      copy.textContent = `“${form.dataset.bookTitle}” akan dihapus permanen dari koleksi.`;
      modal.hidden = false; body.classList.add('modal-open');
    }));
    modal.querySelector('[data-delete-cancel]').addEventListener('click', () => { modal.hidden = true; body.classList.remove('modal-open'); pendingForm = null; });
    modal.querySelector('[data-delete-confirm]').addEventListener('click', () => pendingForm && pendingForm.submit());
    modal.addEventListener('click', e => { if (e.target === modal) { modal.hidden = true; body.classList.remove('modal-open'); pendingForm = null; }});
  }

  const title = document.querySelector('input[name="title"]');
  const author = document.querySelector('input[name="author"]');
  const previewTitle = document.querySelector('[data-preview-title]');
  const previewAuthor = document.querySelector('[data-preview-author]');
  const coverSelect = document.querySelector('[data-cover-select]');
  const coverPreview = document.querySelector('[data-cover-preview]');
  if (title && previewTitle) title.addEventListener('input', () => previewTitle.textContent = title.value || 'Judul Buku');
  if (author && previewAuthor) author.addEventListener('input', () => previewAuthor.textContent = author.value || 'Nama Penulis');
  if (coverSelect && coverPreview) coverSelect.addEventListener('change', () => { coverPreview.className = `cover-preview theme-${coverSelect.value}`; });
})();
