<?php
// products_db.php
// Shënim: kjo faqe lexon nga databaza `ecomerce` (MySQL) dhe tregon produktet me stokun e tyre.
// Konfiguroni kredencialet nëse ndryshojnë (host, user, pass).

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ecomerce';

// Admin key (change this to a secure secret)
$adminKey = 'owner-secret-123';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = "SELECT id, title, price, stock FROM products ORDER BY id";

// Require adminkey to view this page
if (!isset($_GET['adminkey']) || $_GET['adminkey'] !== $adminKey) {
  http_response_code(403);
  echo "<h3 style='color:crimson;padding:20px;'>403 Forbidden — admin access required.</h3>";
  echo "<p style='padding:0 20px;'>If you are the site owner, <a href='admin_login.html'>login here</a>.</p>";
  exit;
}
$res = $conn->query($sql);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products (DB)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{font-family:Arial, Helvetica, sans-serif;}
    .badge-stock-low{background:#ff6b6b}
    .stock-badge{font-size:0.9rem}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#0d6efd,#0b5ed7);">
  <div class="container">
    <a class="navbar-brand" href="Welcome page.html">MyStore</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="Welcome page.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="shop.html">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.html">Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-4">Products from DB</h3>

  <?php if (!$res || $res->num_rows === 0): ?>
    <div class="alert alert-info">No products found in the database.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php while($row = $res->fetch_assoc()):
        $id = (int)$row['id'];
        $title = htmlspecialchars($row['title']);
        $price = number_format((float)$row['price'], 2);
        $stock = (int)$row['stock'];
        // $image u hoq
        $stockText = $stock > 0 ? "$stock left" : 'Out of stock';
        $stockClass = 'bg-success';
        if ($stock === 0) $stockClass = 'bg-secondary';
        elseif ($stock <= 2) $stockClass = 'badge-stock-low';
      ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= $title ?></h5>
            <p class="fw-bold text-primary">$<?= $price ?></p>
            <div class="mb-3">
              <span class="badge stock-badge <?= $stockClass ?> text-white"><?= $stockText ?></span>
            </div>
            <div class="mt-auto">
              <?php if ($stock > 0): ?>
                <button class="btn btn-primary w-100" disabled>Add to Cart (demo)</button>
              <?php else: ?>
                <button class="btn btn-outline-secondary w-100" disabled>Out of stock</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>