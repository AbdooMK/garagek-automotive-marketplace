<?php
session_start();
require_once 'connect.php';
if (isset($_SESSION['user_id'])) {
    header('Location: ../home.php');
    exit();
}
?>



<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['register']) {
        $locError=$gend = $hhh = $usernameError = $emailError = $passwordError = $phoneError = '';
        //collect data
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
        $location = filter_var($_POST['location'], FILTER_SANITIZE_STRING);

        $gender;
        $male = $_POST['Male'];
        $female = $_POST['Female'];
        if (empty($male)) {
            $gender = 'Female';
        } elseif (empty($female)) {
            $gender = 'Male';
        } elseif (empty($female) && empty($male)) {
            $gend = 'select gender';
        }


        //validation & restrictions
        if (empty($username) || strlen($username) < 2 || strlen($password) > 30) {
            $usernameError = 'you must add valid usename';
        }
        if (empty($location) || strlen($location) < 2) {
            $locError = 'you must add valid location';
        }
        if (empty($email) || strlen($email) > 30 || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $emailError = 'you must add valid email';
        }
        if (empty($password) || strlen($password) < 8 || strlen($password) > 30) {
            $passwordError = 'you must add valid password';
        }
        if (empty($phone) || strlen($phone) < 11 || strlen($phone) > 13) {
            $phoneError = 'you must add valid phone';
        }
        //function 
        if ($usernameError == '' && $emailError == '' && $passwordError == '' && $phoneError == '') {
            $data3 = $con->prepare('select id from users where email = ?');
            $data3->execute(array($email));
            $row = $data3->rowCount();
            if ($row == 0) {
                $data = $con->prepare('
                        insert into users (name,email,phone,password,gender,location)
                        values (?,?,?,?,?,?)
                        ');
                $data->execute(array($username, $email, $phone, md5($password), $gender,$location));
                $data2 = $con->prepare('select id from users where email = ? order by id desc');
                $data2->execute(array($email));
                $row = $data2->fetch();
                $_SESSION['user_id'] = $row['id']; //login
                header('Location: ../home.php');
                exit();
            } else {
                $emailError = 'the email is already exist';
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
    <section> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
        <span></span> <span></span> <span></span> <span></span> <span></span>

        <div class="signin">

            <div class="content">

                <h2>Register</h2>

                <div class="form">

                    <form class="form" method="post">
                        <div class="inputBox">

                            <input type="text" name="username"> <i>username</i>
                            <p style="color:red;">
                                <?= isset($usernameError) ? $usernameError : '' ?>
                            </p>

                        </div>


                        <div class="inputBox">

                            <input type="email" name="email"> <i>email</i>
                            <p style="color:red;">
                                <?= isset($emailError) ? $emailError : '' ?>
                            </p>


                        </div>

                        <div class="inputBox">

                            <input type="password" name="password"> <i>Password</i>
                            <p style="color:red;">
                                <?= isset($passwordError) ? $passwordError : '' ?>
                            </p>


                        </div>


                        <div class="inputBox">
                            <input type="text" name="phone"> <i>phone</i>
                            <p style="color:red;">
                                <?= isset($phoneError) ? $phoneError : '' ?>
                            </p>


                        </div>
                        <div class="inputBox">
                            <input type="text" name="location"> <i>location</i>
                            <p style="color:red;">
                                <?= isset($locError) ? $locError : '' ?>
                            </p>


                        </div>

                        <div class="radiob">
                            <label class="rad-label">
                                <input type="radio" class="rad-input" name="Male">
                                <div class="rad-design"></div>
                                <div class="rad-text">Male</div>
                            </label>

                            <label class="rad-label">
                                <input type="radio" class="rad-input" name="Female">
                                <div class="rad-design"></div>
                                <div class="rad-text">Female</div>
                            </label>
                            <p style="color:red;">
                                <?= isset($gender) ? $gender : '' ?>
                            </p>

                        </div>
                        <div class="links"> <a href="#">Forgot Password</a> <a href="login.php">login</a>


                        </div>
                        <input type="submit" name="register" class="submm" style="  background: #25a2f4 !important;
  color: #000;
  font-weight: 600;
  font-size: 1.35em;
  letter-spacing: 0.05em;
  cursor: pointer;
  border: none;
  height: 4rem;">
                    </form>

                </div>

            </div>

        </div>


    </section>

</body>

</html>