(function () {
  const form = document.querySelector('[data-contact-form]');
  if (!form) return;

  const status = form.querySelector('[data-status]');
  const recipient = form.dataset.email;

  function openMailClient(url) {
    const link = document.createElement('a');
    link.href = url;
    document.body.append(link);
    link.click();
    link.remove();
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.reportValidity()) return;

    const data = new FormData(form);
    const subject = `[${data.get('topic')}] Pesan dari ${data.get('name')}`;
    const body = [
      `Nama: ${data.get('name')}`,
      `Email: ${data.get('email')}`,
      `Topik: ${data.get('topic')}`,
      '',
      data.get('message')
    ].join('\n');

    openMailClient(`mailto:${recipient}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`);
    status.textContent = `Aplikasi emailmu dibuka dengan pesan yang sudah terisi. Kalau tidak terbuka, kirim manual ke ${recipient}.`;
  });
})();