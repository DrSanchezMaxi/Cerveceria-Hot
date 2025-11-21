@extends('layouts.app')
@section('title','Quiénes somos — Cervecerías Hot')

@section('content')
<div class="container">
  <div class="row align-items-center g-4">
    <div class="col-lg-6">
      <img class="rounded-4 shadow-sm w-100" src="https://infonegocios.info/content/images/2023/12/13/426865/cerveza-pablo-mariana-leo.jpg" alt="Fábrica">
    </div>
    <div class="col-lg-6">
      <span class="badge bg-warning text-dark mb-2">Nuestra historia</span>
      <h1 class="fw-bold">Nacimos en un garage, hoy elaboramos con estándar profesional.</h1>
      <p class="text-secondary">Cervecerías Hot comenzó en 2018 con la idea de acercar cerveza artesanal de calidad a todos. Hacemos lotes chicos, cuidamos la cadena de frío y seleccionamos materia prima top. IPA, Stout, Honey y Lager son nuestra base; cada temporada sumamos ediciones limitadas.</p>
      <div class="d-flex gap-2">
        <a href="{{ route('catalog') }}" class="btn btn-amber"><i class="bi bi-bag me-1"></i> Comprar</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-dark">Contactanos</a>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-5">
    <div class="col-md-4">
      <div class="glass rounded-4 p-4 h-100">
        <h5>Valores</h5>
        <p class="text-secondary mb-0">Transparencia, frescura y comunidad. Creemos en el producto simple y bien hecho.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="glass rounded-4 p-4 h-100">
        <h5>Proceso</h5>
        <p class="text-secondary mb-0">Agua tratada, maltas importadas y lúpulos seleccionados. Controlamos cada etapa.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="glass rounded-4 p-4 h-100">
        <h5>Compromiso</h5>
        <p class="text-secondary mb-0">Pedidos a tiempo, frío garantizado y soporte para eventos grandes o chicos.</p>
      </div>
    </div>
  </div>
</div>
@endsection
