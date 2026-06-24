// Carrito de compras con localStorage
const CART_KEY = 'truxup-cart';
const USER_KEY = 'truxup-user';
const DISCOUNT_MIN_QTY = 3;
const DISCOUNT_MIN_RATING = 4.5;
const DISCOUNT_PCT = 0.10;


function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
  catch { return []; }
}

function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function hasQtyDiscount(item) {
  return item.qty >= DISCOUNT_MIN_QTY && parseFloat(item.rating) >= DISCOUNT_MIN_RATING;
}

function getUnitPrice(item) {
  return hasQtyDiscount(item) ? item.price * (1 - DISCOUNT_PCT) : item.price;
}

function getCartCount() {
  return getCart().reduce((s, i) => s + i.qty, 0);
}

function updateCartBadge() {
  const count = getCartCount();
  const badge = document.getElementById('cart-badge');
  if (!badge) return;
  badge.textContent = count;
  badge.style.display = count > 0 ? '' : 'none';
}

function addToCart(product) {
  // Si NO está logueado, guardar en localStorage
  if (!window.isAuthenticated) {
    const cart = getCart();
    const idx = cart.findIndex(i => i.id == product.id);

    if (idx >= 0) {
      cart[idx].qty++;
    } else {
      cart.push({ ...product, qty: 1 });
    }

    saveCart(cart);
    updateCartBadge();
    renderCartOffcanvas();

    if (document.getElementById('cart-page-items')) {
      renderCartPage();
    }

    showToast(`<strong>${product.name}</strong> añadido al carrito`, 'success');
    return;
  }

  fetch(`${window.BASE_URL || ''}/carrito/agregar/${product.id}`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    }
  })
  .then(async response => {
  if (!response.ok) {
    const errorText = await response.text();
    console.error('Error del servidor:', errorText);
    throw new Error('No se pudo agregar el producto al carrito');
  }

  return response.json();
})
  .then(data => {
    showToast(`<strong>${product.name}</strong> añadido al carrito`, 'success');

    // Luego actualizamos visualmente desde la BD
    cargarCarritoDesdeBD();
  })
  .catch(error => {
    console.error(error);
    showToast('Error al agregar el producto al carrito', 'danger');
  });
}
function cargarCarritoDesdeBD() {
  fetch(`${window.BASE_URL || ''}/carrito/obtener`, {
    method: 'GET',
    headers: {
      'Accept': 'application/json'
    }
  })
  .then(async response => {
    if (!response.ok) {
      console.warn('No se pudo cargar carrito desde BD:', response.status);
      return {
        items: [],
        cantidad: 0,
        total: 0
      };
    }

    const contentType = response.headers.get('content-type') || '';

    if (!contentType.includes('application/json')) {
      console.warn('La respuesta de /carrito/obtener no es JSON');
      return {
        items: [],
        cantidad: 0,
        total: 0
      };
    }

    return response.json();
  })
  .then(data => {
    const body = document.getElementById('cart-offcanvas-body');
    const badge = document.getElementById('cart-badge');

    if (!body || !badge) return;

    body.innerHTML = '';

    if (!data.items || data.items.length === 0) {
      body.innerHTML = `
        <div class="text-center p-4 pt-5">
          <i class="fa-solid fa-cart-shopping fa-3x text-muted mb-3 d-block"></i>
          <p class="text-muted mb-3">Tu carrito está vacío</p>
          <button onclick="window.location.href='${window.BASE_URL || ''}/productos'" class="btn btn-primary btn-sm">
            Ver Productos
          </button>
        </div>
      `;

      badge.textContent = '0';
      badge.style.display = 'none';
      return;
    }

    let total = 0;

    const itemsHtml = data.items.map(item => {
      const subtotal = parseFloat(item.precio_unitario || 0) * parseInt(item.cantidad || 0);
      total += subtotal;

      const producto = item.producto || {};
      const nombre = producto.nombre || 'Producto';
      const imagen = producto.imagen || '';
      const categoria = producto.categoria?.nombre || '';

      const carpetaCategoria = typeof getCarpetaCategoria === 'function'
        ? getCarpetaCategoria(categoria)
        : categoria;

      const rutaImagen = carpetaCategoria && imagen
        ? `img/${carpetaCategoria}/${imagen}`
        : imagen;

      return `
        <div class="cart-offcanvas-item d-flex gap-2 p-3 border-bottom">
          <img src="${getImageUrl(rutaImagen)}"
               alt="${nombre}" onerror="this.src='${window.BASE_URL || ''}/img/placeholder.png'"
               style="width:65px;height:65px;object-fit:cover;border-radius:8px;flex-shrink:0;">

          <div class="flex-grow-1 overflow-hidden">
            <div class="fw-bold small text-truncate" style="color:var(--text-color);">
              ${nombre}
            </div>

            <div class="d-flex align-items-center gap-1 mt-1">
              <button 
                class="btn btn-sm btn-outline-secondary py-0 px-2 lh-1" onclick="updateQtyBD(${item.id}, -1)">
                -
              </button>

              <span class="fw-bold px-1">${item.cantidad}</span>

              <button 
                class="btn btn-sm btn-outline-secondary py-0 px-2 lh-1"
                onclick="updateQtyBD(${item.id}, 1)"
              >
                +
              </button>
            </div>
          </div>

          <div class="text-end flex-shrink-0">
            <div class="fw-bold small text-danger">
              S/. ${subtotal.toFixed(2)}
            </div>
          </div>
        </div>
      `;
    }).join('');

    body.innerHTML = `
  <div style="max-height:calc(100vh - 300px);overflow-y:auto;">
    ${itemsHtml}
  </div>

  <div class="p-3 border-top mt-auto" style="background:var(--bg-card);">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="fw-bold text-muted">Subtotal:</span>
      <span class="fw-bold fs-5 text-primary">S/. ${total.toFixed(2)}</span>
    </div>

    <div class="row g-2">
      <div class="col-6">
        <button 
          onclick="window.location.href='${window.BASE_URL || ''}/carrito'" 
          class="btn btn-outline-primary w-100 py-2 fw-bold"
        >
          <i class="fa-solid fa-cart-shopping me-1"></i>Ver más
        </button>
      </div>

      <div class="col-6">
        <button 
          class="btn btn-primary w-100 py-2 fw-bold" 
          onclick="proceedToCheckout()"
        >
          <i class="fa-solid fa-lock me-1"></i>Pagar
        </button>
      </div>
    </div>
  </div>
`;

    badge.textContent = data.cantidad || 0;
    badge.style.display = data.cantidad > 0 ? '' : 'none';
  })
  .catch(error => {
    console.error('Error cargando carrito desde BD:', error);
  });
}
function cargarPaginaCarritoDesdeBD() {
  fetch(`${window.BASE_URL || ''}/carrito/obtener`, {
    method: 'GET',
    headers: {
      'Accept': 'application/json'
    }
  })
  .then(async response => {
    if (!response.ok) {
      console.warn('No se pudo cargar la página del carrito:', response.status);
      return {
        items: [],
        cantidad: 0,
        total: 0
      };
    }

    return response.json();
  })
  .then(data => {
    const container = document.getElementById('cart-page-items');
    const summary = document.getElementById('cart-page-summary');
    const countEl = document.getElementById('cart-count-text');

    if (!container) return;

    const items = data.items || [];

    if (countEl) {
      countEl.textContent = `${data.cantidad || 0} producto${data.cantidad !== 1 ? 's' : ''} en tu carrito`;
    }

    if (items.length === 0) {
      container.innerHTML = `
        <div class="text-center py-5">
          <i class="fa-solid fa-cart-shopping fa-4x text-muted mb-4 d-block"></i>
          <h4 class="text-muted mb-3">Tu carrito está vacío</h4>
          <a href="${window.BASE_URL || ''}/productos" class="btn btn-primary px-4">
            Explorar Productos
          </a>
        </div>
      `;

      if (summary) {
        summary.style.display = 'none';
      }

      return;
    }

    if (summary) {
      summary.style.display = '';
    }

    let subtotalGeneral = 0;

    container.innerHTML = items.map(item => {
      const producto = item.producto || {};
      const nombre = producto.nombre || 'Producto';
      const precio = parseFloat(item.precio_unitario || 0);
      const cantidad = parseInt(item.cantidad || 0);
      const subtotal = precio * cantidad;

      subtotalGeneral += subtotal;

      const imagen = producto.imagen || '';
      const categoria = producto.categoria?.nombre || '';
      const carpetaCategoria = getCarpetaCategoria
        ? getCarpetaCategoria(categoria)
        : categoria;

      const rutaImagen = carpetaCategoria && imagen
        ? `img/${carpetaCategoria}/${imagen}`
        : imagen;

      return `
        <div class="cart-item-row d-flex gap-3 p-3 mb-3 rounded-3" style="background:var(--bg-card);border:1px solid var(--border-color);">
          <img src="${getImageUrl(rutaImagen)}"
               alt="${nombre}"
               onerror="this.src='${window.BASE_URL || ''}/img/placeholder.png'"
               class="rounded-3"
               style="width:110px;height:110px;object-fit:cover;flex-shrink:0;">

          <div class="flex-grow-1">
            <h5 class="fw-bold mb-1" style="color:var(--text-color);">
              ${nombre}
            </h5>

            <small class="text-muted">
              ${categoria}
            </small>

            <div class="mt-1 fw-bold text-danger">
              S/. ${precio.toFixed(2)}
            </div>

            <div class="d-flex align-items-center gap-2 mt-2">
              <span class="fw-bold">Cantidad:</span>

              <button 
                class="btn btn-sm btn-outline-secondary"
                onclick="updateQtyBD(${item.id}, -1)"
              >
                -
              </button>

              <span class="fw-bold px-2">${cantidad}</span>

              <button 
                class="btn btn-sm btn-outline-secondary"
                onclick="updateQtyBD(${item.id}, 1)">
                +
              </button>
            </div>
          </div>

          <div class="text-end flex-shrink-0">
            <div class="fw-bold fs-5 mb-2" style="color:var(--text-color);">
              S/. ${subtotal.toFixed(2)}
            </div>
          </div>
        </div>
      `;
    }).join('');

    if (summary) {
      summary.innerHTML = `
        <h5 class="fw-bold mb-4 pb-3 border-bottom" style="color:var(--trux-dark);">
          <i class="fa-solid fa-receipt me-2" style="color:var(--trux-primary);"></i>
          Resumen del Pedido
        </h5>

        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Subtotal</span>
          <span class="fw-bold">S/. ${subtotalGeneral.toFixed(2)}</span>
        </div>

        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Envío</span>
          <span class="fw-bold text-primary">Gratis</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between mb-4">
          <strong class="fs-5">Total</strong>
          <strong class="fs-4" style="color:var(--trux-primary);">
            S/. ${subtotalGeneral.toFixed(2)}
          </strong>
        </div>

        <button class="btn btn-primary w-100 py-3 fw-bold mb-2" onclick="proceedToCheckout()">
          <i class="fa-solid fa-lock me-2"></i>
          Proceder al Pago
        </button>

        <a href="${window.BASE_URL || ''}/productos" class="btn btn-outline-primary w-100 py-2 fw-bold">
          <i class="fa-solid fa-arrow-left me-2"></i>
          Seguir Comprando
        </a>

        <div class="text-center mt-3">
          <small class="text-muted">
            <i class="fa-solid fa-lock me-1 text-success"></i>
            Pago 100% seguro
          </small>
        </div>
      `;
    }
  })
  .catch(error => {
    console.error('Error cargando página del carrito desde BD:', error);
  });
}
function updateQtyBD(carritoId, delta) {
  fetch(`${window.BASE_URL || ''}/carrito/actualizar/${carritoId}`, {
    method: 'PATCH',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      delta: delta
    })
  })
  .then(async response => {
    if (!response.ok) {
      const errorText = await response.text();
      console.error('Error actualizando cantidad:', errorText);
      throw new Error('No se pudo actualizar la cantidad');
    }

    return response.json();
  })
  .then(data => {
    cargarCarritoDesdeBD();

    if (document.getElementById('cart-page-items')) {
      cargarPaginaCarritoDesdeBD();
    }
  })
  .catch(error => {
    console.error(error);
    showToast('Error al actualizar la cantidad', 'danger');
  });
}
function removeFromCart(id) {
  saveCart(getCart().filter(i => i.id != id));
  updateCartBadge();
  renderCartOffcanvas();
}

