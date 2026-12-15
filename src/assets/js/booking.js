/* NyalaTIX: form pemesanan (Frontend: Mushallina)
   Menghitung total otomatis dan menjaga jumlah tiket di antara 0 dan sisa stok (FR-11, FR-12).
   Server tetap menghitung ulang total dari harga di database (PRD 6.5). */
(() => {
  'use strict';

  const form = document.getElementById('bookingForm');
  if (!form) return;

  const rows = Array.from(form.querySelectorAll('[data-booking-row]'));
  const list = document.getElementById('summaryList');
  const empty = document.getElementById('summaryEmpty');
  const totalEl = document.getElementById('summaryTotal');
  const submit = document.getElementById('bookingSubmit');
  const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

  const clamp = (input) => {
    const max = Number(input.max) || 0;
    let value = parseInt(input.value, 10);
    if (Number.isNaN(value) || value < 0) value = 0;
    if (value > max) value = max;
    input.value = value;
    return value;
  };

  const render = () => {
    let total = 0;
    let count = 0;
    list.innerHTML = '';

    rows.forEach((row) => {
      const input = row.querySelector('input[type="number"]');
      const minus = row.querySelector('[data-qty-minus]');
      const plus = row.querySelector('[data-qty-plus]');
      const qty = clamp(input);
      const max = Number(input.max) || 0;
      const price = Number(row.dataset.price) || 0;

      minus.disabled = qty <= 0;
      plus.disabled = qty >= max;
      row.classList.toggle('has-qty', qty > 0);

      if (qty > 0) {
        const subtotal = qty * price;
        total += subtotal;
        count += qty;
        const li = document.createElement('li');
        const label = document.createElement('span');
        label.textContent = `${row.dataset.name} × ${qty}`;
        const amount = document.createElement('span');
        amount.textContent = rupiah.format(subtotal);
        li.append(label, amount);
        list.appendChild(li);
      }
    });

    empty.hidden = count > 0;
    list.hidden = count === 0;
    totalEl.textContent = rupiah.format(total);
    submit.disabled = count === 0;
  };

  rows.forEach((row) => {
    const input = row.querySelector('input[type="number"]');
    row.querySelector('[data-qty-minus]').addEventListener('click', () => {
      input.value = Math.max(0, (parseInt(input.value, 10) || 0) - 1);
      render();
    });
    row.querySelector('[data-qty-plus]').addEventListener('click', () => {
      input.value = (parseInt(input.value, 10) || 0) + 1;
      render();
    });
    input.addEventListener('input', render);
    input.addEventListener('change', render);
  });

  render();
})();
