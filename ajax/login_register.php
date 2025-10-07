<?php

    file_put_contents('test_post.log', print_r($_POST, true));
    echo "Данные получены: " . json_encode($_POST);

    require('../admin/inc/db_config.php');
    require('../admin/inc/essentials.php');

    if(isset($_POST['register']))
    {
        $data = filteration($_POST);

        // match password and confirm password field
        if($data['pass'] != $data['cpass']){
            echo 'pass_mismatch';
            exit;
        }

        // check user exists or not
        $u_exist = select("SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1",
            [$data['email'],$data['phonenum']],"ss");
        
        if(mysqli_num_rows($u_exist)!=0){
            $u_exist_fetch = mysqli_fetch_assoc($u_exist);
            echo ($u_exist_fetch['email'] == $data['email']) ? 'email_already' : 'phone_already';
            exit;
        }

        // send confirmation link to user's email

        // $token = bin2hex(random_bytes(16));

        // if(!send_mail($data['email'],$data['name'])){
        //     echo 'mail_failed';
        //     exit;
        // }

        $enc_pass = password_hash($data['pass'],PASSWORD_BCRYPT);

        $query = "INSERT INTO `user_cred`(`name`, `email`, `phonenum`, `pass`) VALUES (?,?,?,?)";

        $values = [$data['name'],$data['email'],$data['phonenum'],$enc_pass];
        if(insert($query,$values,'ssss')){
            echo 1;
        }
        else{
            echo 'ins_failed';
        }
    }

    if(isset($_POST['login']))
    {
        $data = filteration($_POST);

        // // совпадают ли пароли
        // $data = filteration($_POST);
        // if($data['pass'] != $data['cpass']){
        //     echo 'pass_mismatch';
        //     exit;
        // }

        // сущетсвует ли юзер
        $u_exist = select("SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1",
            [$data['email_mob'],$data['email_mob']],"ss");

        if(mysqli_num_rows($u_exist)==0){
            echo 'inv_email_mob';
        }
        else{
            $u_fetch = mysqli_fetch_assoc($u_exist);
            if($u_fetch['status']==0){
                echo 'inactive';
            }
            else{
                if(!password_verify($data['pass'],$u_fetch['pass'])){
                    echo 'invalid_pass';
                }
                else{
                    session_start();
                    $_SESSION['login'] = true;
                    $_SESSION['uId'] = $u_fetch['id'];
                    $_SESSION['uName'] = $u_fetch['name'];
                    $_SESSION['uPhone'] = $u_fetch['phonenum'];
                    echo 1;
                }
            }
        }
    }
?>