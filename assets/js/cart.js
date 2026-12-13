(function () {
  const cartKey = 'converse-cart';
  const list = document.querySelector('[data-cart-list]');
  const status = document.querySelector('[data-cart-status]');
  if (!list || !status) return;

  function readCart() {
    try {
      const cart = JSON.parse(window.localStorage.getItem(cartKey) || '[]');
      return Array.isArray(cart) ? cart : [];
    } catch (error) {
      return [];
    }
  }

  function writeCart(cart) {
    window.localStorage.setItem(cartKey, JSON.stringify(cart));
    window.dispatchEvent(new Event('converse-cart-updated'));
  }

  function formatRupiah(amount) {
    return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
  }

  function render() {
    const cart = readCart();
    list.innerHTML = '';

    if (!cart.length) {
      status.textContent = 'Keranjang masih kosong.';
      list.innerHTML = '<p class="note"><a class="btn" href="collection.php">Lihat koleksi</a></p>';
      return;
    }

    status.textContent = `${cart.length} item di keranjang.`;
    cart.forEach((item) => {
      const article = document.createElement('article');
      article.className = 'cart-item';

      const image = document.createElement('img');
      image.src = item.image || '../assets/img/product-1.jpeg';
      image.alt = item.name;

      const info = document.createElement('div');
      const name = document.createElement('h2');
      name.textContent = item.name;
      const details = document.createElement('p');
      details.className = 'card-type';
      details.textContent = `Warna: ${item.color} · Ukuran EU: ${item.size}`;
      const quantity = document.createElement('p');
      quantity.className = 'cart-quantity';
      quantity.textContent = `Jumlah: ${item.quantity}`;

      const quantityControl = document.createElement('div');
      quantityControl.className = 'qty cart-qty';

      const minus = document.createElement('button');
      minus.type = 'button';
      minus.textContent = '-';
      minus.setAttribute('aria-label', `Kurangi jumlah ${item.name}`);

      const quantityInput = document.createElement('input');
      quantityInput.type = 'number';
      quantityInput.min = '1';
      quantityInput.max = String(Math.max(1, Number(item.stock) || 10));
      quantityInput.value = String(item.quantity);
      quantityInput.inputMode = 'numeric';
      quantityInput.setAttribute('aria-label', `Jumlah ${item.name}`);

      const plus = document.createElement('button');
      plus.type = 'button';
      plus.textContent = '+';
      plus.setAttribute('aria-label', `Tambah jumlah ${item.name}`);

      minus.disabled = Number(quantityInput.value) <= 1;
      plus.disabled = Number(quantityInput.value) >= Number(quantityInput.max);

      function updateQuantity(nextQuantity) {
        const stock = Number(item.stock) || 10;
        const maximum = Math.max(1, Math.min(stock, 10));
        const normalized = Math.max(1, Math.min(Number(nextQuantity) || 1, maximum));
        item.quantity = normalized;
        quantityInput.value = String(normalized);
        quantity.textContent = `Jumlah: ${normalized}`;
        subtotal.textContent = formatRupiah(Number(item.price) * normalized);
        minus.disabled = normalized <= 1;
        plus.disabled = normalized >= maximum;

        const updatedCart = readCart().map((entry) =>
          entry.key === item.key ? { ...entry, quantity: normalized } : entry
        );
        writeCart(updatedCart);
      }

      minus.addEventListener('click', () => updateQuantity(Number(quantityInput.value) - 1));
      plus.addEventListener('click', () => updateQuantity(Number(quantityInput.value) + 1));
      quantityInput.addEventListener('change', () => updateQuantity(quantityInput.value));
      quantityControl.append(minus, quantityInput, plus);

      const subtotal = document.createElement('strong');
      subtotal.className = 'cart-subtotal';
      subtotal.textContent = formatRupiah(Number(item.price) * Number(item.quantity));

      info.append(name, details, quantity, quantityControl, subtotal);

      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'btn-outline';
      remove.textContent = 'Hapus';
      remove.addEventListener('click', () => {
        writeCart(readCart().filter((entry) => entry.key !== item.key));
        window.localStorage.removeItem(`converse-favorite-${item.productId}`);
        render();
      });

      const buy = document.createElement('button');
      buy.type = 'button';
      buy.className = 'btn';
      buy.textContent = 'Beli sekarang';
      buy.addEventListener('click', () => {
        window.localStorage.setItem('converse-checkout', JSON.stringify([item]));
        window.location.href = 'checkout.php';
      });

      const actions = document.createElement('div');
      actions.className = 'cart-actions';
      actions.append(buy, remove);

      article.append(image, info, actions);
      list.appendChild(article);
    });
  }

  render();
})();
