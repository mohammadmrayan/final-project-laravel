<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyMeals - Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff; font-family: Arial, sans-serif; }
    .navbar { background-color: #ff6600; }
    .navbar-brand, .nav-link { color: #fff !important; font-weight: bold; }
    footer { background: #ff6600; color: white; padding: 20px 0; margin-top: 40px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/">🍽️ MyMeals</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="/menu" class="nav-link">Menu</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center mb-4">Your Cart</h2>
  <table class="table table-bordered text-center">
    <thead class="table-warning">
      <tr>
        <th>Meal</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Margherita Pizza</td>
        <td>$8.99</td>
        <td>1</td>
        <td>$8.99</td>
      </tr>
      <tr>
        <td>Pepperoni Pizza</td>
        <td>$10.50</td>
        <td>2</td>
        <td>$21.00</td>
      </tr>
      <tr>
        <th colspan="3" class="text-end">Total:</th>
        <th>$29.99</th>
      </tr>
    </tbody>
  </table>

  <div class="text-center">
    <button class="btn btn-success px-5 py-2">Checkout</button>
  </div>
</div>

<footer class="text-center">
  <p>&copy; 2025 MyMeals. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
