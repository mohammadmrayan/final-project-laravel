@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="mb-4">{{ $restaurant->name }} Menu</h2>
  <div class="row g-3">
    @forelse($meals as $meal)
      <div class="col-md-4">
        <div class="card h-100">
          <img src="{{ $meal->image_url ?? 'https://picsum.photos/600/400?random='.$meal->id }}" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">{{ $meal->name }}</h5>
            <p class="text-muted">{{ $meal->description }}</p>
            <p class="fw-bold mb-3">${{ number_format($meal->price, 2) }}</p>
            <form method="POST" action="{{ route('cart.add') }}">
              @csrf
              <input type="hidden" name="meal_id" value="{{ $meal->id }}">
              <button class="btn btn-warning text-white">Add to Cart</button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <p>No meals found.</p>
    @endforelse
  </div>
</div>
@endsection
