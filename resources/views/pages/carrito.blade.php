@extends('layouts.app')

@section('title', __('general.shopping_cart') . ' | Trux-up')

@section('content')
<!-- Cart Page -->
<section style="padding:40px 0;background:var(--bg-color);min-height:calc(100vh - 200px);">
  <div class="container">
    <div class="mb-4">
      <h1 class="fw-bold mb-1">
        <i class="fa-solid fa-shopping-cart me-2 text-primary"></i>{{ __('general.shopping_cart') }}
      </h1>
      <p class="text-muted" id="cart-count-text">{{ __('general.loading') }}</p>
    </div>

    <div class="row g-4">
      <!-- Items -->
      <div class="col-lg-8">
        <div id="cart-page-items"></div>
      </div>
      <!-- Resumen -->
      <div class="col-lg-4">
        <div id="cart-page-summary" class="sticky-summary p-4 rounded-3" style="background:var(--bg-card);border:1px solid var(--border-color);position:sticky;top:80px;"></div>
      </div>
    </div>
  </div>
</section>
@endsection
