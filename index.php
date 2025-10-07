<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings_r['site_title'] ?> - HOME</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <?php require('inc/links.php'); ?>
    <style>
        @media screen and (max-width: 575px) {
            .availabilty-form{
            margin-top: 55px;
            padding: 0 35px;
        }
        }

        .availabilty-form{
            margin-top: -10px;
            z-index: 2;
            position: relative;
        }

        .features {
            margin-top: 20px;
        }
    </style>
<body class='bg-light'>

    <?php require('inc\header.php'); ?>

    <!-- Перелистывание фотографий на Главной -->
    <div class="swiper swiper-container px-lg-4 mt-4">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="images/carousel/1.png" class='w-100'>
            </div>
            <div class="swiper-slide">
                <img src="images/carousel/2.png" class='w-100'>
            </div>
            <div class="swiper-slide">
                <img src="images/carousel/3.png" class='w-100'>
            </div>
            <div class="swiper-slide">
                <img src="images/carousel/4.png" class='w-100'>
            </div>
            <div class="swiper-slide">
                <img src="images/carousel/5.png" class='w-100'>
            </div>
            <div class="swiper-slide">
                <img src="images/carousel/6.png" class='w-100'>
            </div>
        </div>
        <!-- <div class="swiper-pagination"></div> -->
    </div>

    <!-- Для брони на Главной -->
    <div class='container availabilty-form'>
        <div class='row justify-content-center'>
            <div class='col-lg-11 bg-white shadow p-4 rounded mx-auto'>
                <h4>
                    Хотите забронировать номер?
                </h4>
                <h5 class="mb-4">
                    Для начала выберите:
                </h5>
                <form>
                    <div class="row align-items-end">
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style='font-weight: 500;'>Дата въезда</label>
                            <input type="date" class="form-control shadow-none">
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style='font-weight: 500;'>Дата выезда</label>
                            <input type="date" class="form-control shadow-none">
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style='font-weight: 500;'>Взрослые</label>
                            <select class="form-select shadow-none" aria-label="Default select example">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="3">4</option>
                                <option value="3">5</option>
                                <option value="3">6</option>
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style='font-weight: 500;'>Дети</label>
                            <select class="form-select shadow-none" aria-label="Default select example">
                                <option value="1">0</option>
                                <option value="2">1</option>
                                <option value="3">2</option>
                                <option value="3">3</option>
                                <option value="3">4</option>
                            </select>
                        </div>
                        <div class="col-lg-1 mb-lg-3 mb-2">
                            <div>
                                <button type="submit" class="btn btn-dark shadow-none" style="width: 150px;">Выбрать</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Номера -->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold" style="margin-top: 40px;">Можем предложить</h2>

    <div class="container">
        <div class="row">
            <?php
                $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? ORDER BY 'id' DESC LIMIT 3",[1,0],'ii');

                while ($room_data = mysqli_fetch_assoc($room_res)){
                // получение характеристик комнаты
                $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f 
                INNER JOIN `room_features` rfea 
                ON f.id = rfea.features_id WHERE rfea.room_id = '$room_data[id]'");

                $features_data = "";
                while($fea_row = mysqli_fetch_assoc($fea_q)){
                    $features_data .="<span class='badge rounded-pill bg-light text-dark text-wrap'>
                    $fea_row[name]
                    </span>";
                    //echo $features_data;
                }

                // получение особенностей комнаты
                $fac_q = mysqli_query($con,"SELECT f.name FROM `facilities` f 
                    INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id 
                    WHERE rfac.room_id = '$room_data[id]'");

                $facilities_data = "";
                while($fac_row = mysqli_fetch_assoc($fac_q)){
                    $facilities_data .="<span class='badge rounded-pill bg-light text-dark text-wrap'>
                        $fac_row[name]
                    </span>";
                }

                // получение превью комнаты
                $room_thumb = ROOMS_IMAGE_PATH."thumbnail.jpg";
                $thumb_q = mysqli_query($con,"SELECT * FROM `room_images` 
                    WHERE `room_id`='$room_data[id]' 
                    AND `thumb`='1'");

                if(mysqli_num_rows($thumb_q)>0) {
                    $thumb_res = mysqli_fetch_assoc($thumb_q);
                    $room_thumb = ROOMS_IMAGE_PATH.$thumb_res['image'];
                }

                $book_btn = '';

                if(!$settings_r['shutdown']){
                    $login=0;
                    if(isset($_SESSION['login']) && $_SESSION['login']==true)
                    {
                        $login=1;
                    }
                    $book_btn = "<button onclick='checkLoginToBook($login,$room_data[id])' class='btn btn-dark shadow-none mt-2'>Забронировать</a>";
                }
                
                
                // вывод карточек-номеров
                echo <<<data
                    <div class="col-lg-4 col-md-6 mt-3">
                        <div class="card border-0 shadow d-flex flex-column h-100" style="max-width: 350px; margin: auto;">
                            <img src="$room_thumb" class="card-img-top"> 
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">$room_data[name]</h5>
                                <p class="mb-2"><i class="bi bi-person"></i> max - $room_data[max]</p>
                                <div class="features mb-3">
                                    $features_data
                                </div>
                                <div class="facilities mb-3 flex-grow-1">
                                    <h6 class='mb-2'>Особенности</h6>
                                    $facilities_data
                                </div>
                                <div class="facilities mb-3 flex-grow-1">
                                    <h6 class='mb-2'>Размещение</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    $room_data[adult] Взрослых
                                    </span>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    $room_data[children] Детей
                                    </span>
                                </div>
                                <div class="d-flex justify-content-start align-items-center gap-3 mb-3">
                                    $book_btn
                                    <span class="fw-bold mt-2" style="font-size: 1rem; margin-left: auto; margin-right: 40px;">$room_data[price]₽/сутки</span>
                                </div>
                            </div>
                        </div>
                    </div>
                data;
                }
            ?>

            <div class="col-lg-12 text-center mt-5">
                <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded fw-bold shadow-none"> Показать больше</a>
            </div>
            <!-- <div class="col-lg-12 text-center mt-5">
                <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">
                    Больше номеров
                </a>
            </div> -->
        </div>
    </div>

    <!-- Расположение -->
    <h2 class="'mt-5 pt-4 mb-4 text-center fw-bold" style="margin-top: 40px";>Наше расположение</h2>
    <div class="container mt-6">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center bg-white rounded">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9508.902949042478!2d37.6206825!3d55.6992352!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54b51ae5913a7%3A0x419ba30f5a29b661!2sPalmira%20Business%20Club!5e1!3m2!1sru!2sru!4v1742736350712!5m2!1sru!2sru" 
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="col-lg-5 mt-4 text-center">
                <div class="bg-white rounded">
                    <h5>Адрес:</h5>
                    <a class="d-inline-block mb-2 text-decoration-none text-dark mb-4"> <i class="bi bi-geo-alt"></i> 117105, г. Москва, Россия, Ново******вская набережная, 6, к 2</a>
                    <h5>Связаться с нами:</h5>
                    <a class="d-inline-block mb-2 text-decoration-none text-dark"> <i class="bi bi-telephone"></i> телефон: 8 (499) 216-81-**</a>
                    <br>
                    <a class="d-inline-block mb-2 text-decoration-none text-dark"> <i class="bi bi-envelope"></i> почта: info@pa***ra-bc.ru</a>
                </div>
            </div>
        </div>
    </div>
     
<br><br><br>

    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Инициализация перелистывания -->
    <script>
        var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        // pagination: {
        //     el: ".swiper-pagination",
        // },
        });
    </script>
    <?php require('inc/footer.php'); ?>
</body>
</html>