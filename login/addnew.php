<?php
session_start();
require_once 'connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assesst/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="container pt-5">
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['register']) {
                $usernameError = $emailError = $passwordError = $phoneError = '';
                //collect data
                $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
                $email    = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
                $phone    = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
                $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
                $grade    = filter_var($_POST['grade'], FILTER_SANITIZE_NUMBER_INT);
                //validation & restrictions
                if (empty($username) || strlen($username) < 2 || strlen($password) > 30) {
                    $usernameError = 'you must add valid usename';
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
                        insert into users (name,email,phone,password,grade_id)
                        values (?,?,?,?,?)
                        ');
                        $data->execute(array($username, $email, $phone, md5($password), $grade));
                        header('Location: dashboard.php');
                        exit();
                    } else {
                        echo '<div class="alert alert-warning" role="alert">
                        sorry this email is found 
                    </div>';
                    }
                }
            }
        }
        ?>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <div class="mb-3">
                <label for="" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="" placeholder="Username" required>
                <small id="helpId" class="form-text text-danger"><?= isset($usernameError) ? $usernameError : '' ?></small>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="" placeholder="a@a.com">
                <small id="helpId" class="form-text text-danger"><?= isset($emailError) ? $emailError : '' ?></small>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" id="" placeholder="Phone" required>
                <small id="helpId" class="form-text text-danger"><?= isset($phoneError) ? $phoneError : '' ?></small>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="" placeholder="Password" required>
                <small id="helpId" class="form-text text-danger"><?= isset($passwordError) ? $passwordError : '' ?></small>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Grade</label>
                <select class="form-select form-select-lg" name="grade" id="">
                    <?php
                    $data = $con->prepare('select id,title from grades');
                    $data->execute();
                    $grades = $data->fetchAll();
                    foreach ($grades as $grade) {
                        echo "<option value='" . $grade['id'] . "'>" . $grade['title'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <input type="submit" class="btn btn-primary" name="register">
        </form>
    </div>
</body>

</html>