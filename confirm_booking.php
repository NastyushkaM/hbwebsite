<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/links.php'); ?>
  <title><?php echo $settings_r['site_title'] ?> - CONFIRM BOOKING</title>
</head>
<body class="bg-light">

  <?php 
    require('inc/header.php'); 
    //require('bookings.php'); 
  ?>

  <?php 

    /*
      Check room id from url is present or not
      Shutdown mode is active or not
      User is logged in or not
    */

    if(!isset($_GET['id']) || $settings_r['shutdown']==true){
      redirect('rooms.php');
    }
    else if(!(isset($_SESSION['login']) && $_SESSION['login']==true && isset($_SESSION['uId']))){
      redirect('rooms.php');
    }

    // filter and get room and user data
    $data = filteration($_GET);

    $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?",[$data['id'],1,0],'iii');

    if(mysqli_num_rows($room_res)==0){
      redirect('rooms.php');
    }

    $room_data = mysqli_fetch_assoc($room_res);

    $_SESSION['room'] = [
      "id" => $room_data['id'],
      "name" => $room_data['name'],
      "price" => $room_data['price'],
      "payment" => null,
      "available" => false,
    ];

    $user_res = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$_SESSION['uId']], "i");
    $user_data = mysqli_fetch_assoc($user_res);

    // Обработка формы бронирования
    if(isset($_POST['book_now']))
    {
        $frm_data = filteration($_POST);
        
        // Проверка дат
        $checkin = new DateTime($frm_data['checkin']);
        $checkout = new DateTime($frm_data['checkout']);
        $today = new DateTime();

        if($checkin == $checkout) {
            alert('error', 'Вы не можете выехать в тот же день!');
        }
        elseif($checkout < $checkin) {
            alert('error', 'Дата выезда раньше даты заезда!');
        }
        elseif($checkin < $today) {
            alert('error', 'Дата заезда не может быть раньше сегодняшнего дня!');
        }
        else {
            // Проверка доступности номера
            $tb_query = "SELECT COUNT(*) AS `total_bookings` FROM `booking_order`
                WHERE booking_status='booked' AND room_id=?
                AND check_out > ? AND check_in < ?";

            $values = [$room_data['id'], $frm_data['checkin'], $frm_data['checkout']];
            $tb_fetch = mysqli_fetch_assoc(select($tb_query, $values, 'iss'));

            $rq_result = select("SELECT `quantity` FROM `rooms` WHERE `id`=?", [$room_data['id']], 'i');
            $rq_fetch = mysqli_fetch_assoc($rq_result);

            if(($rq_fetch['quantity'] - $tb_fetch['total_bookings']) > 0) {
                // Расчет количества дней и суммы
                $interval = $checkin->diff($checkout);
                $days = $interval->days;
                
                // Вставка бронирования
                $query = "INSERT INTO `booking_order` 
                        (`user_id`, `room_id`, `check_in`, `check_out`, `datentime`, `booking_status`) 
                        VALUES (?,?,?,?,?,?)";
                
                $values = [
                    $_SESSION['uId'],
                    $room_data['id'],
                    $frm_data['checkin'],
                    $frm_data['checkout'],
                    date("Y-m-d"),
                    'booked', // статус брони
                ];
                
                $res = insert($query, $values, 'iissss');
                
                if($res) {
                    redirect('booking_status.php?success=1');
                } else {
                    alert('error', 'Ошибка при бронировании!');
                }
            } else {
                alert('error', 'Номера нет в наличии на выбранные даты!');
            }
        }
    }

  ?>

  <div class="container">
    <div class="row">

      <div class="col-12 my-5 mb-4 px-4">
        <h2 class="fw-bold">Подтверждение бронирования</h2>
        <div style="font-size: 14px;">
          <a href="index.php" class="text-secondary text-decoration-none">HOME</a>
          <span class="text-secondary"> > </span>
          <a href="rooms.php" class="text-secondary text-decoration-none">ROOMS</a>
          <span class="text-secondary"> > </span>
          <a href="#" class="text-secondary text-decoration-none">CONFIRM</a>
        </div>
      </div>

      <div class="col-lg-7 col-md-12 px-4">
        <?php 
          
          $room_thumb = ROOMS_IMAGE_PATH."thumbnail.jpg";
          $thumb_q = mysqli_query($con,"SELECT * FROM `room_images` 
            WHERE `room_id`='$room_data[id]' 
            AND `thumb`='1'");

          if(mysqli_num_rows($thumb_q)>0){
            $thumb_res = mysqli_fetch_assoc($thumb_q);
            $room_thumb = ROOMS_IMAGE_PATH.$thumb_res['image'];
          }

          echo<<<data
            <div class="card p-3 shadow-sm rounded">
              <img src="$room_thumb" class="img-fluid rounded mb-3">
              <h5>$room_data[name]</h5>
              <h6>₽$room_data[price] за сутки</h6>
            </div>
          data;

        ?>
      </div>

      <div class="col-lg-5 col-md-12 px-4">
        <div class="card mb-4 border-0 shadow-sm rounded-3">
          <div class="card-body">
            <form method="POST" id="booking_form">
              <h6 class="mb-3">Информация о бронировании</h6>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">ФИО</label>
                  <!-- <input name="name" type="text" value="<?php echo $user_data['name'] ?>" class="form-control shadow-none" required> -->
                  <input name="name" type="text" value="<?php echo $user_data['name'] ?? ''; ?>" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Номер телефона</label>
                  <input name="phonenum" type="number" value="<?php echo $user_data['phonenum'] ?>" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Дата заезда</label>
                  <input name="checkin" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 mb-4">
                  <label class="form-label">Дата выезда</label>
                  <input name="checkout" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                </div>
                
                <div class="col-12">
                  <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
                    <span class="visually-hidden">Loading...</span>
                  </div>
                  <div id="pay_info" class="d-none mb-3"></div>

                  <button name="book_now" type="submit" class="btn w-100 text-black custom-bg shadow-none mb-1">Забронировать</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>

  <?php require('inc/footer.php'); ?>
  <script>
    let booking_form = document.getElementById('booking_form');
    let info_loader = document.getElementById('info_loader');
    let pay_info = document.getElementById('pay_info');

    function check_availability()
    {
      let checkin_val = booking_form.elements['checkin'].value;
      let checkout_val = booking_form.elements['checkout'].value;

      if(checkin_val!='' && checkout_val!='')
      {
        pay_info.classList.add('d-none');
        pay_info.classList.replace('text-dark','text-danger');
        info_loader.classList.remove('d-none');

        let data = new FormData();
        data.append('check_availability','');
        data.append('check_in',checkin_val);
        data.append('check_out',checkout_val);

        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/confirm_booking.php",true);

        xhr.onload = function()
        {
          let data = JSON.parse(this.responseText);

          if(data.status == 'check_in_out_equal'){
            pay_info.innerText = "Вы не можете выехать в тот же день!";
          }
          else if(data.status == 'check_out_earlier'){
            pay_info.innerText = "Дата выезда раньше даты заезда!";
          }
          else if(data.status == 'check_in_earlier'){
            pay_info.innerText = "Дата заезда не может быть раньше сегодняшнего дня!";
          }
          else if(data.status == 'unavailable'){
            pay_info.innerText = "Номера нет в наличии на выбранные даты!";
          }
          else{
            pay_info.innerHTML = "Количество дней: "+data.days+"<br>Общая стоимость: ₽"+data.payment;
            pay_info.classList.replace('text-danger','text-dark');
          }

          pay_info.classList.remove('d-none');
          info_loader.classList.add('d-none');
        }

        xhr.send(data);
      }
    }
  </script>
</body>
</html>