@extends('layouts.app')

@section('title', __('general.finalize_purchase') . ' | Trux-up')

@push('styles')
<style>
  .payment-card {
    border: 2px solid var(--border-color);
    border-radius: 12px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: var(--bg-card);
  }
  .payment-card:hover { border-color: var(--trux-primary); transform: translateY(-2px); }
  .payment-card.active { border-color: var(--trux-primary); background: rgba(0, 86, 255, 0.05); }
  .payment-card i { font-size: 1.5rem; color: var(--trux-primary); }
  .order-summary-box {
    position: sticky;
    top: 100px;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: var(--shadow);
  }
  .address-card.active {
    border-color: var(--trux-primary) !important;
    background: rgba(0, 86, 255, 0.05);
    box-shadow: 0 4px 12px rgba(0, 86, 255, 0.1);
  }
</style>
@endpush

@section('content')
<section style="padding: 60px 0; background: var(--bg-color); min-height: 80vh;">
  <div class="container">
    <div class="row g-4">
      <!-- Columna Izquierda: Pago -->
      <div class="col-lg-8">
        <div class="p-4 rounded-3 mb-4 shadow-sm" style="background: var(--bg-card); border: 1px solid var(--border-color);">
          <h4 class="fw-bold mb-4"><i class="fa-solid fa-credit-card me-2 text-primary"></i>{{ __('general.payment_method') }}</h4>
          
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="payment-card active d-flex align-items-center gap-3" onclick="selectPayment(this)">
                <i class="fa-solid fa-credit-card"></i>
                <div>
                  <div class="fw-bold">{{ __('general.credit_debit') }}</div>
                  <small class="text-muted">Visa, Mastercard, AMEX</small>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="payment-card d-flex align-items-center gap-3" onclick="selectPayment(this)">
                <i class="fa-brands fa-paypal"></i>
                <div>
                  <div class="fw-bold">PayPal</div>
                  <small class="text-muted">{{ __('general.pay_with_paypal') }}</small>
                </div>
              </div>
            </div>
          </div>

          <form id="payment-details-form">
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.card_name') }}</label>
              <input type="text" class="form-control" placeholder="Juan Pérez" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.card_number') }}</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                <input type="text" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required>
              </div>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-bold">{{ __('general.expiration') }}</label>
                <input type="text" class="form-control" placeholder="MM/YY" maxlength="5" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold">CVC / CVV</label>
                <input type="password" class="form-control" placeholder="123" maxlength="3" required>
              </div>
            </div>
          </form>

          <!-- Formulario PayPal (Oculto por defecto) -->
          <form id="paypal-details-form" style="display: none;">
            <div class="p-3 rounded bg-light border">
              <div class="mb-3">
                <label class="form-label fw-bold"><i class="fa-solid fa-envelope me-2 text-primary"></i>Correo de Cuenta PayPal</label>
                <input type="email" class="form-control" placeholder="usuario@paypal.com" required>
              </div>
              <p class="small text-muted mb-0"><i class="fa-solid fa-circle-info me-1"></i>Serás redirigido para confirmar la transacción de forma segura.</p>
            </div>
          </form>
        </div>

        <div class="p-4 rounded-3 shadow-sm" style="background: var(--bg-card); border: 1px solid var(--border-color);">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0"><i class="fa-solid fa-truck me-2 text-primary"></i>{{ __('general.shipping_address') }}</h4>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAddAddress">
              <i class="fa-solid fa-plus me-1"></i>{{ __('general.new') }}
            </button>
          </div>
          
          <div id="checkout-addresses-list" class="row g-3">
            @forelse($direcciones as $dir)
            <div class="col-12">
                 <div class="p-3 rounded border address-card {{ $dir->es_principal ? 'active' : '' }}" 
                    style="cursor:pointer; transition: all 0.2s;" 
                    data-id="{{ $dir->id }}"
                    onclick="selectAddress(this, {{ $dir->id }})">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <div class="fw-bold text-primary mb-1">{{ $dir->nombre_direccion }}</div>
                    <div class="text-dark small"><i class="fa-solid fa-map-marker-alt me-2 text-muted"></i>{{ $dir->direccion }}, {{ $dir->ciudad }}</div>
                  </div>
                  @if($dir->es_principal)
                    <span class="badge bg-success" style="font-size:0.6rem;">{{ __('general.primary') }}</span>
                  @endif
                </div>
              </div>
            </div>
            @empty
            <div class="col-12 text-center py-3">
              <p class="text-muted mb-0">{{ __('general.no_addresses') }}</p>
            </div>
            @endforelse
          </div>
        </div>
      </div>

      <!-- Columna Derecha: Resumen -->
      <div class="col-lg-4">
        <div class="order-summary-box p-4">
          <h5 class="fw-bold mb-4 border-bottom pb-2">{{ __('general.order_summary') }}</h5>
          <div id="checkout-items" class="mb-4" style="max-height: 300px; overflow-y: auto;">
            <!-- Items del carrito se cargan aquí -->
          </div>
          
          <div class="d-flex justify-content-between mb-2">
            <span>{{ __('general.subtotal') }}</span>
            <span id="checkout-subtotal">S/. 0.00</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>{{ __('general.shipping') }}</span>
            <span class="text-success fw-bold">{{ __('general.free') }}</span>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-4">
            <span class="h5 fw-bold">{{ __('general.total') }}</span>
            <span class="h5 fw-bold text-primary" id="checkout-total">S/. 0.00</span>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="terms-pago" required>
            <label class="form-check-label small text-muted" for="terms-pago">
              {{ __('general.accept_terms_checkout') }}
            </label>
          </div>

          <button class="btn btn-primary w-100 py-3 fw-bold shadow" onclick="confirmPurchase()">
            <i class="fa-solid fa-shield-check me-2"></i>{{ __('general.finalize_purchase') }}
          </button>
          
          <div class="text-center mt-3">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" height="15" class="mx-1 opacity-50">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" height="15" class="mx-1 opacity-50">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal: Agregar Dirección -->
