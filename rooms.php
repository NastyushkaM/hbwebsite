<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings_r['site_title'] ?> - Rooms</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <?php require('inc/links.php'); ?>
    <style>
        @media screen and (max-width: 575px) {
        .filter-column {
        margin-bottom: 1px;
        }
        }

        .col-lg-9 {
        margin-top: 15px;
    }
    </style>
</head>
<!-- Чтоб работала кнопка "гамбургер" на страничке Наши номера -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<body class='bg-light'>

    <?php require('inc\header.php'); ?>

    <h2 class="'mt-5 pt-4 mb-4 text-center fw-bold" style="margin-top: 40px";>Наши номера</h2>

    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-3 col-md-12 mb-lg-4 mb-4 ps-4 filter-column">
                <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
                    <div class="container-fluid flex-lg-column align-items-stretch">
                        <h4 class="mt-2">Выберете фильтры</h4>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterDropdown">
                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">Проверка доступности</h5>
                                <label class="form-label" >Дата въезда</label>
                                <input type="date" class="form-control shadow-none">
                                <label class="form-label" >Дата выезда</label>
                                <input type="date" class="form-control shadow-none">
                            </div>
                       
                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">Услуги на выбор</h5>
                                <div class="mb-2">
                                    <input type="checkbox" id="f1" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f1">Wi-Fi</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f2" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f2">Телевизор</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f3" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f3">Халат и тапочки</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f4" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f5">Кондиционер</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f6" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f6">SPA-косметика</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f7" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f7">Утюг</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f8" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f8">Химчистка</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f9" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f9">Blackout шторы</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f10" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f10">Красивый вид на город</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f11" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f11">Детская зона с игрушками</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f12" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f12">Холодильник</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f13" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f13">Низкий этаж</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f14" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f14">Мини-кухня</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f15" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f15">Сейф</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f16" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f16">Письменный стол</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f17" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f17">Миска для животных</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f18" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f18">Игрушки для животных</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f19" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f19">SPA-набор для двоих</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f20" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f20">Джакузи в номере</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f21" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f21">Подстветка</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f22" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f22">Мини-бар с шампанским</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f23" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f23">Завтрак в номер</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f24" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f24">Просторная гостиная</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f25" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f25">Личный массажист</label>
                                </div>
                            </div>

                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">Гости</h5>
                                <div class="d-flex">
                                    <div class="me-3">
                                        <label class="form-label" >Количество взрослых</label>
                                        <input type="number" class="form-control shadow-none">
                                    </div>
                                    <div>
                                        <label class="form-label" >Количество детей</label>
                                        <input type="number" class="form-control shadow-none">
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="col-lg-9 col-md-12 px-4">

                <?php
                    $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=?",[1,0],'ii');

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
                        $book_btn = "<button onclick='checkLoginToBook($login,$room_data[id])' class='btn btn w-100 btn-dark shadow-none mb-3'>Забронировать</a>";
                    }
                    
                    // вывод карточек-номеров

                    echo <<<data
                        <!-- Стандарт -->
                        <div class="card mb-4 border-0 shadow-none">
                            <div class="row g-0 p-3 align-items-center">
                                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                                    <img src="$room_thumb" class="img-fluid rounded">
                                </div>
                                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                    <h5 class="mb-1">$room_data[name]</h5>
                                    <p class="mb-2"><i class="bi bi-person"></i> $room_data[max]</p>
                                    <div class="features mb-3">
                                        $features_data
                                    </div>
                                    <div class="facilities mb-4">
                                        <h6 class='mb-2'>Особенности</h6>
                                        $facilities_data
                                    </div>
                                    <div class="guests">
                                        <h6 class='mb-2'>Размещение</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            $room_data[adult] Взрослых
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            $room_data[children] Детей
                                        </span>
                                    <div class="position-absolute" style="top: 0; right: 0; padding: 8px">
                                        <small>$room_data[area] м²</small>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center">
                                    <h6 class="mb-4">$room_data[price]₽/сутки</h6>
                                    $book_btn  
                                </div>
                            </div>
                        </div>      
                    data;
                }
                ?>

                <!-- Стандарт
                <div class="card mb-4 border-0 shadow-none">
                    <div class="row g-0 p-3 align-items-center">
                        <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                            <img src="images/rooms/2.png" class="img-fluid rounded">
                        </div>
                        <div class="col-md-5 px-lg-3 px-md-3 px-0">
                            <h5 class="mb-1">Стандарт</h5>
                            <p class="mb-2"><i class="bi bi-person"></i> max - 4</p>
                            <div class="features mb-3">
                                <span class='badge rounded-pill bg-light text-dark text-wrap '>1 спальня</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>1 ванная</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>1 диван</span>
                            </div>
                            <div class="facilities mb-4">
                                <h6 class='mb-2'>Особенности</h6>
                                <span class='badge rounded-pill bg-light text-dark text-wrap '>Wi-Fi</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>Телевизор</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>Халат и тапочки</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>Кондиционер</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>SPA-косметика</span>
                                <span class='badge rounded-pill bg-light text-dark text-wrap'>Утюг</span>
                            </div>
                            <div class="rating mb-4">
                                <h6 class='mb-2'>Рейтинг</h6>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-half text-warning"></i>
                            </div>
                        </div>
                        <div class="col-md-2 text-center">
                            <h6 class="mb-4">5000₽/сутки</h6>
                            <a href="#" class="btn btn w-100 btn-dark shadow-none mb-3">Забронировать</a>   
                        </div>
                    </div>
                </div>            
                </div> -->
  
        </div>
    </div>
    <?php require('inc/footer.php'); ?>
</body>
</html>
