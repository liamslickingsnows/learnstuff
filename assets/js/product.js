(function () {
  const product = document.querySelector('[data-product]');
  if (!product) return;

  const form = product.querySelector('[data-form]');
  const image = product.querySelector('[data-image]');
  const colorLabel = product.querySelector('[data-color-label]');
  const stockLabel = product.querySelector('[data-stock]');
  const quantity = product.querySelector('[data-qty]');
  const minus = product.querySelector('[data-qty-minus]');
  const plus = product.querySelector('[data-qty-plus]');
  const buy = product.querySelector('[data-buy]');
  const favorite = product.querySelector('[data-favorite]');
  const favoriteIcon = product.querySelector('[data-favorite-icon]');
  const favoriteText = product.querySelector('[data-favorite-text]');
  const status = product.querySelector('[data-status]');
  const colorInputs = [...product.querySelectorAll('input[name="color"]')];

  if (!form || !quantity) return;

  function clampQuantity(value) {
    const stock = getSelectedStock();
    const maximum = Math.max(1, Math.min(stock || 1, 10));
    const number = Number.parseInt(value, 10);
    if (!Number.isFinite(number)) return 1;
    return Math.max(1, Math.min(number, maximum));
  }

  function getSelectedStock() {
    const selected = product.querySelector('input[name="color"]:checked');
    return selected ? Number.parseInt(selected.dataset.stock, 10) || 0 : 0;
  }

  function updateQuantityControls() {
    const stock = getSelectedStock();
    const maximum = Math.max(1, Math.min(stock || 1, 10));
    quantity.max = String(maximum);
    quantity.value = String(clampQuantity(quantity.value));
    minus.disabled = Number(quantity.value) <= 1;
    plus.disabled = Number(quantity.value) >= maximum;
    buy.disabled = stock < 1;
  }

  function updateSelectedColor() {
    const selected = product.querySelector('input[name="color"]:checked');
    if (!selected) return;

    colorLabel.textContent = selected.dataset.colorName;
    stockLabel.textContent = `${selected.dataset.stock} pasang`;
    if (image && selected.dataset.image) {
      image.src = selected.dataset.image;
      image.alt = `Foto ${selected.dataset.colorName}`;
    }

    if (Number(selected.dataset.stock) < 1) {
      status.textContent = 'Variasi warna ini sedang habis.';
    } else {
      status.textContent = '';
    }
    updateQuantityControls();
    syncFavoriteToCart();
  }

  colorInputs.forEach((input) => {
    input.addEventListener('change', updateSelectedColor);
  });

  product.querySelectorAll('input[name="size"]').forEach((input) => {
    input.addEventListener('change', syncFavoriteToCart);
  });

  minus.addEventListener('click', () => {
    quantity.value = String(clampQuantity(Number(quantity.value) - 1));
    updateQuantityControls();
    syncFavoriteToCart();
  });

  plus.addEventListener('click', () => {
    quantity.value = String(clampQuantity(Number(quantity.value) + 1));
    updateQuantityControls();
    syncFavoriteToCart();
  });

  quantity.addEventListener('input', () => {
    quantity.value = String(clampQuantity(quantity.value));
    syncFavoriteToCart();
  });

  quantity.addEventListener('change', updateQuantityControls);

  const favoriteKey = `converse-favorite-${product.dataset.productId}`;
  const cartKey = 'converse-cart';
  let isFavorite = window.localStorage.getItem(favoriteKey) === '1';
  let activeCartKey = null;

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

  function getFavoriteItem() {
    const selectedColor = product.querySelector('input[name="color"]:checked');
    const selectedSize = product.querySelector('input[name="size"]:checked');
    if (!selectedColor || !selectedSize) return null;

    return {
      key: `${product.dataset.productId}-${selectedColor.value}-${selectedSize.value}`,
      productId: product.dataset.productId,
      name: product.querySelector('[data-name]').textContent.trim(),
      variantId: selectedColor.value,
      color: selectedColor.dataset.colorName,
      size: selectedSize.value,
      quantity: clampQuantity(quantity.value),
      image: selectedColor.dataset.image || '',
      stock: getSelectedStock(),
      price: Number.parseFloat(product.dataset.productPrice) || 0
    };
  }

  function removeFavoriteFromCart(itemKey) {
    writeCart(readCart().filter((item) => item.key !== itemKey));
  }

  function addFavoriteToCart(item) {
    const cart = readCart();
    const existingIndex = cart.findIndex((entry) => entry.key === item.key);
    if (existingIndex >= 0) {
      cart[existingIndex] = item;
    } else {
      cart.push(item);
    }
    writeCart(cart);
  }

  function syncFavoriteToCart() {
    if (!isFavorite) return;
    const item = getFavoriteItem();
    if (!item) return;
    if (activeCartKey && activeCartKey !== item.key) {
      removeFavoriteFromCart(activeCartKey);
    }
    addFavoriteToCart(item);
    activeCartKey = item.key;
  }

  function updateFavorite() {
    favorite.setAttribute('aria-pressed', isFavorite ? 'true' : 'false');
    favoriteText.textContent = isFavorite ? 'Sudah ada di keranjang' : 'Tambah ke keranjang';
    favoriteIcon.classList.toggle('is-favorite', isFavorite);
  }

  favorite.addEventListener('click', () => {
    isFavorite = !isFavorite;
    if (isFavorite) {
      window.localStorage.setItem(favoriteKey, '1');
      const item = getFavoriteItem();
      if (item) {
        if (activeCartKey && activeCartKey !== item.key) removeFavoriteFromCart(activeCartKey);
        addFavoriteToCart(item);
        activeCartKey = item.key;
      }
    } else {
      window.localStorage.removeItem(favoriteKey);
      if (activeCartKey) removeFavoriteFromCart(activeCartKey);
      activeCartKey = null;
    }
    updateFavorite();
    status.textContent = isFavorite
      ? 'Produk ditambahkan ke keranjang.'
      : 'Produk dihapus dari keranjang.';
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.reportValidity()) return;

    const selectedColor = product.querySelector('input[name="color"]:checked');
    const selectedSize = product.querySelector('input[name="size"]:checked');
    if (!selectedColor || !selectedSize) {
      status.textContent = 'Pilih warna dan ukuran terlebih dahulu.';
      return;
    }

    const stock = getSelectedStock();
    const count = clampQuantity(quantity.value);
    if (stock < count) {
      status.textContent = `Stok tersedia hanya ${stock} pasang.`;
      return;
    }

    const checkoutItem = getFavoriteItem();
    if (checkoutItem) {
      checkoutItem.quantity = count;
      checkoutItem.stock = stock;
      checkoutItem.price = Number.parseFloat(product.dataset.productPrice) || 0;
      window.localStorage.setItem('converse-checkout', JSON.stringify([checkoutItem]));
      window.location.href = 'checkout.php';
      return;
    }
    status.textContent = 'Produk belum dapat diproses.';
  });

  updateFavorite();
  updateSelectedColor();
})();