<div class="modal fade" id="modalAddAddress" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">{{ __('general.add_address') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="form-add-address">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-bold">{{ __('general.address_name') }}</label>
            <input type="text" class="form-control" name="nombre_direccion" placeholder="Ej: Mi Casa" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">{{ __('general.full_address') }}</label>
            <input type="text" class="form-control" name="direccion" placeholder="Av. Siempre Viva 123" required>
          </div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label small fw-bold">{{ __('general.city') }}</label>
              <input type="text" class="form-control" name="ciudad" placeholder="Lima" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">{{ __('general.postal_code') }}</label>
              <input type="text" class="form-control" name="codigo_postal" placeholder="15001">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('general.save_address') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
  renderSummary();
  
  // Manejar el envío de nueva dirección
  document.getElementById('form-add-address')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    showToast('Guardando dirección...', 'info');
    
    try {
      const response = await fetch("{{ route('address.store') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        body: JSON.stringify(data)
      });
      
      const result = await response.json();
      if (result.success) {
        showToast('¡Dirección guardada con éxito!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddAddress')).hide();
        this.reset();
        location.reload();
      } else {
        showToast('Error al guardar dirección', 'danger');
      }
    } catch (err) {
      console.error(err);
      showToast('Error de conexión', 'danger');
    }
  });

  // Auto-seleccionar la dirección principal al cargar
  const principalAddr = document.querySelector('.address-card.active');
  if (principalAddr) {
    // El ID se pasa en el onclick, podemos extraerlo o mejor buscar el elemento
    const id = principalAddr.getAttribute('data-id');
    if (id) window.selectedAddressId = id;
  }
});

window.selectedAddressId = null;

window.selectAddress = function(el, id) {
  document.querySelectorAll('.address-card').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  window.selectedAddressId = id;
  showToast('Dirección seleccionada', 'info');
}
function getImageUrlPago(path) {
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
}

function getCarpetaCategoriaPago(nombreCategoria) {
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
/*
function renderSummary() {
  const cart = JSON.parse(localStorage.getItem('truxup-cart') || '[]');
  const container = document.getElementById('checkout-items');
  let total = 0;

  if (!cart.length) {
    window.location.href = '/productos';
    return;
  }

  container.innerHTML = cart.map(item => {
    total += item.price * item.qty;
    return `
      <div class="d-flex align-items-center gap-3 mb-3">
        <img src="${item.image}" width="50" height="50" class="rounded border" style="object-fit:cover;">
        <div class="flex-grow-1">
          <div class="small fw-bold text-truncate" style="max-width:150px;">${item.name}</div>
          <div class="small text-muted">${item.qty} x S/. ${item.price}</div>
        </div>
        <div class="fw-bold small">S/. ${(item.price * item.qty).toFixed(2)}</div>
      </div>
    `;
  }).join('');

  document.getElementById('checkout-subtotal').textContent = `S/. ${total.toFixed(2)}`;
  document.getElementById('checkout-total').textContent = `S/. ${total.toFixed(2)}`;
}
*/
async function renderSummary() {
  const container = document.getElementById('checkout-items');
  let total = 0;

  try {
    const response = await fetch(`${window.BASE_URL || ''}/carrito/obtener`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json'
      }
    });

    if (!response.ok) {
      console.warn('No se pudo obtener el carrito:', response.status);
      window.location.href = `${window.BASE_URL || ''}/productos`;
      return;
    }

    const data = await response.json();
    const items = data.items || [];

    if (!items.length) {
      window.location.href = `${window.BASE_URL || ''}/productos`;
      return;
    }

    container.innerHTML = items.map(item => {
      const producto = item.producto || {};
      const nombre = producto.nombre || 'Producto';
      const precio = parseFloat(item.precio_unitario || 0);
      const cantidad = parseInt(item.cantidad || 0);
      const subtotal = precio * cantidad;

      total += subtotal;

      const imagen = producto.imagen || '';
      const categoria = producto.categoria?.nombre || '';
      const carpetaCategoria = getCarpetaCategoriaPago(categoria);

      const rutaImagen = carpetaCategoria && imagen
        ? `img/${carpetaCategoria}/${imagen}`
        : imagen;

      return `
        <div class="d-flex align-items-center gap-3 mb-3">
          <img 
            src="${getImageUrlPago(rutaImagen)}" 
            width="50" 
            height="50" 
            class="rounded border" 
            style="object-fit:cover;"
            onerror="this.src='${window.BASE_URL || ''}/img/placeholder.png'"
          >

          <div class="flex-grow-1">
            <div class="small fw-bold text-truncate" style="max-width:150px;">
              ${nombre}
            </div>
            <div class="small text-muted">
              ${cantidad} x S/. ${precio.toFixed(2)}
            </div>
          </div>

          <div class="fw-bold small">
            S/. ${subtotal.toFixed(2)}
          </div>
        </div>
      `;
    }).join('');

    document.getElementById('checkout-subtotal').textContent = `S/. ${total.toFixed(2)}`;
    document.getElementById('checkout-total').textContent = `S/. ${total.toFixed(2)}`;

    window.checkoutItems = items;
    window.checkoutTotal = total;

  } catch (error) {
    console.error('Error cargando resumen de pago:', error);
    window.location.href = `${window.BASE_URL || ''}/productos`;
  }
}
window.confirmPurchase = async function() {
  const isCard = document.querySelector('.payment-card:first-child').classList.contains('active');
  const cardForm = document.getElementById('payment-details-form');
  const paypalForm = document.getElementById('paypal-details-form');
  
  if (isCard) {
    if (!cardForm.checkValidity()) {
      cardForm.reportValidity();
      showToast('Por favor, completa los datos de la tarjeta', 'warning');
      return;
    }
  } else {
    if (!paypalForm.checkValidity()) {
      paypalForm.reportValidity();
      showToast('Por favor, ingresa tu correo de PayPal', 'warning');
      return;
    }
    showToast('Validando cuenta PayPal...', 'info');
  }

  // Validar dirección
  const selectedAddr = document.querySelector('.address-card.active');
  if (!selectedAddr) {
    showToast('Por favor, selecciona una dirección de envío', 'warning');
    return;
  }

  // Validar términos
  if (!document.getElementById('terms-pago').checked) {
    showToast('Debes aceptar los términos y condiciones', 'warning');
    return;
  }

//  const cart = JSON.parse(localStorage.getItem('truxup-cart') || '[]');
//  const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
  const cart = window.checkoutItems || [];
  const total = window.checkoutTotal || 0;

  if (!cart.length) {
    showToast('Tu carrito está vacío', 'warning');
    window.location.href = `${window.BASE_URL || ''}/productos`;
    return;
  }
  showToast('Procesando tu pedido...', 'info');

  try {
    const response = await fetch("{{ url('/checkout') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': "{{ csrf_token() }}"
      },
      //body: JSON.stringify({
      //  carrito: cart,
      //  direccion_id: window.selectedAddressId,
      //  metodo_pago: isCard ? 'Tarjeta' : 'PayPal',
      //  total: total
      //})
      body: JSON.stringify({
      direccion_id: window.selectedAddressId,
      metodo_pago: isCard ? 'Tarjeta' : 'PayPal'
    })
    });

    const result = await response.json();

    if (result.success) {
      localStorage.removeItem('truxup-cart');
      // Limpiar pedidos simulados de antes para no confundir
      localStorage.removeItem('truxup-orders');
      
      showToast('¡Compra realizada con éxito!', 'success');
      setTimeout(() => window.location.href = `/confirmacion?id=${result.order_id}`, 1500);
    } else {
      showToast(result.message || 'Error al procesar el pedido', 'danger');
    }
  } catch (err) {
    console.error(err);
    showToast('Error de conexión con el servidor', 'danger');
  }
}

window.selectPayment = function(el) {
  document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  
  const cardForm = document.getElementById('payment-details-form');
  const paypalForm = document.getElementById('paypal-details-form');
  const isCard = el.querySelector('.fa-credit-card');
  
  if (isCard) {
    cardForm.style.display = 'block';
    paypalForm.style.display = 'none';
  } else {
    cardForm.style.display = 'none';
    paypalForm.style.display = 'block';
    showToast('Método PayPal seleccionado', 'info');
  }
}
</script>
@endpush
