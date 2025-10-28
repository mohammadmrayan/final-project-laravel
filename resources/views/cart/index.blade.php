@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Your Cart</h2>

  @php($cart = $cart ?? session('cart', []))
  @if(empty($cart))
    <div class="alert alert-info">Your cart is empty.</div>
    <a href="{{ route('home') }}" class="btn btn-warning text-white">Browse Restaurants</a>
  @else
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-warning">
          <tr>
            <th>Meal</th><th>Price</th><th>Qty</th><th>Total</th><th></th>
          </tr>
        </thead>
        <tbody>
        @foreach($cart as $item)
          <tr>
            <td class="d-flex align-items-center gap-2">
              <img src="{{ $item['image_url'] ?? 'https://picsum.photos/100/80?blur=2' }}" style="width:80px;height:60px;object-fit:cover;border-radius:8px">
              {{ $item['name'] }}
            </td>
            <td>${{ number_format($item['price'],2) }}</td>
            <td>{{ $item['qty'] }}</td>
            <td>${{ number_format($item['price'] * $item['qty'],2) }}</td>
            <td>
              <form method="POST" action="{{ route('cart.remove') }}" class="d-inline">
                @csrf
                <input type="hidden" name="meal_id" value="{{ $item['id'] }}">
                <button class="btn btn-sm btn-outline-danger">Remove</button>
              </form>
            </td>
          </tr>
        @endforeach
          <tr>
            <th colspan="3" class="text-end">Total</th>
            <th>${{ number_format($total ?? collect($cart)->sum(fn($i)=>$i['price']*$i['qty']),2) }}</th>
            <th></th>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="d-flex gap-2">
      <form method="POST" action="{{ route('cart.clear') }}">@csrf
        <button class="btn btn-outline-secondary">Clear Cart</button>
      </form>
      <button class="btn btn-success">Checkout</button>
    </div>
  @endif
</div>
@endsection
