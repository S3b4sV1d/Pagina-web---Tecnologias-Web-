@extends('layouts.app')

@section('title', __('general.team') . ' | Trux-up')

@push('styles')
<style>
  /* ── Hero ── */
  .team-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
    padding: 110px 0 70px;
  }

  .team-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(circle at 15% 30%, rgba(59,130,246,.25) 0%, transparent 55%),
      radial-gradient(circle at 85% 70%, rgba(14,165,233,.20) 0%, transparent 55%),
      radial-gradient(circle at 50% 100%, rgba(244,63,94,.12) 0%, transparent 50%);
  }

  /* floating geometric shapes */
  .shape {
    position: absolute;
    border-radius: 50%;
    opacity: .08;
    animation: floatShape 6s ease-in-out infinite;
  }
  .shape-1 { width:320px; height:320px; background:var(--trux-primary);    top:-80px;  left:-60px;  animation-delay:0s; }
  .shape-2 { width:200px; height:200px; background:var(--trux-secondary);  top:20%;    right:-40px; animation-delay:2s; }
  .shape-3 { width:140px; height:140px; background:var(--trux-accent);     bottom:10%; left:20%;    animation-delay:4s; }
  .shape-4 { width:90px;  height:90px;  background:var(--trux-cyan);       bottom:5%;  right:25%;   animation-delay:1s; }

  @keyframes floatShape {
    0%,100% { transform: translateY(0) rotate(0deg); }
    50%      { transform: translateY(-18px) rotate(8deg); }
  }

  /* grid dots overlay */
  .team-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.06) 1px, transparent 1px);
    background-size: 32px 32px;
  }

  .hero-content { position: relative; z-index: 2; }

  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: rgba(59,130,246,.2);
    border: 1px solid rgba(59,130,246,.4);
    color: #93c5fd;
    border-radius: 9999px;
    padding: .35rem 1.1rem;
    font-size: .8rem;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    margin-bottom: 1.2rem;
  }

  .hero-title {
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 800;
    color: #fff;
    line-height: 1.15;
    margin-bottom: 1rem;
  }

  .hero-title span {
    background: linear-gradient(90deg, #60a5fa, #38bdf8, #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .hero-subtitle {
    color: #94a3b8;
    font-size: 1.05rem;
    max-width: 520px;
    margin: 0 auto;
  }

  /* ── Divider wave ── */
  .wave-divider { display: block; line-height: 0; }
  .wave-divider svg { display: block; width: 100%; }

  /* ── Main section ── */
  .team-main {
    background: var(--bg-color);
    padding: 60px 0 80px;
  }

  /* Photo card */
  .photo-wrapper {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,.22);
    background: linear-gradient(160deg, #0f172a 0%, #1e3a8a 60%, #0c4a6e 100%);
  }

  .photo-wrapper img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    transition: transform .5s ease;
  }

  .photo-wrapper:hover img { transform: scale(1.02); }

  .photo-badge {
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(15,23,42,.75);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.12);
    color: #fff;
    padding: .4rem 1.4rem;
    border-radius: 9999px;
    font-size: .8rem;
    font-weight: 600;
    letter-spacing: .08em;
    white-space: nowrap;
  }

  /* Members card */
  .members-card {
    background: var(--bg-card);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,.08);
    border: 1px solid var(--border-color);
    overflow: hidden;
    height: 100%;
  }

  .members-card-header {
    background: linear-gradient(135deg, var(--trux-primary), var(--trux-primary-dark));
    padding: 1.5rem;
    text-align: center;
  }

  .members-card-header .icon-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #fff;
    margin-bottom: .8rem;
  }

  .members-card-header h4 {
    color: #fff;
    font-weight: 700;
    font-size: 1.1rem;
    margin: 0;
  }

  .members-card-header p {
    color: rgba(255,255,255,.7);
    font-size: .8rem;
    margin: .3rem 0 0;
  }

  .members-list { padding: 1rem 1.2rem; list-style: none; margin: 0; }

  .member-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: .9rem .8rem;
    border-radius: 12px;
    transition: background .2s, transform .2s;
    cursor: default;
  }

  .member-item:not(:last-child) {
    border-bottom: 1px solid var(--border-color);
  }

  .member-item:hover {
    background: rgba(59,130,246,.07);
    transform: translateX(4px);
  }

  .member-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--trux-primary), var(--trux-secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(59,130,246,.3);
  }

  .member-info { flex: 1; min-width: 0; }

  .member-lastname {
    font-size: .92rem;
    font-weight: 700;
    color: var(--text-color);
    line-height: 1.2;
  }

  .member-firstname {
    font-size: .78rem;
    color: var(--text-muted);
    margin-top: 1px;
  }

  .member-number {
    font-size: .72rem;
    font-weight: 700;
    color: var(--trux-primary);
    background: rgba(59,130,246,.1);
    border-radius: 9999px;
    padding: .15rem .55rem;
    flex-shrink: 0;
  }

  .card-footer-info {
    padding: 1rem 1.2rem;
    background: rgba(59,130,246,.04);
    border-top: 1px solid var(--border-color);
    text-align: center;
  }

  .card-footer-info span {
    font-size: .78rem;
    color: var(--text-muted);
  }

  /* ── Stats strip ── */
  .stats-strip {
    background: linear-gradient(135deg, var(--trux-primary) 0%, var(--trux-primary-dark) 100%);
    padding: 2.5rem 0;
  }

  .stat-item { text-align: center; color: #fff; }
  .stat-number { font-size: 2.2rem; font-weight: 800; line-height: 1; }
  .stat-label  { font-size: .82rem; color: rgba(255,255,255,.75); margin-top: .3rem; letter-spacing: .04em; }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════ --}}
