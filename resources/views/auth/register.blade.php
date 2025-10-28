@extends('layouts.app')

@section('content')
<div class="container" style="max-width:420px;">
  <h3 class="mb-3">Register</h3>
  <form method="POST" action="{{ url('/register') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    @if ($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <button class="btn btn-warning text-white w-100">Create Account</button>
  </form>
</div>
@endsection