function updateQty(id, delta) {
  const cart = getCart();
  const idx = cart.findIndex(i => i.id == id);
  if (idx < 0) return;
  cart[idx].qty = Math.max(1, cart[idx].qty + delta);
  saveCart(cart);

}

const getImageUrl = (path) => {
  if (!path) return (window.BASE_URL || '') + '/img/placeholder.png';

  if (path.startsWith('http')) {
    return path;
  }

  if (path.startsWith('/')) {
    return encodeURI((window.BASE_URL || '') + path);
  }

  if (path.startsWith('img/')) {
    return encodeURI((window.BASE_URL || '') + '/' + path);
  }

  if (path.startsWith('storage/')) {
    return encodeURI((window.BASE_URL || '') + '/' + path);
  }

  return encodeURI((window.BASE_URL || '') + '/img/' + path);
};

function getGuestCartImagePath(item) {
  const imagen = item.image || '';
  const categoria = item.category || '';

  if (!imagen) return '';

  if (
    imagen.startsWith('http') ||
    imagen.startsWith('/') ||
    imagen.startsWith('img/') ||
    imagen.startsWith('storage/')
  ) {
    return imagen;
  }

  const carpetaCategoria = typeof getCarpetaCategoria === 'function'
    ? getCarpetaCategoria(categoria)
    : categoria;

  if (carpetaCategoria) {
    return `img/${carpetaCategoria}/${imagen}`;
  }

  return imagen;
}

