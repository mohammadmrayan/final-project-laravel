<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyMeals - Order Your Favorite Food</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff; font-family: Arial, sans-serif; }
    .navbar { background-color: #ff6600; }
    .navbar-brand, .nav-link, .navbar-text { color: #fff !important; font-weight: bold; }
    .restaurant-card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s; }
    .restaurant-card:hover { transform: scale(1.03); }
    .restaurant-img { border-top-left-radius: 15px; border-top-right-radius: 15px; height: 200px; object-fit: cover; }
    footer { background: #ff6600; color: white; padding: 20px 0; margin-top: 40px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">🍽️ MyMeals</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="#" class="nav-link">About</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Contact</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center mb-4">Popular Restaurants</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card restaurant-card">
        <img src="images/pizza.jpg" class="restaurant-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Pizza Palace</h5>
          <p class="card-text text-muted">Best Italian pizzas with fresh ingredients.</p>
          <a href="#" class="btn btn-warning text-white">View Menu</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card restaurant-card">
        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092" class="restaurant-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Burger Town</h5>
          <p class="card-text text-muted">Juicy burgers and crispy fries.</p>
          <a href="#" class="btn btn-warning text-white">View Menu</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card restaurant-card">
        <img src="https://images.unsplash.com/photo-1553621042-f6e147245754" class="restaurant-img" alt="">
        <div class="card-body text-center">
          <h5 class="card-title">Sushi House</h5>
          <p class="card-text text-muted">Authentic Japanese sushi rolls.</p>
          <a href="#" class="btn btn-warning text-white">View Menu</a>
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
