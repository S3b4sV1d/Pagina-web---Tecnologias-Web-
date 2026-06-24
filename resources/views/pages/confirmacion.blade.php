@extends('layouts.app')

@section('title', __('general.order_confirmed') . ' | Trux-up')

@section('content')

<section class="py-5">
  <div class="container text-center py-5">
    <div class="p-5 rounded-4 shadow-sm border mx-auto" style="max-width: 600px; background: var(--bg-card);">
      <div class="mb-4">
        <i class="fa-solid fa-circle-check fa-5x text-success animate__animated animate__bounceIn"></i>
      </div>
      <h1 class="fw-bold mb-3" style="color: var(--trux-dark);">{{ __('general.order_confirmed') }}</h1>
      <p class="text-muted fs-5 mb-4">
        {{ __('general.thanks_truxup') }}
      </p>
      
      <div class="p-3 bg-light rounded-3 mb-4 text-start">
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">{{ __('general.order_number') }}</span>
          <span class="fw-bold text-primary" id="order-id-display">PED-XXXX</span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-muted">{{ __('general.estimated_time') }}</span>
          <span class="fw-bold">{{ __('general.hours_24_48') }}</span>
        </div>
      </div>

      <div class="d-grid gap-2">
        <a href="{{ route('history') }}" class="btn btn-primary btn-lg fw-bold py-3">
          <i class="fa-solid fa-receipt me-2"></i>{{ __('general.view_my_orders') }}
        </a>
        <button id="invoice-link" type="button" class="btn btn-outline-secondary btn-lg fw-bold py-3 w-100">
          <i class="fa-solid fa-file-invoice me-2"></i>{{ __('general.payment_ticket') }}
        </button>
        <a href="{{ route('products') }}" class="btn btn-outline-secondary">
          {{ __('general.keep_shopping') }}
        </a>

      </div>
    </div>
    
    <div class="mt-5">
      <h5 class="text-muted mb-4">{{ __('general.might_interest') }}</h5>
      <div id="recommendations" class="row g-3 justify-content-center">
        <!-- JS cargará recomendaciones rápidas aquí -->
      </div>
    </div>
  </div>
</section>

