@extends('layouts.app')
@section('content')
<h1>Create Meal</h1>
<form method="POST" action="{{ route('admin.meals.store') }}" class="row g-3">
@csrf
<div class="col-md-6">
  <label class="form-label">Restaurant</label>
  <select name="restaurant_id" class="form-select" required>
    @foreach($restaurants as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
  </select>
</div>
<div class="col-md-6"><label class="form-label">Name</label>
<input name="name" class="form-control" required></div>
<div class="col-12"><label class="form-label">Description</label>
<textarea name="description" class="form-control"></textarea></div>
<div class="col-md-4"><label class="form-label">Price</label>
<input name="price" type="number" step="0.01" class="form-control" required></div>
<div class="col-12"><label class="form-label">Image URL</label>
<input name="image_url" class="form-control"></div>
<div class="col-12"><button class="btn btn-primary">Save</button></div>
</form>
@endsection
