@extends('layouts.app')
@section('title','Preguntas frecuentes — Cervecerías Hot')

@section('content')
<div class="container">
  <h1 class="fw-bold mb-4">Preguntas frecuentes</h1>
  <div class="accordion" id="faqAcc">
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#f1">¿Hacen delivery?</button></h2>
      <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
        <div class="accordion-body">Sí, seleccionás “Delivery” en el checkout y coordinamos la entrega.</div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f2">¿Cómo calculo cuánto comprar?</button></h2>
      <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
        <div class="accordion-body">Regla simple: ~1 litro por persona para fiestas de 4–5 horas. Nuestro catálogo te muestra stock y tamaños.</div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f3">¿Puedo retirar?</button></h2>
      <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
        <div class="accordion-body">Sí, elegí “Retiro” y pasás por planta con tu número de pedido.</div>
      </div>
    </div>
  </div>
</div>
@endsection
