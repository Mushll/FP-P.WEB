/* NyalaTIX: JavaScript bersama (Frontend: Mushallina)
   Validasi sisi klien (NFR-02). Validasi ulang tetap dilakukan di PHP. */
(() => {
  'use strict';

  // Tombol "Tampilkan / Sembunyikan" kata sandi
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });
  });

  // Validasi form: tambahkan class "needs-validation" dan atribut "novalidate" pada <form>
  document.querySelectorAll('form.needs-validation').forEach((form) => {
    const password = form.querySelector('[name="password"]');
    const confirm = form.querySelector('[name="password_confirm"]');

    const checkMatch = () => {
      if (!confirm || !password) return;
      const mismatch = confirm.value !== '' && confirm.value !== password.value;
      confirm.setCustomValidity(mismatch ? 'Kata sandi tidak sama.' : '');
    };

    if (confirm && password) {
      password.addEventListener('input', checkMatch);
      confirm.addEventListener('input', checkMatch);
    }

    // Pesan error dari server hilang begitu pengguna mengetik ulang
    form.querySelectorAll('.is-invalid').forEach((field) => {
      field.addEventListener('input', () => field.classList.remove('is-invalid'), { once: true });
    });

    form.addEventListener('submit', (event) => {
      checkMatch();
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
        const firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) firstInvalid.focus();
      }
      form.classList.add('was-validated');
    });
  });
})();

/* ---- Tambahan halaman (hitung mundur, konfirmasi, pratinjau poster, filter) ---- */
(() => {
  'use strict';

  // Hitung mundur menuju acara: <div data-countdown="2026-12-31T19:00:00"> berisi
  // [data-unit="days|hours|minutes|seconds"] dan [data-countdown-done].
  document.querySelectorAll('[data-countdown]').forEach((box) => {
    const target = new Date(box.dataset.countdown).getTime();
    if (Number.isNaN(target)) return;
    const units = {};
    box.querySelectorAll('[data-unit]').forEach((el) => { units[el.dataset.unit] = el; });
    const done = box.querySelector('[data-countdown-done]');
    const grid = box.querySelector('[data-countdown-grid]');
    let timer;

    const tick = () => {
      let diff = Math.floor((target - Date.now()) / 1000);
      if (diff <= 0) {
        if (grid) grid.hidden = true;
        if (done) done.hidden = false;
        clearInterval(timer);
        return;
      }
      const parts = {
        days: Math.floor(diff / 86400),
        hours: Math.floor((diff % 86400) / 3600),
        minutes: Math.floor((diff % 3600) / 60),
        seconds: diff % 60,
      };
      Object.keys(parts).forEach((k) => {
        if (units[k]) units[k].textContent = String(parts[k]).padStart(2, '0');
      });
    };
    tick();
    timer = setInterval(tick, 1000);
  });

  // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Hapus kategori ini?">
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  // Pratinjau poster sebelum diunggah: <input type="file" data-preview="#idImg">
  document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    const img = document.querySelector(input.dataset.preview);
    const maxBytes = Number(input.dataset.maxBytes || 0);
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      input.setCustomValidity('');
      if (!file) return;
      if (!['image/jpeg', 'image/png'].includes(file.type)) {
        input.setCustomValidity('Poster harus berformat JPG atau PNG.');
      } else if (maxBytes && file.size > maxBytes) {
        input.setCustomValidity('Ukuran poster maksimal 2 MB.');
      }
      if (input.validationMessage) {
        input.classList.add('is-invalid');
        return;
      }
      input.classList.remove('is-invalid');
      if (img) {
        img.src = URL.createObjectURL(file);
        img.hidden = false;
      }
    });
  });

  // Filter otomatis: <select data-autosubmit> mengirim form saat nilainya berubah
  document.querySelectorAll('select[data-autosubmit]').forEach((select) => {
    select.addEventListener('change', () => select.form && select.form.submit());
  });
})();
