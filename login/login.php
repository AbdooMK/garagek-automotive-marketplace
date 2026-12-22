<?php
ob_start();  //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require 'connect.php';
if (isset($_SESSION['user_id'])) {
    header('Location: ../home.php');
}
?>
<?php 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $email    = filter_var($_POST['email'],FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['pass'],FILTER_SANITIZE_STRING);
        if (empty($email)) {
            $formErrors[] = 'يجب اختيار البريد الالكتروني';
        }
        if (isset($password)) {
            if (strlen($password) < 4) {$formErrors[] = 'كلمة المرور يجب ان تكون اكبر من 4 ارقام';}
        }
        if (empty($formErrors)) {
            $user = $con->prepare('select * from users where email = ? and password = ?');
            $user->execute(array($email,md5($password)));

            $count = $user->rowCount();
            if ($count > 0) {
                $data = $user->fetch();
                $_SESSION['user_id'] = $data['id']; 
                header('Location: ../home.php'); 
                exit();
            } else {
                echo '
                    <div class="alert alert-danger text-center alert-dismissible fade show text-light" role="alert">
                    هذا المستخدم غير موجود
                    </div>
                ';
            }
        } else {
            foreach ($formErrors as $error) {
                echo '
                    <div class="alert alert-danger text-center alert-dismissible fade show text-light" role="alert">
                    ' . $error . '
                    </div>
                ';
            }
        }
    }
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
     <section> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> 

   <div class="signin"> 

    <div class="content"> 

     <h2>Sign In</h2> 

     <div class="form"> 

     <form class="form"  method="post">
     <div class="inputBox"> 

        <input type="email" name="email"> <i>email</i> 

</div> 

<div class="inputBox"> 

<input type="password" name="pass"> <i>Password</i> 

</div> 

<div class="links"> <a href="#">Forgot Password</a> <a href="reg.php">register</a> 

</div> 

<div class="inputBox"> 
  <button type="submit" name="login">login</button>

<!-- <input type="submit" name="login">  -->
     </form>

      </div> 

     </div> 

    </div> 

   </div> 

  </section>
</body>
</html>