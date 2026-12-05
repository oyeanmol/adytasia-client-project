(function () {
  var toggle = document.getElementById('fgh-adm-toggle');
  var backdrop = document.getElementById('fgh-adm-backdrop');

  if (toggle) {
    toggle.addEventListener('click', function () {
      if (window.innerWidth <= 991) {
        document.body.classList.toggle('fgh-adm-mobile-open');
      } else {
        document.body.classList.toggle('fgh-adm-collapsed');
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      document.body.classList.remove('fgh-adm-mobile-open');
    });
  }

  document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.getElementById(btn.getAttribute('data-toggle-pw'));
      if (!target) return;
      var icon = btn.querySelector('i');
      if (target.type === 'password') {
        target.type = 'text';
        if (icon) icon.className = 'far fa-eye-slash';
      } else {
        target.type = 'password';
        if (icon) icon.className = 'far fa-eye';
      }
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      var msg = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
      if (!window.confirm(msg)) {
        ev.preventDefault();
      }
    });
  });

  window.addEventListener('pageshow', function (ev) {
    if (ev.persisted) {
      window.location.reload();
    }
  });
})();
