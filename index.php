<?php
include 'conn.php';
$select = "SELECT * FROM `products`";
$result = mysqli_query($conn, $select);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'boot.php'; ?>
    <title>Tech Hike</title>
    <link rel="shortcut icon" href="./download.png" type="image/png">
    <style>
        nav {
            min-height: 6.5vh;
            height: fit-content;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 2 !important;
            top: 8px;
            /* Higher than .hero */
        }

        .navdiv {
            min-height: 100%;
            background-color: rgba(255, 255, 255, 0.26);
            backdrop-filter: blur(10px);
            width: 97%;
        }

        .header {
            position: relative;
        }

        .hero {
            position: relative;
            z-index: 1;
            /* Lower than nav */
        }

        .navItem a {
            text-decoration: none;
        }

        .navItem a:hover {
            color: white !important;
            text-decoration: underline !important;
            text-decoration-thickness: 2px !important;
            text-underline-offset: 4px;
        }

        .sidenav {
            height: 100vh !important;
            z-index: 5;
            /* Add for sliding transition */
            transition: left 1s;
            left: -100vw;
            display: block;
        }

        .logo_dark {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        /* Center sidenav list items */
        .sidenav ul {
            text-align: center;
        }

        .bi-plus {
            transform: rotate(45deg);
            /* left: 20px; */
            cursor: pointer;
        }
    </style>
</head>

<body style="overflow-x:hidden;">
    <div class="header">
        <nav class="">
            <div class="navdiv mx-auto rounded-3 d-flex align-items-center justify-content-lg-center gap-md-5 justify-content-between">
                <i class="bi bi-list fs-2 d-md-none d-block text-white"></i>
                <img src="./logo_long.avif" class="h-75" alt="">
                <div class="nav-left h-100">
                    <ul class="list-unstyled h-100 d-md-flex flex-wrap d-none gap-3 align-items-center">
                        <!-- <li class="h-100">
                            <img src="./logo_long.avif" class="h-75" alt="">
                        </li> -->
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">Home</a></li>
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">EarBuds</a></li>
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">SmartWatches</a>
                        </li>
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">Projectors</a>
                        </li>
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">Accessories</a>
                        </li>
                        <li class="navItem"><a class="text-white-50 fw-normal" href="./index.php">Support</a></li>
                    </ul>
                </div>
                <div class="nav-right h-100">
                    <ul class="list-unstyled h-100 d-flex gap-3 align-items-center">
                        <li class="text-white"><i class="bi bi-search fs-4"></i></li>
                        <li class="text-white"><i class="bi bi-person fs-4"></i></li>
                        <li class="text-white"><i class="bi bi-bag fs-4"></i></li>
                    </ul>
                </div>
            </div>
            <span class="sidenav p-3 bg-white position-absolute z-3 top-0 left-0">
                <ul class="list-unstyled position-relative">
                    <li class="d-flex gap-3 align-items-center">

                        <i class="bi bi-plus fw-bold fs-3"></i>
                        <img src="./logo_dark.svg" alt="" class="logo_dark">
                    </li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">Home</li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">EarBuds</li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">SmartWatches</li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">Projectors</li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">Accessories</li>
                    <li class="my-1  p-2 fs-5 fw-medium font-monospace">Support</li>
                </ul>
            </span>
        </nav>
        <div class="hero">

            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="./hero/gen_3_pcok_11zon.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="./hero/gen_3ookppc_11zon.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="./hero/sonic_pcok_11zon.webp" class="d-block w-100" alt="...">
                    </div>
                </div>
            </div>
        </div>
    </div>


    <main>
        <section class="new-arrivals">
            <h2 class="text-3xl font-bold font-serif text-center">NEW <span class="text-[#334E79]" style="color: #334E79;">ARRIVALS</span></h2>
            <div class="row">
                <div class="col-4">
                    <img src="./NewArrivals\gen3blackout_8_11zon.webp" width="100%" alt="">
                </div>
                <div class="col-4">
                    <img src="./NewArrivals\spectra_1.webp" alt="" width="100%">
                </div>
                <div class="col-4">
                    <img src="./NewArrivals\gen3blackout_8_11zon.webp" alt="" width="100%">
                </div>
            </div>
        </section>
        <section class="container best-seller">
            <h2 class="text-3xl font-bold font-serif text-center text-uppercase">Best <span class="text-[#334E79] text-uppercase" style="color: #334E79;">Sellers</span></h2>
            <div class="container my-4 row">
                <?php
                foreach ($result as $row) {
                ?>
                    <div class="col-3">
                        <div class="card border border-dark shadow-lg p-3" style="background-color: #dfdbdbe7;">

                            <img src="./product_imgs/<?php echo $row['image'] ?>" alt="">
                            <div class="">
                                <h3 class="fw-semibold fs-6 m-0">
                                    <?php echo $row['name']; ?>
                                </h3>
                                <p class="text-secondary m-0" style="font-size: 0.68rem;">
                                    <?php echo $row['catch_phrase']; ?>
                                </p>
                                <p class="text-secondary m-0" style="font-size: 0.68rem;">⭐⭐⭐⭐⭐ 4.8</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold p-0 m-0" style="font-size: 1rem;">
                                        <?php echo 'Rs. ' . $row['dprice']; ?>
                                    </h6>
                                    <a href="/prodPG.php?product=<?php echo urlencode(json_encode($row)); ?>"
                                        class="btn rounded-3 p-1 fw-bold text-white"
                                        style="background-color:#14347C; font-size: 0.8rem;">
                                        Buy Now
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>

                <?php } ?>
            </div>

        </section>
    </main>


    <?php include 'footer.php'; ?>







    <script>
        let sidenav = document.querySelector('.sidenav')
        let sidenav_call = document.querySelector('.bi-list')
        sidenav_call.addEventListener("click", () => {
            sidenav.style.left = "0";
        })
        let sidenav_close = document.querySelector('.bi-plus')
        sidenav_close.addEventListener("click", () => {
            sidenav.style.left = "-100vw";
        })
    </script>
</body>

</html>