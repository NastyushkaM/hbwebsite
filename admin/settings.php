<?php
    require('inc/essentials.php');
    adminLogin();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Settings</title>
    <?php require('inc/links.php');?>
</head>

<body class="bg-light">

    <?php require('inc/header.php')?>

    <div class="conteiner-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">Настройки</h3>

                <!-- Главные настройки -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="card-title m-0">Главные настройки</h4>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#general-s">
                                <i class="bi bi-pencil-square"></i> Редактировать
                            </button>
                        </div>
                        <h6 class="card-subtitle mb-1 fw-bold">Название сайта</h6>
                        <p class="card-text" id="site_title"></p>
                        <h6 class="card-subtitle mb-1 fw-bold">О нас</h6>
                        <p class="card-text" id="site_about"></p>
                    </div>
                </div>

                <!-- Окно для редактирования названия сайта и информации О нас -->
                <div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="general_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Главные настройки</h5>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Название сайта</label>
                                        <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">О нас</label>
                                        <textarea name="site_about" id="site_about_inp" class="form-control shadow-none" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="site_title.value = general_data.site_title, site_about.value = general_data.site_about" class="btn text-secondary shadow-none" data-bs-dismiss="modal">Отмена</button>
                                    <button type="submit" class="btn btn-success btn-dark text-white shadow-none">Подтвердить</button>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>

                <!-- Отключение сайта -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="card-title m-0">Отключение сайта</h4>
                            <div class="form-check form-switch">
                                <form>
                                    <input id="shutdown-toggle" onchange="upd_shutdown(this.value)" class="form-check-input" type="checkbox">  
                                </form>
                            </div>
                        </div>
                        
                        <p class="card-text">
                            Бронирование будет недоступно при отключении сайта.
                        </p>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <?php require('inc/scripts.php');?>
    <script>
        let general_data;

        let general_s_form = document.getElementById('general_s_form')
        let site_title_inp = document.getElementById('site_title_inp');
        let site_about_inp = document.getElementById('site_about_inp');

        function get_general()
        {
            let site_title = document.getElementById('site_title');
            let site_about = document.getElementById('site_about');

            let shutdown_toggle = document.getElementById('shutdown-toggle');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/settings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function()
            {
                general_data = JSON.parse(this.responseText);

                site_title.innerText = general_data.site_title;
                site_about.innerText = general_data.site_about;

                site_title_inp.value = general_data.site_title;
                site_about_inp.value = general_data.site_about;

                if(general_data.shutdown == 0){
                    shutdown_toggle.checked = false;
                    shutdown_toggle.value = 0;
                }

                else{
                    shutdown_toggle.checked = true;
                    shutdown_toggle.value = 1;
                }

                // console.log(general_data);
            }

            xhr.send('get_general=true');
        }

        general_s_form.addEventListener('submit', function(e){
            e.preventDefault();
            upd_general(site_title_inp.value, site_about_inp.value)
        })
        
        function upd_general(site_title_val, site_about_val)
        {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/settings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function()
            {
                var myModal = document.getElementById('general-s')
                var modal = bootstrap.Modal.getInstance(myModal)
                modal.hide();
                // Дополнительно:
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');

                if(this.responseText == 1)
                {
                    alert('success','Изменения сохранены!');
                    get_general();
                }
                else{
                    alert('error','Изменений не произошло.');
                }

                console.log(this.responseText)
                // general_data = JSON.parse(this.responseText);

                // site_title.innerText = general_data.site_title;
                // site_about.innerText = general_data.site_about;

                // site_title_inp.value = general_data.site_title;
                // site_about_inp.value = general_data.site_about;

            }

            xhr.send('site_title='+site_title_val+'&site_about='+site_about_val+'&upd_general=true');
        }

        function upd_shutdown(val)
        {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/settings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function()
            {
                if(this.responseText == 1 && general_data.shutdown==0)
                {
                    alert('warning','Сайт отключен.');
                }
                else{
                    alert('success','Сайт включен.');
                }
                get_general();

                console.log(this.responseText)
            }

            xhr.send('upd_shutdown='+val);
        }

        window.onload = function(){
            get_general();
        }
    </script>
</body>
</html>