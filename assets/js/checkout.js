(function () {
  const cartKey = 'converse-checkout';
  const itemsElement = document.querySelector('[data-checkout-items]');
  const subtotalElement = document.querySelector('[data-checkout-subtotal]');
  const feeElement = document.querySelector('[data-checkout-fee]');
  const totalElement = document.querySelector('[data-checkout-total]');
  const form = document.querySelector('[data-checkout-form]');
  const status = document.querySelector('[data-checkout-status]');
  const shippingForm = document.querySelector('[data-shipping-form]');
  const shippingStatus = document.querySelector('[data-shipping-status]');
  const backShipping = document.querySelector('[data-back-shipping]');
  const stepShipping = document.querySelector('[data-step="shipping"]');
  const stepPayment = document.querySelector('[data-step="payment"]');
  const provinceSelect = shippingForm.querySelector('[name="province"]');
  const citySelect = shippingForm.querySelector('[data-city-select]');

  if (!itemsElement || !form) return;

  function readItems() {
    try {
      const items = JSON.parse(window.localStorage.getItem(cartKey) || '[]');
      return Array.isArray(items) ? items : [];
    } catch (error) {
      return [];
    }
  }

  function formatRupiah(amount) {
    return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
  }

  let items = readItems();
  if (!items.length) {
    itemsElement.innerHTML = '<p class="note">Tidak ada produk yang dipilih. <a href="cart.php">Buka keranjang</a>.</p>';
    form.querySelector('.checkout-submit').disabled = true;
  } else {
    itemsElement.innerHTML = '';
    items.forEach((item) => {
      const row = document.createElement('div');
      row.className = 'checkout-item';

      const image = document.createElement('img');
      image.src = item.image || '../assets/img/product-1.jpeg';
      image.alt = item.name;

      const info = document.createElement('div');
      const name = document.createElement('strong');
      name.textContent = item.name;
      const details = document.createElement('span');
      details.textContent = `${item.color} · EU ${item.size} · ${item.quantity} pasang`;
      info.append(name, details);

      const price = document.createElement('strong');
      price.textContent = formatRupiah(Number(item.price) * Number(item.quantity));

      row.append(image, info, price);
      itemsElement.appendChild(row);
    });
  }

  const subtotal = items.reduce(
    (sum, item) => sum + Number(item.price) * Number(item.quantity),
    0
  );

  const paymentFees = {
    GoPay: 1500,
    OVO: 1500,
    DANA: 1500,
    BCA: 4000,
    Mandiri: 4000,
    QRIS: 0
  };

  const citiesByProvince = {
    'DKI Jakarta': ['Jakarta Barat', 'Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
    'Jawa Barat': ['Bandung', 'Bekasi', 'Bogor', 'Cirebon', 'Depok', 'Sukabumi', 'Tasikmalaya'],
    'Jawa Tengah': ['Magelang', 'Pekalongan', 'Salatiga', 'Semarang', 'Solo', 'Tegal'],
    'Jawa Timur': ['Batu', 'Blitar', 'Madiun', 'Malang', 'Mojokerto', 'Probolinggo', 'Surabaya'],
    'Kalimantan Timur': ['Balikpapan', 'Bontang', 'Kutai Kartanegara', 'Penajam Paser Utara', 'Samarinda']
  };

  provinceSelect.addEventListener('change', () => {
    const cities = citiesByProvince[provinceSelect.value] || [];
    citySelect.innerHTML = '<option value="">Pilih kota</option>';

    cities.forEach((city) => {
      const option = document.createElement('option');
      option.value = city;
      option.textContent = city;
      citySelect.appendChild(option);
    });

    citySelect.disabled = cities.length === 0;
  });

  function updateTotal() {
    const selected = form.querySelector('input[name="payment"]:checked');
    const fee = selected ? paymentFees[selected.value] || 0 : 0;
    subtotalElement.textContent = formatRupiah(subtotal);
    feeElement.textContent = formatRupiah(fee);
    totalElement.textContent = formatRupiah(subtotal + fee);
  }

  form.querySelectorAll('input[name="payment"]').forEach((input) => {
    input.addEventListener('change', updateTotal);
  });

  function showPaymentStep() {
    shippingForm.hidden = true;
    form.hidden = false;
    stepShipping.classList.remove('is-active');
    stepShipping.classList.add('is-complete');
    stepPayment.disabled = false;
    stepPayment.classList.add('is-active');
    stepPayment.setAttribute('aria-current', 'step');
    stepShipping.removeAttribute('aria-current');
  }

  function showShippingStep() {
    form.hidden = true;
    shippingForm.hidden = false;
    stepPayment.classList.remove('is-active');
    stepPayment.disabled = true;
    stepPayment.removeAttribute('aria-current');
    stepShipping.classList.remove('is-complete');
    stepShipping.classList.add('is-active');
    stepShipping.setAttribute('aria-current', 'step');
  }

  shippingForm.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!shippingForm.reportValidity()) {
      shippingStatus.textContent = 'Lengkapi semua data pengiriman yang bertanda *.';
      return;
    }
    shippingStatus.textContent = '';
    showPaymentStep();
  });

  backShipping.addEventListener('click', showShippingStep);

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!items.length) return;

    const selected = form.querySelector('input[name="payment"]:checked');
    if (!selected) return;

    const shippingData = new FormData(shippingForm);
    const shipping = Object.fromEntries(shippingData.entries());

    window.localStorage.setItem(
      'converse-payment',
      JSON.stringify({
        method: selected.value,
        total: subtotal + (paymentFees[selected.value] || 0),
        items: items,
        shipping: shipping
      })
    );
    window.location.href = 'payment.php';
  });

  updateTotal();
})();
