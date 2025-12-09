<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Casa Cabral</title>
</head>

<style>
   .container-fluid {
       display: flex;
       align-items: center;
   }

   /* ⭐ FIXED NAVBAR */
   nav.navbar {
       position: fixed;
       top: 0;
       width: 100%;
       z-index: 999;
   }

   /* ⭐ Add top padding equal to navbar height so content won't be hidden */
   body {
       padding-top: 110px; /* adjust if your navbar becomes taller */
       margin: 0;
   }

   /* ⭐ FULL-SCREEN CAROUSEL (minus navbar) */
   #carouselExampleSlidesOnly,
   .carousel-inner,
   .carousel-item,
   .carousel-item img {
       height: calc(100vh - 110px); /* full screen minus navbar height */
   }

   .carousel-item img {
       width: 100%;
       object-fit: cover;
   }
</style>

<body>

<!-- FIXED NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="logo.jpg" alt="Logo" width="100" height="100">
            <h5 class="ms-2">Casa Cabral</h5>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="signup.php">Sign-Up</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- FULL-SCREEN CAROUSEL -->
<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="1.jpg" class="d-block w-100" alt="">
    </div>
    <div class="carousel-item">
      <img src="2.jpg" class="d-block w-100" alt="">
    </div>
    <div class="carousel-item">
      <img src="3.jpg" class="d-block w-100" alt="">
    </div>
  </div>
</div>

</body>
</html>
