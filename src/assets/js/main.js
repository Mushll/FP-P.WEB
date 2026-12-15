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