@extends('layouts.app')
@section('content')
<h1>Edit Restaurant</h1>
<form method="POST" action="{{ route('admin.restaurants.update',$restaurant) }}" class="row g-3">
@csrf @method('PUT')
<div class="col-md-6"><label class="form-label">Name</label>
<input name="name" class="form-control" value="{{ $restaurant->name }}" required></div>
<div class="col-12"><label class="form-label">Description</label>
<textarea name="description" class="form-control">{{ $restaurant->description }}</textarea></div>
<div class="col-12"><label class="form-label">Image URL</label>
<input name="image_url" class="form-control" value="{{ $restaurant->image_url }}"></div>
<div class="col-12"><button class="btn btn-primary">Update</button></div>
</form>
@endsection
