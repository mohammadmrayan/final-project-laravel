@extends('layouts.app')
@section('content')
<h1>My Orders</h1>
<table class="table">
  <thead><tr><th>#</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
  <tbody>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->id }}</td>
        <td>${{ number_format($o->total,2) }}</td>
        <td><span class="badge bg-info">{{ $o->status }}</span></td>
        <td>{{ $o->created_at->format('Y-m-d H:i') }}</td>
        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show',$o) }}">Details</a></td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $orders->links() }}
@endsection
