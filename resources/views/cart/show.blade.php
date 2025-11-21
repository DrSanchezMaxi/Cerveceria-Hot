@extends('layouts.app')
@section('title','Carrito — Cervecerías Hot')

@section('content')
<div class="container">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="mb-0">Carrito</h1>
    <a class="btn btn-outline-dark" href="{{ route('home') }}">← Seguir comprando</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if(empty($cart))
    <div class="alert alert-secondary">Tu carrito está vacío.</div>
  @else
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Producto</th>
                <th>Tamaño</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Cantidad</th>
                <th class="text-end">Subtotal</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @foreach($cart as $pid => $i)
                <tr>
                  <td class="fw-medium">{{ $i['name'] }}</td>
                  <td>{{ $i['size_ml'] }} ml</td>
                  <td class="text-end">$ {{ number_format($i['price'],2,',','.') }}</td>
                  <td class="text-end">
                    <form method="POST" action="{{ route('cart.update', $pid) }}" class="d-inline-flex gap-2 justify-content-end">
                      @csrf
                      <input type="number" min="0" name="qty" value="{{ $i['qty'] }}" class="form-control" style="width: 100px;">
                      <button class="btn btn-outline-secondary btn-sm" type="submit">Actualizar</button>
                    </form>
                  </td>
                  <td class="text-end">$ {{ number_format($i['price']*$i['qty'],2,',','.') }}</td>
                  <td class="text-end">
                    <form method="POST" action="{{ route('cart.remove', $pid) }}" class="d-inline">
                      @csrf
                      <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
            <tfoot class="table-light">
              <tr>
                <td colspan="4" class="text-end fw-semibold">Total</td>
                <td class="text-end fw-bold">$ {{ number_format($total,2,',','.') }}</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-between mt-3 flex-wrap gap-2">
      <form method="POST" action="{{ route('cart.clear') }}">
        @csrf
        <button class="btn btn-outline-secondary" type="submit">Vaciar carrito</button>
      </form>
    </div>

    {{-- Checkout --}}
    <div class="card shadow-sm mt-4">
      <div class="card-body">
        <h2 class="h4 mb-3">Checkout</h2>

        {{-- Errores de validación --}}
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('checkout') }}" class="row g-3">
          @csrf
          <div class="col-md-6">
            <label class="form-label">Nombre y apellido</label>
            <input
              type="text"
              class="form-control"
              name="customer_name"
              value="{{ old('customer_name') }}"
              autocomplete="name"
              required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input
              type="text"
              class="form-control"
              name="phone"
              value="{{ old('phone') }}"
              autocomplete="tel"
              required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Método de entrega</label>
            <select name="delivery_method" class="form-select" required>
              <option value="pickup" {{ old('delivery_method')==='pickup' ? 'selected' : '' }}>Retiro en local</option>
              <option value="delivery" {{ old('delivery_method')==='delivery' ? 'selected' : '' }}>Delivery</option>
            </select>
          </div>
          <div class="col-md-8">
            <label class="form-label">Dirección (si Delivery)</label>
            <input
              type="text"
              class="form-control"
              name="address"
              value="{{ old('address') }}"
              autocomplete="street-address">
          </div>
          <div class="col-12">
            <button class="btn btn-dark btn-lg" type="submit">
              <i class="bi bi-check2-circle me-1"></i> Confirmar pedido
            </button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
@endsection