<div class="modal fade" id="invoice-confirmation-modal" tabindex="-1" aria-labelledby="invoice-confirmation-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="invoice-confirmation-title">
          <i class="fa-solid fa-envelope me-2"></i>¿Deseas enviar el comprobante por correo?
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Podemos enviarte el comprobante a tu correo o mostrarlo directamente ahora.</p>
        <div id="invoiceMessage" class="mt-3 small d-none"></div>
      </div>
      <div class="modal-footer">
        <button id="invoice-skip-btn" type="button" class="btn btn-outline-secondary">
          Omitir
        </button>
        <button id="invoice-send-btn" type="button" class="btn btn-primary">
          <i class="fa-solid fa-paper-plane me-2"></i>Enviar
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function getInvoiceModal() {
    return document.getElementById('invoice-confirmation-modal');
  }

  function showInvoiceModal() {
    const modalEl = getInvoiceModal();
    if (!modalEl) return false;

    if (window.bootstrap && window.bootstrap.Modal) {
      const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
      return true;
    }

    return false;
  }

  async function handleInvoiceAction(action) {
    const modalEl = getInvoiceModal();
    const invoiceLink = document.getElementById('invoice-link');
    const invoiceUrl = invoiceLink?.dataset.invoiceUrl;
    const orderId = invoiceLink?.dataset.orderId;
    const storageKey = orderId ? `trux_invoice_modal_${orderId}` : null;
    const message = document.getElementById('invoiceMessage');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    if (message) {
      message.textContent = 'Enviando...';
      message.className = 'mt-3 small text-muted d-block';
    }

    if (action === 'send' && orderId) {
      try {
        const formData = new FormData();
        formData.append('_token', csrfToken);

        const response = await fetch(`/pedidos/${orderId}/boleta/enviar`, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: formData
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok && data.success) {
          if (message) {
            message.textContent = data.message || '¡Comprobante enviado correctamente!';
            message.className = 'mt-3 small text-success d-block';
          }
        } else {
          if (message) {
            message.textContent = data.message || 'No se pudo enviar el comprobante.';
            message.className = 'mt-3 small text-danger d-block';
          }
        }
      } catch (error) {
        console.error('No se pudo enviar el comprobante', error);
        if (message) {
          message.textContent = 'No se pudo enviar el comprobante.';
          message.className = 'mt-3 small text-danger d-block';
        }
      }

      if (storageKey) {
        localStorage.setItem(storageKey, 'handled');
      }
      return;
    }

    if (modalEl && window.bootstrap && window.bootstrap.Modal) {
      const modal = window.bootstrap.Modal.getInstance(modalEl);
      if (modal) modal.hide();
    }

    if (storageKey) {
      localStorage.setItem(storageKey, 'handled');
    }

    if (invoiceUrl) {
      window.location.assign(invoiceUrl);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const orderId = params.get('id') || 'PED-' + Date.now();
    document.getElementById('order-id-display').textContent = orderId;

    const invoiceLink = document.getElementById('invoice-link');
    if (invoiceLink) {
      const baseInvoiceUrl = "{{ route('order.invoice', ['id' => '__ID__']) }}";
      invoiceLink.dataset.orderId = orderId;
      invoiceLink.dataset.invoiceUrl = orderId && orderId !== 'PED-' + Date.now()
        ? baseInvoiceUrl.replace('__ID__', orderId)
        : '#';

      if (!orderId || orderId === 'PED-' + Date.now()) {
        invoiceLink.classList.add('disabled');
        invoiceLink.setAttribute('aria-disabled', 'true');
        invoiceLink.addEventListener('click', (event) => event.preventDefault());
      } else {
        invoiceLink.addEventListener('click', (event) => {
          event.preventDefault();
          event.stopPropagation();

          const storageKey = `trux_invoice_modal_${orderId}`;
          const alreadyHandled = localStorage.getItem(storageKey) === 'handled';

          if (alreadyHandled) {
            window.location.assign(invoiceLink.dataset.invoiceUrl || '#');
            return;
          }

          if (!showInvoiceModal()) {
            window.location.assign(invoiceLink.dataset.invoiceUrl || '#');
          }
        });
      }
    }

    const skipButton = document.getElementById('invoice-skip-btn');
    const sendButton = document.getElementById('invoice-send-btn');

    if (skipButton) {
      skipButton.addEventListener('click', () => handleInvoiceAction('skip'));
    }

    if (sendButton) {
      sendButton.addEventListener('click', () => handleInvoiceAction('send'));
    }
  });


  const newsletterForm = document.getElementById('newsletterForm');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', async function(e) {
      e.preventDefault();

      const form = this;
      const message = document.getElementById('newsletterMessage');
      const formData = new FormData(form);

      message.textContent = 'Enviando...';
      message.className = 'd-block mt-2 text-muted';

      try {
          const response = await fetch(form.action, {
              method: 'POST',
              headers: {
                  'X-Requested-With': 'XMLHttpRequest',
                  'Accept': 'application/json'
              },
              body: formData
          });

          const data = await response.json();

          if (response.ok) {
              message.textContent = data.message || '¡Gracias por suscribirte! Revisa tu correo.';
              message.className = 'd-block mt-2 text-success';
              form.reset();
          } else {
              let error = 'No se pudo completar la suscripción.';

              if (data.errors && data.errors.email) {
                  error = data.errors.email[0];
              } else if (data.message) {
                  error = data.message;
              }

              message.textContent = error;
              message.className = 'd-block mt-2 text-danger';
          }
      } catch (error) {
          message.textContent = 'Ocurrió un error. Inténtalo nuevamente.';
          message.className = 'd-block mt-2 text-danger';
      }
    });
  }
</script>
@endpush
