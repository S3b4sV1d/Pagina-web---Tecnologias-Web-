{{-- Widget de Accesibilidad - WCAG 2.1 --}}
<div id="a11y-widget" class="a11y-widget" role="complementary" aria-label="{{ __('accessibility.title') }}">

    {{-- Panel lateral --}}
    <aside id="a11y-panel" class="a11y-panel" aria-label="{{ __('accessibility.title') }}" aria-hidden="true"
        role="dialog">
        <div class="a11y-panel-header">
            <h2 id="a11y-title">{{ __('accessibility.title') }}</h2>
            <button id="a11y-close" class="a11y-close-btn" aria-label="{{ __('accessibility.close_panel') }}">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="a11y-panel-body">

            {{-- Idioma --}}
            <section class="a11y-section" aria-labelledby="a11y-lang-label">
                <h3 id="a11y-lang-label" class="a11y-section-title">{{ __('accessibility.language') }}</h3>
                <select id="a11y-lang" class="a11y-select" aria-label="{{ __('accessibility.select_language') }}">
                    <option value="es" {{ app()->getLocale() === 'es' ? 'selected' : '' }}>Espa&ntilde;ol</option>
                    <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                    <option value="fr" {{ app()->getLocale() === 'fr' ? 'selected' : '' }}>Fran&ccedil;ais</option>
                    <option value="pt" {{ app()->getLocale() === 'pt' ? 'selected' : '' }}>Portugu&ecirc;s</option>
                </select>
            </section>

            {{-- Perfiles de accesibilidad --}}
            <section class="a11y-section" aria-labelledby="a11y-profiles-label">
                <h3 id="a11y-profiles-label" class="a11y-section-title">{{ __('accessibility.profile_title') }}</h3>
                <div class="a11y-profiles" role="group" aria-label="{{ __('accessibility.profiles_label') }}">
                    <button class="a11y-profile-btn" data-profile="low-vision" aria-pressed="false"
                        aria-label="{{ __('accessibility.low_vision') }}">
                        <i class="fa-solid fa-eye-low-vision" aria-hidden="true"></i>
                        <span>{{ __('accessibility.low_vision') }}</span>
                    </button>
                    <button class="a11y-profile-btn" data-profile="dyslexia" aria-pressed="false"
                        aria-label="{{ __('accessibility.dyslexia') }}">
                        <i class="fa-solid fa-font" aria-hidden="true"></i>
                        <span>{{ __('accessibility.dyslexia') }}</span>
                    </button>
                    <button class="a11y-profile-btn" data-profile="color-blind" aria-pressed="false"
                        aria-label="{{ __('accessibility.color_blind') }}">
                        <i class="fa-solid fa-palette" aria-hidden="true"></i>
                        <span>{{ __('accessibility.color_blind') }}</span>
                    </button>
                    <button class="a11y-profile-btn" data-profile="adhd" aria-pressed="false"
                        aria-label="{{ __('accessibility.adhd') }}">
                        <i class="fa-solid fa-brain" aria-hidden="true"></i>
                        <span>{{ __('accessibility.adhd') }}</span>
                    </button>
                </div>
            </section>

            {{-- Ajustes --}}
            <section class="a11y-section" aria-labelledby="a11y-settings-label">
                <h3 id="a11y-settings-label" class="a11y-section-title">{{ __('accessibility.settings') }}</h3>

                {{-- Tamano de texto --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label" id="a11y-fontsize-label">{{ __('accessibility.font_size') }}</span>
                    <div class="a11y-btn-group" role="radiogroup" aria-labelledby="a11y-fontsize-label">
                        <button class="a11y-option-btn" data-setting="font-size" data-value="small" role="radio"
                            aria-checked="false">P</button>
                        <button class="a11y-option-btn active" data-setting="font-size" data-value="normal" role="radio"
                            aria-checked="true">N</button>
                        <button class="a11y-option-btn" data-setting="font-size" data-value="large" role="radio"
                            aria-checked="false">G</button>
                        <button class="a11y-option-btn" data-setting="font-size" data-value="xlarge" role="radio"
                            aria-checked="false">XL</button>
                    </div>
                </div>

                {{-- Contraste --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label" id="a11y-contrast-label">{{ __('accessibility.contrast') }}</span>
                    <div class="a11y-btn-group" role="radiogroup" aria-labelledby="a11y-contrast-label">
                        <button class="a11y-option-btn active" data-setting="contrast" data-value="normal" role="radio"
                            aria-checked="true">{{ __('accessibility.normal') }}</button>
                        <button class="a11y-option-btn" data-setting="contrast" data-value="medium" role="radio"
                            aria-checked="false">{{ __('accessibility.medium') }}</button>
                        <button class="a11y-option-btn" data-setting="contrast" data-value="high" role="radio"
                            aria-checked="false">{{ __('accessibility.high') }}</button>
                    </div>
                </div>

                {{-- Cursor --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label" id="a11y-cursor-label">{{ __('accessibility.cursor') }}</span>
                    <div class="a11y-btn-group" role="radiogroup" aria-labelledby="a11y-cursor-label">
                        <button class="a11y-option-btn active" data-setting="cursor" data-value="normal" role="radio"
                            aria-checked="true">{{ __('accessibility.normal') }}</button>
                        <button class="a11y-option-btn" data-setting="cursor" data-value="large" role="radio"
                            aria-checked="false">{{ __('accessibility.large') }}</button>
                    </div>
                </div>

                {{-- Mascara de lectura --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label" id="a11y-mask-label">{{ __('accessibility.reading_mask') }}</span>
                    <label class="a11y-toggle-switch" for="a11y-reading-mask">
                        <input type="checkbox" id="a11y-reading-mask" data-setting="reading-mask"
                            aria-labelledby="a11y-mask-label">
                        <span class="a11y-toggle-slider" aria-hidden="true"></span>
                    </label>
                </div>

                {{-- Fuente amigable --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label" id="a11y-font-label">{{ __('accessibility.friendly_font') }}</span>
                    <div class="a11y-btn-group" role="radiogroup" aria-labelledby="a11y-font-label">
                        <button class="a11y-option-btn active" data-setting="font-family" data-value="normal"
                            role="radio" aria-checked="true">{{ __('accessibility.normal') }}</button>
                        <button class="a11y-option-btn" data-setting="font-family" data-value="friendly" role="radio"
                            aria-checked="false">{{ __('accessibility.friendly') }}</button>
                    </div>
                </div>

                {{-- Interlineado --}}
                <div class="a11y-setting-row">
                    <span class="a11y-setting-label"
                        id="a11y-spacing-label">{{ __('accessibility.line_spacing') }}</span>
                    <div class="a11y-btn-group" role="radiogroup" aria-labelledby="a11y-spacing-label">
                        <button class="a11y-option-btn active" data-setting="line-spacing" data-value="normal"
                            role="radio" aria-checked="true">{{ __('accessibility.normal') }}</button>
                        <button class="a11y-option-btn" data-setting="line-spacing" data-value="wide" role="radio"
                            aria-checked="false">{{ __('accessibility.wide') }}</button>
                    </div>
                </div>

            </section>
        </div>

        {{-- Restablecer --}}
        <div class="a11y-panel-footer">
            <button id="a11y-reset" class="a11y-reset-btn" aria-label="{{ __('accessibility.reset_all') }}">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                {{ __('accessibility.reset') }}
            </button>
        </div>
    </aside>

    {{-- Overlay --}}
    <div id="a11y-overlay" class="a11y-overlay" aria-hidden="true"></div>
</div>

{{-- Mascara de lectura (elemento global) --}}
<div id="a11y-reading-mask-overlay" class="a11y-reading-mask-overlay" aria-hidden="true">
    <div class="a11y-mask-top"></div>
    <div class="a11y-mask-bottom"></div>
</div>
