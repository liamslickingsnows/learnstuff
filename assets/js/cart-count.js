(function () {
  function readCartCount() {
    try {
      const cart = JSON.parse(window.localStorage.getItem('converse-cart') || '[]');
      return Array.isArray(cart) ? cart.length : 0;
    } catch (error) {
      return 0;
    }
  }

  function updateCartCount() {
    const count = readCartCount();
    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
      badge.textContent = String(count);
      badge.hidden = count === 0;
    });
  }

  updateCartCount();
  window.addEventListener('storage', updateCartCount);
  window.addEventListener('converse-cart-updated', updateCartCount);
})();
