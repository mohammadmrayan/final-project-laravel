@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Available Restaurants</h2>
  <div class="row g-3">
    @forelse($restaurants as $r)
      <div class="col-md-4">
        <div class="card h-100">
          <img src="{{ $r->image_url ?? 'https://picsum.photos/600/400?blur=1' }}" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title mb-2">{{ $r->name }}</h5>
            <p class="text-muted mb-3">{{ $r->description }}</p>
            <a href="{{ route('restaurants.show', $r) }}" class="btn btn-warning text-white">View Menu</a>
          </div>
        </div>
      </div>
    @empty
      <p>No restaurants yet.</p>
    @endforelse
  </div>
</div>
@endsection
