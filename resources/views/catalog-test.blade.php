<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cervecerías Hot — Catálogo</title>
  <style>
    body{font-family:system-ui;max-width:900px;margin:20px auto}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #eee;text-align:left}
    .price{font-weight:700}
  </style>
</head>
<body>
  <h1>Catálogo</h1>
  <table>
    <thead>
      <tr>
        <th>Nombre</th><th>Estilo</th><th>Tamaño</th><th>Precio</th><th>Stock</th><th>Activo</th>
      </tr>
    </thead>
    <tbody>
      @foreach($products as $p)
        <tr>
          <td>{{ $p->name }}</td>
          <td>{{ $p->style ?? '—' }}</td>
          <td>{{ $p->size_ml }} ml</td>
          <td class="price">$ {{ number_format($p->price,2,',','.') }}</td>
          <td>{{ $p->stock }}</td>
          <td>{{ $p->active ? 'Sí' : 'No' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
