@extends('layouts.app')

@section('title', __('general.my_purchases') . ' | Trux-up')

@section('content')
<!-- Hero -->
<section style="background:linear-gradient(135deg,#0056FF 0%,#003d99 100%);padding:50px 0;">
  <div class="container text-center">
    <h1 class="fw-bold text-white mb-1">{{ __('general.my_purchases') }}</h1>
    <p style="color:rgba(255,255,255,0.85);">{{ __('general.order_history_desc') }}</p>
  </div>
</section>

<!-- Main -->
<section style="padding:50px 0;background:var(--bg-color);min-height:calc(100vh - 250px);">
  <div class="container">
    <!-- Filtros -->
    <div class="p-4 rounded-3 mb-4" style="background:var(--bg-card);border:1px solid var(--border-color);">
      <div class="row g-3">
        <div class="col-md-5">
          <label class="form-label fw-bold small" style="color:var(--trux-dark);">{{ __('general.search_order') }}</label>
          <input type="text" class="form-control" id="order-search" placeholder="Ej: PED-001">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold small" style="color:var(--trux-dark);">{{ __('general.order_status') }}</label>
          <select class="form-select" id="order-status-filter">
            <option value="">{{ __('general.all_statuses') }}</option>
            <option value="delivered">{{ __('general.delivered') }}</option>
            <option value="transit">{{ __('general.in_transit') }}</option>
            <option value="processing">{{ __('general.processing') }}</option>
            <option value="cancelled">{{ __('general.cancelled') }}</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-outline-secondary w-100" onclick="document.getElementById('order-search').value='';document.getElementById('order-status-filter').value='';renderOrders();">
            <i class="fa-solid fa-rotate-left me-1"></i>{{ __('general.clear') }}
          </button>
        </div>
      </div>
    </div>

    <!-- Lista de órdenes -->
    <div id="orders-list"></div>

    <div class="mt-4">
      <a href="{{ route('profile') }}" class="btn btn-outline-primary fw-bold">
        <i class="fa-solid fa-arrow-left me-2"></i>{{ __('general.back_to_profile') }}
      </a>
    </div>
  </div>
</section>

@endsection

@push('scripts')
@vite(['resources/js/profile.js'])
@endpush
