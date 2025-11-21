@extends('layouts.app')
@section('title', 'Pedido confirmado — Cervecerías Hot')

@section('content')
<div class="container py-4" style="max-width: 900px;">

  {{-- Mensaje de confirmación --}}
  <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm">
    <i class="bi bi-check-circle-fill fs-4"></i>
    <div class="fw-semibold mb-0 fs-5">¡Pedido confirmado!</div>
  </div>

  {{-- Encabezado --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
    <div class="small text-secondary">
      N.º de pedido: <strong>#{{ $order->id }}</strong> —
      {{ $order->created_at->format('d/m/Y H:i') }}
    </div>
    <a class="btn btn-warning btn-sm fw-semibold" href="{{ route('catalog') }}">
      <i class="bi bi-house-door me-1"></i> Volver al inicio
    </a>
  </div>

  {{-- Datos del cliente --}}
  <h2 class="h5 mb-2 fw-bold text-dark">Datos del cliente</h2>
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body bg-light">
      <div class="fw-semibold fs-6">{{ $order->customer_name }}</div>
      <div class="small text-muted mb-1">📞 {{ $order->phone }}</div>
      <div class="small mb-1">
        🚚 Método: 
        <span class="fw-semibold">
          {{ $order->delivery_method === 'pickup' ? 'Retiro en local' : 'Delivery a domicilio' }}
        </span>
      </div>
      @if($order->address)
        <div class="small text-muted">📍 {{ $order->address }}</div>
      @endif
    </div>
  </div>

  {{-- Resumen de compra --}}
  <h3 class="h5 fw-bold mb-2 text-dark">Resumen del pedido</h3>
  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-warning text-dark">
          <tr>
            <th>Producto</th>
            <th class="text-end">Cant.</th>
            <th class="text-end">Precio</th>
            <th class="text-end">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $it)
            <tr>
              <td>
                <div class="fw-semibold">{{ $it->product->name ?? 'Producto #'.$it->product_id }}</div>
                <div class="text-secondary small">
                  {{ $it->product->style ?? '' }} — {{ $it->product->size_ml ?? '' }} ml
                </div>
              </td>
              <td class="text-end">{{ $it->qty }}</td>
              <td class="text-end">${{ number_format($it->unit_price, 2, ',', '.') }}</td>
              <td class="text-end">${{ number_format($it->subtotal, 2, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="table-light">
          <tr>
            <td colspan="3" class="text-end fw-semibold">Total</td>
            <td class="text-end fw-bold text-success fs-5">
              ${{ number_format($order->total, 2, ',', '.') }}
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  {{-- Botón de volver --}}
  <div class="mt-4 text-end">
    <a class="btn btn-dark fw-semibold px-4" href="{{ route('catalog') }}">
      <i class="bi bi-arrow-left-circle me-1"></i> Volver al catálogo
    </a>
  </div>

</div>

{{-- Estilos rápidos --}}
<style>
  .alert-success {
    background: #e6ffed;
    border-left: 5px solid #198754;
  }
  table td, table th {
    vertical-align: middle !important;
  }
</style>
@endsection