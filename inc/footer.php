<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script>
    function alert(type,msg,position='body')
    {
        let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
        let element = document.createElement('div');
        element.innerHTML=`
            <div class="alert ${bs_class} alert-dismissible fade show" role="alert">
                <strong class="me-3">${msg}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        if(position=='body'){
            document.body.append(element);
            element.classList.add('custom-alert');
        }
        else{
            document.getElementById(position).appendChild(element);
        }
        //setTimeout(remalert, 3000);
    }


    function remalert(){
        document.getElementsByClassName('alert')[0].remove();
    }

    function setActive()
    {
        let navbar = document.getElementById('nav-bar');
        let a_tags = navbar.getElementsByTagName('a');

        for(i=0; i<a_tags.length; i++)
        {
            let file = a_tags[i].href.split('/').pop();
            let file_name = file.split('.')[0];

            if(document.location.href.indexOf(file_name) >= 0){
                a_tags[i].classList.add('active');
            }

        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        let register_form = document.getElementById('register-form');
        if (register_form) {
            register_form.addEventListener('submit', (e)=>{
                e.preventDefault();
                
                let data = new FormData();

                data.append('name',register_form.elements['name'].value);
                data.append('email',register_form.elements['email'].value);
                data.append('phonenum',register_form.elements['phonenum'].value);
                data.append('pass',register_form.elements['pass'].value);
                data.append('cpass',register_form.elements['cpass'].value);
                //data.append('register','1');
                data.append('register','');

                let xhr = new XMLHttpRequest();
                xhr.open("POST","ajax/login_register.php",true);

                xhr.onload = function() {
                    let resp = this.responseText.trim().toLowerCase();

                    if(resp == 'pass_mismatch'){ 
                        alert('error', 'Пароли не совпадают');
                    }
                    else if(resp == 'email_already'){
                        alert('error', 'Email уже зарегистрирован');
                    }
                    else if(resp == 'phone_already'){
                        alert('error', 'Номер телефона уже зарегистрирован');
                    }
                    else if(resp == 'ins_failed'){
                        alert('error', 'Не удаётся выполнить регистрацию!');
                    }
                    else{
                        alert('success', 'Успешная регистрация!');
                        //register_form.reset();
                        window.location = window.location.pathname;
                        // var myModal = document.getElementById('registerModal');
                        // var modal = bootstrap.Modal.getInstance(myModal);
                        // modal.hide();
                        // // Чтобы не было затемненного фона:
                        // document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                        // document.body.classList.remove('modal-open');
                        // document.body.style.overflow = ''; // Восстанавливаем скролл
                    }
                }
                xhr.send(data);
            });
        }
    });

document.addEventListener('DOMContentLoaded', function() {
    let login_form = document.getElementById('login-form');
    if (login_form) {
        login_form.addEventListener('submit', (e)=>{
            e.preventDefault();
            
            let data = new FormData();
            data.append('email_mob', login_form.elements['email_mob'].value);
            data.append('pass', login_form.elements['pass'].value);
            //data.append('login', '1');
            data.append('login', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST","ajax/login_register.php",true);

            xhr.onload = function() {
                // let resp = this.responseText.trim().toLowerCase();
                let lines = this.responseText.trim().split('\n');
                let resp = lines[lines.length - 1].toLowerCase();

                if(resp == 'inv_email_mob'){
                    alert('error','Неверный Email или Телефон!');
                }
                else if(resp == 'not_verified'){
                    alert('error','Аккаунт не подтверждён!');
                }
                else if(resp == 'invalid_pass'){
                    alert('error','Неверный пароль!');
                }
                else{
                    alert('success','Вход выполнен!');
                    login_form.reset();
                    var myModal = document.getElementById('loginModal');
                    var modal = bootstrap.Modal.getInstance(myModal);
                    modal.hide();
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    location.reload(); // если нужно обновить интерфейс после входа
                    let fileurl = window.location.href.split('/').pop().split('?').shift();
                    if(fileurl == 'room_details.php'){
                        window.location = window.location.href;
                    }
                    else{
                        window.location = window.location.pathname;
                    }
                    
                }
            }

            xhr.send(data);
        });
    }

    // let login_form = document.getElementById('login-form');
    // if (login_form) {
    //     login_form.addEventListener('submit', (e) => {
    //         e.preventDefault();
            
    //         let data = new FormData();

    //         data.append('email_mob', login_form.elements['email_mob'].value);
    //         data.append('pass', login_form.elements['pass'].value);
    //         data.append('login', '');

    //         let xhr = new XMLHttpRequest();
    //         xhr.open("POST", "ajax/login_register.php", true);

    //         xhr.onload = function() {
    //             let resp = this.responseText.trim().toLowerCase();
    //             if(resp == 'inv_email_mob') { 
    //                 alert('error', 'Неверная почта или телефон!');
    //             }
    //             else if(resp == 'inactive') { 
    //                 alert('error', 'Аккаунт не рабочий! Пожалуйста, свяжитесь с нами.');
    //             }
    //             else if(resp == 'invalid_pass') { 
    //                 alert('error', 'Неверный пароль!');
    //             }
    //             else {
    //                 var myModal = document.getElementById('loginModal');
    //                 var modal = bootstrap.Modal.getInstance(myModal);
    //                 modal.hide();
                
    //                 document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    //                 document.body.classList.remove('modal-open');
    //                 document.body.style.overflow = '';
                    
    //                 //window.location = window.location.pathname;
    //             }
    //         }
    //         xhr.send(data);
    //     });
    // }
});


function checkLoginToBook(status,room_id){
    if(status){
        window.location.href='confirm_booking.php?id='+room_id;
    }
    else{
        alert('error','Авторизуйтесь, чтобы забронировать номер');
    }
}
setActive(); // вызов вашей функции
    
 
</script>