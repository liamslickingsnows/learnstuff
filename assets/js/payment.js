(function () {
  const methodElement = document.querySelector('[data-payment-method]');
  const totalElement = document.querySelector('[data-payment-total]');
  const detailElement = document.querySelector('[data-payment-detail]');
  const expiryElement = document.querySelector('[data-payment-expiry]');
  const confirmButton = document.querySelector('[data-payment-confirm]');
  const statusElement = document.querySelector('[data-payment-status]');
  const receiptOverlay = document.querySelector('[data-receipt-overlay]');
  const receiptClose = document.querySelector('[data-receipt-close]');
  const receiptPrint = document.querySelector('[data-receipt-print]');
  const receiptOrder = document.querySelector('[data-receipt-order]');
  const receiptTime = document.querySelector('[data-receipt-time]');
  const receiptMethod = document.querySelector('[data-receipt-method]');
  const receiptItems = document.querySelector('[data-receipt-items]');
  const receiptTotal = document.querySelector('[data-receipt-total]');

  if (!methodElement || !detailElement) return;

  let payment;
  try {
    payment = JSON.parse(window.localStorage.getItem('converse-payment') || 'null');
  } catch (error) {
    payment = null;
  }

  function formatRupiah(amount) {
    return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
  }

  if (!payment) {
    methodElement.textContent = 'Pembayaran tidak ditemukan';
    detailElement.innerHTML = '<p class="note"><a href="cart.php">Kembali ke keranjang</a></p>';
    confirmButton.disabled = true;
    return;
  }

  methodElement.textContent = payment.method;
  totalElement.textContent = formatRupiah(payment.total);

  const accountNumbers = {
    GoPay: '0812 6767 6767',
    OVO: '0812 6767 6767',
    DANA: '0812 6767 6767',
    BCA: '8801 2601 2026',
    Mandiri: '8891 2026 1108',
    QRIS: 'QRIS-CONVERSE-2026'
  };

  if (payment.method === 'QRIS') {
    detailElement.innerHTML = `
      <div class="qris-box">
        <div class="qris-placeholder" role="img" aria-label="Kode QR pembayaran"></div>
        <span>Scan kode QR untuk membayar</span>
      </div>`;
  } else {
    const detail = document.createElement('div');
    detail.className = 'payment-account';
    const label = document.createElement('span');
    label.textContent = ['BCA', 'Mandiri'].includes(payment.method)
      ? 'Nomor virtual account'
      : 'Nomor tujuan';
    const account = document.createElement('strong');
    account.textContent = accountNumbers[payment.method] || '-';
    const copy = document.createElement('button');
    copy.type = 'button';
    copy.className = 'btn-outline';
    copy.textContent = 'Salin';
    copy.addEventListener('click', async () => {
      await navigator.clipboard.writeText(account.textContent);
      copy.textContent = 'Tersalin';
    });
    detail.append(label, account, copy);
    detailElement.appendChild(detail);
  }

  const expiry = new Date(Date.now() + 60 * 60 * 1000);
  expiryElement.textContent = expiry.toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit'
  });

  confirmButton.addEventListener('click', () => {
    const now = new Date();
    const orderNumber = `CV-${now.getFullYear()}${String(now.getMonth() + 1).padStart(2, '0')}${String(now.getDate()).padStart(2, '0')}-${String(now.getHours()).padStart(2, '0')}${String(now.getMinutes()).padStart(2, '0')}`;

    receiptOrder.textContent = orderNumber;
    receiptTime.textContent = now.toLocaleString('id-ID', {
      dateStyle: 'medium',
      timeStyle: 'short'
    });
    receiptMethod.textContent = payment.method;
    receiptTotal.textContent = formatRupiah(payment.total);
    receiptItems.innerHTML = '';

    (payment.items || []).forEach((item) => {
      const row = document.createElement('div');
      const name = document.createElement('span');
      name.textContent = `${item.name} · ${item.color} · EU ${item.size}`;
      const quantity = document.createElement('small');
      quantity.textContent = `${item.quantity} × ${formatRupiah(item.price)}`;
      row.append(name, quantity);
      receiptItems.appendChild(row);
    });

    statusElement.textContent = 'Pembayaran berhasil dikonfirmasi.';
    confirmButton.textContent = 'Menampilkan struk...';
    confirmButton.disabled = true;

    fetch('../api/save-payment.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        order_number: orderNumber,
        payment_method: payment.method,
        shipping: payment.shipping || {},
        items: payment.items || []
      })
    })
      .then(async (response) => {
        const data = await response.json();
        if (!response.ok) {
          throw new Error(data.message || 'Transaksi gagal disimpan.');
        }
        statusElement.textContent = 'Pembayaran berhasil dikonfirmasi dan tersimpan.';
        window.localStorage.removeItem('converse-checkout');
        window.localStorage.removeItem('converse-payment');
      })
      .catch((error) => {
        statusElement.textContent = error.message;
      });

    receiptOverlay.hidden = false;
    document.body.classList.add('receipt-open');
  });

  receiptClose.addEventListener('click', () => {
    receiptOverlay.hidden = true;
    document.body.classList.remove('receipt-open');
  });

  receiptOverlay.addEventListener('click', (event) => {
    if (event.target === receiptOverlay) {
      receiptOverlay.hidden = true;
      document.body.classList.remove('receipt-open');
    }
  });

  receiptPrint.addEventListener('click', () => {
    window.print();
  });
})();
