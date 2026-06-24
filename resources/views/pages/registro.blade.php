@extends('layouts.app')

@section('title', __('general.create_account') . ' | Trux-up')

@section('content')

<!-- Register Section -->
<section class="auth-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="text-center mb-4">
          <h1 class="fw-bold mb-1">
            <i class="fa-solid fa-user-plus me-2 text-primary"></i>{{ __('general.create_account') }}
          </h1>
          <p class="text-muted">{{ __('general.join_truxup') }}</p>
        </div>

        <div class="login-card p-4">
          @if ($errors->any())
              <div class="alert alert-danger">
                  <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <form id="registerForm" method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-user me-2 text-primary"></i>{{ __('general.full_name') }}</label>
                <input type="text" name="name" class="form-control" id="registerName" value="{{ old('name') }}" placeholder="Tu nombre completo" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-id-card me-2 text-primary"></i>{{ __('general.dni') }}</label>
                <input type="text" name="dni" class="form-control" id="registerDNI" value="{{ old('dni') }}" placeholder="12345678" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-person me-2 text-primary"></i>{{ __('general.gender') }}</label>
                <select name="sexo" class="form-select" id="registerSex" required>
                  <option value="" disabled {{ old('sexo') ? '' : 'selected' }}>{{ __('general.select_gender') }}</option>
                  <option value="masculino" {{ old('sexo') == 'masculino' ? 'selected' : '' }}>{{ __('general.male') }}</option>
                  <option value="femenino" {{ old('sexo') == 'femenino' ? 'selected' : '' }}>{{ __('general.female') }}</option>
                  <option value="otro" {{ old('sexo') == 'otro' ? 'selected' : '' }}>{{ __('general.other') }}</option>
                  <option value="prefiero-no" {{ old('sexo') == 'prefiero-no' ? 'selected' : '' }}>{{ __('general.prefer_not_say') }}</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-calendar me-2 text-primary"></i>{{ __('general.birthdate') }}</label>
                <input type="date" name="fecha_nacimiento" class="form-control" id="registerBirthDate" value="{{ old('fecha_nacimiento') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-envelope me-2 text-primary"></i>{{ __('general.email') }}</label>
                <input type="email" name="email" class="form-control" id="registerEmail" value="{{ old('email') }}" placeholder="tu@email.com" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-phone me-2 text-primary"></i>{{ __('general.phone') }}</label>
                <input type="tel" name="telefono" class="form-control" id="registerPhone" value="{{ old('telefono') }}" placeholder="+51 (1) 234-5678" required>
              </div>
              <div class="col-md-8">
                <label class="form-label fw-bold"><i class="fa-solid fa-map-marker-alt me-2 text-primary"></i>{{ __('general.address') }}</label>
                <input type="text" name="direccion" class="form-control" id="registerAddress" value="{{ old('direccion') }}" placeholder="Calle, número, apartamento" required>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold"><i class="fa-solid fa-building me-2 text-primary"></i>{{ __('general.city') }}</label>
                <input type="text" name="ciudad" class="form-control" id="registerCity" value="{{ old('ciudad') }}" placeholder="Lima" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-lock me-2 text-primary"></i>{{ __('general.password') }}</label>
                <div class="input-group">
                  <input type="password" name="password" class="form-control" id="registerPassword" placeholder="{{ __('general.min_chars') }}" required>
                  <button type="button" class="btn btn-outline-secondary" id="togglePass1"><i class="fa-solid fa-eye"></i></button>
                </div>
                <small class="text-muted"><i class="fa-solid fa-circle-info me-1 text-primary"></i>{{ __('general.password_hint') }}</small>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="fa-solid fa-lock me-2 text-primary"></i>{{ __('general.confirm_password') }}</label>
                <div class="input-group">
                  <input type="password" name="password_confirmation" class="form-control" id="confirmPassword" placeholder="Confirma tu contraseña" required>
                  <button type="button" class="btn btn-outline-secondary" id="togglePass2"><i class="fa-solid fa-eye"></i></button>
                </div>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="terms" required>
                  <label class="form-check-label text-muted" for="terms">
                    {{ __('general.accept_terms') }} <a href="#" class="fw-bold text-decoration-none text-primary">{{ __('general.terms_conditions') }}</a> y la <a href="#" class="fw-bold text-decoration-none text-primary">{{ __('general.privacy_policy') }}</a>
                  </label>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-login-submit">
                  <i class="fa-solid fa-user-check me-2"></i>{{ __('general.create_account') }}
                </button>
              </div>
            </div>

            <div class="d-flex align-items-center my-3">
              <hr class="flex-grow-1"><span class="px-3 text-muted small">{{ __('general.or_register_with') }}</span><hr class="flex-grow-1">
            </div>
            <div class="d-flex justify-content-center gap-2 mb-3">
              <a href="{{ route('google.redirect') }}" class="btn btn-social-login d-flex align-items-center justify-content-center" style="width:130px;">
                <i class="fa-brands fa-google me-1"></i>Google
              </a>
              <a href="{{ route('facebook.redirect') }}" class="btn btn-social-login d-flex align-items-center justify-content-center" style="width:130px;">
                <i class="fa-brands fa-facebook me-1"></i>Facebook
              </a>
            </div>
          </form>
        </div>

        <div class="text-center mt-3">
          <p class="text-muted">{{ __('general.have_account') }} <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">{{ __('general.login_here') }}</a></p>
          <small class="text-muted"><i class="fa-solid fa-shield-halved me-1 text-success"></i>{{ __('general.secure_encryption') }}</small>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
function toggleVis(btnId, inputId) {
  const btn = document.getElementById(btnId);
  if (!btn) return;
  btn.addEventListener('click', function() {
    const inp = document.getElementById(inputId);
    const icon = this.querySelector('i');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    icon.className = inp.type === 'text' ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
  });
}
toggleVis('togglePass1', 'registerPassword');
toggleVis('togglePass2', 'confirmPassword');
</script>
@endpush
