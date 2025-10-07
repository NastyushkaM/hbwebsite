<?php 
    require_once('inc/links.php'); 
    require_once('inc/header.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>О нас</title> -->
    <link rel="stylesheet" href="https:///swiper@7/swiper-bundle.min.css">
   
     <title><?php echo $settings_r['site_title'] ?> – About us</title>

    <style>
        .box{
            border-top-color: var(--teal) !important;
            /* transform: scale(1.03);
            transition: all 0.3s; */
        }
        .feature-card {
            position: relative;
            height: 350px;
            background-size: cover;
            background-position: center;
            border-radius: 5px;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }
        .feature-title {
            width: 100%;
            padding: 10px;
            color: #fff;
            font-size: 1.0rem;
            font-weight: bold;
            background: rgba(0, 0, 0, 0.4); /* тёмная подложка */
            text-align: left;
        }
        .info-item {
            position: relative;
            padding: 20px 0;
        }
        .info-item::after {
            content: "";
            position: absolute;
            bottom: 0;
            height: 1px;
            background-color: #d4af37; /* Золотисто-жёлтый */
            width: 95%; /* половина с небольшим отступом */
        }
        .info-item.left::after {
            left: 0;
        }
        .info-item.right::after {
            right: 0;
        }
        .feature-card2 {
            height: 300px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            position: relative;
            padding: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            overflow: hidden;
        }
        .conference-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            z-index: 0;
        }
        .feature-title2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        .feature-details {
            position: relative;
            z-index: 1;
        }
        .feature-item {
            margin-bottom: 5px;
            font-size: 1rem;
        }
        .hotel-image-wrapper {
        position: relative;
        border-radius: 0px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        transition: all 0.4s ease;
        }
        .hotel-image {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        .hotel-image-wrapper:hover {
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }
        .hotel-image-wrapper:hover .hotel-image {
            transform: scale(1.03);
        }
    </style>
</head>
<!-- Чтоб работала кнопка "гамбургер" на страничке О нас -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<body class="bg-light">
   

    <div class="my-5 px-4">
        <h2 class="mt-5 pt-4 mb-4 text-center fw-bold" style="margin-top: 40px";>О нас</h2>
        <div class="h-line bg-dark"></div>
        <!-- <p class="text-center mt-3">
            Hello
        </p> -->
    <div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
                <h3 class="mb-3"><?php echo $settings_r['site_title'] ?></h3>
                <p>
                    <?php echo $settings_r['site_about'] ?>
                </p>
            </div>
            <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
                <div class="hotel-image-wrapper">
                    <img src="images\about\our_hotel.png" class="hotel-image" alt="Our Hotel">
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6 info-item left d-flex align-items-center ps-5">
                <img src="images/about/location.svg" width="32" class="me-3">
                <span class="fs-5 fw-medium">УДОБНАЯ ЛОКАЦИЯ</span>
            </div>
            <div class="col-md-6 info-item right d-flex align-items-center ps-5">
                <img src="images/about/car.svg" width="32" class="me-3">
                <span class="fs-5 fw-medium">БЕСПЛАТНАЯ ПАРКОВКА</span>
            </div>
            <div class="col-md-6 info-item left d-flex align-items-center ps-5">
                <img src="images/about/panorama.png" width="32" class="me-3">
                <span class="fs-5 fw-medium">ВИД НА МОСКВА СИТИ</span>
            </div>
            <div class="col-md-6 info-item right d-flex align-items-center ps-5">
                <img src="images/about/spa.png" width="32" class="me-3">
                <span class="fs-5 fw-medium">SPA-КОМПЛЕКС В ОТЕЛЕ</span>
            </div>
        </div>
    </div>

    <h3 class="mb-3 mt-5 pt-4 text-center">Чем заняться</h3>

    <div class="container mt-5">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background-image: url('images/about/restaurant.png');">
                    <div class="feature-title">Рестораны и бары</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background-image: url('images/about/spa_c.jpg');">
                    <div class="feature-title">SPA-комплекс</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background-image: url('images/about/swimming_pool.png');">
                    <div class="feature-title">Бассейны</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background-image: url('images/about/ban.jpg');">
                    <div class="feature-title">Банный комплекс</div>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mb-3 mt-5 pt-4 text-center">Возможности для бизнеса</h3>

    <div class="container mt-5">
        <div class="row g-3">
            <div class="col-md-6 col-lg-6">
                <div class="feature-card2 conference-card" style="background-image: url('images/about/conf1.png');">
                    <div class="feature-title2">КОНФЕРЕНЦ-ЗАЛ – ART 1</div>
                    <div class="feature-details">
                        <div class="feature-item">Площадь – 97 м²</div>
                        <div class="feature-item">Высота – 4,9 м</div>
                        <div class="feature-item">Вместимость – до 70 чел.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 ">
                <div class="feature-card2 conference-card" style="background-image: url('images/about/conf2.png');">
                    <div class="feature-title2">КОНФЕРЕНЦ-ЗАЛ – ART 2</div>
                    <div class="feature-details">
                        <div class="feature-item">Площадь – 120 м²</div>
                        <div class="feature-item">Высота – 4,9 м</div>
                        <div class="feature-item">Вместимость – до 90 чел.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br><br><br>

    <?php require('inc/footer.php'); ?>
</body>
</html>