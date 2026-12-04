/* KerjaSela Frontend Interactions */
(function () {
  'use strict';

  // Mobile dashboard sidebar toggle
  const sidebarToggle = document.getElementById('ksSidebarToggle');
  const sidebar = document.getElementById('ksDashboardSidebar');
  const sidebarBackdrop = document.getElementById('ksSidebarBackdrop');

  if (sidebarToggle && sidebar) {
    const closeSidebar = function () {
      sidebar.classList.remove('show');
      if (sidebarBackdrop) sidebarBackdrop.classList.add('d-none');
    };

    sidebarToggle.addEventListener('click', function () {
      const opening = !sidebar.classList.contains('show');
      sidebar.classList.toggle('show', opening);
      if (sidebarBackdrop) sidebarBackdrop.classList.toggle('d-none', !opening);
    });

    if (sidebarBackdrop) {
      sidebarBackdrop.addEventListener('click', closeSidebar);
    }
  }

  // Confirm destructive actions cleanly
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      const msg = el.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
      if (!window.confirm(msg)) {
        ev.preventDefault();
      }
    });
  });

  // Client-side CV file size & PDF preview feedback before submit
  document.querySelectorAll('input[type="file"][data-max-bytes]').forEach(function (input) {
    input.addEventListener('change', function () {
      const file = input.files && input.files[0];
      const feedbackId = input.getAttribute('data-feedback-target');
      const feedbackEl = feedbackId ? document.getElementById(feedbackId) : null;
      if (!file) {
        if (feedbackEl) feedbackEl.textContent = '';
        return;
      }
      const maxBytes = parseInt(input.getAttribute('data-max-bytes') || '2097152', 10);
      const acceptExt = (input.getAttribute('data-accept-ext') || '').split(',').filter(Boolean);
      const ext = file.name.split('.').pop().toLowerCase();

      if (acceptExt.length && !acceptExt.includes(ext)) {
        input.value = '';
        if (feedbackEl) {
          feedbackEl.className = 'small text-danger mt-1';
          feedbackEl.textContent = 'Format file tidak didukung. Gunakan: ' + acceptExt.join(', ').toUpperCase();
        }
        return;
      }

      if (file.size > maxBytes) {
        input.value = '';
        const maxMb = (maxBytes / 1048576).toFixed(1);
        if (feedbackEl) {
          feedbackEl.className = 'small text-danger mt-1';
          feedbackEl.textContent = 'Ukuran file melebihi batas maksimal ' + maxMb + ' MB.';
        }
        return;
      }

      if (feedbackEl) {
        feedbackEl.className = 'small text-success mt-1';
        feedbackEl.textContent = 'File siap diunggah: ' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
      }
    });
  });

  // Auto-dismiss non-critical alerts after 6 seconds
  document.querySelectorAll('.alert-dismissible[data-auto-dismiss="true"]').forEach(function (alertEl) {
    window.setTimeout(function () {
      if (window.bootstrap && window.bootstrap.Alert) {
        window.bootstrap.Alert.getOrCreateInstance(alertEl).close();
      }
    }, 6000);
  });
})();
