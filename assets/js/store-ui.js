(function () {
  if (!document.querySelector('.store-announcement')) {
    const banner = document.createElement('div');
    banner.className = 'store-announcement';
    banner.innerHTML = '<p>GRATIS ONGKOS KIRIM UNTUK PESANAN TERPILIH</p><a href="collection.php">Belanja sekarang</a>';
    document.body.insertBefore(banner, document.body.firstChild);
  }

  const header = document.querySelector('.site-header');
  if (header) {
    const nav = header.querySelector('.nav');
    if (nav && !nav.querySelector('[data-store-search]')) {
      const search = document.createElement('button');
      search.type = 'button';
      search.className = 'store-search';
      search.dataset.storeSearch = '';
      search.setAttribute('aria-label', 'Cari produk');
      search.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="M16 16l5 5"></path></svg>';
      search.addEventListener('click', () => {
        if (window.location.pathname.endsWith('/collection.php')) {
          const input = document.querySelector('[data-catalog-search]');
          if (input) {
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            input.focus();
          }
        } else {
          window.location.href = 'collection.php';
        }
      });
      nav.insertBefore(search, nav.firstChild);
    }
  }

  const catalogSearch = document.querySelector('[data-catalog-search]');
  if (catalogSearch) {
    const cards = [...document.querySelectorAll('.catalog-card')];
    const status = document.querySelector('[data-search-status]');

    catalogSearch.addEventListener('input', () => {
      const keyword = catalogSearch.value.trim().toLowerCase();
      let visible = 0;

      cards.forEach((card) => {
        const searchableText = card.textContent.toLowerCase();
        const matches = !keyword || searchableText.includes(keyword);
        card.hidden = !matches;
        if (matches) visible++;
      });

      if (status) {
        status.textContent = keyword
          ? `${visible} produk ditemukan untuk "${catalogSearch.value.trim()}"`
          : `${cards.length} produk tersedia`;
      }
    });
  }
})();
