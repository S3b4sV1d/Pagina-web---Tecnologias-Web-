
    <footer class="footer-section">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-3 col-md-6">
            <h5 class="fw-bold mb-3" style="color: var(--footer-text);">Trux-up</h5>
            <p style="color: var(--footer-text-muted);" class="small">{{ __('general.footer_desc') }}</p>
            <div class="social-icons d-flex gap-3 mt-4">
              <a href="#" class="social-link" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="#" class="social-link" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="#" class="social-link" title="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
              <a href="#" class="social-link" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-6">
            <h6 class="fw-bold mb-3" style="color: var(--footer-text);">{{ __('general.explore') }}</h6>
            <ul class="footer-links list-unstyled">
              <li class="mb-2"><a href="{{ route('home') }}" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.home') }}</a></li>
              <li class="mb-2"><a href="{{ route('products') }}" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.products') }}</a></li>
              <li class="mb-2"><a href="{{ route('about') }}" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.about') }}</a></li>
              <li class="mb-2"><a href="#" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.blog') }}</a></li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6">
            <h6 class="fw-bold mb-3" style="color: var(--footer-text);">{{ __('general.support') }}</h6>
            <ul class="footer-links list-unstyled">
              <li class="mb-2"><a href="{{ route('profile') }}" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.my_account') }}</a></li>
              <li class="mb-2"><a href="#" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.help_faq') }}</a></li>
              <li class="mb-2"><a href="#" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.shipping') }}</a></li>
              <li class="mb-2"><a href="#" class="text-decoration-none small hover-link" style="color: var(--footer-text-muted);">{{ __('general.contact') }}</a></li>
            </ul>
          </div>
          <div class="col-lg-5 col-md-12">
            <h6 class="fw-bold mb-3" style="color: var(--footer-text);">{{ __('general.newsletter_title') }}</h6>
            <p class="small mb-3" style="color: var(--footer-text-muted);">{{ __('general.newsletter_desc') }}</p>
            <form id="newsletterForm" action="{{ route('newsletter.store') }}" method="POST" class="mb-3">
              @csrf

              <div class="input-group shadow-sm">
                <input 
                  type="email" 
                  name="email"
                  class="form-control border-0" 
                  placeholder="{{ __('general.newsletter_placeholder') }}" 
                  aria-label="Email"
                  required
                  style="background: var(--bg-card); color: var(--text-color);"
                >

                <button class="btn btn-accent-footer px-4" type="submit">
                  {{ __('general.newsletter_btn') }}
                </button>
              </div>

              <small id="newsletterMessage" class="d-block mt-2"></small>

            </form>
            <div class="d-flex align-items-center gap-2 small" style="color: var(--footer-text-muted);">
              <i class="fa-solid fa-shield-halved text-success"></i>
              <span>{{ __('general.data_protected') }}</span>
            </div>
          </div>
        </div>
        <hr class="my-4" style="border-color: var(--footer-border); opacity: 1;">
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
          <p class="mb-0 small" style="color: var(--footer-text-muted);">{{ __('general.rights') }}</p>
          <div class="payment-icons d-flex gap-3" style="color: var(--footer-text-muted);">
            <i class="fa-brands fa-cc-visa fs-5"></i>
            <i class="fa-brands fa-cc-mastercard fs-5"></i>
            <i class="fa-brands fa-paypal fs-5"></i>
          </div>
        </div>
      </div>
    </footer>
    <script>
document.getElementById('newsletterForm').addEventListener('submit', async function(e) {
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
</script>
