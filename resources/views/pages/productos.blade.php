@extends('layouts.app')

@section('title', __('general.products') . ' | Trux-up')

@section('content')

<!-- Hero -->
<section class="hero-section py-5" style="background: linear-gradient(135deg, var(--trux-dark) 0%, var(--trux-primary) 100%);">
  <div class="container text-center py-4">
    <h1 class="display-4 fw-bold text-white mb-3">{{ __('general.catalog_title') }} <span class="text-primary-gradient">{{ __('general.catalog_highlight') }}</span></h1>
    <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 600px;">{{ __('general.catalog_desc') }}</p>
    
    @guest
    <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap mt-2">
      <a href="{{ route('login') }}" class="btn btn-light btn-lg fw-bold px-4 rounded-pill">
        <i class="fa-solid fa-lock me-2"></i>{{ __('general.sign_in') }}
      </a>
      <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg fw-bold px-4 rounded-pill">
        {{ __('general.register') }}
      </a>
    </div>
    @endguest
  </div>
</section>

<!-- Contenido Principal -->
<section style="padding:50px 0;background:var(--bg-color);">
  <div class="container">

    <!-- Barra superior: filtros mobile + sort -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="input-group" style="max-width:260px;">
          <span class="input-group-text" style="background:var(--bg-card);border-color:var(--border-color);"><i class="fa-solid fa-search text-muted"></i></span>
          <input type="text" class="form-control" id="product-search" placeholder="{{ __('general.search_product') }}" style="border-color:var(--border-color);">
        </div>
        <button class="btn btn-outline-primary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
          <i class="fa-solid fa-filter me-1"></i>{{ __('general.filters') }}
        </button>
      </div>
      <div class="d-flex align-items-center gap-2">
        <label class="text-muted small fw-bold mb-0">{{ __('general.sort_by') }}</label>
        <select class="form-select form-select-sm" id="filter-sort" style="width:auto;border-color:var(--border-color);">
          <option value="default">{{ __('general.sort_relevance') }}</option>
          <option value="price-asc">{{ __('general.sort_price_asc') }}</option>
          <option value="price-desc">{{ __('general.sort_price_desc') }}</option>
          <option value="rating">{{ __('general.sort_rating') }}</option>
          <option value="name">{{ __('general.sort_name') }}</option>
        </select>
      </div>
    </div>

    <div class="row g-4">
      <!-- Sidebar filtros (desktop) -->
      <div class="col-lg-3 d-none d-lg-block">
        <div class="filter-sidebar">
          <h5 class="filter-title"><i class="fa-solid fa-filter me-2" style="color:var(--trux-primary);"></i>{{ __('general.filters') }}</h5>
          <div class="mb-4">
            <label class="mb-2">{{ __('general.category') }}</label>
            <select class="form-select form-select-sm" id="filter-category">
              <option value="todos">{{ __('general.all_categories') }}</option>
              <option value="Ropa">Ropa</option>
              <option value="Electrónica">Electrónica</option>
              <option value="Computadoras y Laptops">Computadoras y Laptops</option>
              <option value="Accesorios de Cómputo">Accesorios de Cómputo</option>
              <option value="Periféricos">Periféricos</option>
              <option value="Telefonía">Telefonía</option>
              <option value="Hogar y Oficina">Hogar y Oficina</option>
              <option value="Audio y Sonido">Audio y Sonido</option>
              <option value="Gaming">Gaming</option>
              <option value="Accesorios Personales">Accesorios Personales</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="mb-2">{{ __('general.price_range') }}</label>
            <div class="d-flex align-items-center gap-2">
              <input type="number" class="form-control form-control-sm" id="filter-price-min" placeholder="{{ __('general.min') }}">
              <span>-</span>
              <input type="number" class="form-control form-control-sm" id="filter-price-max" placeholder="{{ __('general.max') }}">
            </div>
          </div>
          <div class="mb-4">
            <label class="mb-2">{{ __('general.min_rating') }}</label>
            <select class="form-select form-select-sm" id="filter-rating">
              <option value="0">{{ __('general.any_rating') }}</option>
              <option value="4">{{ __('general.stars_4') }}</option>
              <option value="3">{{ __('general.stars_3') }}</option>
            </select>
          </div>
          <button class="btn btn-primary w-100 fw-bold py-2" id="reset-filters">
            <i class="fa-solid fa-rotate-left me-2"></i>{{ __('general.reset_filters') }}
          </button>
        </div>
      </div>

      <!-- Área de productos DINÁMICA -->
      <div class="col-lg-9" id="products-catalog-container">
        <div id="no-results" class="text-center py-5 d-none">
          <i class="fa-solid fa-search fa-4x text-muted mb-4 d-block"></i>
          <h3 class="fw-bold">{{ __('general.no_results') }}</h3>
          <p class="text-muted">{{ __('general.no_results_desc') }}</p>
          <button class="btn btn-primary mt-3" onclick="document.getElementById('reset-filters').click()">
            {{ __('general.view_all_products') }}
          </button>
        </div>
        <div class="text-center py-5" id="loading-products">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="mt-3 text-muted fw-bold">{{ __('general.loading_catalog') }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Offcanvas Filtros Mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
  <div class="offcanvas-header navbar-truxup">
    <h5 class="offcanvas-title text-white" id="filterOffcanvasLabel"><i class="fa-solid fa-filter me-2"></i>{{ __('general.filters') }}</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="mb-4">
      <label class="form-label fw-bold">{{ __('general.search') }}</label>
      <input type="text" class="form-control" id="mobile-product-search" placeholder="{{ __('general.product_name') }}">
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold">{{ __('general.category') }}</label>
      <select class="form-select" id="mobile-filter-category">
        <option value="todos">{{ __('general.all_categories') }}</option>
        <option value="Ropa">Ropa</option>
        <option value="Electrónica">Electrónica</option>
        <option value="Computadoras y Laptops">Computadoras y Laptops</option>
        <option value="Accesorios de Cómputo">Accesorios de Cómputo</option>
        <option value="Periféricos">Periféricos</option>
        <option value="Telefonía">Telefonía</option>
        <option value="Hogar y Oficina">Hogar y Oficina</option>
        <option value="Audio y Sonido">Audio y Sonido</option>
        <option value="Gaming">Gaming</option>
        <option value="Accesorios Personales">Accesorios Personales</option>
      </select>
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold">{{ __('general.price') }}</label>
      <div class="d-flex gap-2">
        <input type="number" class="form-control" id="mobile-filter-price-min" placeholder="{{ __('general.min') }}">
        <input type="number" class="form-control" id="mobile-filter-price-max" placeholder="{{ __('general.max') }}">
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold">{{ __('general.rating_label') }}</label>
      <select class="form-select" id="mobile-filter-rating">
        <option value="0">{{ __('general.all_ratings') }}</option>
        <option value="4">{{ __('general.stars_4') }}</option>
        <option value="3">{{ __('general.stars_3') }}</option>
      </select>
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold">{{ __('general.sort') }}</label>
      <select class="form-select" id="mobile-filter-sort">
        <option value="default">{{ __('general.sort_relevance') }}</option>
        <option value="price-asc">{{ __('general.sort_price_asc') }}</option>
        <option value="price-desc">{{ __('general.sort_price_desc') }}</option>
        <option value="rating">{{ __('general.sort_rating') }}</option>
      </select>
    </div>
    <button class="btn btn-primary w-100 fw-bold" id="mobile-reset-filters" data-bs-dismiss="offcanvas">
      {{ __('general.reset_apply') }}
    </button>
  </div>
</div>

@endsection

@push('scripts')
@vite(['resources/js/filters.js'])
@endpush

