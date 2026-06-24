@extends('layouts.app')

@section('title', __('general.about') . ' | Trux-up')

@section('content')

    <section class="hero-section py-5" style="background: linear-gradient(135deg, var(--trux-primary) 0%, var(--trux-dark) 100%);">
      <div class="container text-center py-5">
        <h1 class="display-4 fw-bold text-white mb-3">{{ __('general.about_title') }}</h1>
        <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 800px;">{{ __('general.about_desc') }}</p>
        <a href="#formulario-contacto" class="btn btn-light btn-lg fw-bold px-5 rounded-pill">
          <i class="fa-solid fa-envelope me-2"></i>{{ __('general.contact_us') }}
        </a>
      </div>
    </section>


    <section class="py-5" style="background-color: var(--bg-color);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_history') }}</h2>

        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-rocket"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-rocket"></i></div>
              <div class="timeline-year">2015</div>
              <div class="timeline-badge">{{ __('general.tl_start_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_start_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_start_desc') }}</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-globe"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-globe"></i></div>
              <div class="timeline-year">2017</div>
              <div class="timeline-badge">{{ __('general.tl_expand_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_expand_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_expand_desc') }}</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-bolt"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-lightbulb"></i></div>
              <div class="timeline-year">2019</div>
              <div class="timeline-badge">{{ __('general.tl_innov_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_innov_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_innov_desc') }}</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-leaf"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-leaf"></i></div>
              <div class="timeline-year">2021</div>
              <div class="timeline-badge">{{ __('general.tl_sustain_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_sustain_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_sustain_desc') }}</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-crown"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-crown"></i></div>
              <div class="timeline-year">2023</div>
              <div class="timeline-badge">{{ __('general.tl_leader_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_leader_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_leader_desc') }}</p>
            </div>
          </div>

          <div class="timeline-item">
            <div class="timeline-marker"><i class="fa-solid fa-star"></i></div>
            <div class="timeline-content">
              <div class="timeline-icon"><i class="fa-solid fa-star"></i></div>
              <div class="timeline-year">2026</div>
              <div class="timeline-badge">{{ __('general.tl_today_badge') }}</div>
              <div class="timeline-title">{{ __('general.tl_today_title') }}</div>
              <p class="timeline-description">{{ __('general.tl_today_desc') }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Nuestros Valores -->
    <section class="py-5" style="background-color: var(--bg-card);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_values') }}</h2>

        <div class="row g-4">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="valor-card">
              <div class="valor-icon"><i class="fa-solid fa-handshake"></i></div>
              <div class="valor-title">{{ __('general.val_integrity') }}</div>
              <div class="valor-description">{{ __('general.val_integrity_desc') }}</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="valor-card">
              <div class="valor-icon"><i class="fa-solid fa-star"></i></div>
              <div class="valor-title">{{ __('general.val_excellence') }}</div>
              <div class="valor-description">{{ __('general.val_excellence_desc') }}</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="valor-card">
              <div class="valor-icon"><i class="fa-solid fa-lightbulb"></i></div>
              <div class="valor-title">{{ __('general.val_innovation') }}</div>
              <div class="valor-description">{{ __('general.val_innovation_desc') }}</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="valor-card">
              <div class="valor-icon"><i class="fa-solid fa-leaf"></i></div>
              <div class="valor-title">{{ __('general.val_sustainability') }}</div>
              <div class="valor-description">{{ __('general.val_sustainability_desc') }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5" style="background-color: var(--bg-color);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_essence') }}</h2>

        <div class="row g-4">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="esencia-card">
              <div class="esencia-title">
                <i class="fa-solid fa-rocket"></i>
                {{ __('general.mission') }}
              </div>
              <div class="esencia-content">{{ __('general.mission_desc') }}</div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="esencia-card">
              <div class="esencia-title">
                <i class="fa-solid fa-eye"></i>
                {{ __('general.vision') }}
              </div>
              <div class="esencia-content">{{ __('general.vision_desc') }}</div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="esencia-card">
              <div class="esencia-title">
                <i class="fa-solid fa-target"></i>
                {{ __('general.objective') }}
              </div>
              <div class="esencia-content">{{ __('general.objective_desc') }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5" style="background-color: var(--bg-card);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_team') }}</h2>

        <div class="row g-4">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Carlos Mendoza</div>
              <div class="member-position">CEO & Fundador</div>
              <div class="member-description">Emprendedor apasionado con 15 años de experiencia en comercio electrónico y liderazgo empresarial.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Laura García</div>
              <div class="member-position">CTO & Co-Fundadora</div>
              <div class="member-description">Ingeniera de software especializada en arquitectura escalable y seguridad en aplicaciones web.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Roberto Sánchez</div>
              <div class="member-position">COO - Operaciones</div>
              <div class="member-description">Experto en logística y gestión de operaciones con experiencia en múltiples países.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Sofía Rodríguez</div>
              <div class="member-position">Marketing & Branding</div>
              <div class="member-description">Especialista en estrategia digital y construcción de marca con resultados comprobados.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Miguel Álvarez</div>
              <div class="member-position">Atención al Cliente</div>
              <div class="member-description">Dedicado a garantizar la mejor experiencia y satisfacción de nuestros clientes en cada interacción.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Javier Castillo</div>
              <div class="member-position">Finanzas</div>
              <div class="member-description">Contador certificado con especialidad en gestión financiera y análisis de inversiones.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Valentina Cruz</div>
              <div class="member-position">Recursos Humanos</div>
              <div class="member-description">Profesional en gestión de talento enfocada en crear un ambiente laboral positivo e inclusivo.</div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="team-member">
              <div class="member-name">Daniel Flores</div>
              <div class="member-position">Seguridad & Compliance</div>
              <div class="member-description">Especialista en ciberseguridad y cumplimiento normativo con certificaciones internacionales.</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5" style="background-color: var(--bg-color);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_facilities') }}</h2>

        <div class="row g-4">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-warehouse"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_distribution') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_distribution_desc') }}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-server"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_data') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_data_desc') }}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-headset"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_support') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_support_desc') }}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-flask"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_innovation') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_innovation_desc') }}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-briefcase"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_offices') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_offices_desc') }}</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card instalacion-card">
              <div class="instalacion-image"><i class="fa-solid fa-leaf"></i></div>
              <div class="card-body">
                <h5 class="instalacion-title">{{ __('general.facility_green') }}</h5>
                <p class="instalacion-description">{{ __('general.facility_green_desc') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5" style="background-color: var(--bg-card);">
      <div class="container">
        <h2 class="section-title">{{ __('general.our_location') }}</h2>

        <div class="row g-4 align-items-center">
          <div class="col-lg-6 col-md-12">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4891.042523626913!2d-79.04060262408643!3d-8.115327781208528!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ad3d9fb3467261%3A0x752547ad9a204df6!2sUniversidad%20Nacional%20de%20Trujillo%20(UNT)!5e1!3m2!1ses!2spe!4v1777851568251!5m2!1ses!2spe" width="100%" height="400" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>

          <div class="col-lg-6 col-md-12">
            <div class="p-4 rounded-3 border-start border-5 border-primary" style="background: var(--bg-color);">
              <h3 class="fw-bold mb-4" style="color: var(--text-color);">{{ __('general.main_address') }}</h3>

              <div style="margin-bottom: 30px;">
                <h5 style="color: var(--trux-primary); font-weight: bold; margin-bottom: 10px;">
                  <i class="fa-solid fa-location-dot"></i> {{ __('general.address_label') }}
                </h5>
                <p style="color: var(--text-color); margin: 0;">Calle Principal 123, Piso 10, Centro Empresarial</p>
                <p style="color: var(--text-color); margin: 0;">Lima, Perú - Código Postal: 15001</p>
              </div>

              <div style="margin-bottom: 30px;">
                <h5 style="color: var(--trux-primary); font-weight: bold; margin-bottom: 10px;">
                  <i class="fa-solid fa-phone"></i> {{ __('general.phone_label') }}
                </h5>
                <p style="color: var(--text-color); margin: 0;">+51 (1) 234-5678</p>
                <p style="color: var(--text-color); margin: 0;">+51 (1) 234-5679</p>
              </div>

              <div style="margin-bottom: 30px;">
                <h5 style="color: var(--trux-primary); font-weight: bold; margin-bottom: 10px;">
                  <i class="fa-solid fa-envelope"></i> {{ __('general.email_label') }}
                </h5>
                <p style="color: var(--text-color); margin: 0;">contacto@truxup.com</p>
                <p style="color: var(--text-color); margin: 0;">soporte@truxup.com</p>
              </div>

              <div style="margin-bottom: 30px;">
                <h5 style="color: var(--trux-primary); font-weight: bold; margin-bottom: 10px;">
                  <i class="fa-solid fa-clock"></i> {{ __('general.schedule') }}
                </h5>
                <p style="color: var(--text-color); margin: 0;">{{ __('general.schedule_weekday') }}</p>
                <p style="color: var(--text-color); margin: 0;">{{ __('general.schedule_saturday') }}</p>
                <p style="color: var(--text-color); margin: 0;">{{ __('general.schedule_sunday') }}</p>
              </div>

              <a href="#formulario-contacto" class="btn btn-primary" style="width: 100%; background: #0056FF; border: none; padding: 12px 0; font-size: 1.1rem;">{{ __('general.contact_now') }}</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Formulario de Contacto -->
    <section id="formulario-contacto" class="py-5" style="background-color: var(--bg-color);">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10 col-sm-12">
            <h2 class="section-title">{{ __('general.contact_form') }}</h2>
            <p class="text-center text-muted mb-5">{{ __('general.contact_form_desc') }}</p>
            @if(session('contact_success'))
              <div class="alert alert-success">
                {{ session('contact_success') }}
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            <form  id="contactForm" action="{{ route('contact.send') }}" method="POST" class="p-4 rounded-3 shadow-sm border" style="background: var(--bg-card);">
              @csrf
              <div class="row">
                <div class="col-md-6 col-sm-12 mb-3">
                  <label for="nombre" style="color: var(--trux-primary); font-weight: bold; margin-bottom: 8px; display: block;">{{ __('general.full_name') }}</label>
                  <input type="text" name="nombre" class="form-control" id="nombre" placeholder="{{ __('general.your_name') }}" style="border: 2px solid var(--border-color); padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease;" required>
                </div>

                <div class="col-md-6 col-sm-12 mb-3">
                  <label for="email" style="color: var(--trux-primary); font-weight: bold; margin-bottom: 8px; display: block;">{{ __('general.email') }}</label>
                  <input type="email" name="email" class="form-control" id="email" placeholder="{{ __('general.newsletter_placeholder') }}" style="border: 2px solid var(--border-color); padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease;" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 col-sm-12 mb-3">
                  <label for="telefono" style="color: var(--trux-primary); font-weight: bold; margin-bottom: 8px; display: block;">{{ __('general.phone') }}</label>
                  <input type="tel" name="telefono" class="form-control" id="telefono" placeholder="+51 (1) 234-5678" style="border: 2px solid var(--border-color); padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease; background: var(--input-bg); color: var(--text-color);">
                </div>

                <div class="col-md-6 col-sm-12 mb-3">
                  <label for="asunto" style="color: var(--trux-primary); font-weight: bold; margin-bottom: 8px; display: block;">{{ __('general.subject') }}</label>
                  <input type="text" name="asunto" class="form-control" id="asunto" placeholder="{{ __('general.subject_placeholder') }}" style="border: 2px solid var(--border-color); padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease; background: var(--input-bg); color: var(--text-color);" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="mensaje" style="color: var(--trux-primary); font-weight: bold; margin-bottom: 8px; display: block;">{{ __('general.message') }}</label>
                <textarea class="form-control" name="mensaje" id="mensaje" rows="6" placeholder="{{ __('general.message_placeholder') }}" style="border: 2px solid var(--border-color); padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease; resize: none; background: var(--input-bg); color: var(--text-color);" required></textarea>
              </div>

              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="terminos" id="terminos" value="1" style="border: 2px solid #0056FF; accent-color: #0056FF;" required>
                <label class="form-check-label" for="terminos" style="color: var(--text-muted); margin-left: 8px;">
                  {{ __('general.accept_terms_privacy') }}
                </label>
              </div>

              <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(135deg, #0056FF 0%, #003d99 100%); border: none; padding: 14px 0; font-size: 1.1rem; font-weight: bold; border-radius: 8px; transition: all 0.3s ease;">
                <i class="fa-solid fa-paper-plane"></i> {{ __('general.send_message') }}
              </button>
              <div id="contactMessage" class="mt-3"></div>
            </form>

            <div style="margin-top: 40px; padding: 30px; background: var(--bg-card); border-radius: 15px; border-left: 5px solid #0056FF;">
              <div class="row g-4">
                <div class="col-md-4 col-sm-12 d-flex flex-column align-items-center text-center">
                  <i class="fa-solid fa-phone" style="font-size: 2rem; color: var(--trux-primary); margin-bottom: 10px;"></i>
                  <h5 style="color: var(--title-color); font-weight: bold;">{{ __('general.phone_label') }}</h5>
                  <p style="color: var(--text-muted);">+51 (1) 234-5678</p>
                </div>
                <div class="col-md-4 col-sm-12 d-flex flex-column align-items-center text-center">
                  <i class="fa-solid fa-envelope" style="font-size: 2rem; color: var(--trux-primary); margin-bottom: 10px;"></i>
                  <h5 style="color: var(--title-color); font-weight: bold;">{{ __('general.email_label') }}</h5>
                  <p style="color: var(--text-muted);">contacto@truxup.com</p>
                </div>
                <div class="col-md-4 col-sm-12 d-flex flex-column align-items-center text-center">
                  <i class="fa-solid fa-clock" style="font-size: 2rem; color: var(--trux-primary); margin-bottom: 10px;"></i>
                  <h5 style="color: var(--title-color); font-weight: bold;">{{ __('general.schedule') }}</h5>
                  <p style="color: var(--text-muted);">{{ __('general.schedule_weekday') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const messageBox = document.getElementById('contactMessage');

    if (!form || !messageBox) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        const formData = new FormData(form);

        messageBox.innerHTML = `
            <div class="alert alert-info mb-0">
                Enviando mensaje...
            </div>
        `;

        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando...';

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
                messageBox.innerHTML = `
                    <div class="alert alert-success mb-0">
                        ${data.message || '¡Mensaje enviado correctamente!'}
                    </div>
                `;

                form.reset();
            } else {
                let errorMessage = 'No se pudo enviar el mensaje.';

                if (data.errors) {
                    errorMessage = Object.values(data.errors)
                        .flat()
                        .join('<br>');
                } else if (data.message) {
                    errorMessage = data.message;
                }

                messageBox.innerHTML = `
                    <div class="alert alert-danger mb-0">
                        ${errorMessage}
                    </div>
                `;
            }
        } catch (error) {
            messageBox.innerHTML = `
                <div class="alert alert-danger mb-0">
                    Ocurrió un error al enviar el mensaje. Inténtalo nuevamente.
                </div>
            `;
        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    });
});
</script>
@endpush
