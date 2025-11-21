@extends('layouts.app')
@section('title', 'Catálogo — Cervecerías Hot')

@section('content')
<div class="container py-4">

  {{-- Encabezado --}}
  <div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
    <h1 class="mb-2 fw-bold text-dark">🍺 Cervecerías Hot</h1>
  </div>

  {{-- Filtros / búsqueda --}}
  <form method="GET" action="{{ route('catalog') }}" class="row g-3 align-items-end mb-4 bg-light p-3 rounded-3 shadow-sm">
    <div class="col-sm-6 col-md-5">
      <label class="form-label small text-secondary">Buscar por nombre o estilo</label>
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Ej: IPA, Stout, Honey…">
    </div>
    <div class="col-sm-6 col-md-4">
      <label class="form-label small text-secondary">Estilo</label>
      <select name="style" class="form-select">
        <option value="">Todos los estilos</option>
        @foreach($styles as $style)
          <option value="{{ $style }}" @selected(request('style') === $style)>{{ $style }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-12 col-md-3 d-flex gap-2">
      <button class="btn btn-dark w-100" type="submit">
        <i class="bi bi-sliders me-1"></i> Filtrar
      </button>
      <a class="btn btn-outline-secondary w-100" href="{{ route('catalog') }}">Limpiar</a>
    </div>
  </form>

  {{-- Grid de productos --}}
  @if($products->count())
    <div class="row g-4">
      @foreach($products as $product)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm border-0 card-hover overflow-hidden">
            @php
                $path = $product->image_path;
                if ($path) {
                    $src = str_starts_with($path, 'http')
                        ? $path
                        : asset('storage/' . $path);
                } else {
                    $src = 'https://picsum.photos/seed/beer' . $product->id . '/600/420';
                }
            @endphp
            {{-- Imagen del producto --}}
            <div class="position-relative">
              <img src="{{ $src }}" alt="{{ $product->name }}" class="card-img-top" style="height:230px;object-fit:cover;">
              <span class="position-absolute top-0 end-0 badge bg-dark bg-opacity-75 m-2">{{ $product->style }}</span>
            </div>

            {{-- Contenido --}}
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-semibold mb-1 text-dark">{{ $product->name }}</h5>
              <p class="text-muted small mb-2">{{ $product->size_ml }} ml</p>

              <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="fw-bold fs-5 text-success">
                    ${{ number_format($product->price, 2, ',', '.') }}
                  </div>
                  <div class="small text-secondary">Stock: {{ $product->stock }}</div>
                </div>

                {{-- Formulario agregar al carrito --}}
                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2">
                  @csrf
                  <input type="number" name="qty" min="1" value="1" class="form-control form-control-sm" style="max-width:90px">
                  <button class="btn btn-warning w-100 fw-semibold" type="submit">
                    <i class="bi bi-bag-plus me-1"></i> Agregar
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
      {{ $products->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
    </div>
  @else
    <div class="alert alert-warning text-center py-3">
      <i class="bi bi-emoji-frown me-1"></i> No hay productos para los filtros seleccionados.
    </div>
  @endif
</div>

{{-- Estilos adicionales --}}
<style>
  .card-hover:hover {
    transform: translateY(-5px);
    transition: all 0.2s ease;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
  }
  .badge-style {
    background: #ffc107;
    color: #111;
  }
  @media (max-width: 576px) {
    .card-img-top { height: 200px !important; }
  }
</style>
@endsection
