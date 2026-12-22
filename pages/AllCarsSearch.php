<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require '../login/connect.php';
if (!isset($_SESSION['serchResult'])) {
    header('location: AllCars.php');
    exit();
}

?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['submit']) {
        $search = $_POST['search'];
        echo $_SESSION['serchResult'];
        $s = $con->prepare("select car.* , brands.title as bt , users.name as username FROM `car`
    INNER JOIN
    brands
    ON
    car.brands_id = brands.id
    inner join users
        on
    car.users_id = users.id

    WHERE  car.model like '%$search%' or brands.title  like '%$search%';");
        $s->execute();
        $serchResult = $s->fetchAll();
        $_SESSION['serchResult'] = $serchResult;
        header('location: AllCarsSearch.php');
        exit();

    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>چراجک</title>
    <link rel="stylesheet" href="../css/style.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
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
                <li class="search-box">
                    <form action="" method="post" class="d-flex">
                        <button type="submit" name="submit" value="submit"><i class="bx bx-search icon"></i></button>
                        <input type="text" name="search" placeholder="...ابحث عن " />
                    </form>
                </li>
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
                        <a href="NewCars.php">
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
                    <li class="nav-link">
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
    <section class="thirdsec container ">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php

            foreach ($_SESSION['serchResult'] as $car) {
                ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="<?= '../' . $car['image'] ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h2 class="card-title">
                                <?= $car['bt'] ?>
                                <?= $car['model'] ?>
                            </h2>
                            <hr>
                            <h5><i class="fa fa-money" aria-hidden="true"></i> السعر:
                                <?= $car['price'] ?>جنيه
                            </h5>
                            <div class="ffrow d-flex flex-column justify-content-around">
                                <p class="card-text"><span class="desc12">-نوع ناقل الحركه: </span>
                                    <?= $car['state'] ?>
                                </p>
                                <p class="card-text"><span class="desc12">-الحاله: </span>
                                    <?= $car['state2'] ?>
                                </p>
                                <p class="card-text"><span class="desc12">-اللون: </span>
                                    <?= $car['color'] ?>
                                </p>
                                <p class="card-text"><span class="desc12">-الكيلومترات: </span>
                                    <?= $car['kilometers'] ?> كم
                                </p>
                                <hr>
                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-user-circle-o"
                                        aria-hidden="true"></i>
                                    <?= $car['username'] ?>
                                </p>
                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-clock-o"
                                        aria-hidden="true"></i>
                                    <?= $car['createdat'] ?>
                                </p>
                            </div>
                            <div class="contai">
                      <a href="../carinfo/Car-info.php?id=<?=$car['id']?>" class="button">
                        <div class="button__line"></div>
                        <div class="button__line"></div>
                        <span class="button__text">تفاصيل و شراء</span>
                        <div class="button__drow1"></div>
                        <div class="button__drow2"></div>
                      </a>
                    </div>



                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </section>

    <!-- ========>Java script & bootsrtap<======== -->
    <script src="../js/index.js"></script>
    <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>