function renderCartOffcanvas() {
  const body = document.getElementById('cart-offcanvas-body');
  if (!body) return;
  const cart = getCart();

  if (cart.length === 0) {
    body.innerHTML = `
      <div class="text-center p-4 pt-5">
        <i class="fa-solid fa-cart-shopping fa-3x text-muted mb-3 d-block"></i>
        <p class="text-muted mb-3">Tu carrito está vacío</p>
        <button onclick="window.location.href='${(window.BASE_URL || '')}/productos'" class="btn btn-primary btn-sm">Ver Productos</button>
      </div>`;
    return;
  }

  const total = cart.reduce((s, i) => s + getUnitPrice(i) * i.qty, 0);

  const itemsHtml = cart.map(item => {
    const disc = hasQtyDiscount(item);
    const unitP = getUnitPrice(item);
    return `
      <div class="cart-offcanvas-item d-flex gap-2 p-3 border-bottom">
        <img src="${getImageUrl(getGuestCartImagePath(item))}"  alt="${item.name}"  onerror="this.src='${window.BASE_URL || ''}/img/placeholder.png'" style="width:65px;height:65px;object-fit:cover;border-radius:8px;flex-shrink:0;">
        <div class="flex-grow-1 overflow-hidden">
          <div class="fw-bold small text-truncate" style="color:var(--text-color);">${item.name}</div>
          <div class="small text-muted">${item.category}</div>
          <div class="d-flex align-items-center gap-1 mt-1">
            <button class="btn btn-sm btn-outline-secondary py-0 px-2 lh-1" onclick="updateQty('${item.id}',-1)">−</button>
            <span class="fw-bold px-1">${item.qty}</span>
            <button class="btn btn-sm btn-outline-secondary py-0 px-2 lh-1" onclick="updateQty('${item.id}',1)">+</button>
          </div>
          ${disc ? '<span class="badge-qty d-inline-block mt-1">10% dto. qty</span>' : ''}
        </div>
        <div class="text-end flex-shrink-0">
          <div class="fw-bold small text-danger">S/. ${(unitP * item.qty).toFixed(2)}</div>
          ${disc ? `<small class="text-muted text-decoration-line-through" style="font-size:0.7rem;">S/. ${(item.price * item.qty).toFixed(2)}</small>` : ''}
          <div><button class="btn btn-sm btn-outline-danger py-0 px-1 mt-1" onclick="removeFromCart('${item.id}')"><i class="fa-solid fa-trash" style="font-size:0.7rem;"></i></button></div>
        </div>
      </div>`;
  }).join('');

  const freeShippingThreshold = 500;
  const progress = Math.min((total / freeShippingThreshold) * 100, 100);
  const remaining = freeShippingThreshold - total;

  body.innerHTML = `
    <div class="p-3 border-bottom bg-light">
      <div class="d-flex justify-content-between mb-1">
        <small class="fw-bold">${total >= freeShippingThreshold ? '¡Envío Gratis alcanzado!' : `Faltan S/. ${remaining.toFixed(2)} para Envío Gratis`}</small>
        <small class="text-muted">${Math.round(progress)}%</small>
      </div>
      <div class="progress" style="height: 8px;">
        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: ${progress}%"></div>
      </div>
    </div>
    <div style="max-height:calc(100vh - 300px);overflow-y:auto;">${itemsHtml}</div>
    <div class="p-3 border-top mt-auto" style="background:var(--bg-card);">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold text-muted">Subtotal:</span>
        <span class="fw-bold fs-5 text-primary">S/. ${total.toFixed(2)}</span>
      </div>
      <div class="row g-2">
        <div class="col-6">
          <button onclick="window.location.href='${(window.BASE_URL || '')}/carrito'" class="btn btn-outline-primary w-100 py-2 fw-bold">
            <i class="fa-solid fa-cart-shopping me-1"></i>Ver más
          </button>
        </div>
        <div class="col-6">
          <button class="btn btn-primary w-100 py-2 fw-bold" onclick="proceedToCheckout()">
            <i class="fa-solid fa-lock me-1"></i>Pagar
          </button>
        </div>
      </div>
    </div>`;
}

