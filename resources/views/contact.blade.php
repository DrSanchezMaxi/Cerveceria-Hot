@extends('layouts.app')
@section('title','Contacto — Cervecerías Hot')

@section('content')
<div class="container py-4">
  <div class="row g-4">
    {{-- Información de contacto --}}
    <div class="col-lg-6">
      <h1 class="fw-bold">¡Hablemos!</h1>
      <p class="text-secondary">Consultas por eventos, bares y pedidos especiales.</p>
      <ul class="list-unstyled fs-5 mb-4">
        <li>📞 299-9452</li>
        <li>✉️ hola@cerveceriashot.com</li>
        <li>📍 Ayuntunhue 3098</li>
      </ul>
      <img class="rounded-4 shadow-sm w-100" 
           src="https://images.unsplash.com/photo-1599351430140-89f42e3b422a?q=80&w=1600&auto=format&fit=crop" 
           alt="Taproom">
    </div>

    {{-- Formulario --}}
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">Envíanos un mensaje</h5>

          {{-- Mensaje de éxito --}}
          @if(session('ok'))
            <div class="alert alert-success">{{ session('ok') }}</div>
          @endif

          {{-- Errores --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- Formulario funcional --}}
          <form method="POST" action="{{ route('contact.send') }}" autocomplete="on">
            @csrf
            <div class="mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mensaje</label>
              <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-dark w-100 fw-semibold" type="submit">
              <i class="bi bi-send me-1"></i> Enviar mensaje
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection