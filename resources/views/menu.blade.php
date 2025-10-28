<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyMeals - Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff; font-family: Arial, sans-serif; }
    .navbar { background-color: #ff6600; }
    .navbar-brand, .nav-link { color: #fff !important; font-weight: bold; }
    .meal-card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s; }
    .meal-card:hover { transform: scale(1.03); }
    .meal-img { border-top-left-radius: 15px; border-top-right-radius: 15px; height: 180px; object-fit: cover; }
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
        <li class="nav-item"><a href="/cart" class="nav-link">Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center mb-4">Pizza Palace Menu</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card meal-card">
        <img src="https://images.unsplash.com/photo-1601924638867-3ec3a7609c9d" class="meal-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Margherita Pizza</h5>
          <p class="card-text text-muted">$8.99</p>
          <a href="/cart" class="btn btn-warning text-white">Add to Cart</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card meal-card">
        <img src="https://images.unsplash.com/photo-1571091718767-18b5b1457add" class="meal-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Pepperoni Pizza</h5>
          <p class="card-text text-muted">$10.50</p>
          <a href="/cart" class="btn btn-warning text-white">Add to Cart</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card meal-card">
        <img src="https://images.unsplash.com/photo-1627308595229-7830a5c91f9f" class="meal-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Four Cheese Pizza</h5>
          <p class="card-text text-muted">$11.25</p>
          <a href="/cart" class="btn btn-warning text-white">Add to Cart</a>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="text-center">
  <p>&copy; 2025 MyMeals. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
