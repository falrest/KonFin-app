/**
 * KonveksiFin UI helpers
 * Hanya interaksi presentasi: modal, toast, sidebar, stepper, validasi form client-side.
 * Logika bisnis & otorisasi tetap di server (Laravel).
 */
(function () {
  'use strict';

  /* --------------------------------------------------------------------------
   * Utilities
   * -------------------------------------------------------------------------- */
  const rupiah = (n) => {
    const val = Math.round(Number(n) || 0);
    return (val < 0 ? '-Rp' : 'Rp') + Math.abs(val).toLocaleString('id-ID');
  };

  /* --------------------------------------------------------------------------
   * Sidebar (mobile)
   * -------------------------------------------------------------------------- */
  const menuBtn = document.getElementById('menuBtn');
  const scrim = document.getElementById('scrim');
  if (menuBtn && scrim) {
    menuBtn.addEventListener('click', () => document.body.classList.add('menu-open'));
    scrim.addEventListener('click', () => document.body.classList.remove('menu-open'));
  }

  /* --------------------------------------------------------------------------
   * Toast
   * -------------------------------------------------------------------------- */
  function showToast(message, tone = 'green') {
    let box = document.getElementById('toasts');
    if (!box) {
      box = document.createElement('div');
      box.id = 'toasts';
      box.setAttribute('role', 'status');
      box.setAttribute('aria-live', 'polite');
      document.body.appendChild(box);
    }
    const item = document.createElement('div');
    item.className = 'toast toast-' + tone;
    item.textContent = message;
    box.appendChild(item);
    setTimeout(() => item.remove(), 4200);
  }

  document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
    setTimeout(() => el.remove(), Number(el.dataset.autoDismiss) || 4200);
  });

  /* --------------------------------------------------------------------------
   * Login: demo account autofill
   * -------------------------------------------------------------------------- */
  document.querySelectorAll('[data-demo-user]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const form = document.getElementById('loginForm');
      if (!form) return;
      const userInput = form.querySelector('input[name="username"]');
      const passInput = form.querySelector('input[name="password"]');
      if (userInput) userInput.value = btn.dataset.demoUser || '';
      if (passInput) passInput.value = btn.dataset.demoPass || '';
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.focus();
    });
  });

  /* --------------------------------------------------------------------------
   * Print trigger
   * -------------------------------------------------------------------------- */
  document.querySelectorAll('[data-print]').forEach((btn) => {
    btn.addEventListener('click', () => window.print());
  });

  /* --------------------------------------------------------------------------
   * Modal
   * -------------------------------------------------------------------------- */
  let activeModal = null;
  let lastFocus = null;

  function openModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    if (activeModal && activeModal !== overlay) {
      activeModal.hidden = true;
    }
    lastFocus = document.activeElement;
    overlay.hidden = false;
    document.body.classList.add('modal-open');
    activeModal = overlay;
    const first = overlay.querySelector('input:not([type=hidden]), select, textarea, button');
    if (first) first.focus();
  }

  function closeModal(targetOverlay) {
    const modal = targetOverlay || activeModal || document.querySelector('.modal-overlay:not([hidden])');
    if (!modal) return;
    modal.hidden = true;
    document.body.classList.remove('modal-open');
    if (activeModal === modal) activeModal = null;
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-modal-open]');
    if (opener) {
      event.preventDefault();
      if (!opener.disabled) openModal(opener.dataset.modalOpen);
      return;
    }
    const closer = event.target.closest('[data-modal-close]');
    if (closer) {
      event.preventDefault();
      closeModal(closer.closest('.modal-overlay'));
      return;
    }
    if (event.target.classList.contains('modal-overlay')) {
      closeModal(event.target);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeModal();
  });

  const openOnLoad = document.body.dataset.openModal;
  if (openOnLoad) openModal(openOnLoad);

  /* --------------------------------------------------------------------------
   * Auto-submit filters
   * -------------------------------------------------------------------------- */
  document.querySelectorAll('[data-auto-submit]').forEach((el) => {
    el.addEventListener('change', () => {
      const form = el.closest('form');
      if (form) form.submit();
    });
  });

  /* --------------------------------------------------------------------------
   * Confirm forms (data-confirm on submit buttons)
   * -------------------------------------------------------------------------- */
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (form.dataset.confirmed === '1') return;
      event.preventDefault();
      const message = form.dataset.confirm || 'Lanjutkan?';
      if (window.confirm(message)) {
        form.dataset.confirmed = '1';
        form.submit();
      }
    });
  });

  /* --------------------------------------------------------------------------
   * Admin: verifikasi preview (client-side summary only)
   * -------------------------------------------------------------------------- */
  document.querySelectorAll('[data-physical]').forEach((input) => {
    input.addEventListener('input', () => {
      const code = input.dataset.physical;
      const row = input.closest('[data-verify-row]') || document.querySelector(`[data-verify-row="${code}"]`);
      const gapEl = document.querySelector(`[data-gap="${code}"]`);
      if (!row || !gapEl) return;

      const raw = input.value.trim();
      const jumlah = Number(row.dataset.jumlah);
      const val = Number(raw);

      if (raw !== '' && Number.isInteger(val) && val >= 0 && val <= jumlah) {
        const gap = jumlah - val;
        gapEl.textContent = gap + ' pcs';
        gapEl.classList.toggle('text-orange', gap > 0);
      } else {
        gapEl.textContent = '-';
        gapEl.classList.remove('text-orange');
      }
    });
  });

  document.querySelectorAll('[data-verify-trigger]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const code = btn.dataset.verifyTrigger;
      const row = btn.closest('[data-verify-row]') || document.querySelector(`[data-verify-row="${code}"]`);
      const input = document.querySelector(`[data-physical="${code}"]`);
      const jumlah = Number(row ? row.dataset.jumlah : NaN);
      const rate = Number(row ? row.dataset.rate : 0);
      const raw = input ? input.value.trim() : '';
      const fisik = Number(raw);

      if (raw === '' || !Number.isInteger(fisik) || fisik < 0) {
        showToast('Isi dulu jumlah fisik yang diterima.', 'red');
        if (input) input.focus();
        return;
      }
      if (fisik > jumlah) {
        showToast('Jumlah fisik tidak boleh lebih besar dari yang dicatat.', 'red');
        if (input) input.focus();
        return;
      }

      const setText = (sel, value) => {
        const node = document.querySelector(sel);
        if (node) node.textContent = value;
      };
      setText(`[data-summary-fisik="${code}"]`, fisik + ' pcs');
      setText(`[data-summary-gap="${code}"]`, (jumlah - fisik) + ' pcs');
      setText(`[data-summary-wage="${code}"]`, rupiah(fisik * rate));

      const hidden = document.querySelector(`[data-submit-fisik="${code}"]`);
      if (hidden) hidden.value = String(fisik);

      openModal('modal-verify-' + code);
    });
  });

  /* --------------------------------------------------------------------------
   * User: hasil kerja stepper + confirm modal
   * -------------------------------------------------------------------------- */
  const workForm = document.getElementById('workForm');
  if (workForm) {
    const qtyInput = document.getElementById('qty');
    const errorEl = document.getElementById('workError');
    const actionInput = document.getElementById('workAction');
    const summaryEl = document.getElementById('workConfirmSummary');

    const setQty = (val) => {
      const clamped = Math.max(0, Math.min(9999, Math.floor(val)));
      qtyInput.value = clamped > 0 ? String(clamped) : '';
    };

    workForm.querySelectorAll('[data-step]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const step = btn.dataset.step;
        if (step === 'clear') setQty(0);
        else setQty(Number(qtyInput.value || 0) + Number(step));
      });
    });

    workForm.addEventListener('submit', (event) => {
      if (workForm.dataset.confirmed === '1') return;
      event.preventDefault();
      const checked = workForm.querySelector('input[name="produk"]:checked');
      const produk = checked ? checked.value : '';
      const jumlah = Number(qtyInput.value);
      const fail = (msg) => {
        if (!errorEl) return;
        errorEl.textContent = msg;
        errorEl.hidden = false;
        errorEl.scrollIntoView({ block: 'center' });
      };
      if (!produk) return fail('Pilih dulu barangnya: Topi atau Dasi.');
      if (!Number.isInteger(jumlah) || jumlah < 1) return fail('Isi jumlah barang, minimal 1.');
      if (errorEl) errorEl.hidden = true;
      if (summaryEl) summaryEl.textContent = jumlah + ' pcs ' + produk;
      openModal('modal-confirm-work');
    });

    document.querySelectorAll('[data-work-submit]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (actionInput) actionInput.value = btn.dataset.workSubmit;
        workForm.dataset.confirmed = '1';
        workForm.submit();
      });
    });
  }
})();
