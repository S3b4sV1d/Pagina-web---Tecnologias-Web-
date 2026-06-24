@extends('layouts.app')

@section('title', __('general.sign_in') . ' | Trux-up')

@section('content')

<!-- Login Section -->
<section class="auth-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="text-center mb-4">
          <h1 class="fw-bold mb-1">
            <i class="fa-solid fa-lock me-2 text-primary"></i>{{ __('general.sign_in') }}
          </h1>
          <p class="text-muted">{{ __('general.welcome_back') }}</p>
        </div>

        <div class="login-card p-4">
          <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
              <label for="email" class="form-label fw-bold">
                <i class="fa-solid fa-envelope me-2 text-primary"></i>{{ __('general.email') }}
              </label>
              <input type="email" name="email" class="form-control" id="email" placeholder="tu@email.com" required autofocus>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label fw-bold">
                <i class="fa-solid fa-lock me-2 text-primary"></i>{{ __('general.password') }}
              </label>
              <div class="input-group">
                <input type="password" name="password" class="form-control" id="password" placeholder="Tu contraseña" required>
                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                  <i class="fa-solid fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember">{{ __('general.remember_me') }}</label>
              </div>
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="fw-bold text-decoration-none text-primary">{{ __('general.forgot_password') }}</a>
              @endif
            </div>

            <button type="submit" class="btn btn-login-submit mb-3 w-100">
              <i class="fa-solid fa-arrow-right me-2"></i>{{ __('general.sign_in') }}
            </button>

            <div class="d-flex align-items-center my-3">
              <hr class="flex-grow-1"><span class="px-3 text-muted small">{{ __('general.or_continue_with') }}</span><hr class="flex-grow-1">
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
          <p class="text-muted">{{ __('general.no_account') }} <a href="{{ route('register') }}" class="fw-bold text-decoration-none text-primary">{{ __('general.register_here') }}</a></p>
          <small class="text-muted"><i class="fa-solid fa-shield-halved me-1 text-success"></i>{{ __('general.secure_info') }}</small>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
  const inp = document.getElementById('password');
  const icon = this.querySelector('i');
  if (inp.type === 'password') {
    inp.type = 'text';
    icon.className = 'fa-solid fa-eye-slash';
  } else {
    inp.type = 'password';
    icon.className = 'fa-solid fa-eye';
  }
});
</script>
@endpush
