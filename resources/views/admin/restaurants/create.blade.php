@extends('layouts.app')
@section('content')
<h1>Create Restaurant</h1>
<form method="POST" action="{{ route('admin.restaurants.store') }}" class="row g-3">
@csrf
<div class="col-md-6"><label class="form-label">Name</label>
<input name="name" class="form-control" required></div>
<div class="col-12"><label class="form-label">Description</label>
<textarea name="description" class="form-control"></textarea></div>
<div class="col-12"><label class="form-label">Image URL</label>
<input name="image_url" class="form-control" placeholder="https://..."></div>
<div class="col-12"><button class="btn btn-primary">Save</button></div>
</form>
@endsection
