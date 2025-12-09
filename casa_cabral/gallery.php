<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Resort Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
            color: #fff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .content {
            margin-left: 200px;
            padding: 40px;
        }

        .gallery-title {
            font-size: 36px;
            margin-bottom: 30px;
            color: #333;
        }

        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
            filter: brightness(70%);
        }

        .gallery-caption {
            position: absolute;
            bottom: 10px;
            left: 10px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <img src="logo.jpg" alt="Logo" width="80" height="80" class="d-inline-block">
            <h5 class="ms-2 mt-2">Casa Cabral</h5>
        </a>
    </div>
</nav>
<div class="content">
    <h1 class="gallery-title">Beautiful Resort Sceneries</h1>

   <div class="gallery-container">
    <div class="gallery-item">
        <img src="hall.jpg" alt="Hall" />
        <div class="gallery-caption">Function Hall</div>
    </div>

    <div class="gallery-item">
        <img src="pool.jpg" alt="Pool" />
        <div class="gallery-caption">Infinity Pool</div>
    </div>

    <div class="gallery-item">
        <img src="4.jpg" alt="Cottages" />
        <div class="gallery-caption">Cottages</div>
    </div>

    <div class="gallery-item">
        <img src="living.jpg" alt="living" />
        <div class="gallery-caption">Living Room</div>
    </div>

    <div class="gallery-item">
        <img src="bedroom.jpg" alt="Bedroom" />
        <div class="gallery-caption">Bedroom</div>
    </div>

    
    <div class="gallery-item">
        <img src="dining.jpg" alt="dining" />
        <div class="gallery-caption">Dining Area</div>
    </div>
    
</div>


</body>
</html>