function renderCartPage() {
  const container = document.getElementById('cart-page-items');
  const summary = document.getElementById('cart-page-summary');
  if (!container) return;
  const cart = getCart();

  const countEl = document.getElementById('cart-count-text');
  if (countEl) countEl.textContent = `${cart.length} producto${cart.length !== 1 ? 's' : ''} en tu carrito`;

  if (cart.length === 0) {
    container.innerHTML = `
      <div class="text-center py-5">
        <i class="fa-solid fa-cart-shopping fa-4x text-muted mb-4 d-block"></i>
        <h4 class="text-muted mb-3">Tu carrito está vacío</h4>
        <a href="${(window.BASE_URL || '')}/productos" class="btn btn-primary px-4">Explorar Productos</a>
      </div>`;
    if (summary) summary.style.display = 'none';
    return;
  }
  if (summary) summary.style.display = '';

  const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
  const discount = cart.reduce((s, i) => s + (hasQtyDiscount(i) ? i.price * i.qty * DISCOUNT_PCT : 0), 0);
  const total = subtotal - discount;

  container.innerHTML = cart.map(item => {
    const disc = hasQtyDiscount(item);
    const unitP = getUnitPrice(item);
    return `
      <div class="cart-item-row d-flex gap-3 p-3 mb-3 rounded-3">
        <img src="${getImageUrl(getGuestCartImagePath(item))}" " alt="${item.name}" onerror="this.src='${window.BASE_URL || ''}/img/placeholder.png'" class="rounded-3" style="width:110px;height:110px;object-fit:cover;flex-shrink:0;">
        <div class="flex-grow-1">
          <h5 class="fw-bold mb-1" style="color:var(--text-color);">${item.name}</h5>
          <small class="text-muted">${item.category}</small>
          <div class="mt-1 fw-bold text-danger">
            S/. ${unitP.toFixed(2)}
            ${disc ? `<small class="text-muted text-decoration-line-through ms-1 fw-normal">S/. ${item.price.toFixed(2)}</small>` : ''}
          </div>
          ${disc ? '<span class="badge-qty d-inline-block mt-1">10% dto. por volumen</span>' : ''}
          <div class="d-flex align-items-center gap-2 mt-2">
            <button class="btn btn-sm btn-outline-secondary" onclick="updateQty('${item.id}',-1)">−</button>
            <span class="fw-bold px-2">${item.qty}</span>
            <button class="btn btn-sm btn-outline-secondary" onclick="updateQty('${item.id}',1)">+</button>
          </div>
        </div>
        <div class="text-end flex-shrink-0">
          <div class="fw-bold fs-5 mb-2" style="color:var(--text-color);">S/. ${(unitP * item.qty).toFixed(2)}</div>
          <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
            <i class="fa-solid fa-trash me-1"></i>Eliminar
          </button>
        </div>
      </div>`;
  }).join('');

  if (summary) {
    summary.innerHTML = `
      <h5 class="fw-bold mb-4 pb-3 border-bottom" style="color:var(--trux-dark);">
        <i class="fa-solid fa-receipt me-2" style="color:var(--trux-primary);"></i>Resumen del Pedido
      </h5>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span class="fw-bold">S/. ${subtotal.toFixed(2)}</span></div>
      ${discount > 0 ? `<div class="d-flex justify-content-between mb-2"><span class="text-muted">Descuento qty</span><span class="fw-bold text-success">-S/. ${discount.toFixed(2)}</span></div>` : ''}
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Envío</span><span class="fw-bold text-primary">Gratis</span></div>
      <hr>
      <div class="d-flex justify-content-between mb-4">
        <strong class="fs-5">Total</strong>
        <strong class="fs-4" style="color:var(--trux-primary);">S/. ${total.toFixed(2)}</strong>
      </div>
      <button class="btn btn-primary w-100 py-3 fw-bold mb-2" onclick="proceedToCheckout()">
        <i class="fa-solid fa-lock me-2"></i>Proceder al Pago
      </button>
      <a href="/productos" class="btn btn-outline-primary w-100 py-2 fw-bold">
        <i class="fa-solid fa-arrow-left me-2"></i>Seguir Comprando
      </a>
      <div class="text-center mt-3">
        <small class="text-muted"><i class="fa-solid fa-lock me-1 text-success"></i>Pago 100% seguro</small>
      </div>
      <div class="d-flex justify-content-center gap-3 mt-2">
        <i class="fa-brands fa-cc-visa fa-2x" style="color:var(--trux-primary);"></i>
        <i class="fa-brands fa-cc-mastercard fa-2x" style="color:var(--trux-primary);"></i>
        <i class="fa-brands fa-paypal fa-2x" style="color:var(--trux-primary);"></i>
      </div>`;
  }
}

