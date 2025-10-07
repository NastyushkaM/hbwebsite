<?php
    require_once('admin\inc\db_config.php');
    require_once('admin\inc\essentials.php');
?>


<nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand shadow-none fw-bold" href="index.php"><?php echo $settings_r['site_title'] ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="rooms.php">Номера</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="about.php">О нас</a>
                </li>
            </ul>
            
            <div class='ms-auto d-flex'> 
                <?php 
                    session_start();
                    // print_r($_SESSION);
                    // Dropdown 
                    if(isset($_SESSION['login']) && $_SESSION['login']==true){
                        echo<<<data
                            <div class="btn-group">
                                <button type="button" class="btn btn-outline-dark shadow-none dropdown-toggle me-3" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                $_SESSION[uName]
                                </button>
                                <ul class="dropdown-menu dropdown-menu-lg-end">
                                    <li><a class="dropdown-item" href="profile.php">Профиль</a></li>
                                    <li><a class="dropdown-item" href="bookings.php">Бронирования</a></li>
                                    <li><a class="dropdown-item" href="logout.php">Выйти</a></li>
                                </ul>
                            </div>
                        data;
                    }
                    else{
                        echo<<<data
                            <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                                Войти
                            </button>

                            <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#registerModal">
                                Регистрация
                            </button>
                        data;
                    }
                ?>
            </div>
        </div>
    </div>
</nav>

<!-- Всплывающие окна для Входа/Регистрации -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="login-form">
                <!-- <input type="hidden" name="login" value="1"> -->

            <!-- <form id="login-form" method="post">
                <input type="hidden" name="login" value="1"> -->

                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center" id="loginLabel">
                        <i class="bi bi-person fs-3 me-2"></i> Вход
                    </h5>
                    <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Почта / Телефон</label>
                        <input type="text" name="email_mob" required class="form-control shadow-none">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="pass" required class="form-control shadow-none">
                    </div>
                    <div class='d-flex align-items-center justify-content-between mb-2'>
                        <button type='submit' class='btn btn-dark shadown-none'>OK</button>
                        <!-- <a href="javascript: void(0)" class='text-secondary text-decoration-none'>Забыли пароль?</a>  -->
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="register-form">
                <!-- <input type="hidden" name="register" value="1"> -->
<!-- 
            <form id="register-form" method="post">
                <input type="hidden" name="register" value="1"> -->

                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center" id="registerLabel">
                        <i class="bi bi-person fs-3 me-2"></i> Регистрация
                    </h5>
                    <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class='row'>
                        <div class="mb-3">
                            <label class="form-label">ФИО</label>
                            <input name="name" type="text" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Почта</label>
                            <input name="email" type="email" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <input name="phonenum" type="number" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Придумайте пароль</label>
                            <input name="pass" type="password" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Подтвердите пароль</label>
                            <input name="cpass" type="password" class="form-control shadow-none" required>
                        </div>
                        <button type="submit" class="btn btn-dark shadow-none mt-3">Зарегистрироваться</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>