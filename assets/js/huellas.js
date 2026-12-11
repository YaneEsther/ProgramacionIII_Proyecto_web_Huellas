/* Huellas — interactividad (ES6+): tema, validación, confirmaciones, modales de edición y carrito con Fetch. */
(() => {
  'use strict';
  const csrf = document.querySelector('meta[name="csrf"]')?.content || '';

  // ---------- Tema claro / oscuro ----------
  const html = document.documentElement;
  const pintarIconos = () => {
    const oscuro = html.getAttribute('data-bs-theme') === 'dark';
    document.querySelectorAll('.theme-toggle i').forEach(i => { i.className = oscuro ? 'fa-solid fa-sun' : 'fa-solid fa-moon'; });
  };
  document.querySelectorAll('.theme-toggle').forEach(btn => btn.addEventListener('click', () => {
    const nuevo = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', nuevo);
    try { localStorage.setItem('huellas-tema', nuevo); } catch (e) { /* almacenamiento bloqueado */ }
    pintarIconos();
  }));
  pintarIconos();

  // ---------- Mostrar / ocultar contraseña ----------
  document.querySelectorAll('.toggle-pass').forEach(btn => btn.addEventListener('click', () => {
    const campo = btn.parentElement.querySelector('input');
    const ver = campo.type === 'password';
    campo.type = ver ? 'text' : 'password';
    btn.querySelector('i').className = ver ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
  }));

  // ---------- Validación en cliente (antes de enviar al servidor) ----------
  const reglaCampo = (el) => {
    const v = el.value.trim();
    if (el.required && v === '') return el.dataset.msg || 'Este campo es obligatorio.';
    if (v === '') return '';
    if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Escribe un correo válido.';
    if (el.minLength > 0 && el.value.length < el.minLength) return `Mínimo ${el.minLength} caracteres.`;
    if (el.dataset.igual && el.value !== document.querySelector(el.dataset.igual)?.value) return 'Las contraseñas no coinciden.';
    if (el.type === 'number' && el.min !== '' && Number(v) < Number(el.min)) return `El valor mínimo es ${el.min}.`;
    return '';
  };
  document.querySelectorAll('form[data-validar]').forEach(form => {
    form.setAttribute('novalidate', '');
    form.addEventListener('submit', (ev) => {
      let ok = true;
      form.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.type === 'hidden' || el.type === 'file') return;
        const msg = reglaCampo(el);
        el.classList.toggle('is-invalid', msg !== '');
        let fb = el.closest('.input-icon')?.nextElementSibling || el.nextElementSibling;
        if (!fb || !fb.classList.contains('invalid-feedback')) {
          fb = document.createElement('div'); fb.className = 'invalid-feedback';
          (el.closest('.input-icon') || el).after(fb);
        }
        fb.textContent = msg;
        if (msg) ok = false;
      });
      if (!ok) { ev.preventDefault(); form.querySelector('.is-invalid')?.focus(); }
    });
  });

  // ---------- Modal de confirmación para acciones destructivas ----------
  const modalConf = document.getElementById('modalConfirmar');
  if (modalConf) {
    document.querySelectorAll('.js-confirmar').forEach(btn => btn.addEventListener('click', () => {
      modalConf.querySelector('form').action = btn.dataset.url || window.location.pathname;
      modalConf.querySelector('[name=accion]').value = btn.dataset.accion || 'eliminar';
      modalConf.querySelector('[name=id]').value = btn.dataset.id || '';
      modalConf.querySelector('.js-texto').textContent = btn.dataset.texto || '¿Seguro que quieres continuar?';
      modalConf.querySelector('.js-si').textContent = btn.dataset.boton || 'Sí, continuar';
    }));
  }

  // ---------- Rellenar modales de edición: data-f-<campo> -> [name=<campo>] ----------
  // Delegación de eventos: también funciona con botones que se crean después (p. ej. el catálogo dinámico).
  document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('.js-editar');
    if (!btn) return;
    const modal = document.querySelector(btn.dataset.bsTarget);
    if (!modal) return;
    Object.entries(btn.dataset).forEach(([k, val]) => {
      if (!/^f[A-Z]/.test(k)) return;
      const nombre = k.charAt(1).toLowerCase() + k.slice(2);
      const campo = modal.querySelector(`[name="${nombre}"]`);
      if (campo) campo.value = val;
    });
  });

  // ---------- Toast ----------
  const toast = (texto, tipo = 'success') => {
    const cont = document.getElementById('toasts');
    if (!cont) return;
    const el = document.createElement('div');
    el.className = `toast align-items-center border-0 text-bg-${tipo}`;
    el.setAttribute('role', 'status');
    el.innerHTML = '<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button></div>';
    el.querySelector('.toast-body').textContent = texto;
    cont.appendChild(el);
    const t = new bootstrap.Toast(el, { delay: 2800 });
    el.addEventListener('hidden.bs.toast', () => el.remove());
    t.show();
  };

  // ---------- Catálogo de inicio sin recargar la página ----------
  // Filtrar por categoría, buscar y cambiar de página piden el HTML nuevo a api/catalogo.php con fetch()
  // y lo colocan en #catalogo-dinamico. La página NO se recarga, así que la pantalla no sube al principio.
  const catalogo = document.getElementById('catalogo-dinamico');
  if (catalogo) {
    const campoBuscar = document.getElementById('buscar-mascota');
    const formBuscar = document.getElementById('form-buscar');
    let numPeticion = 0;       // sirve para ignorar respuestas viejas si el usuario hace clic rápido
    let temporizador = null;

    const cargar = async (params, { historial = true, enfocarHref = null } = {}) => {
      const mia = ++numPeticion;
      catalogo.style.minHeight = catalogo.offsetHeight + 'px';   // mantiene la altura: evita saltos al cambiar el contenido
      catalogo.classList.add('cargando');
      catalogo.setAttribute('aria-busy', 'true');
      try {
        const qs = params.toString();
        const resp = await fetch(catalogo.dataset.api + (qs ? '?' + qs : ''), { headers: { 'Accept': 'application/json' } });
        if (!resp.ok) throw new Error('HTTP ' + resp.status);
        const json = await resp.json();
        if (mia !== numPeticion) return;                         // llegó una respuesta más nueva
        catalogo.innerHTML = json.html;
        catalogo.dataset.cat = String(json.cat);
        catalogo.dataset.q = json.q;
        if (campoBuscar && document.activeElement !== campoBuscar) campoBuscar.value = json.q;
        const destino = location.pathname + (qs ? '?' + qs : '');
        if (historial && destino !== location.pathname + location.search) history.pushState(null, '', destino);
        if (enfocarHref) {                                       // el teclado conserva su lugar (sin mover la pantalla)
          const nuevo = [...catalogo.querySelectorAll('a')].find(a => a.getAttribute('href') === enfocarHref);
          if (nuevo) nuevo.focus({ preventScroll: true });
        }
      } catch (e) {
        if (mia === numPeticion) toast('No se pudo actualizar el listado. Revisa tu conexión.', 'danger');
      } finally {
        if (mia === numPeticion) {
          catalogo.style.minHeight = '';
          catalogo.classList.remove('cargando');
          catalogo.removeAttribute('aria-busy');
        }
      }
    };

    // Clic en las categorías y en la paginación
    catalogo.addEventListener('click', (ev) => {
      const a = ev.target.closest('a.filter-pill, a.page-link');
      if (!a || ev.ctrlKey || ev.metaKey || ev.shiftKey || ev.button !== 0) return;   // Ctrl+clic abre otra pestaña como siempre
      ev.preventDefault();
      if (a.closest('.disabled, .active')) return;
      cargar(new URL(a.href, location.href).searchParams, { enfocarHref: a.getAttribute('href') });
    });

    // Buscador: al enviar y también mientras se escribe (con una pequeña pausa)
    const buscar = () => {
      const p = new URLSearchParams();
      if (catalogo.dataset.cat && catalogo.dataset.cat !== '0') p.set('cat', catalogo.dataset.cat);
      const texto = campoBuscar ? campoBuscar.value.trim() : '';
      if (texto) p.set('q', texto);
      if (texto === (catalogo.dataset.q || '')) return;          // nada cambió
      cargar(p);
    };
    formBuscar?.addEventListener('submit', (ev) => { ev.preventDefault(); clearTimeout(temporizador); buscar(); });
    campoBuscar?.addEventListener('input', () => { clearTimeout(temporizador); temporizador = setTimeout(buscar, 400); });

    // Botones Atrás / Adelante del navegador
    window.addEventListener('popstate', () => {
      const p = new URLSearchParams(location.search);
      if (campoBuscar) campoBuscar.value = p.get('q') || '';
      cargar(p, { historial: false });
    });
  }

  // ---------- Carrito con Fetch API ----------
  document.querySelectorAll('.js-add-cart').forEach(btn => btn.addEventListener('click', async () => {
    btn.disabled = true;
    try {
      const datos = new FormData();
      datos.append('id', btn.dataset.id);
      const resp = await fetch(btn.dataset.url, { method: 'POST', body: datos, headers: { 'X-CSRF-Token': csrf } });
      const json = await resp.json();
      if (json.ok) {
        document.querySelectorAll('.js-cart-count').forEach(b => { b.textContent = json.unidades; b.classList.toggle('d-none', json.unidades === 0); });
        toast(json.mensaje, 'success');
      } else {
        toast(json.mensaje || 'No se pudo agregar.', 'warning');
      }
    } catch (e) {
      toast('Error de conexión. Inténtalo de nuevo.', 'danger');
    } finally {
      btn.disabled = false;
    }
  }));
})();