function proceedToCheckout() {
  if (!window.isAuthenticated) {
    const cart = getCart();

    if (!cart.length) {
      showToast('Tu carrito está vacío', 'warning');
      return;
    }

    localStorage.setItem('redirect_after_login', '/pago');

    showToast('Debes iniciar sesión o registrarte para continuar con la compra', 'info', 4000);

    setTimeout(() => {
      window.location.href = `${window.BASE_URL || ''}/login`;
    }, 1000);

    return;
  }

  window.location.href = `${window.BASE_URL || ''}/pago`;
}

function openBundleModal(products) {
  const modal = document.getElementById('bundleModal');
  if (!modal) return;
  document.getElementById('bundle-modal-body').innerHTML = `
    <p class="text-muted mb-3">Añade este bundle completo a tu carrito de una sola vez:</p>
    ${products.map(p => `
      <div class="d-flex gap-3 align-items-center mb-3 p-2 border rounded">
        <img src="${getImageUrl(p.image)}" alt="${p.name}" style="width:55px;height:55px;object-fit:cover;border-radius:6px;">
        <div class="flex-grow-1">
          <div class="fw-bold small" style="color:var(--trux-dark);">${p.name}</div>
          <div style="color:var(--trux-danger);font-weight:bold;">S/. ${p.price.toFixed(2)}</div>
        </div>
      </div>`).join('')}
    <div class="text-center p-3 rounded mt-2" style="background:var(--bg-color);">
      <strong>Total del bundle: </strong>
      <span style="color:var(--trux-primary);font-size:1.2rem;font-weight:bold;">
        S/. ${products.reduce((s, p) => s + p.price, 0).toFixed(2)}
      </span>
    </div>`;
  document.getElementById('confirm-bundle').onclick = () => {
    products.forEach(p => {
      const cart = getCart();
      const idx = cart.findIndex(i => i.id === p.id);
      if (idx >= 0) cart[idx].qty++;
      else cart.push({ ...p, qty: 1 });
      saveCart(cart);
    });
    updateCartBadge();
    renderCartOffcanvas();
    bootstrap.Modal.getInstance(modal).hide();
    showToast(`${products.length} productos del bundle añadidos al carrito`, 'success');
  };
  new bootstrap.Modal(modal).show();
}

