<?php
$products = [
    [
        "nama" => "GTA VI",
        "harga" => "Rp 1.500.000",
        "jenis" => "Action, Open World",
        "gambar" => "img/th.jpg"
    ],
    [
        "nama" => "FIFA 25",
        "harga" => "Rp 900.000",
        "jenis" => "Sports, Simulation",
        "gambar" => "img/unduhan2.jpg"
    ],
      [
        "nama" => "Red Dead Redemption 2",
        "harga" => "Rp 640.000",
        "jenis" => "Action, Adventure",
        "gambar" => "img/Red-Dead-Redemption-2-background.png"
    ],
    [
        "nama" => "Forspoken", 
        "harga" => "Rp 1.029.000", 
        "jenis" => "Action, RPG",
        "gambar" => "img/Forspoken_7_11zon_456a3a391a.jpg"
    ],
    [
        "nama" => "Call of Duty: Modern Warfare 3", 
        "harga" => "Rp 408.000", 
        "jenis" => "Shooter, Action",
        "gambar" => "img/Call_of_Duty_Modern_Warfare_3_3_11zon_cda3e597db.jpg"
    ],
    [
        "nama" => "A Plague Tale: Requiem", 
        "harga" => "Rp 459.000", 
        "jenis" => "Adventure, Horror",
        "gambar" => "img/A_Plague_Tale_Requiem_8_11zon_f23916ce7b.jpeg"
    ]

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aaihya Game Zone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
<a class="navbar-brand d-flex align-items-center" href="#">
  <img src="img/unduhan.jpg" alt="Logo" height="50" style="margin-right:10px;">
  <span class="fw-bold gaming-text">Aaihya Game Zone</span>
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
     <form class="d-flex ms-auto">
        <input id="searchInput" class="form-control me-2" type="search" placeholder="Search">
      </form>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center py-5 bg-light">
    <div class="container">
        <h2>Selamat Datang di Aaihya Game Zone</h2>
        <p>Tempat terbaik untuk membeli GAMES dengan harga terjangkau!</p>
        <p><b>Silahkan pilih game kesukaan anda !</b></p>
        <div class="my-3" id="categoryFilters">
            <button class="btn btn-outline-primary mx-1 active" data-category="all">Tampilkan Semua</button>
            <button class="btn btn-outline-primary mx-1" data-category="Action">Action</button>
            <button class="btn btn-outline-primary mx-1" data-category="Adventure">Adventure</button>
            <button class="btn btn-outline-primary mx-1" data-category="RPG">RPG</button>
            <button class="btn btn-outline-primary mx-1" data-category="Shooter">Shooter</button>
            <button class="btn btn-outline-primary mx-1" data-category="Sports">Sports</button>
            <button class="btn btn-outline-primary mx-1" data-category="Horror">Horror</button>
            <button class="btn btn-outline-primary mx-1" data-category="Open World">Open World</button>
        </div>
    </div>
</section>

<!-- Products Section -->
<div class="container py-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php foreach ($products as $index => $product): ?>
<div class="col">
    <div class="card h-100 shadow-sm">
        <img src="<?= $product['gambar'] ?>" class="card-img-top" alt="<?= $product['nama'] ?>" style="height:200px; object-fit:cover;">
        <div class="card-body d-flex flex-column">
    <h5 class="card-title mb-1"><?= $product['nama'] ?></h5>
    <p class="card-text text-muted mb-1"><?= $product['jenis'] ?></p>
   <p class="card-text text-primary fw-bold mb-2"><?= $product['harga'] ?></p>
    <button class="btn btn-success mt-auto add-to-cart" data-index="<?= $index ?>">Tambah ke Keranjang</button>
</div>
    </div>
</div>
<?php endforeach; ?>
    </div>
</div>

<!-- Cart Panel -->
<div class="container py-3 bg-light">
    <h4>Keranjang Belanja</h4>
    <ul id="cartList" class="list-group mb-2"></ul>
    <p>Total: <span id="cartTotal">Rp 0</span></p>
</div>

<!-- Footer -->
<footer class="bg-primary text-white py-3">
    <div class="container  text-center">
        <div>
            <small>&copy; 2025 Muhammad Ihya Abdillah | UTS Promnet</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>