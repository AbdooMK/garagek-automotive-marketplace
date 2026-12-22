<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require '../login/connect.php';

$carid = $_GET['id'];
$data = $con->prepare('select car.*,models.title as modeln , brands.title as brandm from car
inner join models 
on
car.models_id=models.id
inner join brands 
on
car.brands_id=brands.id
where car.id=?
');
$data->execute(array($carid));
$car_data = $data->fetch();
$userid = $car_data['users_id'];
$data2 = $con->prepare('select * from users
where id=?
');
$data2->execute(array($userid));
$user_data = $data2->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>چراجک</title>
  <link rel="stylesheet" href="Car-info.css" />
  <link rel="stylesheet" href="Car-infoStyle.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
  <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
  <script src="https://kit.fontawesome.com/94d1ab667b.js" crossorigin="anonymous"></script>
  <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css'>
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
          <i class="bx bx-search icon"></i>
          <input type="text" placeholder="...ابحث عن " />
        </li>
        <ul class="menu-links">
          <li class="nav-link">
            <a href="../home.php">
              <i class="bx bx-home icon"></i>
              <span class="text nav-text">الصفحة الرئيسيه</span>
            </a>
          </li>
          <li class="nav-link selected">
            <a href="../pages/AllCars.php">
              <i class="fi fi-rs-cars icon"></i>
              <span class="text nav-text "> كل السيارات</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="../pages/NewCars.php">
              <i class="bx bx-car icon"></i>
              <span class="text nav-text">سيارات جديده</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="../pages/UsedCars.php">
              <i class="bx bxs-car-garage icon"></i>
              <span class="text nav-text">سيارات مستعمله</span>
            </a>
          </li>
          <li class="nav-link">
            <a href="../pages/contactus.php">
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
        </li>

        <!-- <li class="mode">
            <div class="moon-sun">
              <i class="bx bx-moon icon moon"></i>
              <i class="bx bx-sun icon sun"></i>
            </div>
            <span class="mode-text text">Dark Mode</span>

            <div class="toggle-switch">
              <span class="switch"></span>
            </div>
          </li> -->
      </div>
    </div>
  </nav>
  <section class="home min-vh-100">
    <!-- ========> car_cards <======== -->
    <div class="container">
      <div class="row">
        <div class="col-6" id="map">
          <section id="section-wrapper">
            <div class="box-wrapper">
              <div class="info-wrap">
                <h2 class="info-title">تفاصيل البائع</h2>
                <ul class="info-details">
                  <li>
                    <i class='bx bxs-user'></i>
                    <span>الاسم :</span>
                    <a href="#">
                      <?= $user_data['name'] ?>
                    </a>
                  </li>
                  <li>
                    <i class="fas fa-phone-alt"></i>
                    <span>رقم الهاتف :</span>
                    <a href="tel:<?= $user_data['phone'] ?>">
                      <?= $user_data['phone'] ?>
                    </a>
                  </li>
                  <li>
                    <i class="bx bxl-whatsapp"></i>
                    <span>واتساب :</span> <a href="https://wa.me/+2<?= $user_data['phone'] ?>">
                      <?= $user_data['phone'] ?>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </section>
          <div class="form-wrap" id="form-map">
            <form action="#" method="post">
              <div class="form-fields">
                <div class="pp">
                  <h2>سلامتك تهمنا</h2>
                </div>
                <div class="form-group" id="width-map">
                  <div style="direction: rtl">
                    <ul>
                      <li>
                        قابل البايع في مكان عام زي المترو أو المولات أو محطات
                        البنزين
                      </li>
                      <li>خد حد معاك وانت رايح تقابل البايع أو المشتري</li>
                      <li>
                        عاين المنتج كويس قبل ما تشتري وتأكد ان سعره مناسب
                      </li>
                      <li>متدفعش او تحول فلوس الا لما تعاين المنتج كويس</li>
                    </ul>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-6" id="car-carosal">
          <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"
                aria-label="Slide 4"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4"
                aria-label="Slide 5"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="../<?= $car_data['image'] ?>" class="d-block w-100" alt="car-1" />
              </div>
              <div class="carousel-item">
                <img src="../<?= $car_data['imageBack'] ?>" class="d-block w-100" alt="car-2" />
              </div>
              <div class="carousel-item">
                <img src="../<?= $car_data['imageSide'] ?>" class="d-block w-100" alt="car-3" />
              </div>
              <div class="carousel-item">
                <img src="../<?= $car_data['imageEngine'] ?>" class="d-block w-100" alt="car-4" />
              </div>
              <div class="carousel-item">
                <img src="../<?= $car_data['imageIN'] ?>" class="d-block w-100" alt="car-5" />
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
              data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="false"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
              data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12 form-wrap" id="section-wrapper">
          <form action="#" method="POST">
            <h2 class="form-title text-center">المواصفات</h2>
            <div class="form-fields">
              <div class="form-group">
                <input type="text" class="text" placeholder="موديل : <?= $car_data['modeln'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="الماركة : <?= $car_data['brandm'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="نوع الوقود : بنزين" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="نوع الإعلان : معروض للبيع" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="السعر : <?= $car_data['price'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="التقسيط : لايوجد" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="السنة : <?= $car_data['year'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="طريقة الدفع : كاش" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="ناقل الحركة : <?= $car_data['state'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text"
                  placeholder="كيلومترات : <?= $car_data['kilometers'] == '' ? 'new car' : $car_data['kilometers'] ?>"
                  disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="اللون : <?= $car_data['color'] ?>" disabled />
              </div>
              <div class="form-group">
                <input type="text" class="text" placeholder="الحالة : <?= $car_data['state2'] ?>" disabled />
              </div>
              < <div class="form-group">
                <input type="text" class="text" placeholder="جولة افتراضية : غير متوفر" disabled />
            </div>
            <div class="form-group">
              <input type="text" class="text" placeholder="فيديو : غير متوفر" disabled />
            </div>
        </div>
        <!-- <input type="submit" value="إرسال" class="submit-button" /> -->
        </form>
      </div>
    </div>
    </div>
  </section>
  <!-- ========>Java script & bootsrtap<======== -->
  <script src="index.js"></script>
  <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>