document.addEventListener('DOMContentLoaded', function () {
  //cargarCarritoDesdeBD();
  //updateCartBadge();
  //renderCartOffcanvas();
  //if (document.getElementById('cart-page-items')) renderCartPage();
  if (window.isAuthenticated) {
    sincronizarCarritoInvitado();
  } else {
    updateCartBadge();
    renderCartOffcanvas();

    if (document.getElementById('cart-page-items')) {
      renderCartPage();
    }

  }
  // Delegar click en botones "Agregar al carrito"
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn) return;

    const card = btn.closest('[data-product-id]');
    if (!card) return;

    addToCart({
      id: card.dataset.productId,
      name: card.dataset.productName,
      price: parseFloat(card.dataset.productPrice),
      image: card.dataset.productImage,
      category: card.dataset.productCategory,
      rating: parseFloat(card.dataset.productRating) || 0
    });
  });

  // Botones de bundle
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-bundle]');
    if (!btn) return;
    try { openBundleModal(JSON.parse(btn.dataset.bundle)); } catch { }
  });
});
function getCarpetaCategoria(nombreCategoria) {
  const mapa = {
    'Ropa': 'Ropa',
    'Electrónica': 'Electronica',
    'Electronica': 'Electronica',
    'Computadoras y Laptops': 'Computadoras y laptops',
    'Computadoras y laptops': 'Computadoras y laptops',
    'Accesorios de Cómputo': 'Accesorios de computo',
    'Accesorios de computo': 'Accesorios de computo',
    'Accesorios Personales': 'Accesorios personales',
    'Accesorios personales': 'Accesorios personales',
    'Audio y Sonido': 'Audio y sonido',
    'Audio y sonido': 'Audio y sonido',
    'Gaming': 'Gaming',
    'Hogar y Oficina': 'Hogar y oficina',
    'Hogar y oficina': 'Hogar y oficina',
    'Periféricos': 'Perifericos',
    'Perifericos': 'Perifericos',
    'Telefonía': 'Telefonia',
    'Telefonia': 'Telefonia'
  };

  return mapa[nombreCategoria] || nombreCategoria;
}
function sincronizarCarritoInvitado() {
  if (!window.isAuthenticated) return;

  const cart = getCart();

  if (!cart || cart.length === 0) {
    cargarCarritoDesdeBD();

    if (document.getElementById('cart-page-items')) {
      cargarPaginaCarritoDesdeBD();
    }

    return;
  }

  fetch(`${window.BASE_URL || ''}/carrito/sincronizar`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      items: cart
    })
  })
  .then(async response => {
    if (!response.ok) {
      const errorText = await response.text();
      console.error('Error sincronizando carrito:', errorText);
      throw new Error('No se pudo sincronizar el carrito');
    }

    return response.json();
  })
  .then(data => {
    localStorage.removeItem('truxup-cart');

    cargarCarritoDesdeBD();

    if (document.getElementById('cart-page-items')) {
      cargarPaginaCarritoDesdeBD();
    }

    const redirectAfterLogin = localStorage.getItem('redirect_after_login');

    if (redirectAfterLogin) {
      localStorage.removeItem('redirect_after_login');

      setTimeout(() => {
        window.location.href = `${window.BASE_URL || ''}${redirectAfterLogin}`;
      }, 500);
    }
  })
  .catch(error => {
    console.error(error);
    showToast('No se pudo sincronizar el carrito temporal', 'danger');
  });
}




// Exponer funciones al objeto global window para compatibilidad con onclick en Blade/HTML
window.removeFromCart = removeFromCart;
window.updateQty = updateQty;
window.updateQtyBD = updateQtyBD;
window.proceedToCheckout = proceedToCheckout;
window.addToCart = addToCart;
window.openBundleModal = openBundleModal;
window.sincronizarCarritoInvitado = sincronizarCarritoInvitado;