<section class="team-hero">
  <div class="shape shape-1"></div>
  <div class="shape shape-2"></div>
  <div class="shape shape-3"></div>
  <div class="shape shape-4"></div>

  <div class="container hero-content text-center">
    <div class="hero-badge">
      <i class="fa-solid fa-users"></i>
      {{ __('general.team_badge') }}
    </div>

    <h1 class="hero-title">
      {{ __('general.team_hero_title') }} <span>{{ __('general.team_hero_highlight') }}</span>
    </h1>

    <p class="hero-subtitle mx-auto">
      {!! __('general.team_hero_desc') !!}
    </p>
  </div>
</section>

{{-- wave divider --}}
<div class="wave-divider" style="background:var(--bg-color);">
  <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
    <path d="M0,0 C360,60 1080,60 1440,0 L1440,0 L0,0 Z"
          fill="#0f172a" opacity="0.06"/>
    <path d="M0,20 C480,80 960,0 1440,30 L1440,60 L0,60 Z"
          fill="var(--bg-color)"/>
  </svg>
</div>

{{-- ══════════════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════════════ --}}
<section class="team-main">
  <div class="container">

    {{-- Section label --}}
    <div class="text-center mb-5">
      <p class="text-muted mb-1" style="font-size:.85rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600;">
        <i class="fa-solid fa-user-group me-1 text-primary"></i>{{ __('general.meet_team') }}
      </p>
      <h2 class="fw-bold" style="color:var(--title-color); font-size:1.9rem;">
        {{ __('general.team_behind') }}
      </h2>
      <div class="mx-auto mt-2" style="width:60px; height:4px; background:linear-gradient(90deg,var(--trux-primary),var(--trux-secondary)); border-radius:9999px;"></div>
    </div>

    <div class="row align-items-stretch g-4">

      {{-- ── Team Photo ── --}}
      <div class="col-lg-8">
        <div class="photo-wrapper">
          <img
            src="{{ asset('img/equipo-integrantes.png') }}"
            alt="Integrantes del equipo Trux-up"
            loading="lazy"
          >
          <div class="photo-badge">
            <i class="fa-solid fa-camera me-1"></i>
            {{ __('general.team_photo_badge') }}
          </div>
        </div>
      </div>

      {{-- ── Members Card ── --}}
      <div class="col-lg-4">
        <div class="members-card d-flex flex-column">

          <div class="members-card-header">
            <div class="icon-circle">
              <i class="fa-solid fa-id-card"></i>
            </div>
            <h4>{{ __('general.team_members_title') }}</h4>
            <p>{{ __('general.team_project') }}</p>
          </div>

          <ul class="members-list flex-grow-1">

            <li class="member-item">
              <div class="member-avatar">AS</div>
              <div class="member-info">
                <div class="member-lastname">Asencios Sanchez</div>
                <div class="member-firstname">Rodrigo Ricardo</div>
              </div>
              <span class="member-number">#1</span>
            </li>

            <li class="member-item">
              <div class="member-avatar" style="background:linear-gradient(135deg,#0ea5e9,#06b6d4);">HG</div>
              <div class="member-info">
                <div class="member-lastname">Haro Gomez</div>
                <div class="member-firstname">Christian Jhoel</div>
              </div>
              <span class="member-number">#2</span>
            </li>

            <li class="member-item">
              <div class="member-avatar" style="background:linear-gradient(135deg,#10b981,#059669);">SD</div>
              <div class="member-info">
                <div class="member-lastname">Salgado Duran</div>
                <div class="member-firstname">Gabriel Paul</div>
              </div>
              <span class="member-number">#3</span>
            </li>

            <li class="member-item">
              <div class="member-avatar" style="background:linear-gradient(135deg,#8b5cf6,#a855f7);">VM</div>
              <div class="member-info">
                <div class="member-lastname">Vidal Minchon</div>
                <div class="member-firstname">Juan Sebastian</div>
              </div>
              <span class="member-number">#4</span>
            </li>

            <li class="member-item">
              <div class="member-avatar" style="background:linear-gradient(135deg,#f43f5e,#e11d48);">VC</div>
              <div class="member-info">
                <div class="member-lastname">Villanueva Carranza</div>
                <div class="member-firstname">Emiliano Junior</div>
              </div>
              <span class="member-number">#5</span>
            </li>

          </ul>

          <div class="card-footer-info">
            <span>
              <i class="fa-solid fa-graduation-cap text-primary me-1"></i>
              {{ __('general.team_footer') }}
            </span>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

{{-- ══════════════════════════════════════════════
     STATS STRIP
══════════════════════════════════════════════ --}}
<div class="stats-strip">
  <div class="container">
    <div class="row justify-content-center g-4 text-center">
      <div class="col-6 col-md-3 stat-item">
        <div class="stat-number">5</div>
        <div class="stat-label">{{ __('general.stat_members') }}</div>
      </div>
      <div class="col-6 col-md-3 stat-item">
        <div class="stat-number">1</div>
        <div class="stat-label">{{ __('general.stat_project') }}</div>
      </div>
      <div class="col-6 col-md-3 stat-item">
        <div class="stat-number">100<small style="font-size:.9rem;">%</small></div>
        <div class="stat-label">{{ __('general.stat_commitment') }}</div>
      </div>
      <div class="col-6 col-md-3 stat-item">
        <div class="stat-number">2026</div>
        <div class="stat-label">{{ __('general.stat_promotion') }}</div>
      </div>
    </div>
  </div>
</div>

@endsection
