@extends('layouts.app')

@section('title', __('general.my_profile') . ' | Trux-up')

@section('content')

  <!-- Profile Section -->
  <section style="padding:40px 0;background:var(--bg-color);min-height:calc(100vh - 200px);">
    <div class="container">
      <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4">
          <div class="p-4 rounded-3 text-center mb-3"
            style="background:var(--bg-card);border:1px solid var(--border-color);">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 overflow-hidden position-relative profile-avatar-container"
              style="width:100px;height:100px;background:linear-gradient(135deg,var(--trux-primary),#003d99);font-size:2.5rem;color:white;border: 3px solid var(--trux-primary); cursor:pointer;"
              onclick="bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditInfo')).show();">
              @if(auth()->user()->avatar_url)
              <img  src="{{ auth()->user()->avatar_url }}"  id="sidebar-avatar" style="width:100%; height:100%; object-fit:cover;" alt="Foto de perfil"> 
              @else
              <i class="fa-solid fa-user" id="sidebar-icon"></i>
              <img src=""  id="sidebar-avatar"  style="width:100%; height:100%; object-fit:cover; display:none;" alt="Foto de perfil" >
              @endif
              <div class="avatar-overlay">
                <i class="fa-solid fa-camera fs-6"></i>
              </div>
            </div>
            <style>
              .profile-avatar-container .avatar-overlay {
                position: absolute; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center;
                opacity: 0; transition: opacity 0.3s;
              }
              .profile-avatar-container:hover .avatar-overlay { opacity: 1; }
            </style>
            <h5 class="fw-bold mb-1" id="profile-name" style="color:var(--title-color);">Usuario</h5>
            <p class="small mb-0" style="color:var(--trux-primary);"><i class="fa-solid fa-circle-check me-1"></i>{{ __('general.verified_account') }}</p>
          </div>
          <div>
            <a href="#perfil-info" class="profile-menu-item active"><i class="fa-solid fa-user"></i>{{ __('general.my_info') }}</a>
            <a href="#pedidos" class="profile-menu-item"><i class="fa-solid fa-box"></i>{{ __('general.my_orders_menu') }}</a>
            <a href="#direcciones" class="profile-menu-item"><i class="fa-solid fa-map-marker-alt"></i>{{ __('general.addresses') }}</a>
            <a href="#seguridad" class="profile-menu-item"><i class="fa-solid fa-lock"></i>{{ __('general.security') }}</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            <a href="#" class="profile-menu-item logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="fa-solid fa-sign-out-alt"></i>{{ __('general.logout') }}
            </a>
          </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
          <!-- Mi Información -->
          <div id="perfil-info" class="p-4 rounded-3 mb-4"
            style="background:var(--bg-card);border:1px solid var(--border-color);">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
              <h4 class="fw-bold mb-0" style="color:var(--title-color);">
                <i class="fa-solid fa-user me-2" style="color:var(--trux-primary);"></i>{{ __('general.my_info') }}
              </h4>
              <button class="btn btn-sm btn-primary px-3" data-bs-toggle="modal" data-bs-target="#modalEditInfo">
                <i class="fa-solid fa-edit me-1"></i>{{ __('general.edit') }}
              </button>
            </div>
            <div class="row g-3" id="user-info-grid">
              <div class="col-md-6"><label class="small fw-bold text-uppercase"
                  style="color:var(--trux-primary);">{{ __('general.full_name') }}</label>
                <p class="fw-bold mb-0" id="info-name" style="color:var(--title-color);">—</p>
              </div>
              <div class="col-md-6"><label class="small fw-bold text-uppercase"
                  style="color:var(--trux-primary);">{{ __('general.email') }}</label>
                <p class="fw-bold mb-0" id="info-email" style="color:var(--title-color);">—</p>
              </div>
              <div class="col-md-6"><label class="small fw-bold text-uppercase"
                  style="color:var(--trux-primary);">{{ __('general.phone') }}</label>
                <p class="fw-bold mb-0" id="info-phone" style="color:var(--title-color);">—</p>
              </div>
              <div class="col-md-6"><label class="small fw-bold text-uppercase"
                  style="color:var(--trux-primary);">DNI</label>
                <p class="fw-bold mb-0" id="info-dni" style="color:var(--title-color);">—</p>
              </div>
            </div>
          </div>

          <!-- Mis Pedidos -->
          <div id="pedidos" class="p-4 rounded-3 mb-4"
            style="background:var(--bg-card);border:1px solid var(--border-color);">
            <div class="mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center">
                <i class="fa-solid fa-box me-2" style="color:var(--trux-primary); font-size: 1.2rem;"></i>
                <h5 class="fw-bold mb-0" style="color:var(--title-color);">{{ __('general.recent_orders') }}</h5>
              </div>
              <a href="{{ route('history') }}" class="btn btn-sm btn-outline-primary fw-bold px-3">
                {{ __('general.view_all') }} <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
            <div id="recent-orders">
              <div class="text-center py-4 text-muted">
                <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                <p class="mt-2 mb-0">{{ __('general.loading_orders') }}</p>
              </div>
            </div>
          </div>

          <!-- Direcciones -->
          <div id="direcciones" class="p-4 rounded-3 mb-4"
            style="background:var(--bg-card);border:1px solid var(--border-color);">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
              <h4 class="fw-bold mb-0" style="color:var(--title-color);">
                <i class="fa-solid fa-map-marker-alt me-2" style="color:var(--trux-primary);"></i>{{ __('general.my_addresses') }}
              </h4>
              <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddAddress">
                <i class="fa-solid fa-plus me-1"></i>{{ __('general.add') }}
              </button>
            </div>
            <div id="direcciones-list">
              <!-- JS Content -->
              <div class="text-center py-4 text-muted">
                 <p>{{ __('general.loading_addresses') }}</p>
              </div>
            </div>
          </div>

          <!-- Seguridad -->
          <div id="seguridad" class="p-4 rounded-3"
            style="background:var(--bg-card);border:1px solid var(--border-color);">
            <h4 class="fw-bold mb-4 pb-3 border-bottom" style="color:var(--title-color);">
              <i class="fa-solid fa-lock me-2" style="color:var(--trux-primary);"></i>{{ __('general.security') }}
            </h4>
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div>
                <p class="fw-bold mb-1" style="color:var(--title-color);">{{ __('general.password') }}</p>
                <small class="text-muted">{{ __('general.password_secure') }}</small>
              </div>
              <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalPassword">
                <i class="fa-solid fa-key me-1"></i>{{ __('general.change') }}
              </button>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
              <div>
                <p class="fw-bold mb-1" style="color:var(--title-color);">{{ __('general.two_factor') }}</p>
                <small class="text-muted">{{ __('general.two_factor_desc') }}</small>
              </div>
              <button class="btn btn-sm btn-success" onclick="showToast('2FA próximamente','info')">
                <i class="fa-solid fa-shield-alt me-1"></i>{{ __('general.activate') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal Editar Información -->
  <div class="modal fade" id="modalEditInfo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header navbar-truxup text-white">
          <h5 class="modal-title"><i class="fa-solid fa-user-edit me-2"></i>{{ __('general.edit_info') }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form id="formUpdateInfo">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.full_name') }}</label>
              <input type="text" class="form-control" id="edit-name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.phone') }}</label>
              <input type="text" class="form-control" id="edit-phone">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.dni') }}</label>
              <input type="text" class="form-control" id="edit-dni">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.profile_photo') }}</label>
              <div class="d-flex align-items-center gap-3 mb-2">
                <div id="avatar-preview-container" class="rounded-circle overflow-hidden border" style="width:60px; height:60px; display:none;">
                    <img id="avatar-preview" src="" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <input type="file" class="form-control" id="edit-avatar" accept="image/*">
              </div>
              <small class="text-muted">{{ __('general.photo_formats') }}</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('general.save_changes') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Agregar Dirección -->
  <div class="modal fade" id="modalAddAddress" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header navbar-truxup text-white">
          <h5 class="modal-title"><i class="fa-solid fa-plus me-2"></i>{{ __('general.new_address') }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form id="formAddAddress">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.alias') }}</label>
              <input type="text" class="form-control" id="addr-alias" placeholder="Casa" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.city') }}</label>
              <input type="text" class="form-control" id="addr-city" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.detailed_address') }}</label>
              <input type="text" class="form-control" id="addr-address" required>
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

  <!-- Modal Editar Dirección -->
  <div class="modal fade" id="modalEditAddress" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header navbar-truxup text-white">
          <h5 class="modal-title"><i class="fa-solid fa-edit me-2"></i>{{ __('general.edit_address') }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form id="formEditAddress">
          <input type="hidden" id="edit-addr-id">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.alias') }}</label>
              <input type="text" class="form-control" id="edit-addr-alias" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.city') }}</label>
              <input type="text" class="form-control" id="edit-addr-city" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.detailed_address') }}</label>
              <input type="text" class="form-control" id="edit-addr-address" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('general.update_address') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Cambiar Contraseña -->
  <div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header navbar-truxup text-white">
          <h5 class="modal-title"><i class="fa-solid fa-key me-2"></i>{{ __('general.change_password') }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form id="formUpdatePass">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.new_password') }}</label>
              <input type="password" class="form-control" id="new-pass" required minlength="6">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">{{ __('general.confirm_password') }}</label>
              <input type="password" class="form-control" id="confirm-new-pass" required minlength="6">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('general.update') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
@vite(['resources/js/profile.js'])
<script>
    document.addEventListener('DOMContentLoaded', () => {
      // Poblar campos con datos reales de Laravel
      const u = {
        name: "{{ auth()->user() ? auth()->user()->name : 'Usuario' }}",
        email: "{{ auth()->user() ? auth()->user()->email : '—' }}",
        phone: "{{ auth()->user() ? (auth()->user()->telefono ?? '') : '' }}",
        dni: "{{ auth()->user() ? (auth()->user()->dni ?? '') : '' }}"
      };

      document.getElementById('profile-name').textContent = u.name;
      document.getElementById('info-name').textContent = u.name;
      document.getElementById('info-email').textContent = u.email;
      document.getElementById('info-phone').textContent = u.phone || '—';
      document.getElementById('info-dni').textContent = u.dni || '—';

      document.getElementById('edit-name').value = u.name;
      document.getElementById('edit-phone').value = u.phone;
      document.getElementById('edit-dni').value = u.dni;

      // Preview de imagen
      document.getElementById('edit-avatar').onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('avatar-preview').src = event.target.result;
                document.getElementById('avatar-preview-container').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
      };

      // Actualizar info principal
      document.getElementById('formUpdateInfo').onsubmit = async (e) => {
        e.preventDefault();
        try {
            const formData = new FormData();
            formData.append('name', document.getElementById('edit-name').value);
            formData.append('telefono', document.getElementById('edit-phone').value);
            formData.append('dni', document.getElementById('edit-dni').value);
            
            const avatarFile = document.getElementById('edit-avatar').files[0];
            if (avatarFile) {
                formData.append('avatar', avatarFile);
            }

            const response = await fetch('/api/user/update-profile', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });
            const res = await response.json();
            if (res.success) {
                showToast('Perfil actualizado correctamente', 'success');
                if (res.avatar_url) {
                    const img = document.getElementById('sidebar-avatar');
                    const icon = document.getElementById('sidebar-icon');
                    if (img) {
                        img.src = res.avatar_url;
                        img.style.display = 'block';
                    }
                    if (icon) icon.style.display = 'none';
                }
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(res.message || 'Error al actualizar', 'danger');
            }
        } catch (e) {
            showToast('Error al actualizar perfil', 'danger');
        }
      };

      // Agregar dirección
      document.getElementById('formAddAddress').onsubmit = (e) => {
        e.preventDefault();
        const data = {
            alias: document.getElementById('addr-alias').value,
            city: document.getElementById('addr-city').value,
            address: document.getElementById('addr-address').value
        };
        window.addAddress(data);
        bootstrap.Modal.getInstance(document.getElementById('modalAddAddress')).hide();
        e.target.reset();
      };

      // Editar dirección
      document.getElementById('formEditAddress').onsubmit = (e) => {
        e.preventDefault();
        const id = document.getElementById('edit-addr-id').value;
        const data = {
            alias: document.getElementById('edit-addr-alias').value,
            city: document.getElementById('edit-addr-city').value,
            address: document.getElementById('edit-addr-address').value
        };
        window.updateAddress(id, data);
        bootstrap.Modal.getInstance(document.getElementById('modalEditAddress')).hide();
      };

      // Smooth scroll sidebar
      document.querySelectorAll('.profile-menu-item:not(.logout)').forEach(link => {
        link.addEventListener('click', function (e) {
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelectorAll('.profile-menu-item').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
          }
        });
      });
    });
</script>
@endpush