@extends('layouts.app')
@section('title','Inicio — Cervecerías Hot')

@section('content')

@php
  use App\Models\Product;
  // Trae 4 productos activos para la sección "Populares"
  $featured = Product::where('active', true)->orderBy('created_at','desc')->take(4)->get();
@endphp

  {{-- HERO --}}
  <section class="hero d-flex align-items-center text-white" style="
  min-height: 60vh;
  background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
              url('https://cdn.shopify.com/s/files/1/0271/8158/0388/files/127127860_2102710263199942_1973727141672413682_n_480x480.jpg?v=1628246815')
              center/cover no-repeat;
">
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-7">
          <div class="p-4 p-md-5 rounded overlay" style="background: rgba(0,0,0,.25); backdrop-filter: blur(1px);">
            <h1 class="display-5 fw-bold">Cerveza artesanal <span class="text-warning">bien hecha</span>.</h1>
            <p class="lead mb-4">Elegí estilos, tamaños y retiralo o pedilo a domicilio. Te ayudamos a calcular cuánto comprar para tu evento.</p>
            <div class="d-flex gap-2">
              <a href="{{ route('catalog') }}" class="btn btn-amber btn-lg"><i class="bi bi-bag me-1"></i> Ver catálogo</a>
              <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Nuestra historia</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- FEATURES --}}
  <section class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 card-hover">
            <div class="card-body">
              <div class="mb-2 fs-3">🧮</div>
              <h5 class="card-title">Calculador de cantidad</h5>
              <p class="card-text text-secondary">Para tu fiesta: ingresás personas y estilos, te sugerimos litros y variedad.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 card-hover">
            <div class="card-body">
              <div class="mb-2 fs-3">🚚</div>
              <h5 class="card-title">Retiro o Delivery</h5>
              <p class="card-text text-secondary">Elijís método en checkout, coordinamos horario y listo.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 card-hover">
            <div class="card-body">
              <div class="mb-2 fs-3">🧊</div>
              <h5 class="card-title">Siempre fresca</h5>
              <p class="card-text text-secondary">Lotes chicos, cadena de frío y estándar de calidad de casa.</p>
            </div>
          </div>
        </div>
      </div>

      {{-- Mini catálogo destacado (dinámico) --}}
      <div class="d-flex align-items-center justify-content-between mt-5 mb-3">
        <h3 class="mb-0">Populares</h3>
        <a href="{{ route('catalog') }}" class="link-dark">Ver todo</a>
      </div>

      <div class="row g-4">
        @forelse($featured as $beer)
          <div class="col-sm-6 col-lg-3">
            <div class="card card-hover h-100">
              <img
                src="{{ $beer->image_path ? asset('storage/'.$beer->image_path) : 'https://picsum.photos/seed/beer'.$beer->id.'/600/420' }}"
                class="card-img-top"
                alt="{{ $beer->name }}"
                style="height:230px;object-fit:cover;">
              <div class="card-body d-flex flex-column">
                <span class="badge badge-style mb-2">{{ $beer->style ?? 'Artesanal' }}</span>
                <h6 class="card-title mb-1">{{ $beer->name }}</h6>
                <p class="text-secondary small mb-3">{{ $beer->size_ml }} ml</p>
                <a href="{{ route('catalog') }}" class="btn btn-outline-dark mt-auto w-100">Comprar</a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-warning">No hay productos destacados por ahora. Cargalos desde el panel de administración.</div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- estilos rápidos para hover y badges --}}
  <style>
    .card-hover { transition: transform .2s ease, box-shadow .2s ease; }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 8px 16px rgba(0,0,0,.1); }
    .btn-amber { background:#ffbf00; color:#111; border: none; }
    .btn-amber:hover { filter: brightness(0.95); color:#111; }
    .badge-style { background:#ffe08a; color:#111; }
  </style>

@endsection
