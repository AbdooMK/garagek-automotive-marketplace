<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require '../login/connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['submit']) {


        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $fname = filter_var($_POST['fname'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
        $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
        $data = $con->prepare('INSERT INTO `contuctus` ( `name`, `family name`, `email`, `phone`, `complain`)
        VALUES ( ?,?,?,?,?)');
        $data->execute(array($name, $fname, $email, $phone, $message));
        $mm = '<h2 class="form-title" style="color:green;">تم ارسال شكواك بنجاح</h2>';
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us</title>
    <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <!-- box-icons -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="../css/contactUs.css" />
    <link rel='stylesheet'
        href='https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css'>
    <style>
        @import url('https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css');
    </style>
</head>

<body>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                    <img src="../image/logo22.png" alt="logo" />
                </span>
                <div class="text header-text">
                    <span class="name">چراجک</span>
                    <span class="profession">حلمک حملنا و عربیتک عندنا</span>
                </div>
            </div>
            <i class="bx bx-chevron-right toggle"></i>
        </header>
        <div class="menu-bar">
            <div class="menu">

                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="../home.php">
                            <i class="bx bx-home icon"></i>
                            <span class="text nav-text">الصفحة الرئيسيه</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="AllCars.php">
                            <i class="fi fi-rs-cars" style="
                color: #707070;
                margin-left: 1.2rem;
                font-size: 1.3rem;
              "></i>
                            <span class="text nav-text" style="
                margin-left: 2rem;
              "> كل السيارات</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="Newcars.php">
                            <i class="bx bx-car icon"></i>
                            <span class="text nav-text">سيارات جديده</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="UsedCars.php">
                            <i class="bx bxs-car-garage icon"></i>
                            <span class="text nav-text">سيارات مستعمله</span>
                        </a>
                    </li>
                    <li class="nav-link selected">
                        <a href="contactus.php">
                            <i class="bx bx-phone-call icon"></i>
                            <span class="text nav-text">تواصل معنا</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="#">
                            <i class="bx bx-dollar icon"></i>
                            <span class="text nav-text">أسعار العربيات</span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])) {
                        echo '<li class="nav-link">
                                    <a href="../addcar/addcar.php">
                                    <i class="bx bx-plus icon"></i>
                                    <span class="text nav-text">بيع عربيتك</span>
                                    </a>
                                </li>';
                    } else {
                        echo '<li class="nav-link">
                                    <a href="../login/login.php">
                                    <i class="bx bx-log-in icon"></i>
                                    <span class="text nav-text">دخول حسابي</span>
                                    </a>
                                </li>';
                        echo '<li class="nav-link">
                                    <a href="../login/reg.php">
                                    <i class="fa-solid fa-plus icon"></i>
                                    <span class="text nav-text">اعمل حساب جديد</span>
                                    </a>
                                </li>';
                    } ?>
                </ul>
            </div>
            <div class="bottom-content">
                <?php if (isset($_SESSION['user_id'])) {
                    echo '<li class="">
                      <a href="../login/logout.php">
                        <i class="bx bx-log-out icon"></i>
                        <span class="text nav-text">تسجيل الخروج</span>
                      </a>
                    </li>';
                } else {
                    echo '';

                } ?>
            </div>
        </div>
    </nav>
    <section class="home">
        <div class="text"></div>
        <!-- ---------------------------------------------------------------- -->
        <div class="container mt-5">
            <section id="section-wrapper">
                <div class="box-wrapper">
                    <div class="info-wrap">
                        <h2 class="info-title">تواصل معنا</h2>
                        <h3 class="info-sub-title">
                            املأ الفورم و هيتم الرد عليك خلال 24 ساعه

                        </h3>
                        <h3 class="info-sub-title">
                            يمكنك عدم ملئ الاسم ورقم الهاتف والايميل اذا كنت تريد ان تكون شكواك سريه
                        </h3>
                        <ul class="info-details">
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <span>رقم الهاتف :</span>
                                <a href="tel:+ 1235 2355 98">01095562880</a>
                            </li>
                            <li>
                                <i class="bx bx-envelope"></i>
                                <span>الايميل :</span>
                                <a href="mailto:info@yoursite.com">hesham@gmail.com</a>
                            </li>
                            <li>
                                <i class="bx bxl-whatsapp"></i>
                                <span>واتساب :</span> <a href="https://wa.me/+201095562880?">01095562880</a>
                            </li>
                        </ul>
                        <ul class="social-icons">
                            <!-- <li>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                  </li> -->
                            <li>
                                <a href="https://wa.me/+201095562880?"><i class="bx bxl-whatsapp"></i></a>
                            </li>
                            <!-- <li>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                  </li> -->
                        </ul>
                    </div>
                    <div class="form-wrap">
                        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                            <h2 class="form-title">ابعت شكوتك</h2>
                            <?= isset($mm) ? $mm : '' ?>
                            <div class="form-fields">
                                <div class="form-group">
                                    <input type="text" class="fname" name="fname" placeholder="اسم العائله" />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="name" class="lname" placeholder="الاسم الاول" />
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="email" placeholder="الايميل" />
                                </div>
                                <div class="form-group">
                                    <input type="tel" class="phone" name="phone" placeholder="رقم الهاتف" />
                                </div>
                                <div class="form-group">
                                    <textarea name="message" id="" placeholder="اكتب شكوتك" required></textarea>
                                </div>
                            </div>
                            <input type="submit" value="إرسال" name="submit" class="submit-button" />
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <!-- ---------------------------------------------------------------------- -->
    <!-- ========>Java script & bootsrtap<======== -->
    <script src="../js/index.js"></script>
    <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>