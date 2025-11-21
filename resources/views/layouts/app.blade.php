<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Cervecerías Hot')</title>

  {{-- Bootstrap 5 (rápido y responsive) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- Iconos --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  {{-- Estilos propios --}}
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="bg-light">

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
        <span class="fs-4">🍺</span>
        <strong>Cervecerías Hot</strong>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact')?'active':'' }}" href="{{ route('contact') }}">Contacto</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('home')?'active':'' }}" href="{{ route('home') }}">Inicio</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalog')?'active':'' }}" href="{{ route('catalog') }}">Catálogo</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('about')?'active':'' }}" href="{{ route('about') }}">Quiénes somos</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('faq')?'active':'' }}" href="{{ route('faq') }}">FAQ</a></li>
            <li class="nav-item ms-lg-3">
                @php
                    $cartCount = collect(session('cart', []))->sum('qty');
                    @endphp

                    <a class="btn btn-warning fw-semibold position-relative" href="{{ route('cart.show') }}">
                        <i class="bi bi-cart3 me-1"></i> Ver carrito
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                                </span>
                            @endif
                    </a>

          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- Contenido --}}
  <main class="py-4">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="bg-dark text-light py-5 mt-auto">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6">
          <h5 class="mb-3">Cervecerías Hot</h5>
          <p class="text-secondary mb-2">
            Artesanales, frescas y bien frías. Compra online y retirás o pedís delivery.
          </p>
          <div class="d-flex gap-3 fs-5">
            <a class="text-secondary text-decoration-none" href="#"><i class="bi bi-instagram"></i></a>
            <a class="text-secondary text-decoration-none" href="#"><i class="bi bi-facebook"></i></a>
            <a class="text-secondary text-decoration-none" href="#"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>
        <div class="col-md-3">
          <h6 class="text-uppercase text-secondary">Sitio</h6>
          <ul class="list-unstyled small">
            <li><a class="link-light text-decoration-none" href="{{ route('home') }}">Inicio</a></li>
            <li><a class="link-light text-decoration-none" href="{{ route('catalog') }}">Catálogo</a></li>
            <li><a class="link-light text-decoration-none" href="{{ route('about') }}">Quiénes somos</a></li>
            <li><a class="link-light text-decoration-none" href="{{ route('faq') }}">Preguntas frecuentes</a></li>
            <li><a class="link-light text-decoration-none" href="{{ route('contact') }}">Contacto</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6 class="text-uppercase text-secondary">Contacto</h6>
          <ul class="list-unstyled small">
            <li>📍 Ayuntunhue 3098</li>
            <li>📞 299-9452</li>
            <li>✉️ hola@cerveceriashot.com</li>
          </ul>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <p class="small text-center text-secondary mb-0">© {{ date('Y') }} Cervecerías Hot — Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
