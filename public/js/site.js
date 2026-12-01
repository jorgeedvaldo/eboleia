(function () {
  var modal = document.getElementById('driver-modal');
  var form = document.getElementById('driver-form');
  if (!modal || !form) return;

  var success = document.getElementById('form-success');
  var status = document.getElementById('form-status');
  var submit = document.getElementById('form-submit');
  var lastFocus = null;

  function openModal() {
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.body.classList.add('modal-open');
    var first = form.querySelector('input[name=name]');
    if (first) setTimeout(function () { first.focus(); }, 50);
  }

  function closeModal() {
    modal.hidden = true;
    document.body.classList.remove('modal-open');
    if (lastFocus) lastFocus.focus();
  }

  document.querySelectorAll('[data-open-modal]').forEach(function (el) {
    el.addEventListener('click', openModal);
  });
  modal.querySelectorAll('[data-close-modal]').forEach(function (el) {
    el.addEventListener('click', closeModal);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !modal.hidden) closeModal();
  });

  // Reabre o modal se o servidor devolveu erros (envio sem JavaScript).
  if (form.querySelector('.field__error:not(:empty)')) openModal();

  // Telefone: garante o prefixo +244 e remove caracteres inválidos.
  var phone = form.elements.phone;
  phone.addEventListener('input', function () {
    var digits = phone.value.replace(/[^\d]/g, '');
    if (digits.indexOf('244') === 0) digits = digits.slice(3);
    phone.value = '+244' + digits.slice(0, 9);
  });
  phone.addEventListener('focus', function () { if (!phone.value) phone.value = '+244'; });

  function setError(name, msg) {
    var wrap = form.querySelector('[data-field="' + name + '"]');
    var out = form.querySelector('[data-error="' + name + '"]');
    if (wrap) wrap.classList.toggle('has-error', !!msg);
    if (out) out.textContent = msg || '';
  }

  function onEdit(e) {
    var wrap = e.target.closest('[data-field]');
    if (wrap) setError(wrap.getAttribute('data-field'), '');
  }
  form.addEventListener('input', onEdit);
  form.addEventListener('change', onEdit);

  function clearErrors() {
    form.querySelectorAll('[data-field]').forEach(function (w) { w.classList.remove('has-error'); });
    form.querySelectorAll('[data-error]').forEach(function (o) { o.textContent = ''; });
    status.textContent = '';
  }

  function validate() {
    var ok = true;
    function need(name, cond, msg) { if (!cond) { setError(name, msg); ok = false; } }
    var v = function (n) { var c = form.querySelector('[name=' + n + ']:checked'); return c ? c.value : ''; };
    need('name', form.elements.name.value.trim().length >= 3, 'Indica o teu nome.');
    need('phone', /^\+244\d{9}$/.test(phone.value), 'Usa o formato +244 9XX XXX XXX.');
    need('has_license', v('has_license'), 'Seleciona uma opção.');
    need('vehicle_type', v('vehicle_type'), 'Seleciona uma opção.');
    need('owns_vehicle', v('owns_vehicle'), 'Seleciona uma opção.');
    need('consent', form.elements.consent.checked, 'Tens de aceitar para continuar.');
    return ok;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearErrors();
    if (!validate()) {
      var bad = form.querySelector('.has-error');
      if (bad) bad.scrollIntoView({ block: 'center', behavior: 'smooth' });
      return;
    }

    submit.disabled = true;
    var label = submit.textContent;
    submit.textContent = 'A enviar…';

    fetch(form.action, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: new FormData(form),
      credentials: 'same-origin'
    }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) { return { res: res, data: data }; });
    }).then(function (r) {
      if (r.res.ok) {
        form.hidden = true;
        success.hidden = false;
        form.reset();
        phone.value = '+244';
      } else if (r.res.status === 422 && r.data.errors) {
        Object.keys(r.data.errors).forEach(function (k) { setError(k, r.data.errors[k][0]); });
      } else if (r.res.status === 429) {
        status.textContent = 'Demasiadas tentativas. Tenta novamente dentro de instantes.';
      } else {
        status.textContent = 'Não foi possível enviar. Tenta novamente.';
      }
    }).catch(function () {
      status.textContent = 'Sem ligação. Verifica a internet e tenta novamente.';
    }).then(function () {
      submit.disabled = false;
      submit.textContent = label;
    });
  });

  // Ao reabrir após sucesso, mostra o formulário limpo.
  document.querySelectorAll('[data-open-modal]').forEach(function (el) {
    el.addEventListener('click', function () { form.hidden = false; success.hidden = true; });
  });
})();
