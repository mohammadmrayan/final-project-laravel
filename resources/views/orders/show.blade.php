@extends('layouts.app')
@section('content')
<h1>Order #{{ $order->id }}</h1>
<table class="table">
  <thead><tr><th>Meal</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
  <tbody>
    @foreach($order->items as $it)
    <tr>
      <td>{{ $it->meal->name ?? 'Meal #'.$it->meal_id }}</td>
      <td>{{ $it->quantity }}</td>
      <td>${{ number_format($it->price,2) }}</td>
      <td>${{ number_format($it->price*$it->quantity,2) }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
<h5>Total: ${{ number_format($order->total,2) }}</h5>
@endsection
